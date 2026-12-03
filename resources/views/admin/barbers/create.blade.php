
<x-admin-layout>

    <x-slot name="header">
        Tambah Barber
    </x-slot>

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">
            Tambah Barber
        </h1>

        <p class="text-gray-400 mt-2">
            Daftarkan barber baru ke sistem Red Barber.
        </p>
    </div>

    <div class="max-w-2xl bg-[#242426] border border-gray-700 rounded-xl p-6">

        <form action="{{ route('admin.barbers.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block text-gray-300 mb-2">
                    Nama Barber
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama barber"
                    class="w-full rounded-lg bg-[#171719] border border-gray-600 text-white"
                    required
                >

                @error('name')
                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-300 mb-2">
                    Nomor HP
                </label>

                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Masukkan nomor HP"
                    class="w-full rounded-lg bg-[#171719] border border-gray-600 text-white"
                >

                @error('phone')
                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    class="px-6 py-3 rounded-lg bg-[#9E1825] text-white hover:bg-red-800 transition">
                    Simpan Barber
                </button>

                <a
                    href="{{ route('admin.barbers.index') }}"
                    class="px-6 py-3 rounded-lg border border-gray-600 text-gray-300 hover:bg-gray-700 transition">
                    Batal
                </a>
            </div>

        </form>

    </div>

</x-admin-layout>
