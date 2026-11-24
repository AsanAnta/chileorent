<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Management & RESTful API - <?= htmlspecialchars($name) ?> | Pertemuan 10</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- TOPBAR INDIKATOR PERTEMUAN 10 -->
    <aside class="bg-indigo-950 text-indigo-100 text-xs py-2 px-4 border-b border-indigo-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded bg-emerald-600 font-mono text-[10px] font-bold text-white uppercase shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                    PERTEMUAN 10: CONTROLLER, VALIDATION &amp; RESTFUL API
                </span>
                <span>
                    <strong>Web Programming</strong>: Task 01 Controller CRUD &bull; Task 02 Request &amp; Validation &bull; Task 03 RESTful API
                </span>
            </div>
            <div class="flex items-center gap-3 text-[11px] text-indigo-200">
                <span class="text-amber-300 font-semibold">Tema: <?= htmlspecialchars($name) ?></span>
                <a href="#api-tester" class="underline font-semibold text-emerald-300 hover:text-white transition">Uji REST API &darr;</a>
                <a href="index.php" class="underline hover:text-white transition">&larr; Beranda Utama</a>
            </div>
        </div>
    </aside>

    <!-- HEADER / NAVBAR -->
    <header class="bg-white border-b border-gray-200 shadow-sm sticky top-8 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="index.php?action=crud" class="text-2xl font-black text-indigo-600 tracking-tight hover:text-indigo-700 transition">
                    <?= htmlspecialchars($name) ?>
                </a>
                <span class="hidden sm:inline text-xs text-gray-500 border-l border-gray-300 pl-3">
                    Program Management &amp; RESTful API Engine
                </span>
            </div>
            <div class="flex items-center gap-2">
                <a href="#api-tester" class="px-3 py-1.5 rounded-lg text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 transition">
                    ⚡ REST API Tester
                </a>
                <a href="index.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-100 transition">
                    Beranda MVC
                </a>
                <a href="index.php?action=create" class="px-3.5 py-1.5 rounded-lg text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition">
                    + Tambah Program
                </a>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full space-y-6">

        <!-- NOTIFIKASI FLASH SUCCESS -->
        <?php if (!empty($successMessage)): ?>
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-sm animate-fade-in">
                <div class="flex items-center gap-2.5">
                    <span class="text-lg">✅</span>
                    <span class="font-medium"><?= htmlspecialchars($successMessage) ?></span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-950 font-bold">&times;</button>
            </div>
        <?php endif; ?>

        <!-- NOTIFIKASI FLASH ERROR (TASK 02: VALIDATION ERROR) -->
        <?php if (!empty($errorMessage)): ?>
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between shadow-sm animate-fade-in">
                <div class="flex items-center gap-2.5">
                    <span class="text-lg">❌</span>
                    <div>
                        <p class="font-bold">Validasi Input Gagal (HTTP 422):</p>
                        <p class="text-xs mt-0.5"><?= htmlspecialchars($errorMessage) ?></p>
                    </div>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-950 font-bold">&times;</button>
            </div>
        <?php endif; ?>

        <!-- FORM TAMBAH PROGRAM (JIKA ACTION CREATE) -->
        <?php if ($action === 'create'): ?>
            <div class="max-w-2xl mx-auto bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-sm space-y-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-100">
                        Task 01 &amp; Task 02: CREATE WITH VALIDATION
                    </span>
                    <h2 class="text-2xl font-black text-gray-900 mt-2">
                        Tambah Program <?= htmlspecialchars($name) ?>
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Input divalidasi dengan aturan <code>nama: required|max:100</code> dan <code>deskripsi: required</code>.
                    </p>
                </div>

                <form action="index.php?action=store" method="POST" class="space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="nama" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Nama Program <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-[11px] text-gray-400">Maksimal 100 karakter</span>
                        </div>
                        <input type="text" id="nama" name="nama" required maxlength="100"
                               placeholder="Contoh: Konsinyasi Titip Sewa Kostum / Prioritas Frieren"
                               class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                            Deskripsi <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" required
                                  placeholder="Meningkatkan akses sewa kostum / rincian layanan..."
                                  class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"></textarea>
                    </div>

                    <div class="pt-3 flex items-center justify-end gap-3 border-t border-gray-100">
                        <a href="index.php?action=crud" class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-md transition">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <!-- FORM EDIT PROGRAM (JIKA ACTION EDIT) -->
        <?php if ($action === 'edit' && !empty($editProgram)): ?>
            <div class="max-w-2xl mx-auto bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-sm space-y-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-600 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-100">
                        Task 01 &amp; Task 02: UPDATE WITH VALIDATION
                    </span>
                    <h2 class="text-2xl font-black text-gray-900 mt-2">
                        Edit Program <?= htmlspecialchars($name) ?>
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Memperbarui data program ID #<?= htmlspecialchars($editProgram['id']) ?> melalui <code>ProgramController@update</code>.
                    </p>
                </div>

                <form action="index.php?action=update&id=<?= urlencode($editProgram['id']) ?>" method="POST" class="space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="edit-nama" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Nama Program <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-[11px] text-gray-400">Maksimal 100 karakter</span>
                        </div>
                        <input type="text" id="edit-nama" name="nama" required maxlength="100"
                               value="<?= htmlspecialchars($editProgram['nama']) ?>"
                               class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label for="edit-deskripsi" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                            Deskripsi <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="edit-deskripsi" name="deskripsi" rows="4" required
                                  class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"><?= htmlspecialchars($editProgram['deskripsi']) ?></textarea>
                    </div>

                    <div class="pt-3 flex items-center justify-end gap-3 border-t border-gray-100">
                        <a href="index.php?action=crud" class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-md transition">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <!-- HEADER DAFTAR PROGRAM -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-md border border-indigo-100">
                        Task 01: ProgramController CRUD
                    </span>
                    <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-200">
                        Task 02: Validation Active
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 mt-2">
                    Program <?= htmlspecialchars($name) ?>
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Dikelola oleh <code>ProgramController.php</code> melalui alur: <strong>Route &rarr; Controller &rarr; Eloquent &rarr; Database</strong>.
                </p>
            </div>

            <div class="shrink-0 flex items-center gap-2">
                <a href="#api-tester" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 font-bold text-xs shadow-sm transition">
                    <span>⚡</span>
                    <span>Uji API</span>
                </a>
                <a href="index.php?action=create" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs sm:text-sm shadow-md transition">
                    <span>+</span>
                    <span>Tambah Program</span>
                </a>
            </div>
        </div>

        <!-- TABEL HASIL PROGRAM MANAGEMENT (TASK 01) -->
        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-700">
                    <thead class="bg-gray-50 text-xs font-bold uppercase text-gray-500 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-6 py-4 w-16 text-center">No</th>
                            <th scope="col" class="px-6 py-4 w-1/4">Nama Program</th>
                            <th scope="col" class="px-6 py-4">Deskripsi</th>
                            <th scope="col" class="px-6 py-4 w-44 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (!empty($programs)): ?>
                            <?php foreach ($programs as $idx => $p): ?>
                                <tr class="hover:bg-gray-50/80 transition">
                                    <td class="px-6 py-4 text-center font-bold text-gray-400 font-mono text-xs">
                                        <?= $idx + 1 ?>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-gray-900">
                                        <?= htmlspecialchars($p['nama']) ?>
                                    </td>
                                    <td class="px-6 py-4 text-xs sm:text-sm text-gray-600 leading-relaxed">
                                        <?= htmlspecialchars($p['deskripsi']) ?>
                                    </td>
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <!-- Tombol Edit Sesuai Slide (Biru) -->
                                            <a href="index.php?action=edit&id=<?= urlencode($p['id']) ?>"
                                               class="px-3.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition">
                                                Edit
                                            </a>

                                            <!-- Tombol Hapus Sesuai Slide (Merah) -->
                                            <a href="index.php?action=destroy&id=<?= urlencode($p['id']) ?>"
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus program \'<?= htmlspecialchars(addslashes($p['nama'])) ?>\' dari database?')"
                                               class="px-3.5 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition">
                                                Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-400 text-sm">
                                    <p class="text-3xl mb-2">📭</p>
                                    <p class="font-bold text-gray-700">Belum ada data program di database.</p>
                                    <p class="text-xs text-gray-400 mt-1">Klik tombol <strong>+ Tambah Program</strong> untuk menambahkan.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500">
                <span>Total program di database: <strong><?= count($programs) ?> Program</strong></span>
                <div class="flex items-center gap-3">
                    <span class="font-mono text-emerald-600 font-bold">✓ Eloquent &amp; REST API Ready</span>
                    <a href="index.php" class="text-indigo-600 hover:underline font-semibold">&larr; Kembali ke Beranda</a>
                </div>
            </div>
        </div>

        <!-- ==============================================================================
             TASK 03: INTERACTIVE RESTFUL PROGRAM API TESTER (Postman / Insomnia Simulation)
             ============================================================================== -->
        <section id="api-tester" class="bg-gray-900 text-white rounded-3xl p-6 sm:p-8 shadow-xl border border-gray-800 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-gray-800">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 font-mono text-[10px] font-bold uppercase tracking-wider">
                            Task 03: RESTful API
                        </span>
                        <span class="text-xs text-gray-400">Postman / Insomnia Simulator</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-black text-white mt-1">
                        Live RESTful Program API Tester
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">
                        Endpoint aktif: <code class="text-emerald-400 bg-black/50 px-2 py-0.5 rounded">/api/programs.php</code> (atau Laravel: <code>routes/api.php</code>).
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span id="api-status-pill" class="px-3 py-1 rounded-full bg-gray-800 text-gray-300 border border-gray-700 text-xs font-mono font-bold">
                        Ready
                    </span>
                </div>
            </div>

            <!-- Tombol Pengujian Preset Sesuai Slide 2 & 3 -->
            <div class="space-y-3">
                <p class="text-xs font-bold text-gray-300 uppercase tracking-wider">
                    Klik untuk Menguji Skenario Pengujian (Slide 2 &amp; Slide 3):
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <!-- 1. GET ALL -->
                    <button type="button" onclick="runApiTest('GET_ALL')"
                            class="p-3 rounded-2xl bg-gray-800/90 hover:bg-gray-800 border border-gray-700 text-left transition hover:border-emerald-500 flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-1">
                            <span class="px-2 py-0.5 rounded bg-emerald-600 text-white font-mono text-[10px] font-bold">GET</span>
                            <span class="text-[10px] font-mono text-emerald-400">200 OK</span>
                        </div>
                        <p class="text-xs font-bold text-white">Ambil Semua Data</p>
                        <p class="text-[11px] text-gray-400 mt-1">/api/programs</p>
                    </button>

                    <!-- 2. POST VALID -->
                    <button type="button" onclick="runApiTest('POST_VALID')"
                            class="p-3 rounded-2xl bg-gray-800/90 hover:bg-gray-800 border border-gray-700 text-left transition hover:border-emerald-500 flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-1">
                            <span class="px-2 py-0.5 rounded bg-blue-600 text-white font-mono text-[10px] font-bold">POST</span>
                            <span class="text-[10px] font-mono text-emerald-400">200 / 201</span>
                        </div>
                        <p class="text-xs font-bold text-white">Input Valid (Pendidikan)</p>
                        <p class="text-[11px] text-gray-400 mt-1">Data sesuai aturan</p>
                    </button>

                    <!-- 3. POST KOSONG (422) -->
                    <button type="button" onclick="runApiTest('POST_EMPTY')"
                            class="p-3 rounded-2xl bg-gray-800/90 hover:bg-gray-800 border border-gray-700 text-left transition hover:border-rose-500 flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-1">
                            <span class="px-2 py-0.5 rounded bg-amber-600 text-white font-mono text-[10px] font-bold">POST</span>
                            <span class="text-[10px] font-mono text-rose-400">422 Invalid</span>
                        </div>
                        <p class="text-xs font-bold text-rose-300">Input Kosong</p>
                        <p class="text-[11px] text-gray-400 mt-1">Field wajib diisi</p>
                    </button>

                    <!-- 4. POST TERLALU PANJANG (422) -->
                    <button type="button" onclick="runApiTest('POST_TOO_LONG')"
                            class="p-3 rounded-2xl bg-gray-800/90 hover:bg-gray-800 border border-gray-700 text-left transition hover:border-rose-500 flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-1">
                            <span class="px-2 py-0.5 rounded bg-amber-600 text-white font-mono text-[10px] font-bold">POST</span>
                            <span class="text-[10px] font-mono text-rose-400">422 Invalid</span>
                        </div>
                        <p class="text-xs font-bold text-rose-300">Input > 100 Karakter</p>
                        <p class="text-[11px] text-gray-400 mt-1">Batas maks 100 karakter</p>
                    </button>
                </div>
            </div>

            <!-- Terminal Console Display Respon JSON -->
            <div class="space-y-2">
                <div class="flex items-center justify-between text-xs text-gray-400">
                    <span class="font-mono">Output JSON Response:</span>
                    <span id="api-timing" class="font-mono text-gray-500">Latency: - ms</span>
                </div>
                <div class="rounded-2xl bg-black/90 p-4 border border-gray-800 font-mono text-xs overflow-x-auto max-h-72">
                    <pre id="api-output" class="text-emerald-400 whitespace-pre-wrap">// Klik salah satu tombol di atas untuk melihat respon JSON dari API...</pre>
                </div>
            </div>
        </section>

        <!-- KARTU CHECKLIST IMPLEMENTASI PERTEMUAN 10 SESUAI SLIDE -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
            <!-- Checklist Task 01 -->
            <div class="p-6 bg-white rounded-3xl border border-gray-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <span class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-800 flex items-center justify-center font-bold text-xs">01</span>
                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded">CONTROLLER</span>
                </div>
                <h3 class="font-bold text-gray-900 text-sm">Task 01: Move CRUD into Controller</h3>
                <ul class="text-xs text-gray-600 space-y-1.5 pt-1">
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Controller dibuat: <code>ProgramController.php</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <code>index()</code> berhasil (READ)</li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <code>create()</code> berhasil (FORM)</li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <code>store()</code> berhasil (CREATE)</li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <code>edit()</code> berhasil (FORM EDIT)</li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <code>update()</code> berhasil (UPDATE)</li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <code>destroy()</code> berhasil (DELETE)</li>
                </ul>
            </div>

            <!-- Checklist Task 02 -->
            <div class="p-6 bg-white rounded-3xl border border-gray-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs">02</span>
                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">VALIDATION</span>
                </div>
                <h3 class="font-bold text-gray-900 text-sm">Task 02: Add Request &amp; Validation</h3>
                <ul class="text-xs text-gray-600 space-y-1.5 pt-1">
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Input valid diproses (Status 200)</li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <code>nama: required|max:100</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <code>deskripsi: required</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Input kosong ditolak (Status 422)</li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Input &gt;100 karakter ditolak (Status 422)</li>
                </ul>
            </div>

            <!-- Checklist Task 03 -->
            <div class="p-6 bg-white rounded-3xl border border-gray-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-xs">03</span>
                    <span class="text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded">REST API</span>
                </div>
                <h3 class="font-bold text-gray-900 text-sm">Task 03: Build RESTful Program API</h3>
                <ul class="text-xs text-gray-600 space-y-1.5 pt-1">
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <code>routes/api.php</code> &bull; <code>apiResource</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Endpoint <code>GET /api/programs</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Endpoint <code>POST /api/programs</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Endpoint <code>GET /api/programs/{id}</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Endpoint <code>PUT /api/programs/{id}</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Endpoint <code>DELETE /api/programs/{id}</code></li>
                </ul>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-gray-400 py-6 border-t border-gray-800 text-xs text-center">
        <div class="max-w-7xl mx-auto px-4">
            <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($name) ?>. Pertemuan 10 - Web Programming: Controller CRUD, Validation &amp; RESTful Program API.</p>
        </div>
    </footer>

    <!-- SCRIPT RUNNER UNTUK REST API TESTER -->
    <script>
        async function runApiTest(type) {
            const outputEl = document.getElementById('api-output');
            const pillEl   = document.getElementById('api-status-pill');
            const timingEl = document.getElementById('api-timing');

            outputEl.textContent = "Mengirim HTTP Request ke /api/programs.php ...";
            pillEl.className = "px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/40 text-xs font-mono font-bold animate-pulse";
            pillEl.textContent = "Processing...";

            const startTime = performance.now();

            let url = "api/programs.php";
            let options = { headers: { 'Content-Type': 'application/json' } };

            try {
                if (type === 'GET_ALL') {
                    options.method = 'GET';
                } else if (type === 'POST_VALID') {
                    options.method = 'POST';
                    options.body = JSON.stringify({
                        nama: "Pendidikan",
                        deskripsi: "Program di bidang pendidikan."
                    });
                } else if (type === 'POST_EMPTY') {
                    options.method = 'POST';
                    options.body = JSON.stringify({
                        nama: "",
                        deskripsi: ""
                    });
                } else if (type === 'POST_TOO_LONG') {
                    options.method = 'POST';
                    options.body = JSON.stringify({
                        nama: "Pendidikan" + "a".repeat(110),
                        deskripsi: "Program dengan nama terlalu panjang."
                    });
                }

                const response = await fetch(url, options);
                const duration = Math.round(performance.now() - startTime);
                const result = await response.json();

                timingEl.textContent = `Latency: ${duration} ms`;

                if (response.status === 200 || response.status === 201) {
                    pillEl.className = "px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 text-xs font-mono font-bold";
                    pillEl.textContent = `HTTP ${response.status} OK`;
                    outputEl.className = "text-emerald-400 whitespace-pre-wrap";
                } else if (response.status === 422) {
                    pillEl.className = "px-3 py-1 rounded-full bg-rose-500/20 text-rose-400 border border-rose-500/40 text-xs font-mono font-bold";
                    pillEl.textContent = "HTTP 422 Unprocessable Entity";
                    outputEl.className = "text-rose-400 whitespace-pre-wrap";
                } else {
                    pillEl.className = "px-3 py-1 rounded-full bg-amber-500/20 text-amber-400 border border-amber-500/40 text-xs font-mono font-bold";
                    pillEl.textContent = `HTTP ${response.status}`;
                    outputEl.className = "text-amber-300 whitespace-pre-wrap";
                }

                outputEl.textContent = JSON.stringify(result, null, 4);

            } catch (err) {
                pillEl.className = "px-3 py-1 rounded-full bg-rose-500/20 text-rose-400 border border-rose-500/40 text-xs font-mono font-bold";
                pillEl.textContent = "Network Error";
                outputEl.textContent = "Error: " + err.message;
            }
        }
    </script>

</body>
</html>
