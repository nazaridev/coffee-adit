<div class="max-w-md w-full h-32 fixed top-0 grid">
    <div class="flex justify-between items-center px-4 gap-2 w-full">
        <div class="text-[#db8957] font-bold">Hai...</div>
        <a href="{{ route('customer.cart') }}" wire:navigate
            class="btn btn-md btn-circle p-2 border-0 text-[#db8957] relative">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-garden-cart">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M17.5 17.5m-2.5 0a2.5 2.5 0 1 0 5 0a2.5 2.5 0 1 0 -5 0" />
                <path d="M6 8v11a1 1 0 0 0 1.806 .591l3.694 -5.091v.055" />
                <path d="M6 8h15l-3.5 7l-7.1 -.747a4 4 0 0 1 -3.296 -2.493l-2.853 -7.13a1 1 0 0 0 -.928 -.63h-1.323" />
            </svg>
            <span class="font-bold text-sm text-[[#db8957] absolute -top-1 -left-2">
                {{ $countCart }}
            </span>
        </a>
    </div>
    <div class="flex justify-between px-4 items-center gap-2 w-full">
        <input type="text" class="input input-sm outline-none w-full">
        <div class="btn btn-md hover:bg-[#db8957] border-0 bg-[#db8957] btn-circle text-white">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-filter">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path
                    d="M4 4h16v2.172a2 2 0 0 1 -.586 1.414l-4.414 4.414v7l-6 2v-8.5l-4.48 -4.928a2 2 0 0 1 -.52 -1.345v-2.227z" />
            </svg>
        </div>
    </div>
    <div class="flex justify-start items-center gap-2 px-4 w-full overflow-y-auto">
        @foreach ($categories as $category)
            <div
                class="text-sm border-2 text-[#db8957] border-[#db8957] p-1 rounded-md cursor-pointer w-full text-center">
                {{ $category->name }}
            </div>
        @endforeach
    </div>
</div>
