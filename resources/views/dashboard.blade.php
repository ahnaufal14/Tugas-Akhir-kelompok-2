
<x-app-layout>
    <div class="min-h-screen bg-[#f5f7f2] py-10">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            <!-- Header Dashboard -->
            <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div>
                    <p class="text-sm font-bold uppercase tracking-widest text-emerald-700">
                        FoodSave Platform
                    </p>

                    <h1 class="mt-2 text-3xl font-extrabold text-gray-800">
                        Dashboard
                    </h1>

                    <p class="mt-2 text-gray-500">
                        Selamat datang kembali, {{ Auth::user()->name }}!
                    </p>
                </div>

                <a href="{{ route('merchants.create') }}"
                   class="rounded-xl bg-emerald-700 px-6 py-3 text-center font-bold text-white shadow-sm transition hover:bg-emerald-800">
                    + Daftarkan Merchant
                </a>
            </div>

            <!-- Banner -->
            <div class="mb-8 overflow-hidden rounded-2xl bg-emerald-900 p-7 text-white sm:p-9">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold tracking-wide text-emerald-200">
                        BERSAMA FOODSave
                    </p>

                    <h2 class="mt-3 text-2xl font-extrabold leading-tight sm:text-3xl">
                        Selamatkan Makanan,<br>
                        Bagikan Harapan.
                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-100">
                        Jadilah bagian dari gerakan mengurangi pemborosan makanan
                        dan membantu masyarakat mendapatkan akses pangan.
                    </p>
                </div>
            </div>

            <!-- Statistik Merchant -->
            <div class="mb-8">
                <h2 class="mb-4 text-lg font-bold text-gray-800">
                    Ringkasan Merchant
                </h2>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    <div class="rounded-2xl bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500">
                                Total Merchant
                            </p>
                            <span class="text-2xl">🏪</span>
                        </div>

                        <p class="mt-4 text-3xl font-extrabold text-gray-800">
                            {{ $totalMerchants }}
                        </p>

                        <p class="mt-2 text-sm text-gray-500">
                            Usaha yang terdaftar
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500">
                                Menunggu Verifikasi
                            </p>
                            <span class="text-2xl">⏳</span>
                        </div>

                        <p class="mt-4 text-3xl font-extrabold text-amber-600">
                            {{ $pendingMerchants }}
                        </p>

                        <p class="mt-2 text-sm text-gray-500">
                            Menunggu pemeriksaan admin
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500">
                                Terverifikasi
                            </p>
                            <span class="text-2xl">✓</span>
                        </div>

                        <p class="mt-4 text-3xl font-extrabold text-emerald-700">
                            {{ $verifiedMerchants }}
                        </p>

                        <p class="mt-2 text-sm text-gray-500">
                            Merchant yang telah disetujui
                        </p>
                    </div>

                </div>
            </div>

            <!-- Menu Utama -->
            <div class="mb-8">
                <h2 class="mb-4 text-lg font-bold text-gray-800">
                    Menu Utama
                </h2>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    <a href="{{ route('merchants.index') }}"
                       class="rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="text-3xl">🏪</div>
                        <h3 class="mt-4 font-bold text-gray-800">
                            Data Merchant
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Lihat dan kelola informasi usaha yang terdaftar.
                        </p>
                        <p class="mt-4 text-sm font-bold text-emerald-700">
                            Buka Data Merchant →
                        </p>
                    </a>

                    <a href="{{ route('merchants.create') }}"
                       class="rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="text-3xl">➕</div>
                        <h3 class="mt-4 font-bold text-gray-800">
                            Tambah Merchant
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Daftarkan usaha baru sebagai mitra FoodSave.
                        </p>
                        <p class="mt-4 text-sm font-bold text-emerald-700">
                            Daftarkan Usaha →
                        </p>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="text-3xl">👤</div>
                        <h3 class="mt-4 font-bold text-gray-800">
                            Profil Akun
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Periksa dan perbarui informasi akun pengguna.
                        </p>
                        <p class="mt-4 text-sm font-bold text-emerald-700">
                            Kelola Profil →
                        </p>
                    </a>

                </div>
            </div>

            <!-- Merchant Terbaru -->
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                <div class="flex flex-col justify-between gap-3 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="font-bold text-gray-800">
                            Merchant Terbaru
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Daftar usaha yang terakhir didaftarkan.
                        </p>
                    </div>

                    <a href="{{ route('merchants.index') }}"
                       class="text-sm font-bold text-emerald-700 hover:underline">
                        Lihat Semua →
                    </a>
                </div>

                @if ($merchants->isEmpty())
                    <div class="px-6 py-12 text-center">
                        <div class="text-4xl">🏪</div>
                        <h3 class="mt-3 font-bold text-gray-800">
                            Belum Ada Merchant
                        </h3>
                        <p class="mt-2 text-sm text-gray-500">
                            Silakan daftarkan usaha pertamamu.
                        </p>
                    </div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach ($merchants->take(5) as $merchant)
                            <div class="flex flex-col justify-between gap-3 px-6 py-5 sm:flex-row sm:items-center">
                                <div>
                                    <p class="font-bold text-gray-800">
                                        {{ $merchant->nama_usaha }}
                                    </p>
                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $merchant->jenis_usaha }}
                                    </p>
                                </div>

                                <div>
                                    @if ($merchant->status_verifikasi === 'verified')
                                        <span class="rounded-full bg-green-100 px-3 py-2 text-xs font-semibold text-green-700">
                                            Terverifikasi
                                        </span>
                                    @elseif ($merchant->status_verifikasi === 'rejected')
                                        <span class="rounded-full bg-red-100 px-3 py-2 text-xs font-semibold text-red-700">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="rounded-full bg-amber-100 px-3 py-2 text-xs font-semibold text-amber-700">
                                            Menunggu Verifikasi
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center text-sm text-gray-400">
                FoodSave Platform · SDG 2 Zero Hunger
            </div>

        </div>
    </div>
</x-app-layout>

