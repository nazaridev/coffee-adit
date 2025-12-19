<div class="min-w-sm max-w-md h-[calc(100vh-128px-64px)] bg-slate-50 overflow-y-auto relative top-32 bottom-16">
    <div class="w-full py-4">
        @livewire('customer.component.header')
        <div class="w-full grid grid-cols-2 gap-4 px-4">
            @foreach ($items as $item)
                <div class="rounded-md overflow-hidden shadow-md">
                    <div class="w-full h-32">
                        @if (is_null($item->image))
                            <div class="text-slate-400 flex items-center justify-center w-full h-full">
                                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-polaroid">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                    <path d="M4 16l16 0" />
                                    <path d="M4 12l3 -3c.928 -.893 2.072 -.893 3 0l4 4" />
                                    <path d="M13 12l2 -2c.928 -.893 2.072 -.893 3 0l2 2" />
                                    <path d="M14 7l.01 0" />
                                </svg>
                            </div>
                        @else
                            <img src="{{ asset('storage/images/' . $item->image) }}" alt=""
                                class="w-full h-full object-fill">
                        @endif
                    </div>
                    <div class="w-full h-20 bg-slate-50 px-2">
                        <h2 class="text-sm font-bold">{{ $item->name }}</h2>
                        <h3 class="text-sm font-bold text-slate-500">{{ $item->category->name }}</h3>
                        <div class="flex justify-between items-center">
                            <h4 class="font-bold">Rp. {{ number_format($item->price) }}</h4>
                            <div class="btn btn-sm btn-circle bg-[#db8957] text-white"
                                wire:click="onAddToCart({{ $item->id }})">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-plus">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 5l0 14" />
                                    <path d="M5 12l14 0" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
