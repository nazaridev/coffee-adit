<div class="flex flex-col gap-4">
    @if (Session::get('message'))
        <div role="alert" class="alert alert-success text-white">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ Session::get('message') }}</span>
        </div>
    @endif

    <div class="flex items-center justify-between p-4 shadow-md rounded-md">
        <div class="text-2xl font-bold text-[#db8957]">Data Meja</div>
        <div class="flex gap-2">
            <a href="{{ route('dashboard.meja.tambah') }}" wire:navigate
                class="w-12 h-12 bg-blue-500 text-white flex justify-center items-center btn btn-circle">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-plus">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M12 5l0 14" />
                    <path d="M5 12l14 0" />
                </svg>
            </a>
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
                    <th>Nama</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <!-- row 1 -->
                @forelse ($tables as $table)
                    <tr>
                        <td>
                            <div class="font-bold">{{ $table->name }}</div>
                        </td>
                        <td>
                            <div
                                class="badge text-white {{ $table->status == 'available' ? 'badge-success' : 'badge-error' }}">
                                {{ $table->status }}</div>
                        </td>
                        <th>
                            <a href="{{ route('dashboard.meja.detail', $table) }}"
                                class="btn btn-ghost btn-xs">Detail</a>
                        </th>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Data Masih Kosong</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
