@extends('layouts.app')

@section('title', $title ?? 'Dokumen')
@section('page_heading', $title ?? 'Dokumen')

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 px-6 py-5">
            <h2 class="text-base font-semibold text-slate-900 mb-1">
                Cetak Data {{ $title ?? 'Dokumen' }}
            </h2>
            <p class="text-sm text-slate-500">
                Pilih perusahaan dan project terlebih dahulu sebelum melakukan cetak PDF.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 px-6 py-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Perusahaan</label>
                    <div class="relative">
                        <select
                            class="w-full h-11 rounded-lg border border-slate-200 bg-slate-50/60 text-sm text-slate-700 px-3 pr-8 appearance-none">
                            <option>Pilih Perusahaan</option>
                        </select>
                        <span
                            class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400 text-xs">▼</span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Reference / Project</label>
                    <div class="relative">
                        <select
                            class="w-full h-11 rounded-lg border border-slate-200 bg-slate-50/60 text-sm text-slate-700 px-3 pr-8 appearance-none">
                            <option>Pilih Project</option>
                        </select>
                        <span
                            class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400 text-xs">▼</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                <button type="button"
                    class="inline-flex items-center rounded-md bg-red-600 text-white text-xs font-semibold h-9 px-4 shadow-sm hover:bg-red-700 transition">
                    Download PDF
                </button>
                <button type="button"
                    class="inline-flex items-center rounded-md bg-white text-red-700 text-xs font-semibold h-9 px-4 border border-red-200 hover:bg-red-50 transition">
                    Daftar {{ $title ?? 'Dokumen' }}
                </button>
                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center rounded-md bg-slate-100 text-slate-600 text-xs font-semibold h-9 px-4 border border-slate-200 hover:bg-slate-200 transition">
                    Kembali
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 px-6 py-5">
            <h3 class="text-sm font-semibold text-slate-900 mb-4">Daftar {{ $title ?? 'Dokumen' }}</h3>

            <div class="overflow-x-auto rounded-lg border border-slate-100">
                <table class="min-w-full text-xs">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-4 py-2 text-left font-semibold border-b border-slate-100">No</th>
                            <th class="px-4 py-2 text-left font-semibold border-b border-slate-100">No SJ</th>
                            <th class="px-4 py-2 text-left font-semibold border-b border-slate-100">Tanggal</th>
                            <th class="px-4 py-2 text-left font-semibold border-b border-slate-100">Driver</th>
                            <th class="px-4 py-2 text-left font-semibold border-b border-slate-100">No Truk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr class="bg-white">
                            <td class="px-4 py-2 text-slate-500">1</td>
                            <td class="px-4 py-2 text-slate-700">SJ-0001</td>
                            <td class="px-4 py-2 text-slate-700">10-03-2026</td>
                            <td class="px-4 py-2 text-slate-700">Nama Driver</td>
                            <td class="px-4 py-2 text-slate-700">B 1234 XX</td>
                        </tr>
                        <tr class="bg-slate-50/50">
                            <td class="px-4 py-2 text-slate-500">2</td>
                            <td class="px-4 py-2 text-slate-700">SJ-0002</td>
                            <td class="px-4 py-2 text-slate-700">10-03-2026</td>
                            <td class="px-4 py-2 text-slate-700">Driver Lain</td>
                            <td class="px-4 py-2 text-slate-700">B 5678 YY</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div
            class="bg-red-50 rounded-xl border border-dashed border-red-200 px-6 py-4 flex items-center justify-between flex-wrap gap-3">
            <div class="text-sm text-red-900">
                preview pdfnya
            </div>
            <button type="button"
                class="inline-flex items-center rounded-md bg-white text-red-700 text-xs font-semibold h-9 px-4 border border-red-200 hover:bg-red-50 transition">
                Lihat Preview
            </button>
        </div>
    </div>
@endsection