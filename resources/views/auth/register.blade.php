
<x-guest-layout>

    <div class="mb-7">
        <p class="text-sm font-bold uppercase tracking-widest mb-3"
           style="color:#3b8c68;">
            Bergabung Bersama Kami
        </p>

        <h2 class="text-3xl font-extrabold mb-3" style="color:#193f30;">
            Buat Akun FoodSave
        </h2>

        <p class="text-sm leading-6 text-gray-500">
            Mulai langkah kecil untuk menyelamatkan makanan
            dan membantu sesama.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <label for="name" class="auth-label">Nama Lengkap</label>

            <input id="name"
                   class="auth-input"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Masukkan nama lengkap"
                   required
                   autofocus
                   autocomplete="name">

            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label for="email" class="auth-label">Alamat Email</label>

            <input id="email"
                   class="auth-input"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="nama@email.com"
                   required
                   autocomplete="username">

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label for="password" class="auth-label">Password</label>

            <input id="password"
                   class="auth-input"
                   type="password"
                   name="password"
                   placeholder="Minimal 8 karakter"
                   required
                   autocomplete="new-password">

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label for="password_confirmation" class="auth-label">
                Konfirmasi Password
            </label>

            <input id="password_confirmation"
                   class="auth-input"
                   type="password"
                   name="password_confirmation"
                   placeholder="Ulangi password"
                   required
                   autocomplete="new-password">

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="auth-button mt-7">
            Buat Akun →
        </button>
    </form>

    <div class="text-center mt-7 text-sm text-gray-500">
        Sudah memiliki akun?

        <a href="{{ route('login') }}"
           class="font-bold hover:underline"
           style="color:#24664d;">
            Masuk di sini
        </a>
    </div>

</x-guest-layout>

