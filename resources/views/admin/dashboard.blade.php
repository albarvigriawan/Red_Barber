
<x-admin-layout>

    <x-slot name="header">
        Dashboard Admin
    </x-slot>

    <!-- Welcome Section -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">
            Selamat Datang, Admin!
        </h1>

        <p class="text-gray-400 mt-2">
            Kelola operasional Red Barber melalui dashboard ini.
        </p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        <div class="bg-[#242426] border border-gray-700 rounded-xl p-6">
            <p class="text-gray-400 text-sm">Total Pelanggan</p>
            <h2 class="text-3xl font-bold text-[#C9A34A] mt-3">—</h2>
            <p class="text-xs text-gray-500 mt-2">Data belum terhubung</p>
        </div>

        <div class="bg-[#242426] border border-gray-700 rounded-xl p-6">
            <p class="text-gray-400 text-sm">Barber Aktif</p>
            <h2 class="text-3xl font-bold text-[#C9A34A] mt-3">—</h2>
            <p class="text-xs text-gray-500 mt-2">Data belum terhubung</p>
        </div>

        <div class="bg-[#242426] border border-gray-700 rounded-xl p-6">
            <p class="text-gray-400 text-sm">Total Booking</p>
            <h2 class="text-3xl font-bold text-[#C9A34A] mt-3">—</h2>
            <p class="text-xs text-gray-500 mt-2">Data belum terhubung</p>
        </div>

        <div class="bg-[#242426] border border-gray-700 rounded-xl p-6">
            <p class="text-gray-400 text-sm">Total Transaksi</p>
            <h2 class="text-3xl font-bold text-[#C9A34A] mt-3">—</h2>
            <p class="text-xs text-gray-500 mt-2">Data belum terhubung</p>
        </div>

    </div>

    <!-- Information Section -->
    <div class="mt-8 bg-[#242426] border border-gray-700 rounded-xl p-6">
        <h2 class="text-xl font-semibold text-[#C9A34A]">
            Red Barber Management
        </h2>

        <p class="text-gray-400 mt-3">
            Sistem manajemen barbershop untuk mengelola pelanggan,
            barber, layanan, booking, dan transaksi pembayaran.
        </p>
    </div>

</x-admin-layout>
