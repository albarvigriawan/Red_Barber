
<x-admin-layout>

    <x-slot name="header">
        Data Layanan
    </x-slot>

    <!-- Judul Halaman -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">
            Data Layanan
        </h1>

        <p class="text-gray-400 mt-2">
            Kelola jenis layanan dan harga potong rambut Red Barber.
        </p>
    </div>

    <!-- Notifikasi Sukses -->
    @if (session('success'))
        <div class="mb-6 p-4 rounded-lg bg-green-900/40 border border-green-700 text-green-300">
            {{ session('success') }}
        </div>
    @endif

    <!-- Header Daftar Layanan -->
    <div class="p-6 border-b border-gray-700 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>
            <h2 class="text-lg font-semibold text-[#C9A34A]">
                Daftar Layanan
            </h2>

            <p class="text-sm text-gray-400 mt-1">
                Total layanan: {{ $services->total() }}
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">

            <!-- Pencarian -->
            <form action="{{ route('admin.services.index') }}" method="GET"
                  class="flex gap-2">

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama layanan..."
                    class="rounded-lg bg-[#303033] border border-gray-600 text-white placeholder-gray-400"
                >

                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-gray-700 text-white hover:bg-gray-600 transition">
                    Cari
                </button>

            </form>

            @if ($search)
                <a href="{{ route('admin.services.index') }}"
                   class="px-4 py-2 rounded-lg bg-gray-600 text-white hover:bg-gray-500 transition text-center">
                    Reset
                </a>
            @endif

            <!-- Tambah Layanan -->
            <a href="{{ route('admin.services.create') }}"
               class="px-5 py-3 rounded-lg bg-[#9E1825] text-white hover:bg-red-800 transition text-center">
                + Tambah Layanan
            </a>

        </div>

    </div>

    <!-- Tabel Layanan -->
    <div class="overflow-x-auto">
        <table class="w-full text-left">

            <thead class="bg-[#171719] text-gray-300">
                <tr>
                    <th class="px-6 py-4">No.</th>
                    <th class="px-6 py-4">Nama Layanan</th>
                    <th class="px-6 py-4">Deskripsi</th>
                    <th class="px-6 py-4">Harga</th>
                    <th class="px-6 py-4">Durasi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-700 text-gray-300">

                @forelse ($services as $service)
                    <tr class="hover:bg-[#303033]">

                        <td class="px-6 py-4">
                            {{ $services->firstItem() + $loop->index }}
                        </td>

                        <td class="px-6 py-4 font-medium text-white">
                            {{ $service->name }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $service->description ?? '-' }}
                        </td>

                        <td class="px-6 py-4 text-[#C9A34A] font-semibold">
                            Rp{{ number_format($service->price, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $service->duration }} menit
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                            Belum ada data layanan.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>
    </div>

    <!-- Pagination -->
    <div class="p-6">
        {{ $services->links() }}
    </div>

</x-admin-layout>
