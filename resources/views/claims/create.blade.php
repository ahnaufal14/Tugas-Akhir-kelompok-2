
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ajukan Klaim Makanan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('claims.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Pilih Makanan
                        </label>

                        <select name="food_surplus_id"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            required>
                            <option value="">-- Pilih Makanan --</option>

                            @foreach ($foodSurpluses as $food)
                                <option value="{{ $food->id }}"
                                    {{ old('food_surplus_id') == $food->id ? 'selected' : '' }}>
                                    {{ $food->title }} - Stok: {{ $food->quantity }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Jumlah Klaim
                        </label>

                        <input type="number"
                            name="jumlah_klaim"
                            min="1"
                            value="{{ old('jumlah_klaim') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            required>
                    </div>

                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded">
                        Ajukan Klaim
                    </button>

                    <a href="{{ route('claims.index') }}"
                        class="bg-gray-500 text-white px-4 py-2 rounded">
                        Kembali
                    </a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
