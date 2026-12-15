<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Upload Bukti Penyaluran
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <p class="mb-4 text-gray-700">
                    Klaim: <strong>{{ $claim->foodSurplus->title ?? '-' }}</strong>
                    ({{ $claim->jumlah_klaim }} porsi)
                </p>

                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('distributions.store', $claim) }}"
                      enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="tanggal_penyaluran" value="Tanggal Penyaluran" />
                        <x-text-input id="tanggal_penyaluran" name="tanggal_penyaluran" type="date"
                                      class="mt-1 block w-full"
                                      :value="old('tanggal_penyaluran', now()->toDateString())" required />
                    </div>

                    <div>
                        <x-input-label for="penerima_akhir" value="Penerima Akhir" />
                        <x-text-input id="penerima_akhir" name="penerima_akhir" type="text"
                                      class="mt-1 block w-full" :value="old('penerima_akhir')" required />
                    </div>

                    <div>
                        <x-input-label for="bukti_foto" value="Bukti Foto Serah Terima (JPG/PNG, maks 2 MB)" />
                        <input id="bukti_foto" name="bukti_foto" type="file" accept="image/png,image/jpeg"
                               class="mt-1 block w-full" required>
                    </div>

                    <div>
                        <x-input-label for="catatan" value="Catatan (opsional)" />
                        <textarea id="catatan" name="catatan" rows="3"
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Simpan</x-primary-button>
                        <a href="{{ route('distributions.index') }}" class="text-gray-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
