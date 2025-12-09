<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penerbangan Baru</title>
    <!-- Asumsi Anda menggunakan asset Laravel Breeze untuk CSS/JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen flex">

        <!-- Sidebar Sederhana (Sama seperti dashboard) -->
        <div class="w-64 bg-gray-800 text-white p-6 space-y-6">
            <div class="text-xl font-semibold border-b border-gray-700 pb-3">Admin Panel</div>
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block p-2 rounded-lg hover:bg-gray-700">Dashboard</a>
                <a href="{{ route('flights.index') }}" class="block p-2 rounded-lg bg-indigo-700">Manajemen Penerbangan</a>
                <a href="#" class="block p-2 rounded-lg hover:bg-gray-700">Manajemen Pemesanan</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left p-2 rounded-lg bg-red-600 hover:bg-red-700 transition duration-150">
                    Log Out
                </button>
            </form>
        </div>

        <!-- Konten Utama: Form Tambah Penerbangan -->
        <div class="flex-1 p-8">
            <header class="bg-white shadow p-4 rounded-lg mb-6 flex justify-between items-center">
                <h2 class="text-2xl font-semibold text-gray-800">Tambah Jadwal Penerbangan Baru</h2>
                <a href="{{ route('flights.index') }}" class="px-4 py-2 bg-gray-500 text-white font-semibold rounded-lg hover:bg-gray-600 transition duration-150">
                    ← Kembali ke Daftar
                </a>
            </header>

            <div class="bg-white p-6 rounded-lg shadow-md">
                
                <!-- Form untuk menyimpan data penerbangan baru -->
                <form method="POST" action="{{ route('flights.store') }}">
                    @csrf
                    
                    <!-- Pesan Error Validasi -->
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Grup Input -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Nomor Penerbangan -->
                        <div>
                            <label for="flight_number" class="block font-medium text-sm text-gray-700">Nomor Penerbangan (Contoh: GA-204)</label>
                            <input type="text" id="flight_number" name="flight_number" value="{{ old('flight_number') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <!-- Harga Dasar -->
                        <div>
                            <label for="price" class="block font-medium text-sm text-gray-700">Harga Dasar Tiket (Rp)</label>
                            <input type="number" id="price" name="price" value="{{ old('price') }}" required min="100000" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <!-- Kota Asal -->
                        <div>
                            <label for="origin_city" class="block font-medium text-sm text-gray-700">Kota Asal</label>
                            <input type="text" id="origin_city" name="origin_city" value="{{ old('origin_city') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <!-- Kota Tujuan -->
                        <div>
                            <label for="destination_city" class="block font-medium text-sm text-gray-700">Kota Tujuan</label>
                            <input type="text" id="destination_city" name="destination_city" value="{{ old('destination_city') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        
                        <!-- Waktu Keberangkatan -->
                        <div>
                            <label for="departure_time" class="block font-medium text-sm text-gray-700">Waktu Keberangkatan</label>
                            <!-- Tipe datetime-local memudahkan input tanggal dan jam -->
                            <input type="datetime-local" id="departure_time" name="departure_time" value="{{ old('departure_time') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <!-- Waktu Kedatangan -->
                        <div>
                            <label for="arrival_time" class="block font-medium text-sm text-gray-700">Waktu Kedatangan</label>
                            <input type="datetime-local" id="arrival_time" name="arrival_time" value="{{ old('arrival_time') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <!-- Total Kursi -->
                        <div>
                            <label for="total_seats" class="block font-medium text-sm text-gray-700">Total Kapasitas Kursi</label>
                            <input type="number" id="total_seats" name="total_seats" value="{{ old('total_seats') }}" required min="10" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                    </div>
                    
                    <!-- Tombol Simpan -->
                    <div class="mt-6">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition duration-150">
                            Simpan Jadwal Penerbangan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</body>
</html>