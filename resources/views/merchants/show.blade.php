
<x-app-layout>
    <div class="min-h-screen bg-[#f5f7f2] py-10">
        <div class="mx-auto max-w-4xl px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-8">
                <a href="{{ route('merchants.index') }}"
                   class="text-sm font-semibold text-emerald-700 hover:underline">
                    ← Kembali ke Data Merchant
                </a>

                <p class="mt-6 text-sm font-bold uppercase tracking-widest text-emerald-700">
                    FoodSave Platform
                </p>

                <h1 class="mt-2 text-3xl font-extrabold text-gray-800">
                    Detail Merchant
                </h1>

                <p class="mt-2 text-gray-500">
                    Informasi lengkap mitra usaha FoodSave.
                </p>
            </div>

            <!-- Detail Card -->
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm">

                <div class="bg-emerald-800 px-6 py-8 text-white sm:px-8">
                    <div class="flex items-center gap-4">
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white text-3xl">
                            🏪
                        </div>

                        <div>
                            <p class="text-sm text-emerald-100">
                                Nama Usaha
                            </p>
                            <h2 class="mt-1 text-2xl font-extrabold">
                                {{ $merchant->nama_usaha }}
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">

                    <div class="grid gap-6 sm:grid-cols-2">

                        <!-- Jenis Usaha -->
                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Jenis Usaha
                            </p>
                            <p class="mt-2 font-bold text-gray-800">
                                {{ $merchant->jenis_usaha }}
                            </p>
                        </div>

                        <!-- Nomor Telepon -->
                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Nomor Telepon
                            </p>
                            <p class="mt-2 font-bold text-gray-800">
                                {{ $merchant->no_telepon }}
                            </p>
                        </div>

                        <!-- Alamat -->
                        <div class="sm:col-span-2">
                            <p class="text-sm font-medium text-gray-500">
                                Alamat Usaha
                            </p>
                            <p class="mt-2 leading-7 text-gray-800">
                                {{ $merchant->alamat }}
                            </p>
                        </div>

                        <!-- Status -->
                        <div class="sm:col-span-2">
                            <p class="text-sm font-medium text-gray-500">
                                Status Verifikasi
                            </p>

                            <div class="mt-3">
                                @if ($merchant->status_verifikasi === 'verified')
                                    <span class="rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-700">
                                        ✓ Terverifikasi
                                    </span>
                                @elseif ($merchant->status_verifikasi === 'rejected')
                                    <span class="rounded-full bg-red-100 px-4 py-2 text-sm font-semibold text-red-700">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-4 py-2 text-sm font-semibold text-amber-700">
                                        Menunggu Verifikasi
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Tanggal -->
                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Tanggal Terdaftar
                            </p>
                            <p class="mt-2 font-semibold text-gray-800">
                                {{ $merchant->created_at->format('d M Y') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Terakhir Diperbarui
                            </p>
                            <p class="mt-2 font-semibold text-gray-800">
                                {{ $merchant->updated_at->format('d M Y') }}
                            </p>
                        </div>

                    </div>

                    <!-- Tombol -->
                    <div class="mt-10 flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">

                        <a href="{{ route('merchants.index') }}"
                           class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-600 hover:bg-gray-50">
                            Kembali
                        </a>

                        <a href="{{ route('merchants.edit', $merchant) }}"
                           class="rounded-xl bg-emerald-700 px-6 py-3 text-center text-sm font-bold text-white hover:bg-emerald-800">
                            Edit Merchant →
                        </a>

                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
