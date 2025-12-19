<div class="w-full h-full relative">
    {{-- Do your work, then step back. --}}
    <div class="max-w-md h-16 bg-[#db8957] fixed w-full top-0 flex items-center p-4">
        <div class="text-white flex items-center w-full font-bold">
            <a href="{{ route('customer.pesanan') }}" wire:navigate>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-left">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M5 12l14 0" />
                    <path d="M5 12l6 6" />
                    <path d="M5 12l6 -6" />
                </svg>
            </a>
            <div class="flex-1 text-center">Detail Pesanan</div>
        </div>
    </div>

    <div class="relative w-full h-[calc(100vh-64px-64px)] top-16 bottom-6 flex overflow-y-auto flex-col gap-2">
        <div class="w-full flex-none rounded-md p-4 flex flex-col gap-4">
            <div class="flex shadow-md flex-col gap-2 p-4">
                <div class="flex justify-between">
                    <div class="text-slate-500">Invoice</div>
                    <div class="text-[#db8957] font-bold">INV-10101010</div>
                </div>
                <div class="flex justify-between">
                    <div class="text-slate-500">Tanggal Pembelian</div>
                    <div class="text-[#db8957] font-bold">INV-10101010</div>
                </div>
                <div class="flex justify-between">
                    <div class="text-slate-500">Opsi Pesanan</div>
                    <div class="text-[#db8957] font-bold">INV-10101010</div>
                </div>
                <div class="w-50 h-50 bg-slate-200 mx-auto rounded-md overflow-hidden"></div>
            </div>

            <div class="flex shadow-md flex-col gap-2 p-4">
                <h2 class="text-lg font-bold text-slate-500">Detail Produk</h2>
                <div class="flex flex-col gap-2">
                    <div class="flex shadow-sm gap-2 rounded-md overflow-hidden">
                        <div class="w-16 h-16 bg-slate-500 rounded-md"></div>
                        <div>
                            <div class="text-sm font-bold">Wedang Uwuh</div>
                            <div class="text-sm">1 x 2.000</div>
                        </div>
                    </div>
                    <div class="flex shadow-sm gap-2 rounded-md overflow-hidden">
                        <div class="w-16 h-16 bg-slate-500 rounded-md"></div>
                        <div>
                            <div class="text-sm font-bold">Wedang Uwuh</div>
                            <div class="text-sm">1 x 2.000</div>
                        </div>
                    </div>
                    <div class="flex shadow-sm gap-2 rounded-md overflow-hidden">
                        <div class="w-16 h-16 bg-slate-500 rounded-md"></div>
                        <div>
                            <div class="text-sm font-bold">Wedang Uwuh</div>
                            <div class="text-sm">1 x 2.000</div>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="text-sm">Total Harga</div>
                    <div class="text-sm font-bold">Rp. 12.000</div>
                </div>
            </div>
            <div class="flex shadow-md flex-col gap-2 p-4">
                <h2 class="text-lg font-bold text-slate-500">Status Pesanan</h2>
                <ul class="steps steps-vertical">
                    @foreach ($orderStatus as $os)
                        @if ($os == 'wait')
                            <li class="step step-primary">{{ $os }}</li>
                        @else
                            <li class="step">{{ $os }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="max-w-md h-16 fixed w-full bottom-0 border-t border-slate-300 p-2">
        <div class="btn btn-outline w-full h-full text-[#db8957]">Bayar Sekarang</div>
    </div>
</div>
