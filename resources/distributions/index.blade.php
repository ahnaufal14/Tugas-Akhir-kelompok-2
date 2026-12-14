<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Bukti Penyaluran
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="text-green-600">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="font-semibold mb-3">Klaim disetujui, menunggu bukti penyaluran</h3>

                <table class="w-full border-collapse border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-3">Nama Makanan</th>
                            <th class="border p-3">Jumlah</th>
                            <th class="border p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pendingClaims as $claim)
                            <tr>
                                <td class="border p-3">{{ $claim->foodSurplus->title ?? '-' }}</td>
                                <td class="border p-3">{{ $claim->jumlah_klaim }}</td>
                                <td class="border p-3">
                                    <a href="{{ route('distributions.create', $claim) }}"
                                       class="text-blue-600 underline">Upload Bukti</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="border p-3 text-center">Tidak ada klaim yang menunggu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="font-semibold mb-3">Riwayat Penyaluran</h3>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-3">No</th>
                                <th class="border p-3">Nama Makanan</th>
                                <th class="border p-3">Penerima Akhir</th>
                                <th class="border p-3">Tanggal</th>
                                <th class="border p-3">Status</th>
                                <th class="border p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($distributions as $distribution)
                                <tr>
                                    <td class="border p-3">{{ $distributions->firstItem() + $loop->index }}</td>
                                    <td class="border p-3">{{ $distribution->claim->foodSurplus->title ?? '-' }}</td>
                                    <td class="border p-3">{{ $distribution->penerima_akhir }}</td>
                                    <td class="border p-3">{{ $distribution->tanggal_penyaluran->format('d-m-Y') }}</td>
                                    <td class="border p-3">{{ $distribution->isCompleted() ? 'Selesai' : 'Menunggu konfirmasi' }}</td>
                                    <td class="border p-3">
                                        <a href="{{ route('distributions.show', $distribution) }}"
                                           class="text-blue-600 underline">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="border p-3 text-center">Belum ada bukti penyaluran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $distributions->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
