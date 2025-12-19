<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Page Title' }}</title>
    @vite('resources/css/app.css')
</head>

<body>
    @if (Route::is('dashboard*'))
        <div class="drawer lg:drawer-open">
            <input id="my-drawer-11" type="checkbox" class="drawer-toggle" />
            <div class="drawer-content">
                <!-- Page content here -->

                <div class="navbar bg-[#db8957] text-white shadow-sm">
                    <div class="flex-1 md:hidden">
                        <label for="my-drawer-11" class="btn drawer-button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-menu-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M4 6l16 0" />
                                <path d="M4 12l16 0" />
                                <path d="M4 18l16 0" />
                            </svg>
                        </label>
                    </div>
                    <div class="flex-1">
                        <a class="btn btn-ghost text-xl">Angringan WDW</a>
                    </div>
                    <div class="flex flex-1 gap-2 justify-end">
                        <div class="dropdown dropdown-end">
                            <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
                                <div class="w-10 rounded-full">
                                    <img alt="Tailwind CSS Navbar component"
                                        src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" />
                                </div>
                            </div>
                            <ul tabindex="1"
                                class="menu menu-sm bg-[#db8957] dropdown-content rounded-box z-1 mt-4 w-52 p-2 shadow">
                                <li><a class="text-sm">Settings</a></li>
                                <li><a class="text-sm">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4">
                    {{ $slot }}
                </div>

            </div>
            <div class="drawer-side">
                <label for="my-drawer-11" aria-label="close sidebar" class="drawer-overlay"></label>
                <ul class="menu bg-base-200 min-h-full w-80 p-4">
                    <!-- Sidebar content here -->
                    <label for="my-drawer-11" class="btn drawer-button w-fit md:hidden">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-x">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M18 6l-12 12" />
                            <path d="M6 6l12 12" />
                        </svg>
                    </label>
                    <li><a href="{{ route('dashboard') }}" wire:navigate>Beranda</a></li>
                    <div class="collapse">
                        <input type="checkbox" />
                        <div class="collapse-title px-3 py-2 flex items-center gap-4">
                            <div>Master Data</div>
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                    viewBox="0 0 24 24" fill="currentColor"
                                    class="icon icon-tabler icons-tabler-filled icon-tabler-caret-down">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M18 9c.852 0 1.297 .986 .783 1.623l-.076 .084l-6 6a1 1 0 0 1 -1.32 .083l-.094 -.083l-6 -6l-.083 -.094l-.054 -.077l-.054 -.096l-.017 -.036l-.027 -.067l-.032 -.108l-.01 -.053l-.01 -.06l-.004 -.057v-.118l.005 -.058l.009 -.06l.01 -.052l.032 -.108l.027 -.067l.07 -.132l.065 -.09l.073 -.081l.094 -.083l.077 -.054l.096 -.054l.036 -.017l.067 -.027l.108 -.032l.053 -.01l.06 -.01l.057 -.004l12.059 -.002z" />
                                </svg>
                            </div>
                        </div>
                        <div class="collapse-content text-sm">
                            <li><a href="{{ route('dashboard.menu') }}" wire:navigate>Menu</a></li>
                            <li><a href="{{ route('dashboard.meja') }}" wire:navigate>Meja</a></li>
                        </div>
                    </div>
                    <li><a href="{{ route('dashboard.pesanan') }}" wire:navigate>Pesanan</a></li>
                    <li><a href="{{ route('dashboard.pesanan.konfirmasi') }}" wire:navigate>Konfirmasi Pesanan</a></li>
                    <div class="collapse">
                        <input type="checkbox" />
                        <div class="collapse-title px-3 py-2 flex items-center gap-4">
                            <div>Laporan</div>
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                    viewBox="0 0 24 24" fill="currentColor"
                                    class="icon icon-tabler icons-tabler-filled icon-tabler-caret-down">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M18 9c.852 0 1.297 .986 .783 1.623l-.076 .084l-6 6a1 1 0 0 1 -1.32 .083l-.094 -.083l-6 -6l-.083 -.094l-.054 -.077l-.054 -.096l-.017 -.036l-.027 -.067l-.032 -.108l-.01 -.053l-.01 -.06l-.004 -.057v-.118l.005 -.058l.009 -.06l.01 -.052l.032 -.108l.027 -.067l.07 -.132l.065 -.09l.073 -.081l.094 -.083l.077 -.054l.096 -.054l.036 -.017l.067 -.027l.108 -.032l.053 -.01l.06 -.01l.057 -.004l12.059 -.002z" />
                                </svg>
                            </div>
                        </div>
                        <div class="collapse-content text-sm">
                            <li><a href="{{ route('dashboard.laporan') }}" wire:navigate>Ringkasan Pendapatan</a></li>
                            <li><a href="{{ route('dashboard.laporan.menu') }}" wire:navigate>Pendapatan Menu</a></li>
                            <li><a href="{{ route('dashboard.laporan.kategori') }}" wire:navigate>Pendapatan
                                    Kategori</a>
                            </li>
                        </div>
                    </div>
                </ul>
            </div>
        </div>
    @else
        <div class="min-w-sm max-w-md h-screen mx-auto shadow-md w-full relative">
            {{ $slot }}
            @if (!Request::is('cart') && !Request::is('option') && !Request::is('table') && !Request::is('pesanan/*'))
                @livewire('customer.component.footer')
            @endif
        </div>
    @endif

    <script>
        window.addEventListener('swal:toast', event => {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Toast.fire({
                icon: event.detail[0].type,
                title: event.detail[0].message
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.4.0/dist/js/tabler.min.js"></script>
</body>

</html>
