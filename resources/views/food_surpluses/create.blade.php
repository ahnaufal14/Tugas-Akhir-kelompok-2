<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Food Surplus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Manajemen Stok Makanan</p>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Tambah Food Surplus</h1>
                <p class="text-sm text-slate-500 mt-1">Lengkapi detail item surplus makanan, jumlah, batas waktu, dan lokasi penyimpanan.</p>
            </div>
            <a href="{{ route('food-surpluses.index') }}"
               class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs hover:bg-slate-50 transition">
                Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-800">
                <p class="font-semibold mb-1">Periksa kembali inputan berikut:</p>
                <p class="text-xs sm:text-sm">{{ $errors->first() }}</p>
            </div>
        @endif

        <form action="{{ route('food-surpluses.store') }}" method="POST"
              class="rounded-xl bg-white border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
            @csrf

            <div>
                <label for="title" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Nama Item <span class="text-rose-600">*</span>
                </label>
                <input type="text" id="title" name="title" value="{{ old('title') }}"
                       placeholder="Contoh: Roti Gandum / Nasi Kotak"
                       class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition"
                       required>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Deskripsi
                </label>
                <textarea id="description" name="description" rows="4"
                          placeholder="Catatan kondisi makanan, kemasan, atau detail tambahan..."
                          class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="quantity" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Jumlah <span class="text-rose-600">*</span>
                    </label>
                    <input type="number" id="quantity" name="quantity" min="1"
                           value="{{ old('quantity', 1) }}"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition"
                           required>
                </div>

                <div>
                    <label for="unit" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Satuan <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="unit" name="unit"
                           value="{{ old('unit', 'porsi') }}"
                           placeholder="Contoh: porsi, kg, pcs, box"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition"
                           required>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="expired_at" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Batas Tanggal
                    </label>
                    <input type="date" id="expired_at" name="expired_at"
                           value="{{ old('expired_at') }}"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition">
                </div>

                <div>
                    <label for="location" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Lokasi <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="location" name="location"
                           value="{{ old('location') }}"
                           placeholder="Contoh: Gudang Utama / Kedai Baswara"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition"
                           required>
                </div>
            </div>

            <div>
                <label for="status" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Status <span class="text-rose-600">*</span>
                </label>
                @php $selectedStatus = old('status', 'available'); @endphp
                <select id="status" name="status"
                        class="w-full sm:w-64 rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition">
                    <option value="available" @selected($selectedStatus === 'available')>available</option>
                    <option value="reserved" @selected($selectedStatus === 'reserved')>reserved</option>
                    <option value="claimed" @selected($selectedStatus === 'claimed')>claimed</option>
                    <option value="expired" @selected($selectedStatus === 'expired')>expired</option>
                </select>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('food-surpluses.index') }}"
                   class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Kembali
                </a>
                <button type="submit"
                        class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 transition cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</body>
</html>