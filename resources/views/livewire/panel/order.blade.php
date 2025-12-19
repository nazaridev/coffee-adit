<div class="flex flex-col gap-4">
    <div class="flex items-center justify-between p-4 shadow-md rounded-md">
        <div class="text-2xl font-bold text-[#db8957]">Data Pesanan</div>
        <div class="flex gap-2">
            <div class="w-12 h-12 bg-blue-500 text-white flex justify-center items-center btn btn-circle">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-plus">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M12 5l0 14" />
                    <path d="M5 12l14 0" />
                </svg>
            </div>
            <div class="w-12 h-12 bg-yellow-500 text-white flex justify-center items-center btn btn-circle">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-file-upload">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                    <path d="M12 11v6" />
                    <path d="M9.5 13.5l2.5 -2.5l2.5 2.5" />
                </svg>
            </div>
        </div>
    </div>
    <div class="overflow-x-auto shadow-md rounded-md">
        <table class="table">
            <!-- head -->
            <thead>
                <tr>
                    <th>INV</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <!-- row 1 -->
                <tr>
                    <td>
                        <div>
                            <div class="font-bold">INV-1212</div>
                        </div>
                    </td>
                    <td>
                        <div>Rp. {{ number_format(100000) }}</div>
                    </td>
                    <td><span class="badge badge-success text-white text-wrap text-xs p-4 text-center">Sudah
                            dibayar</span></td>
                    <th>
                        <label for="modal_1" class="btn btn-ghost btn-xs">Detail</label>
                    </th>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Modal --}}
    <input type="checkbox" id="modal_1" class="modal-toggle">
    <div class="modal" role="dialog">
        <div class="modal-box px-3 h-[calc(600px)] overflow-hidden">
            <div class="bg-slate-200 w-full h-10 absolute top-0 left-0 right-0 flex items-center justify-between px-3">
                <div class="font-bold">Detail Pesanan</div>
                <label for="modal_1" class="btn btn-sm btn-circle bg-error"></label>
            </div>
            <div class="my-6 mb-0 flex flex-col gap-2">
                <div class="flex justify-between">
                    <div class="text-slate-500">No Invoice</div>
                    <div class="text-[#db8957] font-bold">INV-1212</div>
                </div>
                <div class="flex justify-between">
                    <div class="text-slate-500">Tanggal Pembelian</div>
                    <div class="text-[#db8957]">21 April 2001</div>
                </div>
                <div class="flex justify-between">
                    <div class="text-slate-500">Opsi Pesanan</div>
                    <div class="text-[#db8957]">Bawa Pulang</div>
                </div>
                <div class="flex justify-between">
                    <div class="text-slate-500">Nama Pelanggan</div>
                    <div class="text-[#db8957]">Niko Aditya</div>
                </div>
                <div class="flex justify-between">
                    <div class="text-slate-500">Status</div>
                    <div class="text-[#db8957]">
                        <div class="badge badge-success text-white">Sudah dibayar</div>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <div class="font-bold">Status Pesanan</div>
                <ul class="steps steps-horizontal lg:steps-horizontal w-full">
                    <li class="step step-success text-sm cursor-pointer">Wait</li>
                    <li class="step step-success text-sm cursor-pointer">Process</li>
                    <li class="step step-success text-sm cursor-pointer">Take Now</li>
                    <li class="step step-success text-sm cursor-pointer">Done</li>
                </ul>
            </div>
            <div class="mt-3">
                <div class="font-bold">Detail Menu</div>
                <div class="flex flex-col gap-4 overflow-y-auto h-[calc(100vh-65vh)]">
                    <div class="flex gap-2 shadow-md p-2 rounded-md">
                        <div class="w-16 h-16 bg-slate-300 rounded-md"></div>
                        <div class="flex flex-1 justify-between items-center">
                            <div>
                                <div class="font-bold">Wedang Uwuh</div>
                                <div class="text-slate-500 text-sm">Minuman</div>
                            </div>
                            <div class="font-bold">1 x Rp. 2,000</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
