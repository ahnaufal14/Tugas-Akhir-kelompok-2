
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Klaim Makanan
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

                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-3">No</th>
                                <th class="border p-3">Nama Penerima</th>
                                <th class="border p-3">Nama Makanan</th>
                                <th class="border p-3">Jumlah</th>
                                <th class="border p-3">Status</th>
                                <th class="border p-3">Tanggal Klaim</th>
                                <th class="border p-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($claims as $claim)
                                <tr>
                                    <td class="border p-3">
                                        {{ $claims->firstItem() + $loop->index }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $claim->penerima->name ?? '-' }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $claim->foodSurplus->title ?? '-' }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $claim->jumlah_klaim }}
                                    </td>

                                    <td class="border p-3">
                                        {{ ucfirst($claim->status_klaim) }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $claim->tanggal_klaim->format('d-m-Y H:i') }}
                                    </td>

                                    <td class="border p-3">
                                        @if ($claim->status_klaim === 'pending')
                                            <div class="flex gap-2">
                                                <form action="{{ route('admin.claims.approve', $claim->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="bg-green-600 text-white px-3 py-2 rounded">
                                                        Setujui
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.claims.reject', $claim->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="bg-red-600 text-white px-3 py-2 rounded">
                                                        Tolak
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-gray-500">
                                                Sudah diproses
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="border p-3 text-center">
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
