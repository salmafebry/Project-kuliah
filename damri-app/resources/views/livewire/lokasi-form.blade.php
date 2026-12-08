<div>
    <!-- Header -->
    <header class="bg-blue-600 text-white p-4 flex justify-between items-center">
        <div class="flex items-center space-x-2">
            <button id="toggleSidebar" class="lg:hidden mr-2 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <span class="text-xl font-bold">m i r o</span>
            <span class="text-sm bg-yellow-400 text-black px-2 py-1 rounded">Interface Aplikasi Perangkatan</span>
        </div>
        <div class="flex items-center space-x-4">
            <button class="bg-white text-blue-600 px-3 py-1 rounded text-sm">View only ▾</button>
            <div class="flex items-center space-x-2">
                <div class="relative">
                    <span class="absolute top-0 right-0 w-3 h-3 bg-red-500 rounded-full"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-5-5.915V9H7a6.002 6.002 0 00-5 5.915v3.085A2.032 2.032 0 012 19.415L3.405 20.82H9m6-6h-6m6 6h-6" />
                    </svg>
                </div>
                <img src="https://via.placeholder.com/32" alt="Admin" class="rounded-full">
                <span class="text-xs">ID Admin: ADM20260101-A</span>
            </div>
        </div>
    </header>

    <div class="flex">
        <!-- Sidebar -->
        <aside id="sidebar"
            class="fixed lg:static inset-y-0 left-0 w-64 bg-blue-50 border-r border-blue-200 p-6 z-20 transition-transform duration-300 ease-in-out">
            <div class="text-center mb-8">
                <img src="https://via.placeholder.com/100?text=Damri Bandung" alt="Logo" class="mx-auto mb-2">
                <p class="text-blue-500 text-sm italic">Damri Bandung</p>
            </div>
            <nav class="space-y-2">
                <a href="#" class="block px-4 py-2 text-gray-700 rounded hover:bg-blue-100">Riwayat Transaksi</a>
                <a href="#" class="block px-4 py-2 text-gray-700 rounded hover:bg-blue-100">Master Data</a>
                <a href="#" class="block px-4 py-2 bg-yellow-200 text-gray-800 rounded">Lokasi</a>
                <a href="#" class="block px-4 py-2 text-gray-700 rounded hover:bg-blue-100">Damri</a>
                <a href="#" class="block px-4 py-2 text-gray-700 rounded hover:bg-blue-100">Jarak & Waktu</a>
                <a href="#" class="block px-4 py-2 text-gray-700 rounded hover:bg-blue-100">Harga</a>
            </nav>
        </aside>

        <!-- Overlay mobile -->
        <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 z-10 hidden lg:hidden"></div>

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:ml-0">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Master Data Lokasi</h1>
                <nav class="text-sm text-gray-500 mt-1">
                    <a href="#" class="hover:underline">Riwayat Transaksi</a> >
                    <span class="font-medium">Master Data Lokasi</span>
                </nav>
            </div>

            <!-- Search & Filter -->
            <div class="flex flex-col md:flex-row gap-4 mb-6">
                <div class="flex-1">
                    <input type="text" wire:model.live="search" placeholder="Search by 'Nama Jalan' or 'Titik Lokasi'"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <select wire:model.live="filterArea"
                        class="px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Choose Filter by 'Area'</option>
                        <option value="Kota Bandung">Kota Bandung</option>
                        <option value="Kab. Bandung">Kab. Bandung</option>
                    </select>
                </div>
                <div>
                    <select wire:model.live="filterStatus"
                        class="px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Filter by 'Status'</option>
                        <option value="Aktif">Aktif</option>
                        <option value="Tidak Aktif">Tidak Aktif</option>
                    </select>
                </div>
                <div>
                    <button wire:click="$emit('openModal', 'create-lokasi')"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                        + Tambah
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-300">
                    <thead>
                        <tr class="bg-blue-100">
                            <th class="py-2 px-4 border-b">Area</th>
                            <th class="py-2 px-4 border-b">Nama Jalan</th>
                            <th class="py-2 px-4 border-b">Titik Lokasi</th>
                            <th class="py-2 px-4 border-b">Status</th>
                            <th class="py-2 px-4 border-b">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lokasis as $lokasi)
                            <tr class="hover:bg-gray-50">
                                <td class="py-2 px-4 border-b">{{ $lokasi->area }}</td>
                                <td class="py-2 px-4 border-b">{{ $lokasi->nama_jalan }}</td>
                                <td class="py-2 px-4 border-b">{{ $lokasi->titik_lokasi }}</td>
                                <td class="py-2 px-4 border-b">
                                    <span
                                        class="px-2 py-1 text-xs font-medium rounded {{ $lokasi->status == 'Aktif' ? 'bg-green-500 text-white' : 'bg-gray-400 text-black' }}">
                                        {{ $lokasi->status }}
                                    </span>
                                </td>
                                <td class="py-2 px-4 border-b text-center">
                                    <!-- Tombol Edit & Delete DITONJOLKAN DULU UNTUK MENGHINDARI ERROR -->
                                    <span class="text-blue-600 mx-1">✏️</span>
                                    <span class="text-red-600 mx-1">🗑️</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-gray-500">
                                    Tidak ada data lokasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $lokasis->links() }}
                </div>
            </div>
        </main>
    </div>

    <script>
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        toggleBtn?.addEventListener('click', () => {
            sidebar.classList.toggle('hidden');
            overlay.classList.toggle('hidden');
        });

        overlay?.addEventListener('click', () => {
            sidebar.classList.add('hidden');
            overlay.classList.add('hidden');
        });
    </script>

    {{-- ✅ WAJIB UNTUK LIVWIRE --}}
    @livewireScripts
</div>
