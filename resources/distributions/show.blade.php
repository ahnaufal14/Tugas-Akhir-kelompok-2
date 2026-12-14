<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Penyaluran
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4">

                @if (session('success'))
                    <div class="text-green-600">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="text-red-600">{{ $errors->first() }}</div>
                @endif

                <dl class="grid grid-cols-3 gap-2">
                    <dt class="font-semibold">Makanan</dt>
                    <dd class="col-span-2">{{ $distribution->claim->foodSurplus->title ?? '-' }}</dd>

                    <dt class="font-semibold">Jumlah</dt>
                    <dd class="col-span-2">{{ $distribution->claim->jumlah_klaim }}</dd>

                    <dt class="font-semibold">Tanggal Penyaluran</dt>
                    <dd class="col-span-2">{{ $distribution->tanggal_penyaluran->format('d-m-Y') }}</dd>

                    <dt class="font-semibold">Penerima Akhir</dt>
                    <dd class="col-span-2">{{ $distribution->penerima_akhir }}</dd>

                    <dt class="font-semibold">Catatan</dt>
                    <dd class="col-span-2">{{ $distribution->catatan ?: '-' }}</dd>

                    <dt class="font-semibold">Status</dt>
                    <dd class="col-span-2">{{ $distribution->isCompleted() ? 'Selesai' : 'Menunggu konfirmasi' }}</dd>
                </dl>

                <div>
                    <p class="font-semibold mb-2">Bukti Foto</p>
                    <img src="{{ asset('storage/' . $distribution->bukti_foto) }}"
                         alt="Bukti serah terima" class="max-w-full rounded border">
                </div>

                <div class="flex items-center gap-4">
                    @unless ($distribution->isCompleted())
                        <form method="POST" action="{{ route('distributions.confirm', $distribution) }}">
                            @csrf
                            @method('PATCH')
                            <x-primary-button>Konfirmasi Selesai</x-primary-button>
                        </form>

                        <form method="POST" action="{{ route('distributions.destroy', $distribution) }}"
                              onsubmit="return confirm('Hapus bukti penyaluran ini?')">
                            @csrf
                            @method('DELETE')
                            <x-danger-button>Hapus</x-danger-button>
                        </form>
                    @endunless

                    <a href="{{ route('distributions.index') }}" class="text-gray-600 underline">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
