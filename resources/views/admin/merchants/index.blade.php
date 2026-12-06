
<x-app-layout>
    <div class="min-h-screen bg-[#F1F5F2]">

        <!-- HERO HEADER -->
        <section class="relative overflow-hidden bg-[#153D32]">
            <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full bg-emerald-400/10"></div>
            <div class="absolute -bottom-32 right-1/3 h-64 w-64 rounded-full bg-emerald-300/10"></div>

            <div class="relative mx-auto max-w-7xl px-6 py-10 lg:px-8 lg:py-14">
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
                    <div>
                        <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-4 py-2 text-xs font-bold tracking-widest text-emerald-200">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            FOODSAVE ADMIN PANEL
                        </div>

                        <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                            Dashboard Admin
                        </h1>

                        <p class="mt-3 text-sm text-emerald-100/80 sm:text-base">
                            Selamat datang kembali, Administrator!
                        </p>
                        <p class="mt-1 text-sm text-emerald-100/60">
                            Kelola merchant dan pantau aktivitas platform FoodSave.
                        </p>
                    </div>

                    <div class="hidden h-24 w-24 items-center justify-center rounded-3xl border border-white/10 bg-white/10 md:flex">
                        <svg class="h-12 w-12 text-emerald-200" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.5"
                                  d="M12 21c-4-2-7-6-7-11 5 0 9 2 11 6 1-5 4-8 7-9-1 8-4 13-11 14zm0 0v-7"/>
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        <main class="mx-auto max-w-7xl px-6 py-8 lg:px-8">

            <!-- SUCCESS NOTIFICATION -->
            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-800 shadow-sm">
                    <svg class="h-6 w-6 shrink-0" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <p class="text-sm font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            <!-- STATISTICS -->
            <div class="mb-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

                <div class="group rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-500">Total Merchant</p>
                            <h2 class="mt-3 text-4xl font-extrabold text-gray-800">
                                {{ $merchants->count() }}
                            </h2>
                            <p class="mt-2 text-xs text-gray-400">Seluruh pendaftaran merchant</p>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="group rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-500">Menunggu Verifikasi</p>
                            <h2 class="mt-3 text-4xl font-extrabold text-amber-600">
                                {{ $merchants->where('status_verifikasi', 'pending')->count() }}
                            </h2>
                            <p class="mt-2 text-xs text-gray-400">Perlu ditinjau administrator</p>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-100 text-amber-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                                <path stroke-linecap="round" stroke-width="1.8" d="M12 7v5l3 2"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="group rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg sm:col-span-2 lg:col-span-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-500">Terverifikasi</p>
                            <h2 class="mt-3 text-4xl font-extrabold text-emerald-700">
                                {{ $merchants->where('status_verifikasi', 'verified')->count() }}
                            </h2>
                            <p class="mt-2 text-xs text-gray-400">Merchant yang telah disetujui</p>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M9 12l2 2 4-4m5-1a8 8 0 11-16 0 8 8 0 0116 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MERCHANT MANAGEMENT -->
            <section class="overflow-hidden rounded-3xl border border-gray-200/80 bg-white shadow-sm">

                <div class="border-b border-gray-100 px-6 py-6 sm:px-8">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <div class="flex items-center gap-2">
                                <div class="h-8 w-1 rounded-full bg-emerald-600"></div>
                                <h2 class="text-xl font-extrabold text-gray-800">
                                    Manajemen Merchant
                                </h2>
                            </div>
                            <p class="mt-2 text-sm text-gray-500">
                                Kelola dan verifikasi pendaftaran mitra FoodSave.
                            </p>
                        </div>

                        <div class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            Aktivitas Merchant
                        </div>
                    </div>
                </div>

                <!-- SEARCH AND FILTER -->
                <div class="flex flex-col gap-3 border-b border-gray-100 bg-gray-50/70 px-6 py-5 sm:flex-row sm:px-8">
                    <div class="relative flex-1">
                        <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-width="2" d="m16 16 4 4"/>
                        </svg>

                        <input id="merchantSearch" type="text"
                               placeholder="Cari nama merchant, pemilik, atau email..."
                               class="w-full rounded-xl border border-gray-200 bg-white py-3 pl-12 pr-4 text-sm text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                    </div>

                    <select id="merchantFilter"
                            class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-medium text-gray-600 outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                        <option value="all">Semua Status</option>
                        <option value="pending">Menunggu</option>
                        <option value="verified">Terverifikasi</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>

                <!-- MERCHANT TABLE -->
                @if ($merchants->isEmpty())
                    <div class="px-6 py-20 text-center">
                        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-emerald-50 text-emerald-600">
                            <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-gray-800">Belum Ada Pendaftaran</h3>
                        <p class="mt-2 text-sm text-gray-500">
                            Belum ada merchant yang mendaftarkan usahanya.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[850px] text-left">
                            <thead class="bg-[#F7FAF8]">
                                <tr class="text-xs font-bold uppercase tracking-wider text-gray-500">
                                    <th class="px-6 py-5 sm:px-8">Merchant</th>
                                    <th class="px-6 py-5">Pemilik</th>
                                    <th class="px-6 py-5">Jenis Usaha</th>
                                    <th class="px-6 py-5">Telepon</th>
                                    <th class="px-6 py-5">Status</th>
                                    <th class="px-6 py-5 text-right sm:px-8">Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="merchantTableBody" class="divide-y divide-gray-100">
                                @foreach ($merchants as $merchant)
                                    <tr class="merchant-row transition duration-200 hover:bg-emerald-50/40"
                                        data-status="{{ $merchant->status_verifikasi }}"
                                        data-search="{{ strtolower($merchant->nama_usaha . ' ' . ($merchant->user->name ?? '') . ' ' . ($merchant->user->email ?? '') . ' ' . $merchant->jenis_usaha . ' ' . $merchant->alamat) }}">

                                        <td class="px-6 py-5 sm:px-8">
                                            <div class="flex items-center gap-3">
                                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 font-bold text-emerald-800">
                                                    {{ strtoupper(substr($merchant->nama_usaha, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <p class="font-bold text-gray-800">{{ $merchant->nama_usaha }}</p>
                                                    <p class="mt-1 max-w-[220px] truncate text-xs text-gray-400">
                                                        {{ $merchant->alamat }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-5">
                                            <p class="text-sm font-semibold text-gray-700">
                                                {{ $merchant->user->name ?? 'Tidak tersedia' }}
                                            </p>
                                            <p class="mt-1 text-xs text-gray-400">
                                                {{ $merchant->user->email ?? '-' }}
                                            </p>
                                        </td>

                                        <td class="px-6 py-5 text-sm text-gray-600">
                                            {{ $merchant->jenis_usaha }}
                                        </td>

                                        <td class="px-6 py-5 text-sm text-gray-600">
                                            {{ $merchant->no_telepon }}
                                        </td>

                                        <td class="px-6 py-5">
                                            @if ($merchant->status_verifikasi === 'verified')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                    Terverifikasi
                                                </span>
                                            @elseif ($merchant->status_verifikasi === 'rejected')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-3 py-1.5 text-xs font-bold text-red-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                                    Ditolak
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                    Menunggu
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-5 sm:px-8">
                                            @if ($merchant->status_verifikasi === 'pending')
                                                <div class="flex items-center justify-end gap-2">

                                                    <!-- APPROVE FORM -->
                                                    <form
                                                        class="merchant-action-form"
                                                        action="{{ route('admin.merchants.approve', $merchant->id) }}"
                                                        method="POST"
                                                        data-action="approve"
                                                        data-merchant="{{ $merchant->nama_usaha }}"
                                                    >
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="button"
                                                                class="open-confirm-modal rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700 hover:shadow-md">
                                                            Setujui
                                                        </button>
                                                    </form>

                                                    <!-- REJECT FORM -->
                                                    <form
                                                        class="merchant-action-form"
                                                        action="{{ route('admin.merchants.reject', $merchant->id) }}"
                                                        method="POST"
                                                        data-action="reject"
                                                        data-merchant="{{ $merchant->nama_usaha }}"
                                                    >
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="button"
                                                                class="open-confirm-modal rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-600 hover:text-white">
                                                            Tolak
                                                        </button>
                                                    </form>

                                                </div>
                                            @else
                                                <p class="text-right text-xs font-medium text-gray-400">
                                                    Sudah diproses
                                                </p>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach

                                <tr id="noMerchantResults" class="hidden">
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <p class="font-semibold text-gray-600">Merchant tidak ditemukan</p>
                                        <p class="mt-1 text-sm text-gray-400">
                                            Coba kata kunci atau filter status lainnya.
                                        </p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endif

                <!-- FOOTER -->
                @if ($merchants->isNotEmpty())
                    <div class="flex flex-col justify-between gap-2 border-t border-gray-100 bg-gray-50/70 px-6 py-4 sm:flex-row sm:items-center sm:px-8">
                        <p class="text-xs text-gray-500">Data merchant FoodSave</p>
                        <p class="text-xs font-medium text-gray-500">
                            Total {{ $merchants->count() }} merchant
                        </p>
                    </div>
                @endif
            </section>

            <footer class="py-8 text-center text-xs text-gray-400">
                © {{ date('Y') }} FoodSave. Admin Dashboard.
            </footer>

        </main>
    </div>

    <!-- CONFIRMATION MODAL -->
    <div id="merchantConfirmModal"
         class="fixed inset-0 z-[100] hidden items-center justify-center bg-gray-950/60 p-4 backdrop-blur-sm"
         aria-hidden="true">

        <div id="merchantConfirmPanel"
             class="w-full max-w-md scale-95 rounded-3xl border border-gray-100 bg-white p-7 opacity-0 shadow-2xl transition-all duration-200">

            <div class="flex flex-col items-center text-center">

                <!-- MODAL ICON -->
                <div id="confirmIcon"
                     class="mb-5 flex h-20 w-20 items-center justify-center rounded-3xl bg-emerald-100 text-emerald-700">
                    <svg id="approveIcon" class="h-10 w-10" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8" d="M5 13l4 4L19 7"/>
                    </svg>

                    <svg id="rejectIcon" class="hidden h-10 w-10" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8" d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </div>

                <h2 id="confirmTitle" class="text-2xl font-extrabold text-[#153D32]">
                    Konfirmasi Persetujuan
                </h2>

                <p id="confirmMessage" class="mt-3 text-sm leading-6 text-gray-500">
                    Apakah kamu yakin ingin menyetujui pendaftaran merchant ini?
                </p>

                <div class="mt-4 w-full rounded-xl bg-gray-50 px-4 py-3">
                    <p id="confirmMerchant"
                       class="text-sm font-bold text-gray-700"></p>
                </div>

                <!-- MODAL BUTTONS -->
                <div class="mt-7 grid w-full grid-cols-2 gap-3">
                    <button type="button" id="cancelConfirm"
                            class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-bold text-gray-600 transition hover:bg-gray-100">
                        Batal
                    </button>

                    <button type="button" id="confirmAction"
                            class="rounded-xl bg-emerald-700 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800">
                        Ya, Setujui
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // SEARCH AND FILTER
            const searchInput = document.getElementById('merchantSearch');
            const filterSelect = document.getElementById('merchantFilter');
            const rows = document.querySelectorAll('.merchant-row');
            const noResults = document.getElementById('noMerchantResults');

            function filterMerchants() {
                if (!searchInput || !filterSelect) return;

                const keyword = searchInput.value.toLowerCase().trim();
                const selectedStatus = filterSelect.value;
                let visibleCount = 0;

                rows.forEach(function (row) {
                    const searchText = row.dataset.search || '';
                    const status = row.dataset.status || '';

                    const matchesKeyword = searchText.includes(keyword);
                    const matchesStatus =
                        selectedStatus === 'all' || status === selectedStatus;

                    const visible = matchesKeyword && matchesStatus;

                    row.classList.toggle('hidden', !visible);

                    if (visible) visibleCount++;
                });

                if (noResults) {
                    noResults.classList.toggle('hidden', visibleCount > 0);
                }
            }

            if (searchInput && filterSelect) {
                searchInput.addEventListener('input', filterMerchants);
                filterSelect.addEventListener('change', filterMerchants);
            }

            // CONFIRMATION MODAL
            const modal = document.getElementById('merchantConfirmModal');
            const panel = document.getElementById('merchantConfirmPanel');
            const cancelButton = document.getElementById('cancelConfirm');
            const confirmButton = document.getElementById('confirmAction');

            const confirmTitle = document.getElementById('confirmTitle');
            const confirmMessage = document.getElementById('confirmMessage');
            const confirmMerchant = document.getElementById('confirmMerchant');

            const confirmIcon = document.getElementById('confirmIcon');
            const approveIcon = document.getElementById('approveIcon');
            const rejectIcon = document.getElementById('rejectIcon');

            let selectedForm = null;

            function openModal(form) {
                selectedForm = form;

                const action = form.dataset.action;
                const merchantName = form.dataset.merchant;

                confirmMerchant.textContent = merchantName;

                if (action === 'approve') {
                    confirmTitle.textContent = 'Konfirmasi Persetujuan';
                    confirmMessage.textContent =
                        'Apakah kamu yakin ingin menyetujui pendaftaran merchant ini?';

                    confirmButton.textContent = 'Ya, Setujui';

                    confirmIcon.className =
                        'mb-5 flex h-20 w-20 items-center justify-center rounded-3xl bg-emerald-100 text-emerald-700';

                    confirmButton.className =
                        'rounded-xl bg-emerald-700 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800';

                    approveIcon.classList.remove('hidden');
                    rejectIcon.classList.add('hidden');

                } else {
                    confirmTitle.textContent = 'Konfirmasi Penolakan';
                    confirmMessage.textContent =
                        'Apakah kamu yakin ingin menolak pendaftaran merchant ini?';

                    confirmButton.textContent = 'Ya, Tolak';

                    confirmIcon.className =
                        'mb-5 flex h-20 w-20 items-center justify-center rounded-3xl bg-red-100 text-red-600';

                    confirmButton.className =
                        'rounded-xl bg-red-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-red-700';

                    approveIcon.classList.add('hidden');
                    rejectIcon.classList.remove('hidden');
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');

                document.body.style.overflow = 'hidden';

                requestAnimationFrame(function () {
                    panel.classList.remove('scale-95', 'opacity-0');
                    panel.classList.add('scale-100', 'opacity-100');
                });

                cancelButton.focus();
            }

            function closeModal() {
                panel.classList.remove('scale-100', 'opacity-100');
                panel.classList.add('scale-95', 'opacity-0');

                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';

                setTimeout(function () {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    selectedForm = null;
                }, 200);
            }

            document.querySelectorAll('.open-confirm-modal').forEach(function (button) {
                button.addEventListener('click', function () {
                    const form = button.closest('.merchant-action-form');

                    if (form) openModal(form);
                });
            });

            cancelButton.addEventListener('click', closeModal);

            confirmButton.addEventListener('click', function () {
                if (selectedForm) {
                    confirmButton.disabled = true;
                    confirmButton.textContent = 'Memproses...';
                    selectedForm.requestSubmit();
                }
            });

            // Close when clicking the dark background
            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            // Close with Escape key
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        });
    </script>
</x-app-layout>
