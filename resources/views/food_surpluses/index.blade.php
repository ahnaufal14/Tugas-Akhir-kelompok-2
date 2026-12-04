<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Food Surpluses</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Manajemen Stok Makanan</p>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Daftar Food Surpluses</h1>
                <p class="text-sm text-slate-500 mt-1">Pantau ketersediaan, lokasi, batas waktu, dan status makanan surplus.</p>
            </div>
            <a href="{{ route('food-surpluses.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition">
                <span>+ Tambah Data</span>
            </a>
        </div>

        {{-- Alert Sukses --}}
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Ringkasan Singkat --}}
        @php
            $totalItems = isset($surpluses) ?$surpluses->count() : 0;
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="rounded-xl bg-white p-4 border border-slate-200/80 shadow-xs">
                <span class="text-xs font-medium text-slate-500">Total Entri Tercatat</span>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalItems }}</p>
            </div>
            <div class="rounded-xl bg-white p-4 border border-slate-200/80 shadow-xs">
                <span class="text-xs font-medium text-slate-500">Mode Tampilan</span>
                <p class="text-sm font-semibold text-slate-700 mt-2">Dashboard Operasional</p>
            </div>
            <div class="rounded-xl bg-white p-4 border border-slate-200/80 shadow-xs">
                <span class="text-xs font-medium text-slate-500">Status Sistem</span>
                <p class="text-sm font-semibold text-emerald-600 mt-2">Aktif & Terhubung</p>
            </div>
        </div>

        {{-- Tabel Data --}}
        <div class="overflow-hidden rounded-xl bg-white border border-slate-200/80 shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50/90 text-xs