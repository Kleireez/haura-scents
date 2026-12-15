{{-- Peta interaktif lokasi toko (Leaflet + CartoDB Positron Light agar selaras tema putih bersih). --}}
@php
    $nilai = fn ($v) => (filled($v) && ! str_starts_with(trim((string) $v), '[')) ? trim((string) $v) : null;
    $namaTokoMap = $nilai($toko?->nama_toko) ?? config('app.name');
    $alamatMap = $nilai($toko?->alamat);
    $jamMap = $nilai($toko?->jam_buka);
    $mapId = $mapId ?? 'petaTokoHaura';
    $linkGoogleMaps = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($alamatMap ?? $namaTokoMap);
@endphp

<div class="hs-map-shell">
    <div id="{{ $mapId }}"
         class="hs-map-canvas"
         data-nama="{{ $namaTokoMap }}"
         data-alamat="{{ $alamatMap ?? '' }}"
         data-jam="{{ $jamMap ?? '' }}"
         aria-label="Peta interaktif lokasi {{ $namaTokoMap }}"></div>

    <a href="{{ $linkGoogleMaps }}" target="_blank" rel="noopener"
       class="hs-map-floating btn btn-outline-haura btn-sm d-inline-flex align-items-center gap-1 shadow-sm">
        <span class="material-symbols-outlined fs-6">open_in_new</span>
        <span>Buka Google Maps</span>
    </a>
</div>

@once
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    @endpush

    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
        <script>
        (() => {
            if (typeof L === 'undefined') return;

            const esc = (str) => String(str || '').replace(/[&<>"']/g, (c) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[c]));

            document.querySelectorAll('.hs-map-canvas').forEach((el) => {
                // Default titik awal Indonesia (Bandung) sebelum alamat dari info_toko ditemukan.
                const defaultCoord = [-6.9175, 107.6191];
                const nama = el.dataset.nama || 'Haura Scents';
                const alamat = (el.dataset.alamat || '').trim();
                const jam = (el.dataset.jam || '').trim();

                const map = L.map(el, {
                    center: defaultCoord,
                    zoom: alamat ? 15 : 13,
                    scrollWheelZoom: false
                });

                L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                    attribution: '&copy; OpenStreetMap &copy; CARTO',
                    subdomains: 'abcd',
                    maxZoom: 19
                }).addTo(map);

                const pinIcon = L.divIcon({
                    className: '',
                    html: '<div class="hs-map-pin"><span class="hs-map-pin-dot"></span><span>' + esc(nama) + '</span></div>',
                    iconSize: [140, 30],
                    iconAnchor: [70, 34]
                });

                const popupHtml = '<strong>' + esc(nama) + '</strong>'
                    + (alamat ? '<br><small>' + esc(alamat) + '</small>' : '<br><small>Alamat belum diatur di Info Toko.</small>')
                    + (jam ? '<br><small>Jam buka: ' + esc(jam) + '</small>' : '');

                const marker = L.marker(defaultCoord, { icon: pinIcon }).addTo(map).bindPopup(popupHtml);

                if (alamat) {
                    fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(alamat))
                        .then((res) => res.ok ? res.json() : [])
                        .then((rows) => {
                            if (!Array.isArray(rows) || !rows.length) return;
                            const lat = parseFloat(rows[0].lat);
                            const lon = parseFloat(rows[0].lon);
                            if (Number.isFinite(lat) && Number.isFinite(lon)) {
                                map.setView([lat, lon], 16);
                                marker.setLatLng([lat, lon]);
                            }
                        })
                        .catch(() => {});
                }
            });
        })();
        </script>
    @endpush
@endonce
