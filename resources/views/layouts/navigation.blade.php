
<nav x-data="{ open: false }" class="sticky top-0 z-50 border-b border-gray-200 bg-white shadow-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between">

            <!-- Brand FoodSave -->
            <a href="{{ Auth::user()->role === 'admin' ? route('admin.merchants.index') : route('dashboard') }}"
               class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-700 text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 21c-4-2-7-6-7-11 5 0 9 2 11 6 1-5 4-8 7-9-1 8-4 13-11 14zm0 0v-7"/>
                    </svg>
                </div>

                <div>
                    <div class="text-lg font-extrabold tracking-wide text-gray-800">
                        FoodSave
                    </div>
                    <div class="text-xs font-medium tracking-widest text-emerald-700">
                        PLATFORM
                    </div>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden items-center gap-8 sm:flex">
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.merchants.index') }}"
                       class="py-7 text-sm font-semibold text-gray-600 transition hover:text-emerald-700">
                        Dashboard Admin
                    </a>
                    <a href="{{ route('admin.claims.index') }}"
                       class="py-7 text-sm font-semibold text-gray-600 transition hover:text-emerald-700">
                        Klaim
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                       class="py-7 text-sm font-semibold text-gray-600 transition hover:text-emerald-700">
                        Dashboard
                    </a>
                @endif

                <a href="{{ route('food-surpluses.index') }}"
                   class="py-7 text-sm font-semibold text-gray-600 transition hover:text-emerald-700">
                    Food Surplus
                </a>
                @if (Auth::user()->role !== 'admin')
                    <a href="{{ route('distributions.index') }}"
                       class="py-7 text-sm font-semibold text-gray-600 transition hover:text-emerald-700">
                        Penyaluran
                    </a>
                @endif
            </div>

            <!-- User Menu -->
            <div class="hidden items-center sm:flex">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-3 rounded-xl px-3 py-2 transition hover:bg-gray-50">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 font-bold text-emerald-800">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>

                            <div class="text-left">
                                <div class="text-sm font-semibold text-gray-800">
                                    {{ Auth::user()->name }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ Auth::user()->role === 'admin' ? 'Administrator' : 'Merchant' }}
                                </div>
                            </div>

                            <svg class="h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil Saya
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Button -->
            <div class="sm:hidden">
                <button @click="open = !open"
                        class="rounded-lg p-2 text-gray-600 hover:bg-gray-100">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="open" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div x-show="open" x-transition
         class="border-t border-gray-100 bg-white px-4 py-4 sm:hidden">

        @if (Auth::user()->role === 'admin')
            <a href="{{ route('admin.merchants.index') }}"
               class="block rounded-lg px-4 py-3 font-semibold text-gray-700 hover:bg-emerald-50 hover:text-emerald-700">
                Dashboard Admin
            </a>
            <a href="{{ route('admin.claims.index') }}"
               class="mt-1 block rounded-lg px-4 py-3 font-semibold text-gray-700 hover:bg-emerald-50 hover:text-emerald-700">
                Klaim
            </a>
        @else
            <a href="{{ route('dashboard') }}"
               class="block rounded-lg px-4 py-3 font-semibold text-gray-700 hover:bg-emerald-50 hover:text-emerald-700">
                Dashboard
            </a>
        @endif

        <a href="{{ route('food-surpluses.index') }}"
           class="mt-1 block rounded-lg px-4 py-3 font-semibold text-gray-700 hover:bg-emerald-50 hover:text-emerald-700">
            Food Surplus
        </a>
        @if (Auth::user()->role !== 'admin')
            <a href="{{ route('distributions.index') }}"
               class="mt-1 block rounded-lg px-4 py-3 font-semibold text-gray-700 hover:bg-emerald-50 hover:text-emerald-700">
                Penyaluran
            </a>
        @endif

        <div class="mt-4 border-t border-gray-100 pt-4">
            <p class="px-4 font-semibold text-gray-800">{{ Auth::user()->name }}</p>
            <p class="px-4 text-sm text-gray-500">{{ Auth::user()->email }}</p>

            <a href="{{ route('profile.edit') }}"
               class="mt-3 block rounded-lg px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">
                Profil Saya
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full rounded-lg px-4 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</nav>


