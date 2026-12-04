
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Red Barber - Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-[#171719] text-white">

    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-[#101012] border-r border-[#333333] p-6">

            <div class="mb-10">
                <h1 class="text-2xl font-bold text-[#C9A34A]">
                    RED BARBER
                </h1>
                <p class="text-xs text-gray-400 mt-1">
                    ADMIN PANEL
                </p>
            </div>

            <nav class="space-y-3">

                <a href="{{ route('admin.dashboard') }}"
                   class="block px-4 py-3 rounded-lg bg-[#9E1825] text-white">
                    Dashboard
                </a>

                <a href="{{ route('admin.customers.index') }}"
                    class="block px-4 py-3 rounded-lg text-gray-400 hover:bg-[#9E1825] hover:text-white transition">
                    Data Pelanggan
                </a>

                <a href="{{ route('admin.barbers.index') }}"
                class="block px-4 py-3 rounded-lg text-gray-400 hover:bg-[#9E1825] hover:text-white transition">
                    Data Barber
                </a>
                
                <a href="{{ route('admin.services.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-[#303033] hover:text-white transition">
                    Data Layanan
                </a>

                <div class="text-gray-400 text-sm px-4 py-3">
                    Booking
                </div>

                <div class="text-gray-400 text-sm px-4 py-3">
                    Transaksi
                </div>

                <div class="text-gray-400 text-sm px-4 py-3">
                    Riwayat Pelayanan
                </div>

            </nav>

            <div class="mt-12 border-t border-gray-700 pt-5">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="text-red-400 hover:text-red-300">
                        Logout
                    </button>
                </form>
            </div>

        </aside>

        <!-- Main Content -->
        <main class="flex-1">

            <header class="bg-[#9E1825] px-8 py-5 shadow-lg">
                <h2 class="text-xl font-semibold">
                    {{ $header ?? 'Dashboard Admin' }}
                </h2>
            </header>

            <div class="p-8">
                {{ $slot }}
            </div>

        </main>

    </div>

</body>
</html>
