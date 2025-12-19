<div class="flex flex-col gap-4">
    <div class="flex items-center justify-between p-4 shadow-md rounded-md">
        <div class="text-2xl font-bold text-[#db8957]">Laporan Pendapatan Per Menu</div>
    </div>
    <div>
        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <!-- head -->
                <thead>
                    <tr>
                        <th></th>
                        <th>Menu</th>
                        <th>Harga</th>
                        <th>Jumlah Terjual</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- row 1 -->
                    <tr>
                        <td>1</td>
                        <td>Wedang Uwuh</td>
                        <td>Rp. {{ number_format(20000) }}</td>
                        <td>{{ 20 }}</td>
                        <td>Rp. {{ number_format(200000) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
