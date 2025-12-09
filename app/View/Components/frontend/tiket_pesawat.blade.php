<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            
            <!-- Header dan Pesan Selamat Datang -->
            <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    Selamat Datang, {{ Auth::user()->name }}!
                </h1>
                <p class="text-gray-600">Temukan penerbangan terbaik untuk perjalanan Anda.</p>
                
                <!-- Tombol Logout (Wajib ada di Frontend juga) -->
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="text-sm text-red-600 hover:text-red-900 focus:outline-none">
                        Logout
                    </button>
                </form>
            </div>

            <!-- Form Pencarian Tiket -->
            <div class="p-6 lg:p-8 bg-gray-50 border-t border-gray-200">
                <h3 class="text-xl font-semibold text-gray-700 mb-6">Cari Penerbangan</h3>
                
                <form action="#" method="GET" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Input Kota Asal -->
                        <div>
                            <label for="asal" class="block text-sm font-medium text-gray-700">Kota Asal</label>
                            <input type="text" name="asal" id="asal" placeholder="Mis: Jakarta (CGK)" required 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <!-- Input Kota Tujuan -->
                        <div>
                            <label for="tujuan" class="block text-sm font-medium text-gray-700">Kota Tujuan</label>
                            <input type="text" name="tujuan" id="tujuan" placeholder="Mis: Bali (DPS)" required 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <!-- Input Tanggal Berangkat -->
                        <div>
                            <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal Berangkat</label>
                            <input type="date" name="tanggal" id="tanggal" required 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <!-- Input Jumlah Penumpang -->
                        <div>
                            <label for="penumpang" class="block text-sm font-medium text-gray-700">Penumpang</label>
                            <select name="penumpang" id="penumpang" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="1">1 Penumpang</option>
                                <option value="2">2 Penumpang</option>
                                <option value="3">3 Penumpang</option>
                                <option value="4">4+ Penumpang</option>
                            </select>
                        </div>
                    </div>

                    <!-- Tombol Cari -->
                    <div class="pt-4 flex justify-end">
                         <!-- Catatan: Tombol ini seharusnya mengarah ke rute 'tiket.create' jika Anda ingin membuat pemesanan, 
                         tetapi di sini kita asumsikan mencari data. Jika Anda ingin ini menjadi tombol Pemesanan Tiket, 
                         gunakan link ke {{ route('tiket.create') }} -->
                        <button type="submit" class="w-full md:w-auto inline-flex justify-center py-3 px-8 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                            Cari Tiket
                        </button>
                    </div>
                </form>
            </div>

            <!-- Bagian Informasi Tambahan (Opsional) -->
            <div class="p-6 lg:p-8 bg-white border-t border-gray-200">
                <h3 class="text-xl font-semibold text-gray-700 mb-4">Informasi Tambahan</h3>
                <p class="text-gray-600">
                    Untuk melihat daftar pemesanan Anda, silakan kunjungi halaman profil.
                </p>
            </div>

        </div>
    </div>
</div>
