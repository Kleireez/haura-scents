{{-- Peta interaktif lokasi toko (Leaflet + CartoDB Positron Light agar selaras tema putih bersih). --}}
@php
    $nilai = fn ($v) => (filled($v) && ! str_starts_with(trim((string) $v), '[')) ? trim((string) $v) : null;
    $namaTokoMap = $nilai($toko?->nama_toko) ?? config('app.name');
    $alamatMap = $nilai($toko?->alamat);
    $jamMap = $nilai($toko?->jam_buka);
    $mapId = $mapId ?? 'petaTokoHaura';
    $latToko = 0.5598607396345403;
    $lngToko = 101.43604509517132;
    $linkGoogleMaps = 'https://www.google.com/maps/search/?api=1&query=' . $latToko . ',' . $lngToko;
@endphp

<div class="hs-map-shell">
    <div id="{{ $mapId }}"
         class="hs-map-canvas"
         data-nama="{{ $namaTokoMap }}"
         data-alamat="{{ $alamatMap ?? '' }}"
         data-jam="{{ $jamMap ?? '' }}"
         data-lat="{{ $latToko }}"
         data-lng="{{ $lngToko }}"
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
                const lat = parseFloat(el.dataset.lat);
                const lng = parseFloat(el.dataset.lng);
                const titikToko = (Number.isFinite(lat) && Number.isFinite(lng))
                    ? [lat, lng]
                    : [0.5598607396345403, 101.43604509517132];
                const nama = el.dataset.nama || 'Haura Parfum';
                const alamat = (el.dataset.alamat || '').trim();
                const jam = (el.dataset.jam || '').trim();

                const map = L.map(el, {
                    center: titikToko,
                    zoom: 17,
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
                    + (alamat ? '<br><small>' + esc(alamat) + '</small>' : '')
                    + (jam ? '<br><small>Jam buka: ' + esc(jam) + '</small>' : '');

                L.marker(titikToko, { icon: pinIcon }).addTo(map).bindPopup(popupHtml);
            });
        })();
        </script>
    @endpush
@endonce
