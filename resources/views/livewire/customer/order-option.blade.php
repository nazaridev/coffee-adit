<div class="w-full h-full relative">
    <div class="max-w-md w-full h-16 bg-[#db8957] fixed top-0 text-white flex items-center px-4">
        <a href="{{ route('customer.cart') }}" wire:navigate
            class="btn btn-sm btn-ghost bg-transparent border-none shadow-none text-white">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-left">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M5 12l14 0" />
                <path d="M5 12l6 6" />
                <path d="M5 12l6 -6" />
            </svg>
        </a>
        <div class="font-bold text-center flex-1 cursor-default">Opsi Pemesanan</div>
    </div>
    <div class="h-[calc(100vh-64px)] w-full relative top-16 overflow-y-scroll grid grid-cols-2 gap-4 px-4 py-6">
        <div wire:click='onOrderOption("dinein")'
            class="w-full h-40 shadow-md rounded-md cursor-pointer flex justify-center items-center flex-col gap-2">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-home-hand">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M18 9l-6 -6l-9 9h2v7a2 2 0 0 0 2 2h3.5" />
                    <path d="M9 21v-6a2 2 0 0 1 2 -2h2" />
                    <path
                        d="M16 17.5l-.585 -.578a1.516 1.516 0 0 0 -2 0c-.477 .433 -.551 1.112 -.177 1.622l1.762 2.456c.37 .506 1.331 1 2 1h3c1.009 0 1.497 -.683 1.622 -1.593c.252 -.938 .378 -1.74 .378 -2.407c0 -1 -.939 -1.843 -2 -2h-1v-2.636c0 -.754 -.672 -1.364 -1.5 -1.364s-1.5 .61 -1.5 1.364v4.136z" />
                </svg>
            </div>
            <div class="font-bold">Bawa Pulang</div>
        </div>
        <div wire:click='onOrderOption("takeaway")'
            class="w-full h-40 shadow-md rounded-md cursor-pointer flex justify-center items-center flex-col gap-2">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-tools-kitchen">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M4 3h8l-1 9h-6z" />
                    <path d="M7 18h2v3h-2z" />
                    <path d="M20 3v12h-5c-.023 -3.681 .184 -7.406 5 -12z" />
                    <path d="M20 15v6h-1v-3" />
                    <path d="M8 12l0 6" />
                </svg>
            </div>
            <div class="font-bold">Masuk Kedai</div>
        </div>
    </div>
</div>
