<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Management, Upload Gambar &amp; API - <?= htmlspecialchars($name) ?> | Pertemuan 12</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- TOPBAR INDIKATOR TERINTEGRASI (PERTEMUAN 9-12) -->
    <aside class="bg-indigo-950 text-indigo-100 text-xs py-2 px-4 border-b border-indigo-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded bg-emerald-600 font-mono text-[10px] font-bold text-white uppercase shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                    PERTEMUAN 12: FILE UPLOAD, VALIDATION &amp; DISPLAY
                </span>
                <span>
                    <strong>Program Management Terintegrasi</strong>: Upload Gambar &bull; Validasi &bull; Storage Display &bull; JWT REST API
                </span>
            </div>
            <div class="flex items-center gap-3 text-[11px] text-indigo-200">
                <span class="text-amber-300 font-semibold">Tema: <?= htmlspecialchars($name) ?></span>
                <a href="#jwt-api-tester" class="underline font-semibold text-emerald-300 hover:text-white transition">Uji JWT API &darr;</a>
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
                    Program Management (CRUD, Image Upload &amp; JWT API)
                </span>
            </div>
            <div class="flex items-center gap-2">
                <a href="#jwt-api-tester" class="px-3 py-1.5 rounded-lg text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 transition">
                    🔒 JWT &amp; API Tester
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

        <!-- NOTIFIKASI FLASH ERROR (VALIDASI INPUT & FILE UPLOAD) -->
        <?php if (!empty($errorMessage)): ?>
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-start justify-between gap-3 shadow-sm animate-fade-in">
                <div class="flex items-start gap-2.5">
                    <span class="text-lg leading-none mt-0.5">❌</span>
                    <div>
                        <p class="font-bold">Validasi Input Gagal:</p>
                        <?php if (!empty($fieldErrors) && is_array($fieldErrors)): ?>
                            <ul class="list-disc pl-4 text-xs mt-1 space-y-0.5">
                                <?php foreach ($fieldErrors as $errText): ?>
                                    <li><?= htmlspecialchars($errText) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-xs mt-0.5"><?= htmlspecialchars($errorMessage) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-950 font-bold">&times;</button>
            </div>
        <?php endif; ?>

        <!-- FORM TAMBAH PROGRAM (TERINTEGRASI TASK 01-04: CREATE + MULTIPART UPLOAD + VALIDATION) -->
        <?php if ($action === 'create'): ?>
            <div class="max-w-2xl mx-auto bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-sm space-y-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-100">
                        Task 02 &amp; Task 03: Multipart File Upload &amp; Validation
                    </span>
                    <h2 class="text-2xl font-black text-gray-900 mt-2">
                        Tambah Program <?= htmlspecialchars($name) ?>
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Validasi aktif: <code>nama: required|max:100</code>, <code>deskripsi: required</code>, dan <code>image: required|image|max:2048</code>.
                    </p>
                </div>

                <form action="index.php?action=store" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="nama" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Nama Program <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-[11px] text-gray-400">Maksimal 100 karakter</span>
                        </div>
                        <input type="text" id="nama" name="nama" maxlength="100"
                               value="<?= htmlspecialchars($oldInput['nama'] ?? '') ?>"
                               placeholder="Contoh: Konsinyasi Titip Sewa Kostum / Prioritas Frieren"
                               class="w-full px-4 py-2.5 text-sm border <?= !empty($fieldErrors['nama']) ? 'border-rose-400 bg-rose-50/40' : 'border-gray-300' ?> rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <?php if (!empty($fieldErrors['nama'])): ?>
                            <p class="mt-1 text-xs font-medium text-rose-600"><?= htmlspecialchars($fieldErrors['nama']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                            Deskripsi <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"
                                  placeholder="Meningkatkan akses sewa kostum / rincian layanan..."
                                  class="w-full px-4 py-2.5 text-sm border <?= !empty($fieldErrors['deskripsi']) ? 'border-rose-400 bg-rose-50/40' : 'border-gray-300' ?> rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"><?= htmlspecialchars($oldInput['deskripsi'] ?? '') ?></textarea>
                        <?php if (!empty($fieldErrors['deskripsi'])): ?>
                            <p class="mt-1 text-xs font-medium text-rose-600"><?= htmlspecialchars($fieldErrors['deskripsi']) ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- TASK 02 & 03: INPUT FILE UPLOAD GAMBAR -->
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="image" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Gambar Program <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-[11px] text-gray-400">JPG / PNG / GIF / WEBP &bull; Maks 2048 KB</span>
                        </div>
                        <input type="file" id="image" name="image" accept="image/*"
                               onchange="previewSelectedImage(this, 'create-image-preview')"
                               class="w-full px-3.5 py-2 text-sm border <?= !empty($fieldErrors['image']) ? 'border-rose-400 bg-rose-50/40' : 'border-gray-300 bg-gray-50' ?> rounded-xl file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                        <?php if (!empty($fieldErrors['image'])): ?>
                            <p class="mt-1.5 text-xs font-semibold text-rose-600"><?= htmlspecialchars($fieldErrors['image']) ?></p>
                        <?php else: ?>
                            <p class="mt-1 text-[11px] text-gray-400">
                                Dikirim via <code>multipart/form-data</code> lalu disimpan ke <code>storage/programs/</code>.
                            </p>
                        <?php endif; ?>
                        <div id="create-image-preview" class="hidden mt-3 p-3 rounded-2xl bg-gray-50 border border-gray-200 flex items-center gap-3">
                            <img src="" alt="Preview Gambar" class="w-16 h-16 object-cover rounded-xl border border-gray-200">
                            <div class="text-xs text-gray-600">
                                <p class="font-semibold text-gray-800">Preview File Dipilih</p>
                                <p class="file-meta font-mono text-[11px] text-gray-500"></p>
                            </div>
                        </div>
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

        <!-- FORM EDIT PROGRAM (TERINTEGRASI UPLOAD GAMBAR & PREVIEW GAMBAR LAMA) -->
        <?php if ($action === 'edit' && !empty($editProgram)): ?>
            <div class="max-w-2xl mx-auto bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-sm space-y-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-600 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-100">
                        Task 02 &amp; Task 04: Update Program &amp; Gambar
                    </span>
                    <h2 class="text-2xl font-black text-gray-900 mt-2">
                        Edit Program <?= htmlspecialchars($name) ?>
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Memperbarui data program ID #<?= htmlspecialchars($editProgram['id']) ?> beserta gambar di storage.
                    </p>
                </div>

                <form action="index.php?action=update&id=<?= urlencode($editProgram['id']) ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="edit-nama" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Nama Program <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-[11px] text-gray-400">Maksimal 100 karakter</span>
                        </div>
                        <input type="text" id="edit-nama" name="nama" maxlength="100"
                               value="<?= htmlspecialchars($oldInput['nama'] ?? $editProgram['nama']) ?>"
                               class="w-full px-4 py-2.5 text-sm border <?= !empty($fieldErrors['nama']) ? 'border-rose-400 bg-rose-50/40' : 'border-gray-300' ?> rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <?php if (!empty($fieldErrors['nama'])): ?>
                            <p class="mt-1 text-xs font-medium text-rose-600"><?= htmlspecialchars($fieldErrors['nama']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="edit-deskripsi" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                            Deskripsi <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="edit-deskripsi" name="deskripsi" rows="4"
                                  class="w-full px-4 py-2.5 text-sm border <?= !empty($fieldErrors['deskripsi']) ? 'border-rose-400 bg-rose-50/40' : 'border-gray-300' ?> rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"><?= htmlspecialchars($oldInput['deskripsi'] ?? $editProgram['deskripsi']) ?></textarea>
                        <?php if (!empty($fieldErrors['deskripsi'])): ?>
                            <p class="mt-1 text-xs font-medium text-rose-600"><?= htmlspecialchars($fieldErrors['deskripsi']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="edit-image" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Gambar Program <span class="text-gray-400 font-normal">(Opsional saat edit)</span>
                            </label>
                            <span class="text-[11px] text-gray-400">JPG / PNG / GIF / WEBP &bull; Maks 2048 KB</span>
                        </div>

                        <?php if (!empty($editProgram['image'])): ?>
                            <div class="mb-3 flex items-center gap-3 p-3 rounded-2xl bg-gray-50 border border-gray-200">
                                <img src="storage/<?= htmlspecialchars($editProgram['image']) ?>"
                                     alt="<?= htmlspecialchars($editProgram['nama']) ?>"
                                     class="w-16 h-16 object-cover rounded-xl border border-gray-200">
                                <div class="text-xs text-gray-600">
                                    <p class="font-semibold text-gray-800">Gambar tersimpan di storage</p>
                                    <a href="storage/<?= htmlspecialchars($editProgram['image']) ?>" target="_blank"
                                       class="font-mono text-[11px] text-indigo-600 hover:underline">
                                        storage/<?= htmlspecialchars($editProgram['image']) ?>
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <input type="file" id="edit-image" name="image" accept="image/*"
                               onchange="previewSelectedImage(this, 'edit-image-preview')"
                               class="w-full px-3.5 py-2 text-sm border <?= !empty($fieldErrors['image']) ? 'border-rose-400 bg-rose-50/40' : 'border-gray-300 bg-gray-50' ?> rounded-xl file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                        <?php if (!empty($fieldErrors['image'])): ?>
                            <p class="mt-1.5 text-xs font-semibold text-rose-600"><?= htmlspecialchars($fieldErrors['image']) ?></p>
                        <?php else: ?>
                            <p class="mt-1 text-[11px] text-gray-400">
                                Kosongkan jika tetap menggunakan gambar yang sudah ada.
                            </p>
                        <?php endif; ?>
                        <div id="edit-image-preview" class="hidden mt-3 p-3 rounded-2xl bg-gray-50 border border-gray-200 flex items-center gap-3">
                            <img src="" alt="Preview Gambar Baru" class="w-16 h-16 object-cover rounded-xl border border-gray-200">
                            <div class="text-xs text-gray-600">
                                <p class="font-semibold text-gray-800">Preview Gambar Pengganti</p>
                                <p class="file-meta font-mono text-[11px] text-gray-500"></p>
                            </div>
                        </div>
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
                <div class="inline-flex flex-wrap items-center gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-md border border-indigo-100">
                        Task 01: Image Field
                    </span>
                    <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-200">
                        Task 02 &amp; 03: Upload &amp; File Validation
                    </span>
                    <span class="text-[11px] font-bold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200">
                        Task 04: Display Storage Image
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 mt-2">
                    Program <?= htmlspecialchars($name) ?>
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Seluruh Task 01–04 terintegrasi pada fitur Program Management: kolom <code>image</code>, unggah <code>multipart/form-data</code>, validasi <code>image|max:2048</code>, dan tampilan dari <code>storage/</code>.
                </p>
            </div>

            <div class="shrink-0 flex items-center gap-2">
                <a href="#jwt-api-tester" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 font-bold text-xs shadow-sm transition">
                    <span>⚡</span>
                    <span>Uji API</span>
                </a>
                <a href="index.php?action=create" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs sm:text-sm shadow-md transition">
                    <span>+</span>
                    <span>Tambah Program</span>
                </a>
            </div>
        </div>

        <!-- TABEL HASIL PROGRAM MANAGEMENT TERINTEGRASI (TASK 01-04) -->
        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-700">
                    <thead class="bg-gray-50 text-xs font-bold uppercase text-gray-500 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-6 py-4 w-16 text-center">No</th>
                            <th scope="col" class="px-6 py-4 w-32">Gambar</th>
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
                                    <td class="px-6 py-4">
                                        <?php if (!empty($p['image'])): ?>
                                            <a href="storage/<?= htmlspecialchars($p['image']) ?>" target="_blank" title="Buka file di storage publik" class="block group w-20">
                                                <img src="storage/<?= htmlspecialchars($p['image']) ?>"
                                                     alt="<?= htmlspecialchars($p['nama']) ?>"
                                                     class="w-20 h-16 object-cover rounded-xl border border-gray-200 shadow-sm group-hover:ring-2 group-hover:ring-indigo-500 transition">
                                                <span class="block mt-1 font-mono text-[10px] text-indigo-600 truncate">
                                                    <?= htmlspecialchars(basename($p['image'])) ?>
                                                </span>
                                            </a>
                                        <?php else: ?>
                                            <div class="w-20 h-16 rounded-xl bg-gray-100 border border-dashed border-gray-300 flex flex-col items-center justify-center text-[10px] text-gray-400 text-center px-1">
                                                <span>Belum ada</span>
                                                <a href="index.php?action=edit&id=<?= urlencode($p['id']) ?>" class="text-indigo-500 hover:underline font-semibold mt-0.5">Upload</a>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-gray-900">
                                        <?= htmlspecialchars($p['nama']) ?>
                                    </td>
                                    <td class="px-6 py-4 text-xs sm:text-sm text-gray-600 leading-relaxed">
                                        <?= htmlspecialchars($p['deskripsi']) ?>
                                    </td>
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <!-- Tombol Edit -->
                                            <a href="index.php?action=edit&id=<?= urlencode($p['id']) ?>"
                                               class="px-3.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition">
                                                Edit
                                            </a>

                                            <!-- Tombol Hapus -->
                                            <a href="index.php?action=destroy&id=<?= urlencode($p['id']) ?>"
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus program \'<?= htmlspecialchars(addslashes($p['nama'])) ?>\' beserta gambarnya?')"
                                               class="px-3.5 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition">
                                                Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">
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
             PERTEMUAN 11: JWT SECURITY & PROTECTED API TESTER STUDIO
             TASK 01, TASK 02 & TASK 03 (Postman / Insomnia Simulation)
             ============================================================================== -->
        <section id="jwt-api-tester" class="bg-gray-900 text-white rounded-3xl p-6 sm:p-8 shadow-2xl border border-gray-800 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-gray-800">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-indigo-500/20 text-indigo-400 border border-indigo-500/30 font-mono text-[10px] font-bold uppercase tracking-wider">
                            Pertemuan 11: Auth &amp; JWT Security
                        </span>
                        <span class="text-xs text-gray-400">Postman / Insomnia Live Simulator</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-black text-white mt-1">
                        JWT Authentication &amp; Protected Program API Studio
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">
                        Pengujian terpadu: <code class="text-indigo-400 bg-black/50 px-2 py-0.5 rounded">POST /api/login.php</code> &amp; <code class="text-emerald-400 bg-black/50 px-2 py-0.5 rounded">/api/programs.php</code> dengan JWT Middleware.
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span id="api-status-pill" class="px-3 py-1 rounded-full bg-gray-800 text-gray-300 border border-gray-700 text-xs font-mono font-bold">
                        Ready
                    </span>
                </div>
            </div>

            <!-- STATUS TOKEN JWT SAAT INI -->
            <div class="bg-black/60 rounded-2xl p-4 border border-gray-800 flex flex-col md:flex-row md:items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span id="jwt-badge-status" class="px-2.5 py-1 rounded-lg bg-rose-500/20 text-rose-400 border border-rose-500/30 font-mono font-bold whitespace-nowrap">
                        🔒 Belum Login (Tanpa Token)
                    </span>
                    <div class="truncate font-mono text-gray-400">
                        <span class="text-gray-500">Active Token: </span>
                        <span id="jwt-active-token-preview" class="text-gray-300 italic">None</span>
                    </div>
                </div>
                <div class="flex items-center gap-2 self-end md:self-auto shrink-0">
                    <button type="button" onclick="copyCurrentJwtToken()" id="btn-copy-token" disabled
                            class="px-3 py-1.5 rounded-xl bg-gray-800 hover:bg-gray-700 disabled:opacity-40 disabled:cursor-not-allowed border border-gray-700 text-white font-mono text-xs transition flex items-center gap-1.5">
                        <span>📋</span> Salin Token
                    </button>
                    <button type="button" onclick="clearCurrentJwtToken()"
                            class="px-3 py-1.5 rounded-xl bg-gray-800 hover:bg-rose-950/40 border border-gray-700 hover:border-rose-500/50 text-gray-400 hover:text-rose-300 text-xs transition">
                        Reset Token
                    </button>
                </div>
            </div>

            <!-- TASK 03: 5 SKENARIO UTAMA SESUAI SLIDE PERTEMUAN 11 (TASK 03) -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold text-gray-300 uppercase tracking-wider flex items-center gap-2">
                        <span>🎯</span> Task 03: Alur Pengujian JWT Authentication (Slide 03):
                    </p>
                    <span class="text-[11px] text-gray-500">Klik berurutan 01 &rarr; 05</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    <!-- STEP 01: LOGIN -->
                    <button type="button" onclick="runJwtTest('01_LOGIN')"
                            class="p-3.5 rounded-2xl bg-gradient-to-br from-blue-950/50 to-gray-800/80 hover:to-gray-800 border border-blue-500/40 hover:border-blue-400 text-left transition flex flex-col justify-between group">
                        <div class="flex items-center justify-between mb-2">
                            <span class="w-6 h-6 rounded-lg bg-blue-600 text-white font-bold text-xs flex items-center justify-center">01</span>
                            <span class="px-2 py-0.5 rounded bg-blue-500/20 text-blue-300 font-mono text-[10px] font-bold">POST</span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white group-hover:text-blue-300 transition">LOGIN</p>
                            <p class="text-[11px] text-gray-400 mt-0.5">/api/login</p>
                            <p class="text-[10px] text-blue-400/80 mt-1 font-mono">user@example.com</p>
                        </div>
                        <div class="mt-2 pt-2 border-t border-gray-800 flex items-center justify-between text-[10px] font-mono text-emerald-400">
                            <span>Get JWT</span>
                            <span>200 OK</span>
                        </div>
                    </button>

                    <!-- STEP 02: COPY TOKEN -->
                    <button type="button" onclick="runJwtTest('02_COPY_TOKEN')"
                            class="p-3.5 rounded-2xl bg-gradient-to-br from-emerald-950/50 to-gray-800/80 hover:to-gray-800 border border-emerald-500/40 hover:border-emerald-400 text-left transition flex flex-col justify-between group">
                        <div class="flex items-center justify-between mb-2">
                            <span class="w-6 h-6 rounded-lg bg-emerald-600 text-white font-bold text-xs flex items-center justify-center">02</span>
                            <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-mono text-[10px] font-bold">CLIPBOARD</span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white group-hover:text-emerald-300 transition">COPY TOKEN</p>
                            <p class="text-[11px] text-gray-400 mt-0.5">Simpan ke Authorization</p>
                            <p class="text-[10px] text-emerald-400/80 mt-1 font-mono">Bearer &lt;token&gt;</p>
                        </div>
                        <div class="mt-2 pt-2 border-t border-gray-800 flex items-center justify-between text-[10px] font-mono text-emerald-400">
                            <span>Salin Token</span>
                            <span>Ready</span>
                        </div>
                    </button>

                    <!-- STEP 03: GET WITH TOKEN -->
                    <button type="button" onclick="runJwtTest('03_GET_WITH_TOKEN')"
                            class="p-3.5 rounded-2xl bg-gradient-to-br from-cyan-950/50 to-gray-800/80 hover:to-gray-800 border border-cyan-500/40 hover:border-cyan-400 text-left transition flex flex-col justify-between group">
                        <div class="flex items-center justify-between mb-2">
                            <span class="w-6 h-6 rounded-lg bg-cyan-600 text-white font-bold text-xs flex items-center justify-center">03</span>
                            <span class="px-2 py-0.5 rounded bg-cyan-500/20 text-cyan-300 font-mono text-[10px] font-bold">GET</span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white group-hover:text-cyan-300 transition">WITH TOKEN</p>
                            <p class="text-[11px] text-gray-400 mt-0.5">/api/programs</p>
                            <p class="text-[10px] text-cyan-400/80 mt-1 font-mono">Auth: Bearer &lt;valid&gt;</p>
                        </div>
                        <div class="mt-2 pt-2 border-t border-gray-800 flex items-center justify-between text-[10px] font-mono text-emerald-400">
                            <span>SUCCESS</span>
                            <span>200 OK</span>
                        </div>
                    </button>

                    <!-- STEP 04: REMOVE TOKEN -->
                    <button type="button" onclick="runJwtTest('04_REMOVE_TOKEN')"
                            class="p-3.5 rounded-2xl bg-gradient-to-br from-amber-950/50 to-gray-800/80 hover:to-gray-800 border border-amber-500/40 hover:border-amber-400 text-left transition flex flex-col justify-between group">
                        <div class="flex items-center justify-between mb-2">
                            <span class="w-6 h-6 rounded-lg bg-amber-600 text-white font-bold text-xs flex items-center justify-center">04</span>
                            <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 font-mono text-[10px] font-bold">GET</span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white group-hover:text-amber-300 transition">REMOVE TOKEN</p>
                            <p class="text-[11px] text-gray-400 mt-0.5">/api/programs</p>
                            <p class="text-[10px] text-amber-400/80 mt-1 font-mono">Auth: (tidak ada)</p>
                        </div>
                        <div class="mt-2 pt-2 border-t border-gray-800 flex items-center justify-between text-[10px] font-mono text-rose-400">
                            <span>Unauthorized</span>
                            <span>401</span>
                        </div>
                    </button>

                    <!-- STEP 05: INVALID TOKEN -->
                    <button type="button" onclick="runJwtTest('05_INVALID_TOKEN')"
                            class="p-3.5 rounded-2xl bg-gradient-to-br from-rose-950/50 to-gray-800/80 hover:to-gray-800 border border-rose-500/40 hover:border-rose-400 text-left transition flex flex-col justify-between group">
                        <div class="flex items-center justify-between mb-2">
                            <span class="w-6 h-6 rounded-lg bg-rose-600 text-white font-bold text-xs flex items-center justify-center">05</span>
                            <span class="px-2 py-0.5 rounded bg-rose-500/20 text-rose-300 font-mono text-[10px] font-bold">GET</span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white group-hover:text-rose-300 transition">INVALID TOKEN</p>
                            <p class="text-[11px] text-gray-400 mt-0.5">/api/programs</p>
                            <p class="text-[10px] text-rose-400/80 mt-1 font-mono">Bearer invalidtoken</p>
                        </div>
                        <div class="mt-2 pt-2 border-t border-gray-800 flex items-center justify-between text-[10px] font-mono text-rose-400">
                            <span>Token invalid</span>
                            <span>401</span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- PENGUJIAN TAMBAHAN TASK 01 & TASK 02 (VALIDASI & CRUD TERLINDUNGI) -->
            <div class="pt-2 border-t border-gray-800/80">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2.5">
                    Pengujian Tambahan (Task 01 Login Testing &amp; Task 02 Protected CRUD):
                </p>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                    <button type="button" onclick="runJwtTest('LOGIN_WRONG_PASSWORD')"
                            class="p-2.5 rounded-xl bg-gray-800/80 hover:bg-gray-800 border border-gray-700 hover:border-rose-500 text-left transition">
                        <span class="text-[10px] font-mono text-rose-400 font-bold">Task 01 Test</span>
                        <p class="font-bold text-gray-200 mt-0.5">Password Salah</p>
                        <p class="text-[10px] text-gray-400">Harus return 401</p>
                    </button>

                    <button type="button" onclick="runJwtTest('LOGIN_USER_NOT_FOUND')"
                            class="p-2.5 rounded-xl bg-gray-800/80 hover:bg-gray-800 border border-gray-700 hover:border-rose-500 text-left transition">
                        <span class="text-[10px] font-mono text-rose-400 font-bold">Task 01 Test</span>
                        <p class="font-bold text-gray-200 mt-0.5">User Tidak Ada</p>
                        <p class="text-[10px] text-gray-400">Harus return 401</p>
                    </button>

                    <button type="button" onclick="runJwtTest('POST_WITH_TOKEN')"
                            class="p-2.5 rounded-xl bg-gray-800/80 hover:bg-gray-800 border border-gray-700 hover:border-emerald-500 text-left transition">
                        <span class="text-[10px] font-mono text-emerald-400 font-bold">Task 02 CRUD</span>
                        <p class="font-bold text-gray-200 mt-0.5">POST with Token</p>
                        <p class="text-[10px] text-gray-400">Buat program via API</p>
                    </button>

                    <button type="button" onclick="runJwtTest('POST_WITHOUT_TOKEN')"
                            class="p-2.5 rounded-xl bg-gray-800/80 hover:bg-gray-800 border border-gray-700 hover:border-amber-500 text-left transition">
                        <span class="text-[10px] font-mono text-amber-400 font-bold">Task 02 CRUD</span>
                        <p class="font-bold text-gray-200 mt-0.5">POST without Token</p>
                        <p class="text-[10px] text-gray-400">Ditolak 401 Unauthorized</p>
                    </button>
                </div>
            </div>

            <!-- Terminal Console Display Respon JSON & Info Request -->
            <div class="space-y-2">
                <div class="flex items-center justify-between text-xs text-gray-400">
                    <div class="flex items-center gap-2">
                        <span class="font-mono">Output Terminal Simulator:</span>
                        <span id="api-request-info" class="text-[11px] text-indigo-400 font-mono">GET /api/programs</span>
                    </div>
                    <span id="api-timing" class="font-mono text-gray-500">Latency: - ms</span>
                </div>
                <div class="rounded-2xl bg-black/95 p-4 border border-gray-800 font-mono text-xs overflow-x-auto max-h-80">
                    <pre id="api-output" class="text-indigo-300 whitespace-pre-wrap">// Klik salah satu tombol pengujian di atas untuk melihat respon langsung dari server...</pre>
                </div>
            </div>
        </section>

        <!-- KARTU CHECKLIST INTEGRASI PERTEMUAN 12 (TASK 01-04) & PERTEMUAN 11 (JWT) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 pt-2">
            <!-- Checklist Task 01 -->
            <div class="p-5 bg-white rounded-3xl border border-gray-200 shadow-sm space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-xs">01</span>
                    <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">DATABASE</span>
                </div>
                <h3 class="font-bold text-gray-900 text-sm">Task 01: Add Image Field</h3>
                <ul class="text-xs text-gray-600 space-y-1.5 pt-1">
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Migration kolom <code>image</code> (nullable)</li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Model <code>$fillable</code> mencakup <code>image</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Penyimpanan JSON &amp; SQL sinkron</li>
                </ul>
            </div>

            <!-- Checklist Task 02 -->
            <div class="p-5 bg-white rounded-3xl border border-gray-200 shadow-sm space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-800 flex items-center justify-center font-bold text-xs">02</span>
                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded">UPLOAD</span>
                </div>
                <h3 class="font-bold text-gray-900 text-sm">Task 02: Build File Upload</h3>
                <ul class="text-xs text-gray-600 space-y-1.5 pt-1">
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Form <code>multipart/form-data</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Input file <code>name="image"</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Disimpan ke <code>storage/programs/</code></li>
                </ul>
            </div>

            <!-- Checklist Task 03 -->
            <div class="p-5 bg-white rounded-3xl border border-gray-200 shadow-sm space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-xs">03</span>
                    <span class="text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded">VALIDATION</span>
                </div>
                <h3 class="font-bold text-gray-900 text-sm">Task 03: Add File Validation</h3>
                <ul class="text-xs text-gray-600 space-y-1.5 pt-1">
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Tolak request tanpa file (<code>required</code>)</li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Tolak file selain gambar (<code>image</code>)</li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Tolak ukuran &gt; 2048 KB (<code>max:2048</code>)</li>
                </ul>
            </div>

            <!-- Checklist Task 04 -->
            <div class="p-5 bg-white rounded-3xl border border-gray-200 shadow-sm space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs">04</span>
                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">DISPLAY</span>
                </div>
                <h3 class="font-bold text-gray-900 text-sm">Task 04: Display Uploaded Image</h3>
                <ul class="text-xs text-gray-600 space-y-1.5 pt-1">
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Ambil path <code>image</code> dari database</li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Render via URL publik <code>storage/</code></li>
                    <li class="flex items-center gap-1.5 text-emerald-700">✓ Terintegrasi di tabel CRUD &amp; edit</li>
                </ul>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-gray-400 py-6 border-t border-gray-800 text-xs text-center">
        <div class="max-w-7xl mx-auto px-4">
            <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($name) ?>. Pertemuan 12 - Web Programming: File Upload, Validation &amp; Storage Display terintegrasi pada Program Management.</p>
        </div>
    </footer>

    <!-- SCRIPT RUNNER UNTUK PREVIEW UPLOAD & JWT API TESTER -->
    <script>
        function previewSelectedImage(input, previewContainerId) {
            const container = document.getElementById(previewContainerId);
            if (!container) return;

            const imgEl  = container.querySelector('img');
            const metaEl = container.querySelector('.file-meta');

            if (input.files && input.files[0]) {
                const file = input.files[0];
                const sizeKb = (file.size / 1024).toFixed(1);
                metaEl.textContent = `${file.name} (${sizeKb} KB, ${file.type || 'unknown'})`;

                if (file.type && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        imgEl.src = e.target.result;
                        imgEl.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                } else {
                    imgEl.src = '';
                    imgEl.classList.add('hidden');
                }
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
            }
        }
        // State Global JWT Token
        let currentJwtToken = null;

        function updateJwtUI() {
            const badgeEl   = document.getElementById('jwt-badge-status');
            const previewEl = document.getElementById('jwt-active-token-preview');
            const copyBtn   = document.getElementById('btn-copy-token');

            if (currentJwtToken) {
                badgeEl.className = "px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 font-mono font-bold whitespace-nowrap";
                badgeEl.innerHTML = "🔓 Logged in (Bearer Token Active)";
                previewEl.className = "text-emerald-400 font-bold";
                previewEl.textContent = currentJwtToken.substring(0, 24) + "..." + currentJwtToken.substring(currentJwtToken.length - 12);
                copyBtn.disabled = false;
            } else {
                badgeEl.className = "px-2.5 py-1 rounded-lg bg-rose-500/20 text-rose-400 border border-rose-500/30 font-mono font-bold whitespace-nowrap";
                badgeEl.innerHTML = "🔒 Belum Login (Tanpa Token)";
                previewEl.className = "text-gray-300 italic";
                previewEl.textContent = "None";
                copyBtn.disabled = true;
            }
        }

        function copyCurrentJwtToken() {
            if (!currentJwtToken) {
                alert("Belum ada token JWT. Silakan jalankan Step 01 LOGIN terlebih dahulu!");
                return;
            }
            navigator.clipboard.writeText(currentJwtToken).then(() => {
                alert("✓ Access Token JWT berhasil disalin ke clipboard!");
            }).catch(() => {
                prompt("Salin token JWT berikut:", currentJwtToken);
            });
        }

        function clearCurrentJwtToken() {
            currentJwtToken = null;
            updateJwtUI();
            const outputEl = document.getElementById('api-output');
            const pillEl   = document.getElementById('api-status-pill');
            pillEl.className = "px-3 py-1 rounded-full bg-gray-800 text-gray-300 border border-gray-700 text-xs font-mono font-bold";
            pillEl.textContent = "Token Cleared";
            outputEl.className = "text-gray-400 whitespace-pre-wrap";
            outputEl.textContent = "// Token JWT telah dihapus. Request berikutnya ke /api/programs tanpa token akan mengembalikan 401 Unauthorized.";
        }

        async function runJwtTest(scenario) {
            const outputEl  = document.getElementById('api-output');
            const pillEl    = document.getElementById('api-status-pill');
            const timingEl  = document.getElementById('api-timing');
            const reqInfoEl = document.getElementById('api-request-info');

            pillEl.className = "px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/40 text-xs font-mono font-bold animate-pulse";
            pillEl.textContent = "Processing...";

            const startTime = performance.now();
            let url = "api/programs.php";
            let options = {
                headers: {
                    'Content-Type': 'application/json'
                }
            };

            try {
                // ==============================================================
                // STEP 01: LOGIN (POST /api/login)
                // ==============================================================
                if (scenario === '01_LOGIN') {
                    url = "api/login.php";
                    reqInfoEl.textContent = "POST /api/login.php [user@example.com : password]";
                    options.method = 'POST';
                    options.body = JSON.stringify({
                        email: "user@example.com",
                        password: "password"
                    });
                }
                // ==============================================================
                // STEP 02: COPY TOKEN (SIMULASI POSTMAN COPY TOKEN)
                // ==============================================================
                else if (scenario === '02_COPY_TOKEN') {
                    if (!currentJwtToken) {
                        // Jika belum login, jalankan login otomatis terlebih dahulu
                        const loginResp = await fetch("api/login.php", {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ email: "user@example.com", password: "password" })
                        });
                        const loginData = await loginResp.json();
                        currentJwtToken = loginData.access_token;
                    }

                    updateJwtUI();
                    copyCurrentJwtToken();

                    const duration = Math.round(performance.now() - startTime);
                    timingEl.textContent = `Latency: ${duration} ms`;
                    pillEl.className = "px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 text-xs font-mono font-bold";
                    pillEl.textContent = "Token Copied";
                    reqInfoEl.textContent = "Authorization: Bearer <token>";
                    outputEl.className = "text-emerald-400 whitespace-pre-wrap";
                    outputEl.textContent = JSON.stringify({
                        status: "SUCCESS_COPY_TOKEN",
                        message: "Token berhasil disalin dan siap digunakan untuk request terproteksi.",
                        token_type: "bearer",
                        access_token: currentJwtToken
                    }, null, 4);
                    return;
                }
                // ==============================================================
                // STEP 03: GET /api/programs WITH TOKEN (200 OK SUCCESS)
                // ==============================================================
                else if (scenario === '03_GET_WITH_TOKEN') {
                    // Pastikan token tersedia
                    if (!currentJwtToken) {
                        const loginResp = await fetch("api/login.php", {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ email: "user@example.com", password: "password" })
                        });
                        const loginData = await loginResp.json();
                        currentJwtToken = loginData.access_token;
                        updateJwtUI();
                    }

                    url = "api/programs.php";
                    reqInfoEl.textContent = "GET /api/programs.php [Authorization: Bearer <token>]";
                    options.method = 'GET';
                    options.headers['Authorization'] = 'Bearer ' + currentJwtToken;
                }
                // ==============================================================
                // STEP 04: REMOVE TOKEN (GET /api/programs TANPA TOKEN -> 401 UNAUTHORIZED)
                // ==============================================================
                else if (scenario === '04_REMOVE_TOKEN') {
                    url = "api/programs.php";
                    reqInfoEl.textContent = "GET /api/programs.php [Authorization: (tidak ada)]";
                    options.method = 'GET';
                    // Tanpa header Authorization sama sekali!
                }
                // ==============================================================
                // STEP 05: INVALID TOKEN (GET /api/programs DENGAN INVALID TOKEN -> 401 TOKEN INVALID)
                // ==============================================================
                else if (scenario === '05_INVALID_TOKEN') {
                    url = "api/programs.php";
                    reqInfoEl.textContent = "GET /api/programs.php [Authorization: Bearer invalidtoken]";
                    options.method = 'GET';
                    options.headers['Authorization'] = 'Bearer invalidtoken';
                }
                // ==============================================================
                // PENGUJIAN TAMBAHAN TASK 01: PASSWORD SALAH
                // ==============================================================
                else if (scenario === 'LOGIN_WRONG_PASSWORD') {
                    url = "api/login.php";
                    reqInfoEl.textContent = "POST /api/login.php [user@example.com : passwordsalah123]";
                    options.method = 'POST';
                    options.body = JSON.stringify({
                        email: "user@example.com",
                        password: "passwordsalah123"
                    });
                }
                // ==============================================================
                // PENGUJIAN TAMBAHAN TASK 01: USER TIDAK DITEMUKAN
                // ==============================================================
                else if (scenario === 'LOGIN_USER_NOT_FOUND') {
                    url = "api/login.php";
                    reqInfoEl.textContent = "POST /api/login.php [unknown@example.com : password]";
                    options.method = 'POST';
                    options.body = JSON.stringify({
                        email: "unknown@example.com",
                        password: "password"
                    });
                }
                // ==============================================================
                // PENGUJIAN TAMBAHAN TASK 02: POST PROGRAM + UPLOAD IMAGE DENGAN TOKEN
                // ==============================================================
                else if (scenario === 'POST_WITH_TOKEN') {
                    if (!currentJwtToken) {
                        const loginResp = await fetch("api/login.php", {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ email: "user@example.com", password: "password" })
                        });
                        const loginData = await loginResp.json();
                        currentJwtToken = loginData.access_token;
                        updateJwtUI();
                    }

                    // Bangun file gambar PNG 1x1 valid via canvas untuk uji multipart/form-data
                    const sampleBlob = await new Promise((resolve) => {
                        const canvas = document.createElement('canvas');
                        canvas.width = 64;
                        canvas.height = 64;
                        const ctx = canvas.getContext('2d');
                        ctx.fillStyle = '#4f46e5';
                        ctx.fillRect(0, 0, 64, 64);
                        ctx.fillStyle = '#ffffff';
                        ctx.font = 'bold 14px sans-serif';
                        ctx.fillText('IMG', 18, 37);
                        canvas.toBlob(resolve, 'image/png');
                    });

                    const formData = new FormData();
                    formData.append('nama', "Program Upload #" + Math.floor(Math.random() * 900 + 100));
                    formData.append('deskripsi', "Program dibuat via API multipart/form-data beserta upload gambar.");
                    formData.append('image', sampleBlob, 'sample-program.png');

                    url = "api/programs.php";
                    reqInfoEl.textContent = "POST /api/programs.php [multipart/form-data + Bearer <token>]";
                    options.method = 'POST';
                    options.headers = { 'Authorization': 'Bearer ' + currentJwtToken };
                    options.body = formData;
                }
                // ==============================================================
                // PENGUJIAN TAMBAHAN TASK 02: POST PROGRAM TANPA TOKEN
                // ==============================================================
                else if (scenario === 'POST_WITHOUT_TOKEN') {
                    url = "api/programs.php";
                    reqInfoEl.textContent = "POST /api/programs.php [Authorization: (tidak ada)]";
                    options.method = 'POST';
                    options.body = JSON.stringify({
                        nama: "Program Ilegal",
                        deskripsi: "Mencoba membuat program tanpa otorisasi token."
                    });
                }

                // Eksekusi HTTP Request
                const response = await fetch(url, options);
                const duration = Math.round(performance.now() - startTime);
                const result   = await response.json();

                timingEl.textContent = `Latency: ${duration} ms`;

                // Jika scenario 01_LOGIN sukses, simpan token otomatis
                if (scenario === '01_LOGIN' && response.status === 200 && result.access_token) {
                    currentJwtToken = result.access_token;
                    updateJwtUI();
                }

                // Format Tampilan Status Sesuai Kode HTTP
                if (response.status === 200 || response.status === 201) {
                    pillEl.className = "px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 text-xs font-mono font-bold";
                    pillEl.textContent = `HTTP ${response.status} OK`;
                    outputEl.className = "text-emerald-400 whitespace-pre-wrap";
                } else if (response.status === 401) {
                    pillEl.className = "px-3 py-1 rounded-full bg-rose-500/20 text-rose-400 border border-rose-500/40 text-xs font-mono font-bold";
                    pillEl.textContent = "HTTP 401 Unauthorized";
                    outputEl.className = "text-rose-400 whitespace-pre-wrap";
                } else if (response.status === 422) {
                    pillEl.className = "px-3 py-1 rounded-full bg-amber-500/20 text-amber-400 border border-amber-500/40 text-xs font-mono font-bold";
                    pillEl.textContent = "HTTP 422 Unprocessable Entity";
                    outputEl.className = "text-amber-300 whitespace-pre-wrap";
                } else {
                    pillEl.className = "px-3 py-1 rounded-full bg-gray-700 text-gray-300 border border-gray-600 text-xs font-mono font-bold";
                    pillEl.textContent = `HTTP ${response.status}`;
                    outputEl.className = "text-gray-300 whitespace-pre-wrap";
                }

                outputEl.textContent = JSON.stringify(result, null, 4);

            } catch (err) {
                pillEl.className = "px-3 py-1 rounded-full bg-rose-500/20 text-rose-400 border border-rose-500/40 text-xs font-mono font-bold";
                pillEl.textContent = "Network Error";
                outputEl.textContent = "Error: " + err.message;
            }
        }

        // Inisialisasi status UI saat pertama kali load
        updateJwtUI();
    </script>

</body>
</html>
