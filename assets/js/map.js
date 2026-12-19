(() => {
  const mapElement = document.getElementById('schoolMap');
  if (!mapElement || typeof L === 'undefined') return;

  const map = L.map('schoolMap', { scrollWheelZoom: true }).setView([-7.68, 110.39], 11);
  const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
  }).addTo(map);

  // Layer pembanding WMS resmi dari Geoportal Sleman.
  const officialWms = L.tileLayer.wms('https://geoportal.slemankab.go.id/geoserver/wms', {
    layers: 'geonode:spab_sleman_2024',
    format: 'image/png',
    transparent: true,
    version: '1.1.1',
    opacity: 0.75,
    attribution: 'Data: BPBD Kabupaten Sleman / Geoportal Sleman'
  });

  const schoolCluster = L.markerClusterGroup({
    showCoverageOnHover: false,
    spiderfyOnMaxZoom: true,
    maxClusterRadius: 45
  }).addTo(map);

  L.control.layers({ 'OpenStreetMap': osm }, {
    'Titik sekolah (MySQL)': schoolCluster,
    'Layer resmi (GeoServer WMS)': officialWms
  }, { collapsed: false }).addTo(map);
  L.control.scale({ imperial: false, position: 'bottomleft' }).addTo(map);

  const searchInput = document.getElementById('searchSchool');
  const kapanewonSelect = document.getElementById('filterKapanewon');
  const jenjangSelect = document.getElementById('filterJenjang');
  const status = document.getElementById('mapStatus');
  const resetButton = document.getElementById('resetFilters');
  let schools = [];

  const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
  })[char]);

  const optionValues = (key) => [...new Set(schools.map(item => (item[key] || '').trim()).filter(Boolean))]
    .sort((a, b) => a.localeCompare(b, 'id'));

  const fillSelect = (select, values, placeholder) => {
    select.innerHTML = `<option value="">${placeholder}</option>` + values.map(value =>
      `<option value="${escapeHtml(value)}">${escapeHtml(value)}</option>`
    ).join('');
  };

  function renderMarkers() {
    const query = (searchInput.value || '').trim().toLocaleLowerCase('id');
    const selectedKapanewon = kapanewonSelect.value;
    const selectedJenjang = jenjangSelect.value;
    const filtered = schools.filter(item => {
      const nameMatch = !query || (item.school_name || '').toLocaleLowerCase('id').includes(query);
      const regionMatch = !selectedKapanewon || item.kapanewon === selectedKapanewon;
      const levelMatch = !selectedJenjang || item.jenjang === selectedJenjang;
      return nameMatch && regionMatch && levelMatch;
    });

    schoolCluster.clearLayers();
    filtered.forEach(item => {
      if (!Number.isFinite(item.latitude) || !Number.isFinite(item.longitude)) return;
      const marker = L.marker([item.latitude, item.longitude]);
      marker.bindPopup(`
        <div class="popup-school">
          <div class="popup-label">SATUAN PENDIDIKAN AMAN BENCANA</div>
          <strong>${escapeHtml(item.school_name)}</strong>
          <div class="popup-meta">${escapeHtml(item.jenjang)} · ${escapeHtml(item.status_sekolah)}</div>
          <hr>
          <div><b>Kapanewon:</b> ${escapeHtml(item.kapanewon)}</div>
          <div><b>Kalurahan:</b> ${escapeHtml(item.kalurahan)}</div>
          <div><b>Dusun:</b> ${escapeHtml(item.dusun)}</div>
          <div><b>Tahun:</b> ${escapeHtml(item.tahun)}</div>
          <div><b>Ancaman:</b> ${escapeHtml(item.ancaman)}</div>
        </div>`, { maxWidth: 280 });
      schoolCluster.addLayer(marker);
    });
    status.textContent = `Menampilkan ${filtered.length} dari ${schools.length} lokasi sekolah.`;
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
      renderMarkers();
      if (schools.length) {
        const bounds = schoolCluster.getBounds();
        if (bounds.isValid()) map.fitBounds(bounds.pad(0.12), { maxZoom: 13 });
      } else {
        status.textContent = 'Belum ada data. Jalankan import_spab.php terlebih dahulu.';
      }
    })
    .catch(error => {
      console.error(error);
      status.textContent = 'Data belum dapat dimuat. Periksa koneksi database dan proses impor.';
    });

  [searchInput, kapanewonSelect, jenjangSelect].forEach(element => {
    element.addEventListener(element.tagName === 'INPUT' ? 'input' : 'change', renderMarkers);
  });
  resetButton.addEventListener('click', () => {
    searchInput.value = '';
    kapanewonSelect.value = '';
    jenjangSelect.value = '';
    renderMarkers();
  });
})();
