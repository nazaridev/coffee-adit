<div class="w-full h-28 flex rounded-lg overflow-hidden shadow-md">
    <div class="w-28 h-full bg-slate-100">
        @if (is_null($cart->item->image))
            <div class="text-slate-400 flex items-center justify-center w-full h-full">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-polaroid">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                    <path d="M4 16l16 0" />
                    <path d="M4 12l3 -3c.928 -.893 2.072 -.893 3 0l4 4" />
                    <path d="M13 12l2 -2c.928 -.893 2.072 -.893 3 0l2 2" />
                    <path d="M14 7l.01 0" />
                </svg>
            </div>
        @else
            <img src="{{ asset('storage/images/' . $cart->item->image) }}" alt=""
                class="w-full h-full object-fill">
        @endif
    </div>
    <div class="flex flex-col items-start h-full justify-center gap-2 flex-1 pl-2">
        <div>
            <div class="font-bold text-sm">{{ $cart->item->name }}</div>
            <div class="text-sm text-slate-500">{{ $cart->item->category->name }}</div>
        </div>
        <div class="flex items-center gap-2">
            <div class="btn btn-sm btn-circle" wire:click='onDecrement'>-</div>
            <div class="text-lg font-bold">{{ $cart->qty }}</div>
            <div class="btn btn-sm btn-circle" wire:click='onIncrement'>+</div>
        </div>
    </div>
    <div class="h-full flex items-center justify-center text-sm font-bold p-2">Rp.
        {{ number_format($cart->qty * $cart->item->price) }}
    </div>
</div>
