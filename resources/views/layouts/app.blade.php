<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Program Management') - Chileorent | Pertemuan 9</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- Topbar Pertemuan 9 -->
    <aside class="bg-indigo-950 text-indigo-100 text-xs py-2 px-4 border-b border-indigo-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded bg-emerald-600 font-mono text-[10px] font-bold text-white uppercase shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                    PERTEMUAN 9: DATABASE & ELOQUENT CRUD
                </span>
                <span>
                    <strong>Web Programming</strong>: Migration &bull; Eloquent Model &bull; CRUD Program Management
                </span>
            </div>
            <div class="flex items-center gap-3 text-[11px] text-indigo-200">
                <span class="text-amber-300 font-semibold">Tema: Chileorent</span>
                <a href="{{ url('/') }}" class="underline hover:text-white transition">Daftar Program &darr;</a>
            </div>
        </div>
    </aside>

    <!-- Header / Navbar -->
    <header class="bg-white border-b border-gray-200 shadow-sm sticky top-8 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('programs.index') }}" class="text-2xl font-black text-indigo-600 tracking-tight hover:text-indigo-700 transition">
                    Chileorent
                </a>
                <span class="hidden sm:inline text-xs text-gray-400 border-l border-gray-300 pl-3">
                    Program Management (CRUD Database)
                </span>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('programs.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-100 transition">
                    Katalog Program
                </a>
                <a href="{{ route('programs.create') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition">
                    + Tambah Program
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">
        <!-- Flash Alert Success -->
        @if (session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <span class="text-lg">✅</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold">&times;</button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-6 border-t border-gray-800 text-xs text-center">
        <div class="max-w-7xl mx-auto px-4">
            <p>&copy; {{ date('Y') }} Chileorent. Pertemuan 9 - Web Programming: Migration, Eloquent Model & CRUD.</p>
        </div>
    </footer>

</body>
</html>
