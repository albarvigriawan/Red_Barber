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

    <!-- Daftar Barber -->
    <div class="p-6 border-b border-gray-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h2 class="text-lg font-semibold text-[#C9A34A]">
                Daftar Barber
            </h2>

            <p class="text-sm text-gray-400 mt-1">
                Total barber: {{ $barbers->total() }}
            </p>
        </div>

        <a href="{{ route('admin.barbers.create') }}"
        class="px-5 py-3 rounded-lg bg-[#9E1825] text-white hover:bg-red-800 transition text-center">
            + Tambah Barber
        </a>
            
    </div>


        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-[#171719] text-gray-300">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Nama Barber</th>
                        <th class="px-6 py-4">Nomor HP</th>
                        <th class="px-6 py-4">Status</th>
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

                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-gray-400">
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

    </div>

</x-admin-layout>
