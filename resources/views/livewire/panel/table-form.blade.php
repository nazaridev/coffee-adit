<div class="flex flex-col gap-4">
    <div class="flex items-center justify-between p-4 shadow-md rounded-md">
        <div class="text-2xl font-bold text-[#db8957]">{{ is_null($newTable->id) ? 'Tambah Meja' : 'Edit Meja' }}</div>
    </div>
    <form class="flex flex-col gap-4 shadow-md p-4 rounded-md" wire:submit="onSubmitTable">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="flex flex-col gap-2">
                <span class="text-[#db8957] text-sm font-bold">Nama</span>
                <label class="input w-full">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"
                        class="icon icon-tabler icons-tabler-outline icon-tabler-desk opacity-50">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M3 6h18" />
                        <path d="M4 6v13" />
                        <path d="M20 19v-13" />
                        <path d="M4 10h16" />
                        <path d="M15 6v8a2 2 0 0 0 2 2h3" />
                    </svg>
                    <input type="text" class="grow" placeholder="Masukkan Nama Meja" wire:model='name' />
                </label>
                @error('name')
                    <span class="text-sm italic text-red-500 font-bold">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <button
            class="btn btn-success text-white mt-4">{{ is_null($newTable->id) ? 'Tambah Meja' : 'Edit Meja' }}</button>
    </form>
</div>
