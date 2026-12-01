@extends('layouts.app')

@section('title', 'Daftar Program Chileorent')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-md border border-indigo-100">
                Task 03: Program Management
            </span>
            <h1 class="text-2xl sm:text-3xl font-black text-gray-900 mt-2">
                Program Chileorent
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                Data di bawah ini dikelola langsung dari database melalui <strong>Eloquent ORM</strong> (bukan hard-code di HTML).
            </p>
        </div>

        <div class="shrink-0">
            <a href="{{ route('programs.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs sm:text-sm shadow-md transition">
                <span>+</span>
                <span>Tambah Program</span>
            </a>
        </div>
    </div>

    <!-- Tabel Program CRUD Sesuai Slide Task 03 -->
    <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-700">
                <thead class="bg-gray-50 text-xs font-bold uppercase text-gray-500 border-b border-gray-200">
                    <tr>
                        <th scope="col" class="px-6 py-4 w-16 text-center">No</th>
                        <th scope="col" class="px-6 py-4 w-28">Gambar</th>
                        <th scope="col" class="px-6 py-4 w-1/4">Nama Program</th>
                        <th scope="col" class="px-6 py-4">Deskripsi</th>
                        <th scope="col" class="px-6 py-4 w-44 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($programs as $index => $program)
                        <tr class="hover:bg-gray-50/80 transition">
                            <td class="px-6 py-4 text-center font-bold text-gray-400 font-mono text-xs">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4">
                                @if ($program->image)
                                    <img src="{{ asset('storage/' . $program->image) }}"
                                         alt="{{ $program->nama }}"
                                         class="w-16 h-16 object-cover rounded-xl border border-gray-200 shadow-sm">
                                @else
                                    <span class="inline-block px-2.5 py-1 rounded-lg bg-gray-100 text-gray-400 text-[11px]">
                                        Belum ada
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-900">
                                {{ $program->nama }}
                            </td>
                            <td class="px-6 py-4 text-xs sm:text-sm text-gray-600 leading-relaxed">
                                {{ $program->deskripsi }}
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <!-- Tombol Edit -->
                                    <a href="{{ route('programs.edit', $program->id) }}"
                                       class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition">
                                        Edit
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('programs.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus program ini dari database?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">
                                <div class="space-y-2">
                                    <p class="text-3xl">📭</p>
                                    <p class="font-bold text-gray-700">Belum ada data program di database.</p>
                                    <p class="text-xs text-gray-400">Klik tombol <strong>+ Tambah Program</strong> untuk menambahkan data baru.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
            <span>Total program terdaftar di database: <strong>{{ count($programs) }}</strong></span>
            <span class="font-mono text-emerald-600 font-bold">✓ Eloquent: Program::all()</span>
        </div>
    </div>

</div>
@endsection
