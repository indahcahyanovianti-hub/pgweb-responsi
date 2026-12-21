(() => {
  const mapElement = document.getElementById('schoolMap');
  if (!mapElement || typeof L === 'undefined') return;

  const map = L.map('schoolMap', {
    scrollWheelZoom: true,
    zoomControl: true,
    preferCanvas: true
  }).setView([-7.68, 110.39], 11);

  const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
  }).addTo(map);

  const esriTopo = L.tileLayer(
    'https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}',
    { maxZoom: 19, attribution: 'Tiles &copy; Esri — Sources: Esri, HERE, Garmin, FAO, NOAA, USGS' }
  );

  const esriImagery = L.tileLayer(
    'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
    { maxZoom: 19, attribution: 'Tiles &copy; Esri — Source: Esri, Maxar, Earthstar Geographics, and the GIS User Community' }
  );

  const geoportalWmsUrl = 'https://geoportal.slemankab.go.id/geoserver/wms';
  const officialSpabWms = L.tileLayer.wms(geoportalWmsUrl, {
    layers: 'geonode:spab_sleman_2024', format: 'image/png', transparent: true,
    version: '1.1.1', opacity: 0.72,
    attribution: 'Data SPAB: BPBD Kabupaten Sleman / Portal Satu Data Bencana Indonesia'
  });
  const adminSlemanWms = L.tileLayer.wms(geoportalWmsUrl, {
    layers: 'geonode:admin_sleman_2026', format: 'image/png', transparent: true,
    version: '1.1.1', opacity: 0.55,
    attribution: 'Batas administrasi: Geoportal Kabupaten Sleman'
  });

  const searchInput = document.getElementById('searchSchool');
  const kapanewonSelect = document.getElementById('filterKapanewon');
  const jenjangSelect = document.getElementById('filterJenjang');
  const ancamanSelect = document.getElementById('filterAncaman');
  const status = document.getElementById('mapStatus');
  const resetButton = document.getElementById('resetFilters');
  const legendList = document.getElementById('threatLegendList');
  const legendSummary = document.getElementById('threatLegendSummary');
  const visibleCount = document.getElementById('mapVisibleCount');
  const totalCount = document.getElementById('mapTotalCount');
  const threatKinds = document.getElementById('mapThreatKinds');
  const activeFilterChips = document.getElementById('activeFilterChips');
  const coordinates = document.getElementById('mapCoordinates');
  const fitVisibleButton = document.getElementById('fitVisibleSchools');
  const resetViewButton = document.getElementById('resetMapView');
  const clearLegendButton = document.getElementById('clearThreatLegend');
  let schools = [];
  let allSchoolBounds = null;

  const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
  })[char]);

  const normalizedValue = (value, key) => {
    const cleanValue = String(value ?? '').trim();
    if (key === 'ancaman' && cleanValue === '') return 'Tidak dicantumkan';
    return cleanValue || 'Tidak tersedia';
  };

  const optionValues = (key) => [...new Set(schools.map(item => normalizedValue(item[key], key)).filter(Boolean))]
    .sort((a, b) => a.localeCompare(b, 'id'));

  const fillSelect = (select, values, placeholder) => {
    select.innerHTML = `<option value="">${placeholder}</option>` + values.map(value =>
      `<option value="${escapeHtml(value)}">${escapeHtml(value)}</option>`
    ).join('');
  };

  // Warna hanya membedakan nilai kategori pada atribut sumber, bukan tingkat risiko.
  const semanticThreatStyles = [
    { test: /gempa|seismik/i, color: '#7862b5', symbol: 'G' },
    { test: /erupsi|gunung.?api|vulkan|letusan/i, color: '#cf6844', symbol: 'E' },
    { test: /banjir|lahar/i, color: '#317da5', symbol: 'B' },
    { test: /longsor|gerakan tanah/i, color: '#b4883d', symbol: 'L' },
    { test: /tsunami/i, color: '#247f8d', symbol: 'T' },
    { test: /angin|puting beliung|cuaca ekstrem/i, color: '#b47b32', symbol: 'A' },
    { test: /kebakaran/i, color: '#b94f45', symbol: 'K' },
    { test: /kekeringan/i, color: '#9c873c', symbol: 'D' }
  ];
  const fallbackPalette = ['#397a62', '#6b70a8', '#b46b47', '#35799b', '#956786', '#738d4e', '#aa873b'];

  function stableHash(text) {
    let hash = 0;
    for (let i = 0; i < text.length; i += 1) hash = ((hash << 5) - hash + text.charCodeAt(i)) | 0;
    return Math.abs(hash);
  }

  function getThreatStyle(rawValue) {
    const label = normalizedValue(rawValue, 'ancaman');
    if (label === 'Tidak dicantumkan') return { label, color: '#87938a', symbol: '?' };
    const match = semanticThreatStyles.find(item => item.test.test(label));
    if (match) return { label, color: match.color, symbol: match.symbol };
    return {
      label,
      color: fallbackPalette[stableHash(label.toLocaleLowerCase('id')) % fallbackPalette.length],
      symbol: label.charAt(0).toLocaleUpperCase('id')
    };
  }

  function createThreatIcon(threat) {
    return L.divIcon({
      className: 'threat-marker-shell',
      html: `<span class="threat-marker" style="--threat-color:${threat.color}"><span>${escapeHtml(threat.symbol)}</span></span>`,
      iconSize: [36, 42], iconAnchor: [18, 38], popupAnchor: [0, -34]
    });
  }

  function createPopup(item, threat) {
    const fields = [
      ['Kapanewon', item.kapanewon],
      ['Kalurahan', item.kalurahan],
      ['Dusun', item.dusun],
      ['Tahun pembentukan', item.tahun],
      ['Sumber dana', item.sumber_dana]
    ];
    const rows = fields.map(([label, value]) => `
      <div class="popup-detail-row"><span>${escapeHtml(label)}</span><strong>${escapeHtml(value || 'Tidak tersedia')}</strong></div>
    `).join('');

    return `
      <article class="popup-school" style="--threat-color:${threat.color}">
        <div class="popup-school-head">
          <span class="popup-threat-symbol">${escapeHtml(threat.symbol)}</span>
          <div class="popup-head-copy">
            <div class="popup-label">PROFIL SATUAN PENDIDIKAN</div>
            <div class="popup-threat-badge">${escapeHtml(threat.label)}</div>
          </div>
        </div>
        <h3 class="popup-school-name">${escapeHtml(item.school_name || 'Nama sekolah tidak tersedia')}</h3>
        <div class="popup-school-meta">${escapeHtml(item.jenjang || 'Jenjang tidak tersedia')} <span>·</span> ${escapeHtml(item.status_sekolah || 'Status tidak tersedia')}</div>
        <div class="popup-divider"></div>
        <div class="popup-section-kicker">LOKASI DAN INFORMASI</div>
        ${rows}
        <div class="popup-footnote">Warna membedakan kategori ancaman pada atribut sumber, bukan menunjukkan tingkat risiko.</div>
      </article>`;
  }

  function getFilteredSchools(ignoreThreat = false) {
    const query = (searchInput.value || '').trim().toLocaleLowerCase('id');
    const selectedKapanewon = kapanewonSelect.value;
    const selectedJenjang = jenjangSelect.value;
    const selectedAncaman = ignoreThreat ? '' : ancamanSelect.value;

    return schools.filter(item => {
      const searchable = [item.school_name, item.kapanewon, item.kalurahan, item.dusun]
        .filter(Boolean).join(' ').toLocaleLowerCase('id');
      const nameMatch = !query || searchable.includes(query);
      const regionMatch = !selectedKapanewon || item.kapanewon === selectedKapanewon;
      const levelMatch = !selectedJenjang || item.jenjang === selectedJenjang;
      const threatMatch = !selectedAncaman || normalizedValue(item.ancaman, 'ancaman') === selectedAncaman;
      return nameMatch && regionMatch && levelMatch && threatMatch;
    });
  }

  function updateActiveFilters() {
    if (!activeFilterChips) return;
    const active = [
      ['q', searchInput.value.trim(), 'Pencarian'],
      ['kapanewon', kapanewonSelect.value, 'Kapanewon'],
      ['jenjang', jenjangSelect.value, 'Jenjang'],
      ['ancaman', ancamanSelect.value, 'Ancaman']
    ].filter(item => item[1]);

    if (!active.length) {
      activeFilterChips.innerHTML = '<span class="filter-hint">Gunakan filter untuk mempersempit rekaman pada peta.</span>';
      return;
    }

    activeFilterChips.innerHTML = active.map(([key, value, label]) => `
      <button type="button" class="active-filter-chip" data-clear-filter="${key}" aria-label="Hapus filter ${label}">
        <span>${label}: ${escapeHtml(value)}</span><b aria-hidden="true">×</b>
      </button>
    `).join('');
  }

  function updateThreatLegend(contextSchools) {
    if (!legendList || !legendSummary) return;
    const counts = new Map();
    contextSchools.forEach(item => {
      const threat = getThreatStyle(item.ancaman);
      counts.set(threat.label, (counts.get(threat.label) || 0) + 1);
    });

    const entries = [...counts.entries()].sort((a, b) => b[1] - a[1] || a[0].localeCompare(b[0], 'id'));
    legendSummary.textContent = `${entries.length} kategori`;
    if (threatKinds) threatKinds.textContent = `${entries.length} kategori ancaman`;

    if (!entries.length) {
      legendList.innerHTML = '<div class="threat-legend-empty">Tidak ada kategori yang sesuai dengan filter wilayah atau pencarian.</div>';
      return;
    }

    const selected = ancamanSelect.value;
    legendList.innerHTML = entries.map(([label, count]) => {
      const threat = getThreatStyle(label);
      const isActive = selected === label;
      return `
        <button type="button" class="threat-legend-item ${isActive ? 'is-active' : ''}" data-threat-filter="${escapeHtml(label)}" aria-pressed="${isActive ? 'true' : 'false'}">
          <span class="threat-marker threat-legend-marker" style="--threat-color:${threat.color}"><span>${escapeHtml(threat.symbol)}</span></span>
          <span class="threat-legend-copy"><strong>${escapeHtml(label)}</strong><small>${count} rekaman</small></span>
          <span class="threat-legend-check">${isActive ? '✓' : '＋'}</span>
        </button>`;
    }).join('');
  }

  const schoolCluster = L.markerClusterGroup({
    showCoverageOnHover: false,
    spiderfyOnMaxZoom: true,
    zoomToBoundsOnClick: true,
    maxClusterRadius: 44,
    iconCreateFunction(cluster) {
      const children = cluster.getAllChildMarkers();
      const colors = [...new Set(children.map(marker => marker.options.threatColor || '#397a62'))].slice(0, 4);
      const segment = 100 / Math.max(colors.length, 1);
      const gradient = colors.length === 1
        ? colors[0]
        : `conic-gradient(${colors.map((color, index) => `${color} ${index * segment}% ${(index + 1) * segment}%`).join(',')})`;
      return L.divIcon({
        html: `<span class="threat-cluster" style="--cluster-fill:${gradient}"><span>${cluster.getChildCount()}</span></span>`,
        className: 'threat-cluster-shell', iconSize: [48, 48]
      });
    }
  }).addTo(map);

  L.control.layers({
    'OpenStreetMap': osm,
    'Topografi (Esri)': esriTopo,
    'Citra satelit (Esri)': esriImagery
  }, {
    'Titik sekolah tematik (MySQL)': schoolCluster,
    'Batas administrasi Sleman (GeoServer WMS)': adminSlemanWms,
    'Sebaran SPAB resmi (GeoServer WMS)': officialSpabWms
  }, { collapsed: false, position: 'topright' }).addTo(map);

  L.control.scale({ imperial: false, position: 'bottomleft', maxWidth: 120 }).addTo(map);

  function renderMarkers() {
    const filtered = getFilteredSchools(false);
    const legendContext = getFilteredSchools(true);
    schoolCluster.clearLayers();
    const visibleMarkers = [];

    filtered.forEach(item => {
      if (!Number.isFinite(item.latitude) || !Number.isFinite(item.longitude)) return;
      const threat = getThreatStyle(item.ancaman);
      const marker = L.marker([item.latitude, item.longitude], {
        icon: createThreatIcon(threat),
        title: item.school_name || 'Lokasi sekolah',
        threatColor: threat.color,
        threatLabel: threat.label
      });
      marker.bindPopup(createPopup(item, threat), { maxWidth: 370, minWidth: 300, className: 'threat-popup' });
      marker.bindTooltip(`${item.school_name || 'Lokasi sekolah'} · ${threat.label}`, {
        direction: 'top', sticky: true, opacity: 0.96, className: 'school-marker-tooltip'
      });
      schoolCluster.addLayer(marker);
      visibleMarkers.push(marker);
    });

    if (status) status.textContent = `Menampilkan ${visibleMarkers.length} dari ${schools.length} lokasi sekolah.`;
    if (visibleCount) visibleCount.textContent = String(visibleMarkers.length).padStart(2, '0');
    if (totalCount) totalCount.textContent = String(schools.length).padStart(2, '0');
    updateThreatLegend(legendContext);
    updateActiveFilters();
  }

  function fitVisibleSchools() {
    const visible = getFilteredSchools(false).filter(item => Number.isFinite(item.latitude) && Number.isFinite(item.longitude));
    if (!visible.length) return;
    const bounds = L.latLngBounds(visible.map(item => [item.latitude, item.longitude]));
    if (bounds.isValid()) map.fitBounds(bounds.pad(0.16), { maxZoom: 14, animate: true });
  }

  function fitAllSchools() {
    if (allSchoolBounds && allSchoolBounds.isValid()) map.fitBounds(allSchoolBounds.pad(0.12), { maxZoom: 13, animate: true });
  }

  fetch('api/schools.php', { headers: { 'Accept': 'application/json' } })
    .then(response => {
      if (!response.ok) throw new Error(`Server merespons ${response.status}`);
      return response.json();
    })
    .then(result => {
      if (!result.success) throw new Error(result.message || 'Data tidak dapat dibaca.');
      schools = result.data || [];
      fillSelect(kapanewonSelect, optionValues('kapanewon'), 'Semua kapanewon');
      fillSelect(jenjangSelect, optionValues('jenjang'), 'Semua jenjang');
      fillSelect(ancamanSelect, optionValues('ancaman'), 'Semua kategori');
      const coordinatesList = schools
        .filter(item => Number.isFinite(item.latitude) && Number.isFinite(item.longitude))
        .map(item => [item.latitude, item.longitude]);
      if (coordinatesList.length) {
        allSchoolBounds = L.latLngBounds(coordinatesList);
        map.fitBounds(allSchoolBounds.pad(0.12), { maxZoom: 13 });
      }
      renderMarkers();
      if (!schools.length && status) status.textContent = 'Belum ada data. Periksa database sekolah.';
      window.setTimeout(() => map.invalidateSize(), 250);
    })
    .catch(error => {
      console.error(error);
      if (status) status.textContent = 'Data belum dapat dimuat. Periksa koneksi database dan proses impor.';
      if (legendList) legendList.innerHTML = '<div class="threat-legend-empty">Legenda belum dapat ditampilkan karena data belum berhasil dimuat.</div>';
    });

  [searchInput, kapanewonSelect, jenjangSelect, ancamanSelect].forEach(element => {
    element.addEventListener(element.tagName === 'INPUT' ? 'input' : 'change', renderMarkers);
  });

  resetButton.addEventListener('click', () => {
    searchInput.value = '';
    kapanewonSelect.value = '';
    jenjangSelect.value = '';
    ancamanSelect.value = '';
    renderMarkers();
    fitAllSchools();
  });

  legendList.addEventListener('click', event => {
    const button = event.target.closest('[data-threat-filter]');
    if (!button) return;
    const value = button.getAttribute('data-threat-filter');
    ancamanSelect.value = ancamanSelect.value === value ? '' : value;
    renderMarkers();
    fitVisibleSchools();
  });

  clearLegendButton?.addEventListener('click', () => {
    ancamanSelect.value = '';
    renderMarkers();
    fitVisibleSchools();
  });

  activeFilterChips?.addEventListener('click', event => {
    const button = event.target.closest('[data-clear-filter]');
    if (!button) return;
    const key = button.getAttribute('data-clear-filter');
    if (key === 'q') searchInput.value = '';
    if (key === 'kapanewon') kapanewonSelect.value = '';
    if (key === 'jenjang') jenjangSelect.value = '';
    if (key === 'ancaman') ancamanSelect.value = '';
    renderMarkers();
    fitVisibleSchools();
  });

  fitVisibleButton?.addEventListener('click', fitVisibleSchools);
  resetViewButton?.addEventListener('click', fitAllSchools);

  map.on('mousemove', event => {
    if (!coordinates) return;
    coordinates.textContent = `KOORDINAT KURSOR: ${event.latlng.lat.toFixed(5)}, ${event.latlng.lng.toFixed(5)}`;
  });
  map.on('mouseout', () => {
    if (coordinates) coordinates.textContent = 'KOORDINAT KURSOR: —';
  });

  window.setTimeout(() => map.invalidateSize(), 350);
})();
