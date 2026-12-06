
<x-app-layout>
    <div class="min-h-screen bg-[#f5f7f2] py-10">
        <div class="mx-auto max-w-3xl px-6 lg:px-8">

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
                    Edit Merchant
                </h1>

                <p class="mt-2 text-gray-500">
                    Perbarui informasi usaha yang sudah terdaftar.
                </p>
            </div>

            <!-- Form -->
            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">

                <form action="{{ route('merchants.update', $merchant) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nama Usaha -->
                    <div>
                        <label for="nama_usaha"
                               class="block text-sm font-semibold text-gray-700">
                            Nama Usaha
                        </label>

                        <input type="text"
                               id="nama_usaha"
                               name="nama_usaha"
                               value="{{ old('nama_usaha', $merchant->nama_usaha) }}"
                               class="mt-2 w-full rounded-xl border-gray-300 focus:border-emerald-600 focus:ring-emerald-600"
                               required>

                        @error('nama_usaha')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Alamat -->
                    <div class="mt-5">
                        <label for="alamat"
                               class="block text-sm font-semibold text-gray-700">
                            Alamat Usaha
                        </label>

                        <textarea id="alamat"
                                  name="alamat"
                                  rows="4"
                                  class="mt-2 w-full rounded-xl border-gray-300 focus:border-emerald-600 focus:ring-emerald-600"
                                  required>{{ old('alamat', $merchant->alamat) }}</textarea>

                        @error('alamat')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jenis Usaha -->
                    <div class="mt-5">
                        <label for="jenis_usaha"
                               class="block text-sm font-semibold text-gray-700">
                            Jenis Usaha
                        </label>

                        <select id="jenis_usaha"
                                name="jenis_usaha"
                                class="mt-2 w-full rounded-xl border-gray-300 focus:border-emerald-600 focus:ring-emerald-600"
                                required>

                            <option value="">Pilih jenis usaha</option>

                            @foreach (['Restoran', 'Rumah Makan', 'Toko Roti', 'Katering', 'Supermarket', 'Lainnya'] as $jenis)
                                <option value="{{ $jenis }}"
                                    {{ old('jenis_usaha', $merchant->jenis_usaha) == $jenis ? 'selected' : '' }}>
                                    {{ $jenis }}
                                </option>
                            @endforeach

                        </select>

                        @error('jenis_usaha')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nomor Telepon -->
                    <div class="mt-5">
                        <label for="no_telepon"
                               class="block text-sm font-semibold text-gray-700">
                            Nomor Telepon
                        </label>

                        <input type="tel"
                               id="no_telepon"
                               name="no_telepon"
                               value="{{ old('no_telepon', $merchant->no_telepon) }}"
                               class="mt-2 w-full rounded-xl border-gray-300 focus:border-emerald-600 focus:ring-emerald-600"
                               required>

                        @error('no_telepon')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status Verifikasi -->
                    <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <p class="text-sm font-semibold text-amber-800">
                            Status Verifikasi
                        </p>
                        <p class="mt-1 text-sm text-amber-700">
                            {{ ucfirst($merchant->status_verifikasi) }}
                        </p>
                        <p class="mt-1 text-xs text-amber-700">
                            Status verifikasi tidak dapat diubah melalui formulir ini.
                        </p>
                    </div>

                    <!-- Tombol -->
                    <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                        <a href="{{ route('merchants.index') }}"
                           class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-600 hover:bg-gray-50">
                            Batal
                        </a>

                        <button type="submit"
                                class="rounded-xl bg-emerald-700 px-6 py-3 text-sm font-bold text-white transition hover:bg-emerald-800">
                            Simpan Perubahan →
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
