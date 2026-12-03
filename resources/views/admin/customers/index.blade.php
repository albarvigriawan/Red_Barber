
<x-admin-layout>

    <x-slot name="header">
        Data Pelanggan
    </x-slot>

    <!-- Judul Halaman -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">
            Data Pelanggan
        </h1>

        <p class="text-gray-400 mt-2">
            Kelola informasi pelanggan Red Barber.
        </p>
    </div>

    <!-- Tabel Pelanggan -->
    <div class="bg-[#242426] border border-gray-700 rounded-xl overflow-hidden">


    <!-- Form Pencarian -->
    <div class="p-6 border-b border-gray-700">
        <form action="{{ route('admin.customers.index') }}" method="GET"
            class="flex flex-col sm:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama atau email pelanggan..."
                class="flex-1 rounded-lg bg-[#171719] border border-gray-600 text-white placeholder-gray-500 focus:border-[#C9A34A] focus:ring-[#C9A34A]"
            >

            <button
                type="submit"
                class="px-6 py-2 rounded-lg bg-[#9E1825] text-white hover:bg-red-800 transition">
                Cari
            </button>

            <a
                href="{{ route('admin.customers.index') }}"
                class="px-6 py-2 rounded-lg border border-gray-600 text-gray-300 hover:bg-gray-700 text-center transition">
                Reset
            </a>

        </form>
    </div>

        <div class="p-6 border-b border-gray-700">
            <h2 class="text-lg font-semibold text-[#C9A34A]">
                Daftar Pelanggan
            </h2>

            <p class="text-sm text-gray-400 mt-1">
                Total pelanggan: {{ $customers->total() }}
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-[#171719] text-gray-300">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Nomor HP</th>
                        <th class="px-6 py-4">Tanggal Bergabung</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-700 text-gray-300">

                    @forelse ($customers as $customer)
                        <tr class="hover:bg-[#303033]">

                            <td class="px-6 py-4">
                                {{ $customers->firstItem() + $loop->index }}
                            </td>

                            <td class="px-6 py-4 font-medium text-white">
                                {{ $customer->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $customer->email }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $customer->phone ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $customer->created_at->format('d-m-Y') }}
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                                Belum ada pelanggan terdaftar.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="p-6">
            {{ $customers->links() }}
        </div>

    </div>

</x-admin-layout>
