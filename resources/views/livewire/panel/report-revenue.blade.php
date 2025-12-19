<div class="flex flex-col gap-4">
    <div class="flex items-center justify-between p-4 shadow-md rounded-md">
        <div class="text-2xl font-bold text-[#db8957]">Laporan Pendapatan</div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div class="flex flex-col gap-2">
            <label class="font-bold" for="from">Dari</label>
            <input type="date" class="input w-full" id="from" />
        </div>
        <div class="flex flex-col gap-2">
            <label class="font-bold" for="to">Sampai</label>
            <input type="date" class="input w-full" id="to" />
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-green-400 text-white p-2 flex justify-center btn rounded-lg">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-filter">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path
                    d="M4 4h16v2.172a2 2 0 0 1 -.586 1.414l-4.414 4.414v7l-6 2v-8.5l-4.48 -4.928a2 2 0 0 1 -.52 -1.345v-2.227z" />
            </svg>
        </div>
        <div class="bg-red-400 text-white p-2 flex justify-center btn rounded-lg">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-x">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M18 6l-12 12" />
                <path d="M6 6l12 12" />
            </svg>
        </div>
    </div>
    <div>
        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <!-- head -->
                <thead>
                    <tr>
                        <th></th>
                        <th>Jumlah Transaksi</th>
                        <th>Total Pendapatan</th>
                        <th>Rerata Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- row 1 -->
                    <tr>
                        <th>1</th>
                        <td>10</td>
                        <td>Rp. {{ number_format(100000) }}</td>
                        <td>Rp. {{ number_format(100000) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
