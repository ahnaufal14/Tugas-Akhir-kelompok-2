
<x-app-layout>
    <div class="min-h-screen bg-[#F1F5F2]">

        <!-- HERO -->
        <section class="relative overflow-hidden bg-[#153D32]">
            <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full bg-emerald-400/10"></div>
            <div class="absolute -bottom-32 right-1/3 h-64 w-64 rounded-full bg-emerald-300/10"></div>

            <div class="relative mx-auto max-w-7xl px-6 py-10 lg:px-8 lg:py-14">
                <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
                    <div>
                        <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-4 py-2 text-xs font-bold tracking-widest text-emerald-200">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            FOODSAVE PLATFORM
                        </div>

                        <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                            Dashboard
                        </h1>

                        <p class="mt-3 text-emerald-100">
                            Selamat datang kembali,
                            <span class="font-bold text-white">{{ Auth::user()->name }}</span>!
                        </p>

                        <p class="mt-2 text-sm text-emerald-100/70">
                            Mari bersama membangun gerakan penyelamatan makanan.
                        </p>
                    </div>

                    <a href="{{ route('merchants.create') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-400 px-6 py-3 font-bold text-emerald-950 shadow-lg transition hover:bg-emerald-300">
                        <span class="text-xl">+</span>
                        Daftarkan Merchant
                    </a>
                </div>
            </div>
        </section>

        <main class="mx-auto max-w-7xl px-6 py-8 lg:px-8">

            <!-- WELCOME BANNER -->
            <section class="mb-9 overflow-hidden rounded-3xl bg-white shadow-sm">
                <div class="grid items-center gap-6 p-7 sm:p-9 md:grid-cols-5">
                    <div class="md:col-span-3">
                        <span class="text-xs font-extrabold uppercase tracking-widest text-emerald-700">
                            Bersama FoodSave
                        </span>

                        <h2 class="mt-3 text-2xl font-extrabold leading-tight text-gray-800 sm:text-3xl">
                            Selamatkan Makanan,<br>
                            Bagikan Harapan.
                        </h2>

                        <p class="mt-4 max-w-xl text-sm leading-7 text-gray-500">
                            Jadilah bagian dari gerakan mengurangi pemborosan makanan
                            dan membantu masyarakat mendapatkan akses pangan yang lebih baik.
                        </p>

                        <a href="{{ route('merchants.index') }}"
                           class="mt-5 inline-flex items-center gap-2 font-bold text-emerald-700 hover:text-emerald-900">
                            Jelajahi Merchant
                            <span>→</span>
                        </a>
                    </div>

                    <div class="flex justify-center md:col-span-2">
                        <div class="flex h-40 w-40 items-center justify-center rounded-full bg-emerald-50">
                            <div class="flex h-28 w-28 items-center justify-center rounded-full bg-emerald-100">
                                <svg class="h-16 w-16 text-emerald-700" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="1.5"
                                          d="M12 21c-4-2-7-6-7-11 5 0 9 2 11 6 1-5 4-8 7-9-1 8-4 13-11 14zm0 0v-7"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- STATISTICS -->
            <section class="mb-9">
                <div class="mb-5">
                    <h2 class="text-xl font-extrabold text-gray-800">
                        Ringkasan Platform
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Informasi pendaftaran merchant FoodSave.
                    </p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    <!-- TOTAL MERCHANT -->
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-500">Total Merchant</p>
                                <p class="mt-3 text-4xl font-extrabold text-gray-800">
                                    {{ $totalMerchants }}
                                </p>
                            </div>
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="1.8"
                                          d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-gray-400">Seluruh usaha yang terdaftar</p>
                    </div>

                    <!-- PENDING -->
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-500">Menunggu Verifikasi</p>
                                <p class="mt-3 text-4xl font-extrabold text-amber-600">
                                    {{ $pendingMerchants }}
                                </p>
                            </div>
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-100 text-amber-600">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                                    <path stroke-linecap="round" stroke-width="1.8"
                                          d="M12 7v5l3 2"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-gray-400">Menunggu pemeriksaan admin</p>
                    </div>

                    <!-- VERIFIED -->
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md sm:col-span-2 lg:col-span-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-500">Terverifikasi</p>
                                <p class="mt-3 text-4xl font-extrabold text-emerald-700">
                                    {{ $verifiedMerchants }}
                                </p>
                            </div>
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="1.8"
                                          d="M9 12l2 2 4-4m5-1a8 8 0 11-16 0 8 8 0 0116 0z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-gray-400">Merchant yang telah disetujui</p>
                    </div>

                </div>
            </section>

            <!-- MAIN MENU -->
            <section class="mb-9">
                <div class="mb-5">
                    <h2 class="text-xl font-extrabold text-gray-800">Menu Utama</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Akses fitur FoodSave dengan mudah.
                    </p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    <a href="{{ route('merchants.index') }}"
                       class="group rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700 transition group-hover:bg-emerald-700 group-hover:text-white">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                            </svg>
                        </div>

                        <h3 class="mt-5 font-extrabold text-gray-800">Data Merchant</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Lihat informasi usaha yang terdaftar di platform FoodSave.
                        </p>
                        <p class="mt-5 text-sm font-bold text-emerald-700">
                            Buka Data Merchant →
                        </p>
                    </a>

                    <a href="{{ route('merchants.create') }}"
                       class="group rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-100 text-amber-600 transition group-hover:bg-amber-500 group-hover:text-white">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M12 5v14m-7-7h14"/>
                            </svg>
                        </div>

                        <h3 class="mt-5 font-extrabold text-gray-800">Tambah Merchant</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Daftarkan usaha baru untuk bergabung menjadi mitra FoodSave.
                        </p>
                        <p class="mt-5 text-sm font-bold text-emerald-700">
                            Daftarkan Usaha →
                        </p>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="group rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-100 text-sky-700 transition group-hover:bg-sky-600 group-hover:text-white">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="4" stroke-width="1.8"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M5 21v-2a7 7 0 0114 0v2"/>
                            </svg>
                        </div>

                        <h3 class="mt-5 font-extrabold text-gray-800">Profil Akun</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Periksa dan perbarui informasi akun pengguna.
                        </p>
                        <p class="mt-5 text-sm font-bold text-emerald-700">
                            Kelola Profil →
                        </p>
                    </a>

                </div>
            </section>

            <!-- LATEST MERCHANTS -->
            <section class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm">

                <div class="flex flex-col justify-between gap-3 border-b border-gray-100 px-6 py-6 sm:flex-row sm:items-center sm:px-8">
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-800">
                            Merchant Terbaru
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Usaha yang terakhir didaftarkan ke FoodSave.
                        </p>
                    </div>

                    <a href="{{ route('merchants.index') }}"
                       class="text-sm font-bold text-emerald-700 hover:text-emerald-900">
                        Lihat Semua →
                    </a>
                </div>

                @if ($merchants->isEmpty())
                    <div class="px-6 py-14 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                            </svg>
                        </div>

                        <h3 class="mt-4 font-bold text-gray-800">Belum Ada Merchant</h3>
                        <p class="mt-2 text-sm text-gray-500">
                            Jadilah yang pertama mendaftarkan usaha.
                        </p>

                        <a href="{{ route('merchants.create') }}"
                           class="mt-5 inline-flex rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-800">
                            Daftarkan Merchant
                        </a>
                    </div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach ($merchants->take(5) as $merchant)
                            <div class="flex flex-col justify-between gap-4 px-6 py-5 sm:flex-row sm:items-center sm:px-8">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 font-extrabold text-emerald-800">
                                        {{ strtoupper(substr($merchant->nama_usaha, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-bold text-gray-800">
                                            {{ $merchant->nama_usaha }}
                                        </p>
                                        <p class="mt-1 text-sm text-gray-500">
                                            {{ $merchant->jenis_usaha }}
                                        </p>
                                    </div>
                                </div>

                                <div>
                                    @if ($merchant->status_verifikasi === 'verified')
                                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-4 py-2 text-xs font-bold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Terverifikasi
                                        </span>
                                    @elseif ($merchant->status_verifikasi === 'rejected')
                                        <span class="inline-flex items-center gap-2 rounded-full bg-red-100 px-4 py-2 text-xs font-bold text-red-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-4 py-2 text-xs font-bold text-amber-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Menunggu Verifikasi
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- FOOTER -->
            <footer class="py-8 text-center text-xs text-gray-400">
                © {{ date('Y') }} FoodSave Platform · SDG 2 Zero Hunger
            </footer>

        </main>
    </div>
</x-app-layout>
