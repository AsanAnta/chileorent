<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Management (CRUD Database) - <?= htmlspecialchars($name) ?> | Pertemuan 9</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- TOPBAR INDIKATOR PERTEMUAN 9 - DATABASE & ELOQUENT CRUD -->
    <aside class="bg-indigo-950 text-indigo-100 text-xs py-2 px-4 border-b border-indigo-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded bg-emerald-600 font-mono text-[10px] font-bold text-white uppercase shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                    PERTEMUAN 9: DATABASE & ELOQUENT CRUD
                </span>
                <span>
                    <strong>Web Programming</strong>: Task 01 Migration &bull; Task 02 Model &bull; Task 03 CRUD Management
                </span>
            </div>
            <div class="flex items-center gap-3 text-[11px] text-indigo-200">
                <span class="text-amber-300 font-semibold">Tema: <?= htmlspecialchars($name) ?></span>
                <a href="index.php" class="underline hover:text-white transition">&larr; Kembali ke Beranda MVC</a>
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
                    Fitur Program Management (CRUD Database)
                </span>
            </div>
            <div class="flex items-center gap-2">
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

        <!-- NOTIFIKASI FEEDBACK / FLASH SUCCESS -->
        <?php if (!empty($successMessage)): ?>
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2.5">
                    <span class="text-lg">✅</span>
                    <span class="font-medium"><?= htmlspecialchars($successMessage) ?></span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-950 font-bold">&times;</button>
            </div>
        <?php endif; ?>

        <!-- FORM TAMBAH PROGRAM (JIKA ACTION CREATE) -->
        <?php if ($action === 'create'): ?>
            <div class="max-w-2xl mx-auto bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-sm space-y-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-100">
                        Task 03: CREATE PROGRAM
                    </span>
                    <h2 class="text-2xl font-black text-gray-900 mt-2">
                        Tambah Program <?= htmlspecialchars($name) ?>
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Data yang diisi akan disimpan ke database melalui <code>Program::create()</code>.
                    </p>
                </div>

                <form action="index.php?action=store" method="POST" class="space-y-4">
                    <div>
                        <label for="nama" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                            Nama Program <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="nama" name="nama" required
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
                        Task 03: UPDATE PROGRAM
                    </span>
                    <h2 class="text-2xl font-black text-gray-900 mt-2">
                        Edit Program <?= htmlspecialchars($name) ?>
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Memperbarui data program ID #<?= htmlspecialchars($editProgram['id']) ?> melalui <code>$program->update()</code>.
                    </p>
                </div>

                <form action="index.php?action=update&id=<?= urlencode($editProgram['id']) ?>" method="POST" class="space-y-4">
                    <div>
                        <label for="edit-nama" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                            Nama Program <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="edit-nama" name="nama" required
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
                <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-md border border-indigo-100">
                    Contoh Hasil Program Management
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 mt-2">
                    Program <?= htmlspecialchars($name) ?>
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Prinsip Penting: Data yang ditampilkan harus berasal dari database, bukan ditulis langsung di HTML.
                </p>
            </div>

            <div class="shrink-0">
                <a href="index.php?action=create" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs sm:text-sm shadow-md transition">
                    <span>+</span>
                    <span>Tambah Program</span>
                </a>
            </div>
        </div>

        <!-- TABEL HASIL PROGRAM MANAGEMENT SESUAI SLIDE TASK 03 -->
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
                    <span class="font-mono text-emerald-600 font-bold">✓ Database: data/programs.json &amp; database/programs.sql</span>
                    <a href="index.php" class="text-indigo-600 hover:underline font-semibold">&larr; Kembali ke Beranda</a>
                </div>
            </div>
        </div>

        <!-- KARTU CHECKLIST IMPLEMENTASI PERTEMUAN 9 SESUAI SLIDE -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4">
            <!-- Checklist Task 01 -->
            <div class="p-6 bg-white rounded-3xl border border-gray-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs">01</span>
                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">MIGRATION</span>
                </div>
                <h3 class="font-bold text-gray-900 text-sm">Task 01: Database Structure</h3>
                <ul class="text-xs text-gray-600 space-y-1.5 pt-1">
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Migration <code>create_programs_table</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Table <code>programs</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Kolom <code>id</code>, <code>nama</code>, <code>deskripsi</code>, <code>timestamps</code></li>
                </ul>
            </div>

            <!-- Checklist Task 02 -->
            <div class="p-6 bg-white rounded-3xl border border-gray-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <span class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-800 flex items-center justify-center font-bold text-xs">02</span>
                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded">ELOQUENT</span>
                </div>
                <h3 class="font-bold text-gray-900 text-sm">Task 02: Program Model</h3>
                <ul class="text-xs text-gray-600 space-y-1.5 pt-1">
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Model <code>app/Models/Program.php</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <code>$fillable = ['nama', 'deskripsi']</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <code>Program::all()</code>, <code>find()</code>, <code>create()</code></li>
                </ul>
            </div>

            <!-- Checklist Task 03 -->
            <div class="p-6 bg-white rounded-3xl border border-gray-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-xs">03</span>
                    <span class="text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded">CRUD</span>
                </div>
                <h3 class="font-bold text-gray-900 text-sm">Task 03: Program CRUD</h3>
                <ul class="text-xs text-gray-600 space-y-1.5 pt-1">
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <strong>CREATE</strong>: Tambah Program berhasil</li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <strong>READ</strong>: Tampilkan Program di Tabel</li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <strong>UPDATE</strong>: Edit &amp; Simpan Perubahan</li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ <strong>DELETE</strong>: Hapus Data dari Database</li>
                </ul>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-gray-400 py-6 border-t border-gray-800 text-xs text-center">
        <div class="max-w-7xl mx-auto px-4">
            <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($name) ?>. Pertemuan 9 - Web Programming: Migration, Eloquent Model &amp; CRUD Program Management.</p>
        </div>
    </footer>

</body>
</html>
