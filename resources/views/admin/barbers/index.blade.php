
<x-admin-layout>

    <x-slot name="header">
        Data Barber
    </x-slot>

    <!-- Judul Halaman -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">
            Data Barber
        </h1>

        <p class="text-gray-400 mt-2">
            Kelola informasi barber Red Barber.
        </p>
    </div>

    <!-- Notifikasi Sukses -->
    @if (session('success'))
        <div class="mb-6 p-4 rounded-lg bg-green-900/40 border border-green-700 text-green-300">
            {{ session('success') }}
        </div>
    @endif

    <!-- Daftar Barber -->
    
    <!-- Daftar Barber -->
    <div class="p-6 border-b border-gray-700 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>
            <h2 class="text-lg font-semibold text-[#C9A34A]">
                Daftar Barber
            </h2>

            <p class="text-sm text-gray-400 mt-1">
                Total barber: {{ $barbers->total() }}
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">

            <!-- Form Pencarian -->
            <form action="{{ route('admin.barbers.index') }}" method="GET"
                class="flex gap-2">

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama atau nomor HP..."
                    class="rounded-lg bg-[#303033] border border-gray-600 text-white placeholder-gray-400 focus:border-[#C9A34A] focus:ring-[#C9A34A]"
                >

                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-gray-700 text-white hover:bg-gray-600 transition">
                    Cari
                </button>

            </form>

            <!-- Tombol Reset -->
            @if ($search)
                <a href="{{ route('admin.barbers.index') }}"
                class="px-4 py-2 rounded-lg bg-gray-600 text-white hover:bg-gray-500 transition text-center">
                    Reset
                </a>
            @endif

            <!-- Tambah Barber -->
            <a href="{{ route('admin.barbers.create') }}"
            class="px-5 py-3 rounded-lg bg-[#9E1825] text-white hover:bg-red-800 transition text-center">
                + Tambah Barber
            </a>

        </div>

    </div>


    <div class="overflow-x-auto">
        <table class="w-full text-left">

            <thead class="bg-[#171719] text-gray-300">
                <tr>
                    <th class="px-6 py-4">No.</th>
                    <th class="px-6 py-4">Nama Barber</th>
                    <th class="px-6 py-4">Nomor HP</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-700 text-gray-300">

                @forelse ($barbers as $barber)
                    <tr class="hover:bg-[#303033]">

                        <td class="px-6 py-4">
                            {{ $barbers->firstItem() + $loop->index }}
                        </td>

                        <td class="px-6 py-4 font-medium text-white">
                            {{ $barber->name }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $barber->phone ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            @if ($barber->status === 'aktif')
                                <span class="px-3 py-1 rounded-full text-xs bg-green-900 text-green-300">
                                    Aktif
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs bg-red-900 text-red-300">
                                    Tidak Aktif
                                </span>
                            @endif
                        </td>

                        <!-- Tombol Edit dan Status -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">

                                <a href="{{ route('admin.barbers.edit', $barber->id) }}"
                                   class="text-blue-400 hover:text-blue-300 font-medium">
                                    Edit
                                </a>

                                <form action="{{ route('admin.barbers.toggleStatus', $barber->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin mengubah status barber ini?')">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="{{ $barber->status === 'aktif' ? 'text-red-400 hover:text-red-300' : 'text-green-400 hover:text-green-300' }} font-medium">

                                        {{ $barber->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}

                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                            Belum ada data barber.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>
    </div>

    <div class="p-6">
        {{ $barbers->links() }}
    </div>

</x-admin-layout>
