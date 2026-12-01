@extends('layouts.app')

@section('title', 'Tambah Program Baru')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <!-- Back Button -->
    <div>
        <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition">
            &larr; Kembali ke Daftar Program
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-sm space-y-6">
        <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-100">
                CRUD: CREATE
            </span>
            <h1 class="text-2xl font-black text-gray-900 mt-2">
                Tambah Program Chileorent
            </h1>
            <p class="text-xs text-gray-500 mt-1">
                Data yang diinputkan akan disimpan ke database melalui <code>Program::create()</code>.
            </p>
        </div>

        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                <p class="font-bold">Terjadi kesalahan input:</p>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('programs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Nama Program -->
            <div>
                <label for="nama" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Nama Program <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       id="nama"
                       name="nama"
                       value="{{ old('nama') }}"
                       placeholder="Contoh: Konsinyasi Titip Sewa Kostum / Prioritas Frieren"
                       required
                       class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none transition">
                @error('nama')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi Program -->
            <div>
                <label for="deskripsi" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Deskripsi Program <span class="text-rose-500">*</span>
                </label>
                <textarea id="deskripsi"
                          name="deskripsi"
                          rows="4"
                          placeholder="Jelaskan tujuan, sasaran, atau rincian program ini..."
                          required
                          class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none transition">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload Gambar Program (Task 02 & Task 03) -->
            <div>
                <label for="image" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Gambar Program <span class="text-rose-500">*</span>
                </label>
                <input type="file"
                       id="image"
                       name="image"
                       accept="image/*"
                       class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-xl bg-gray-50 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                <p class="mt-1 text-[11px] text-gray-400">
                    Format harus gambar (JPG, JPEG, PNG, GIF, WEBP) dengan ukuran maksimal 2048 KB (2 MB).
                </p>
                @error('image')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Aksi Sesuai Slide (Simpan) -->
            <div class="pt-4 flex items-center justify-end gap-3 border-t border-gray-100">
                <a href="{{ route('programs.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-300 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-md transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
