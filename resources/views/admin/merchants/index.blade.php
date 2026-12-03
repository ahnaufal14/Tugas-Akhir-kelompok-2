
<x-app-layout>
    <div class="min-h-screen bg-[#f5f7f2] py-10">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-8">
                <p class="text-sm font-bold uppercase tracking-widest text-emerald-700">
                    FoodSave Platform — Administrator
                </p>

                <h1 class="mt-2 text-3xl font-extrabold text-gray-800">
                    Verifikasi Merchant
                </h1>

                <p class="mt-2 text-gray-500">
                    Periksa dan kelola pendaftaran mitra usaha FoodSave.
                </p>
            </div>

            <!-- Notifikasi -->
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Statistik -->
            <div class="mb-6 grid gap-5 sm:grid-cols-3">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Total Merchant</p>
                    <p class="mt-2 text-3xl font-extrabold text-gray-800">
                        {{ $merchants->count() }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Menunggu Verifikasi</p>
                    <p class="mt-2 text-3xl font-extrabold text-amber-600">
                        {{ $merchants->where('status_verifikasi', 'pending')->count() }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Terverifikasi</p>
                    <p class="mt-2 text-3xl font-extrabold text-emerald-700">
                        {{ $merchants->where('status_verifikasi', 'verified')->count() }}
                    </p>
                </div>
            </div>

            <!-- Tabel Merchant -->
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-5">
                    <h2 class="text-lg font-bold text-gray-800">
                        Daftar Pendaftaran Merchant
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Seluruh merchant yang mendaftar pada platform FoodSave.
                    </p>
                </div>

                @if ($merchants->isEmpty())
                    <div class="px-6 py-16 text-center">
                        <div class="text-5xl">🍃</div>

                        <h3 class="mt-4 text-lg font-bold text-gray-800">
                            Belum Ada Pendaftaran
                        </h3>

                        <p class="mt-2 text-sm text-gray-500">
                            Belum ada merchant yang mendaftarkan usahanya.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                                <tr>
                                    <th class="px-6 py-4">Nama Usaha</th>
                                    <th class="px-6 py-4">Pemilik</th>
                                    <th class="px-6 py-4">Jenis Usaha</th>
                                    <th class="px-6 py-4">Telepon</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                @foreach ($merchants as $merchant)
                                    <tr class="transition hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-gray-800">
                                                {{ $merchant->nama_usaha }}
                                            </p>
                                            <p class="mt-1 text-xs text-gray-500">
                                                {{ Str::limit($merchant->alamat, 40) }}
                                            </p>
                                        </td>

                                        <td class="px-6 py-4">
                                            <p class="font-medium text-gray-800">
                                                {{ $merchant->user->name ?? 'Tidak tersedia' }}
                                            </p>
                                            <p class="mt-1 text-xs text-gray-500">
                                                {{ $merchant->user->email ?? '-' }}
                                            </p>
                                        </td>

                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $merchant->jenis_usaha }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $merchant->no_telepon }}
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($merchant->status_verifikasi === 'verified')
                                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                    Terverifikasi
                                                </span>
                                            @elseif ($merchant->status_verifikasi === 'rejected')
                                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                                    Ditolak
                                                </span>
                                            @else
                                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                                    Menunggu
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($merchant->status_verifikasi === 'pending')
                                                <div class="flex justify-end gap-3">
                                                    <form action="{{ route('admin.merchants.approve', $merchant->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Setujui pendaftaran merchant ini?')">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                                class="font-semibold text-emerald-700 hover:underline">
                                                            Setujui
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('admin.merchants.reject', $merchant->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Tolak pendaftaran merchant ini?')">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                                class="font-semibold text-red-600 hover:underline">
                                                            Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <p class="text-right text-xs text-gray-400">
                                                    Sudah diproses
                                                </p>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
