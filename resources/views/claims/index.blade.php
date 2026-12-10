
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Klaim Makanan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if (session('success'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                <a href="{{ route('claims.create') }}"
                   class="inline-block bg-blue-600 text-white px-4 py-2 rounded mb-4">
                    Ajukan Klaim
                </a>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-3">No</th>
                                <th class="border p-3">Nama Makanan</th>
                                <th class="border p-3">Jumlah Klaim</th>
                                <th class="border p-3">Status</th>
                                <th class="border p-3">Tanggal Klaim</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($claims as $claim)
                                <tr>
                                    <td class="border p-3">{{ $claims->firstItem() + $loop->index }}</td>
                                    <td class="border p-3">{{ $claim->foodSurplus->title ?? '-' }}</td>
                                    <td class="border p-3">{{ $claim->jumlah_klaim }}</td>
                                    <td class="border p-3">{{ ucfirst($claim->status_klaim) }}</td>
                                    <td class="border p-3">{{ $claim->tanggal_klaim->format('d-m-Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="border p-3 text-center">
                                        Belum ada klaim makanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $claims->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
