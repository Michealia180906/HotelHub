
<x-app-layout>

    <!-- ================= MAIN CONTENT ================= -->
    <div class="min-h-screen bg-gradient-to-br from-blue-100 via-slate-100 to-blue-200 py-10">

        <!-- MAIN CARD -->
        <div class="max-w-7xl mx-auto
                    bg-white/80 backdrop-blur-xl
                    border border-white/40
                    rounded-3xl shadow-2xl
                    p-8">

            <h1 class="text-3xl font-extrabold text-blue-700 mb-6 tracking-wide">
                Penginapan HotelHub
            </h1>

            <!-- HERO -->
            <div class="relative rounded-3xl overflow-hidden mb-10">

                <img
                    src="https://images.unsplash.com/photo-1566073771259-6a8506099945"
                    class="absolute inset-0 w-full h-full object-cover"
                    alt="Hotel Hero"
                >

                <div class="absolute inset-0 bg-gradient-to-r from-blue-900/80 to-blue-700/60"></div>

                <div class="relative z-10 px-8 py-16 text-white">
                    <h1 class="text-4xl font-bold mb-3">
                        Booking Hotel & Penginapan Murah
                    </h1>
                    <p class="text-blue-100 mb-8 max-w-xl">
                        Temukan hotel terbaik dengan harga promo & lokasi strategis
                    </p>

                    <!-- SEARCH CARD -->
                    <div class="bg-white/90 backdrop-blur
                                rounded-2xl shadow-xl
                                p-5 text-gray-700
                                grid grid-cols-1 md:grid-cols-5 gap-3">

                        <input type="text" id="keyword" placeholder="Kota / Hotel"
                               class="border rounded-xl px-3 py-2 col-span-2">

                        <input type="date"
                               class="border rounded-xl px-3 py-2">

                        <input type="date"
                               class="border rounded-xl px-3 py-2">

                        <input type="number" placeholder="Tamu"
                               class="border rounded-xl px-3 py-2">

                        <button id="btnCari"
                                class="bg-orange-500 hover:bg-orange-600
                                       text-white rounded-xl px-4 py-2 font-semibold">
                            Cari
                        </button>
                    </div>
                </div>
            </div>

            <!-- MAP -->
            <div class="mb-10">
                <div id="map"
                     class="w-full h-96 rounded-3xl shadow-lg border border-white/50"></div>
            </div>

            <!-- LIST -->
            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    Hotel Yang Direkomendasikan
                </h2>

                <div id="hotel-list"
                     class="grid grid-cols-1 md:grid-cols-4 gap-8"></div>
            </div>
        </div>
    </div>

    <!-- ================= VALUE SECTION ================= -->
    <section class="bg-white py-20 mt-24">
        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-14 animate-fade-up">
                <h2 class="text-3xl font-bold text-blue-700 mb-3">
                    Kenapa Memilih HotelHub?
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Kami hadir untuk memberikan pengalaman booking hotel
                    yang lebih mudah, aman, dan nyaman.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <!-- CARD -->
                <div class="bg-white rounded-2xl shadow-lg p-8 text-center
                            hover:-translate-y-3 hover:shadow-2xl
                            active:scale-95 cursor-pointer
                            transition-all duration-300 group">
                    <div class="text-4xl mb-4 group-hover:scale-110 transition">
                        ⚡
                    </div>
                    <h4 class="font-semibold text-lg mb-2">
                        Proses Cepat
                    </h4>
                    <p class="text-gray-600 text-sm">
                        Booking hotel hanya dalam beberapa langkah.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-8 text-center
                            hover:-translate-y-3 hover:shadow-2xl
                            active:scale-95 cursor-pointer
                            transition-all duration-300 group">
                    <div class="text-4xl mb-4 group-hover:scale-110 transition">
                        🔒
                    </div>
                    <h4 class="font-semibold text-lg mb-2">
                        Aman & Terpercaya
                    </h4>
                    <p class="text-gray-600 text-sm">
                        Sistem keamanan terbaik untuk kamu.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-8 text-center
                            hover:-translate-y-3 hover:shadow-2xl
                            active:scale-95 cursor-pointer
                            transition-all duration-300 group">
                    <div class="text-4xl mb-4 group-hover:scale-110 transition">
                        🏨
                    </div>
                    <h4 class="font-semibold text-lg mb-2">
                        Pilihan Lengkap
                    </h4>
                    <p class="text-gray-600 text-sm">
                        Ribuan hotel di seluruh Indonesia.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-white border-t mt-24">
        <div class="max-w-7xl mx-auto px-6 py-14
                    grid grid-cols-1 md:grid-cols-3 gap-12 text-gray-600">

            <div>
                <h2 class="text-2xl font-bold text-blue-700 mb-4">
                    HotelHub
                </h2>
                <p>
                    Platform booking hotel dengan pengalaman premium.
                </p>
            </div>

            <div>
                <h4 class="font-semibold text-gray-800 mb-4">
                    Layanan
                </h4>
                <ul class="space-y-2">
                    <li class="hover:text-blue-600 transition cursor-pointer">Booking Hotel</li>
                    <li class="hover:text-blue-600 transition cursor-pointer">Promo</li>
                    <li class="hover:text-blue-600 transition cursor-pointer">Bantuan</li>
                </ul>
            </div>

            <div>
                <h4 class="font-semibold text-gray-800 mb-4">
                    Kontak
                </h4>
                <p>📧 support@hotelhub.id</p>
                <p>📞 +62 587-6655-4420</p>
            </div>

        </div>

        <div class="border-t text-center py-6 text-sm text-gray-500">
            © 2026 HotelHub. All rights reserved.
        </div>
    </footer>

    {{-- DATA DARI CONTROLLER (TIDAK DIUBAH) --}}
    <script>
        window.initialHotels = @json($hotels);
        window.bookmarkedHotelIds = @json($bookmarkedHotelIds);
    </script>

    {{-- LEAFLET (TIDAK DIUBAH) --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const map = L.map('map').setView([-6.2, 106.816666], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(map);

            let markers = [];

            function renderMarkers(hotels) {
                markers.forEach(m => map.removeLayer(m));
                markers = [];

                hotels.forEach(hotel => {
                    if (hotel.latitude && hotel.longitude) {
                        markers.push(
                            L.marker([hotel.latitude, hotel.longitude])
                                .addTo(map)
                                .bindPopup(`<strong>${hotel.nama_hotel}</strong><br>${hotel.lokasi}`)
                        );
                    }
                });
            }

            const list = document.getElementById('hotel-list');

            function renderHotels(data) {
                list.innerHTML = '';
                renderMarkers(data);

                if (!data.length) {
                    list.innerHTML =
                        `<p class="col-span-4 text-center text-gray-500">
                            Hotel tidak ditemukan
                         </p>`;
                    return;
                }

                data.forEach(hotel => {
                    const saved = window.bookmarkedHotelIds.includes(hotel.id);

                    list.innerHTML += `
                        <div class="hotel-card bg-white/90 backdrop-blur rounded-2xl shadow-lg overflow-hidden cursor-pointer
                                     transform transition-all duration-500 hover:scale-105 hover:-translate-y-2">

                            <img src="${hotel.images?.[0]?.path
                                ? '/storage/' + hotel.images[0].path
                                : '/img/no-image.png'}"
                                 class="w-full h-44 object-cover transition-transform duration-500 hover:scale-110">

                            <div class="p-5">

                                <div class="mb-2 flex justify-between items-start">

                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h3 class="font-bold text-lg text-gray-800">
                                                ${hotel.nama_hotel}
                                            </h3>

                                            ${
                                                Number(hotel.stars) > 0
                                                    ? `<div class="flex text-yellow-400 text-sm leading-none">
                                                            ${'★'.repeat(Number(hotel.stars))}
                                                    </div>`
                                                    : ''
                                            }
                                        </div>

                                        <p class="text-sm text-gray-500">
                                            ${hotel.lokasi ?? ''}
                                        </p>
                                    </div>

                                    <button
                                        class="bookmark-btn ${saved ? 'saved' : ''}"
                                        data-id="${hotel.id}">
                                        <svg width="18" height="18" viewBox="0 0 24 24">
                                            <path
                                                d="M6 2h12v20l-6-3-6 3V2z"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                fill="currentColor"/>
                                        </svg>
                                    </button>

                                </div>

                                <p class="text-orange-600 font-bold mt-2">
                                    Rp ${Number(hotel.harga).toLocaleString('id-ID')} / malam
                                </p>

                                <a href="/hotels/${hotel.id}"
                                   class="block mt-4 bg-blue-600 text-white text-center py-2 rounded-xl transition-all duration-300 
                                          hover:bg-blue-700 hover:-translate-y-1 hover:scale-105 animate-fade-up">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    `;
                });
            }

            renderHotels(window.initialHotels);

            document.getElementById('btnCari').addEventListener('click', function () {
                const keyword = document.getElementById('keyword').value.toLowerCase();

                const filtered = window.initialHotels.filter(hotel =>
                    hotel.nama_hotel.toLowerCase().includes(keyword) ||
                    hotel.lokasi.toLowerCase().includes(keyword)
                );

                renderHotels(filtered);
            });

            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.bookmark-btn');
                if (!btn) return;

                const hotelId = btn.dataset.id;
                const isSaved = btn.classList.contains('saved');

                fetch(`/hotels/${hotelId}/bookmark`, {
                    method: isSaved ? 'DELETE' : 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document
                            .querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(() => {
                    btn.classList.toggle('saved');

                    if (btn.classList.contains('saved')) {
                        window.bookmarkedHotelIds.push(parseInt(hotelId));
                    } else {
                        window.bookmarkedHotelIds =
                            window.bookmarkedHotelIds.filter(id => id !== parseInt(hotelId));
                    }
                });
            });

        });
    </script>

    <!-- STYLE BOOKMARK & ANIMASI -->
    <style>
        .bookmark-btn {
            background: white;
            border-radius: 9999px;
            padding: 6px;
            border: 1px solid #e5e7eb;
            cursor: pointer;
        }
        .bookmark-btn svg {
            color: #9ca3af;
        }
        .bookmark-btn.saved svg {
            color: #ef4444;
        }

        /* ANIMASI FADE UP */
        @keyframes fadeUp {
            from { opacity:0; transform: translateY(20px); }
            to { opacity:1; transform: translateY(0); }
        }
        .animate-fade-up { animation: fadeUp 0.7s ease both; }
        .animate-fade-up.delay-150 { animation-delay: 0.15s; }
        .animate-fade-up.delay-300 { animation-delay: 0.3s; }
    </style>

</x-app-layout>