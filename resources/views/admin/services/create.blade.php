
<x-admin-layout>

    <x-slot name="header">
        Tambah Layanan
    </x-slot>

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">
            Tambah Layanan
        </h1>

        <p class="text-gray-400 mt-2">
            Masukkan informasi layanan baru Red Barber.
        </p>
    </div>

    <div class="max-w-2xl p-6 rounded-lg border border-gray-700">

        <form action="{{ route('admin.services.store') }}" method="POST">
            @csrf

            <!-- Nama Layanan -->
            <div class="mb-5">
                <label class="block text-gray-300 mb-2">
                    Nama Layanan
                </label>

                <input type="text" name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Haircut"
                    class="w-full rounded-lg bg-[#303033] border border-gray-600 text-white">

                @error('name')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="mb-5">
                <label class="block text-gray-300 mb-2">
                    Deskripsi
                </label>

                <textarea name="description" rows="3"
                    placeholder="Deskripsi layanan..."
                    class="w-full rounded-lg bg-[#303033] border border-gray-600 text-white">{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga -->
            <div class="mb-5">
                <label class="block text-gray-300 mb-2">
                    Harga (Rupiah)
                </label>

                <input type="number" name="price"
                    value="{{ old('price') }}"
                    min="0"
                    placeholder="Contoh: 35000"
                    class="w-full rounded-lg bg-[#303033] border border-gray-600 text-white">

                @error('price')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Durasi -->
            <div class="mb-6">
                <label class="block text-gray-300 mb-2">
                    Durasi (Menit)
                </label>

                <input type="number" name="duration"
                    value="{{ old('duration') }}"
                    min="1"
                    placeholder="Contoh: 30"
                    class="w-full rounded-lg bg-[#303033] border border-gray-600 text-white">

                @error('duration')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol -->
            <div class="flex gap-3">
                <button type="submit"
                    class="px-5 py-3 rounded-lg bg-[#9E1825] text-white hover:bg-red-800 transition">
                    Simpan Layanan
                </button>

                <a href="{{ route('admin.services.index') }}"
                    class="px-5 py-3 rounded-lg bg-gray-700 text-white hover:bg-gray-600 transition">
                    Batal
                </a>
            </div>

        </form>

    </div>

</x-admin-layout>
