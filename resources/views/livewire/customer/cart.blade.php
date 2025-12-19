<div class="w-full h-full bg-red-500">
    <div class="max-w-md w-full bg-[#db8957] h-16 fixed top-0 flex items-center px-4">
        <div class="text-white flex items-center w-full font-bold">
            <a href="{{ route('customer.home') }}" wire:navigate>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-left">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M5 12l14 0" />
                    <path d="M5 12l6 6" />
                    <path d="M5 12l6 -6" />
                </svg>
            </a>
            <div class="flex-1 text-center">Keranjangku</div>
        </div>
    </div>

    <div class="w-full h-[calc(100vh-64px-64px)] bg-white relative top-16 bottom-16 flex items-start">
        <div class="w-full h-full flex flex-col gap-2 overflow-y-scroll p-4">
            @forelse ($carts as $cart)
                @livewire('customer.component.card-cart', ['cart' => $cart], key($cart->id))
            @empty
                <div class="w-full h-full flex justify-center items-center">
                    <div class="text-slate-500 cursor-default">Keranjang Masih Kosong</div>
                </div>
            @endforelse
        </div>
    </div>

    <div class="max-w-md w-full h-16 bg-white border-t border-slate-300 fixed bottom-0">
        <div class="w-full h-full flex justify-between items-center px-4">
            <div>
                <div class="text-sm text-slate-500">Total Harga</div>
                <div class="font-bold text-lg text-[#db8957]">Rp. {{ number_format($amountCart) }}</div>
            </div>
            <div class="btn btn-md bg-[#db8957] text-white" wire:click='onCheckout'>
                @if (count($carts) == 0)
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-left">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M5 12l14 0" />
                        <path d="M5 12l6 6" />
                        <path d="M5 12l6 -6" />
                    </svg>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-right">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M9 6l6 6l-6 6" />
                    </svg>
                @endif
            </div>
        </div>
    </div>
</div>
