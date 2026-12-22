
// =====================================
// KOORDINAT BENGKEL ZIO MOTOR
// =====================================

const lokasiBengkel = [
    -0.8296144932889932,
    100.35281087748116
];


// =====================================
// MEMBUAT PETA
// =====================================

const map = L.map('map', {
    scrollWheelZoom: true
}).setView(lokasiBengkel, 15);


// =====================================
// OPENSTREETMAP
// =====================================

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {

    attribution: '&copy; OpenStreetMap contributors',
    maxZoom: 19

}).addTo(map);


// =====================================
// MARKER BENGKEL
// =====================================

L.marker(lokasiBengkel)
    .addTo(map)
    .bindPopup('<b>Bengkel ZIO MOTOR</b>')
    .openPopup();


// =====================================
// BATAS PETA 1 KM
// ATAS, BAWAH, KIRI, KANAN
// =====================================

const latitude = lokasiBengkel[0];
const longitude = lokasiBengkel[1];

const batasLatitude = 1 / 111.32;

const batasLongitude =
    1 / (
        111.32 *
        Math.cos(latitude * Math.PI / 180)
    );

const batasPeta = L.latLngBounds(

    [
        latitude - batasLatitude,
        longitude - batasLongitude
    ],

    [
        latitude + batasLatitude,
        longitude + batasLongitude
    ]

);


// =====================================
// BATASI AREA PERGESERAN
// =====================================

map.setMaxBounds(batasPeta);

map.options.maxBoundsViscosity = 1.0;


// =====================================
// PERBARUI UKURAN PETA
// =====================================

setTimeout(function() {

    map.invalidateSize();

}, 300);
