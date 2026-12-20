(() => {
  const mapElement = document.getElementById('schoolMap');
  if (!mapElement || typeof L === 'undefined') return;

  const map = L.map('schoolMap', { scrollWheelZoom: true }).setView([-7.68, 110.39], 11);

  // Pilihan peta dasar agar pengguna dapat melihat konteks wilayah dari beberapa sudut.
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

  // Layer SPAB resmi untuk pembanding dengan titik hasil impor MySQL.
  const officialSpabWms = L.tileLayer.wms(geoportalWmsUrl, {
    layers: 'geonode:spab_sleman_2024',
    format: 'image/png',
    transparent: true,
    version: '1.1.1',
    opacity: 0.72,
    attribution: 'Data SPAB: BPBD Kabupaten Sleman / Portal Satu Data Bencana Indonesia'
  });

  // Batas administrasi Sleman yang dipublikasikan pada Geoportal Kabupaten Sleman.
  // Layer bersifat opsional agar pengguna dapat mengaktifkannya sesuai kebutuhan.
  const adminSlemanWms = L.tileLayer.wms(geoportalWmsUrl, {
    layers: 'geonode:admin_sleman_2026',
    format: 'image/png',
    transparent: true,
    version: '1.1.1',
    opacity: 0.48,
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
  let schools = [];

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

  // Warna dipakai untuk membedakan kategori ancaman yang tercatat, bukan kelas risiko.
  const semanticThreatStyles = [
    { test: /gempa|seismik/i, color: '#7656b5', symbol: 'G' },
    { test: /erupsi|gunung.?api|vulkan|letusan/i, color: '#d65b38', symbol: 'E' },
    { test: /banjir|lahar/i, color: '#2879b9', symbol: 'B' },
    { test: /longsor|gerakan tanah/i, color: '#98653d', symbol: 'L' },
    { test: /tsunami/i, color: '#176b8d', symbol: 'T' },
    { test: /angin|puting beliung|cuaca ekstrem/i, color: '#c18b22', symbol: 'A' },
    { test: /kebakaran/i, color: '#bd4545', symbol: 'K' },
    { test: /kekeringan/i, color: '#a77a32', symbol: 'D' }
  ];
  const fallbackPalette = ['#287f70', '#6a68ad', '#b56b3e', '#3977a5', '#946487', '#718b3f', '#b08a2d'];

  function stableHash(text) {
    let hash = 0;
    for (let i = 0; i < text.length; i += 1) hash = ((hash << 5) - hash + text.charCodeAt(i)) | 0;
    return Math.abs(hash);
  }

  function getThreatStyle(rawValue) {
    const label = normalizedValue(rawValue, 'ancaman');
    if (label === 'Tidak dicantumkan') return { label, color: '#8b9690', symbol: '?' };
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
      iconSize: [30, 36],
      iconAnchor: [15, 33],
      popupAnchor: [0, -30]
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
            <div class="popup-label">SATUAN PENDIDIKAN AMAN BENCANA</div>
            <div class="popup-threat-badge">Ancaman tercatat: ${escapeHtml(threat.label)}</div>
          </div>
        </div>
        <h3 class="popup-school-name">${escapeHtml(item.school_name || 'Nama sekolah tidak tersedia')}</h3>
        <div class="popup-school-meta">${escapeHtml(item.jenjang || 'Jenjang tidak tersedia')} <span>·</span> ${escapeHtml(item.status_sekolah || 'Status tidak tersedia')}</div>
        <div class="popup-divider"></div>
        <div class="popup-section-kicker">LOKASI DAN INFORMASI</div>
        ${rows}
        <div class="popup-footnote">Warna simbol membedakan kategori pada atribut sumber, bukan menunjukkan tingkat risiko.</div>
      </article>`;
  }

  function updateThreatLegend(filteredSchools) {
    if (!legendList || !legendSummary) return;
    const counts = new Map();
    filteredSchools.forEach(item => {
      const threat = getThreatStyle(item.ancaman);
      counts.set(threat.label, (counts.get(threat.label) || 0) + 1);
    });

    const entries = [...counts.entries()].sort((a, b) => b[1] - a[1] || a[0].localeCompare(b[0], 'id'));
    legendSummary.textContent = `${filteredSchools.length} rekaman · ${entries.length} kategori`;

    if (!entries.length) {
      legendList.innerHTML = '<div class="threat-legend-empty">Tidak ada data yang sesuai dengan filter.</div>';
      return;
    }

    legendList.innerHTML = entries.map(([label, count]) => {
      const threat = getThreatStyle(label);
      return `
        <div class="threat-legend-item">
          <span class="threat-legend-dot" style="--threat-color:${threat.color}">${escapeHtml(threat.symbol)}</span>
          <span class="threat-legend-name">${escapeHtml(label)}</span>
          <strong>${count}</strong>
        </div>`;
    }).join('');
  }

  const schoolCluster = L.markerClusterGroup({
    showCoverageOnHover: false,
    spiderfyOnMaxZoom: true,
    maxClusterRadius: 42,
    iconCreateFunction(cluster) {
      const children = cluster.getAllChildMarkers();
      const colors = [...new Set(children.map(marker => marker.options.threatColor || '#176c57'))].slice(0, 4);
      const segment = 100 / Math.max(colors.length, 1);
      const gradient = colors.length === 1
        ? colors[0]
        : `conic-gradient(${colors.map((color, index) => `${color} ${index * segment}% ${(index + 1) * segment}%`).join(',')})`;
      return L.divIcon({
        html: `<span class="threat-cluster" style="--cluster-fill:${gradient}"><span>${cluster.getChildCount()}</span></span>`,
        className: 'threat-cluster-shell',
        iconSize: [42, 42]
      });
    }
  }).addTo(map);

  L.control.layers({
    'OpenStreetMap': osm,
    'Topografi (Esri)': esriTopo,
    'Citra satelit (Esri)': esriImagery
  }, {
    'Titik sekolah tematik (MySQL)': schoolCluster,
    'Sebaran SPAB resmi (GeoServer WMS)': officialSpabWms,
    'Batas administrasi Sleman (GeoServer WMS)': adminSlemanWms
  }, { collapsed: false }).addTo(map);

  L.control.scale({ imperial: false, position: 'bottomleft' }).addTo(map);

  function renderMarkers() {
    const query = (searchInput.value || '').trim().toLocaleLowerCase('id');
    const selectedKapanewon = kapanewonSelect.value;
    const selectedJenjang = jenjangSelect.value;
    const selectedAncaman = ancamanSelect.value;

    const filtered = schools.filter(item => {
      const nameMatch = !query || (item.school_name || '').toLocaleLowerCase('id').includes(query);
      const regionMatch = !selectedKapanewon || item.kapanewon === selectedKapanewon;
      const levelMatch = !selectedJenjang || item.jenjang === selectedJenjang;
      const threatMatch = !selectedAncaman || normalizedValue(item.ancaman, 'ancaman') === selectedAncaman;
      return nameMatch && regionMatch && levelMatch && threatMatch;
    });

    schoolCluster.clearLayers();
    const visibleMarkers = [];
    filtered.forEach(item => {
      if (!Number.isFinite(item.latitude) || !Number.isFinite(item.longitude)) return;
      const threat = getThreatStyle(item.ancaman);
      const marker = L.marker([item.latitude, item.longitude], {
        icon: createThreatIcon(threat),
        threatColor: threat.color,
        threatLabel: threat.label
      });
      marker.bindPopup(createPopup(item, threat), { maxWidth: 310, minWidth: 250, className: 'threat-popup' });
      schoolCluster.addLayer(marker);
      visibleMarkers.push(marker);
    });

    status.textContent = `Menampilkan ${visibleMarkers.length} dari ${schools.length} lokasi sekolah.`;
    updateThreatLegend(filtered);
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
      renderMarkers();
      if (schools.length) {
        const bounds = L.latLngBounds(schools
          .filter(item => Number.isFinite(item.latitude) && Number.isFinite(item.longitude))
          .map(item => [item.latitude, item.longitude]));
        if (bounds.isValid()) map.fitBounds(bounds.pad(0.12), { maxZoom: 13 });
      } else {
        status.textContent = 'Belum ada data. Jalankan import_spab.php terlebih dahulu.';
      }
    })
    .catch(error => {
      console.error(error);
      status.textContent = 'Data belum dapat dimuat. Periksa koneksi database dan proses impor.';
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
  });
})();
