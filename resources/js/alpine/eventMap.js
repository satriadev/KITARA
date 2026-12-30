import Alpine from 'alpinejs';

const PIN_HTML = `
    <div class="event-map-pin">
        <span class="event-map-pin-inner">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="event-map-pin-icon" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
            </svg>
        </span>
    </div>
`;

function popupMarkup(title, venue, lat, lng) {
    return `
        <div class="text-sm">
            <strong class="font-bold text-gray-900 block mb-1 text-base">${title}</strong>
            <p class="text-gray-600 mb-3 text-xs leading-relaxed">${venue}</p>
            <a href="https://www.google.com/maps/search/?api=1&query=${lat},${lng}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-bold text-xs text-blue-700 hover:underline">
                Petunjuk Arah Google Maps &rarr;
            </a>
        </div>
    `;
}

function buildPin(leaflet) {
    return leaflet.divIcon({
        className: 'custom-event-pin',
        html: PIN_HTML,
        iconSize: [38, 38],
        iconAnchor: [19, 38],
        popupAnchor: [0, -38],
    });
}

function initMap(element) {
    const leaflet = window.L;
    const lat = Number(element.dataset.lat);
    const lng = Number(element.dataset.lng);
    const tileUrl = element.dataset.tileUrl ?? '';

    if (!leaflet || !tileUrl || Number.isNaN(lat) || Number.isNaN(lng)) return;

    const map = leaflet.map(element, { scrollWheelZoom: false }).setView([lat, lng], 15);
    leaflet
        .tileLayer(tileUrl, {
            maxZoom: 19,
            attribution:
                '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a> contributors',
        })
        .addTo(map);

    const marker = leaflet.marker([lat, lng], { icon: buildPin(leaflet) }).addTo(map);
    const title = element.dataset.title ?? '';
    const venue = element.dataset.venue ?? '';

    marker.bindPopup(popupMarkup(title, venue, lat, lng)).openPopup();
    setTimeout(() => map.invalidateSize(), 300);
}

Alpine.data('eventMap', () => ({
    init() {
        initMap(this.$el);
    },
}));
