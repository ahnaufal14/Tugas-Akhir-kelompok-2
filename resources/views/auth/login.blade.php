
<x-guest-layout>

    <div class="mb-8">
        <p class="text-sm font-bold uppercase tracking-widest mb-3"
           style="color:#3b8c68;">
            Selamat Datang Kembali
        </p>

        <h2 class="text-3xl font-extrabold mb-3" style="color:#193f30;">
            Masuk ke FoodSave
        </h2>

        <p class="text-sm leading-6 text-gray-500">
            Masuk dan lanjutkan kontribusimu untuk mengurangi
            pemborosan makanan.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email" class="auth-label">Alamat Email</label>

            <input id="email"
                   class="auth-input"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="nama@email.com"
                   required
                   autofocus
                   autocomplete="username">

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-5">
            <label for="password" class="auth-label">Password</label>

            <input id="password"
                   class="auth-input"
                   type="password"
                   name="password"
                   placeholder="Masukkan password"
                   required
                   autocomplete="current-password">

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-5">
            <label for="remember_me" class="flex items-center gap-2 text-sm text-gray-600">
                <input id="remember_me"
                       type="checkbox"
                       name="remember"
                       class="rounded border-gray-300"
                       style="accent-color:#24664d;">
                Ingat saya
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="text-sm font-semibold hover:underline"
                   style="color:#24664d;">
                    Lupa password?
                </a>
            @endif
        </div>

        <button type="submit" class="auth-button mt-7">
            Masuk ke Akun →
        </button>
    </form>

    <div class="text-center mt-8 text-sm text-gray-500">
        Belum memiliki akun?

        <a href="{{ route('register') }}"
           class="font-bold hover:underline"
           style="color:#24664d;">
            Daftar sekarang
        </a>
    </div>

</x-guest-layout>

