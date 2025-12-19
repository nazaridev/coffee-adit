<div class="flex flex-col gap-4">
    <div class="flex items-center justify-between p-4 shadow-md rounded-md">
        <div class="text-2xl font-bold text-[#db8957]">{{ !is_null($newItem->id) ? 'Edit Menu' : 'Tambah Menu' }}</div>
    </div>
    <form class="flex flex-col gap-4 shadow-md p-4 rounded-md" wire:submit="onSubmitMenu">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="flex flex-col gap-2">
                <span class="text-[#db8957] text-sm font-bold">Nama</span>
                <label class="input w-full">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"
                        class="icon icon-tabler icons-tabler-outline icon-tabler-coffee opacity-50">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path
                            d="M3 14c.83 .642 2.077 1.017 3.5 1c1.423 .017 2.67 -.358 3.5 -1c.83 -.642 2.077 -1.017 3.5 -1c1.423 -.017 2.67 .358 3.5 1" />
                        <path d="M8 3a2.4 2.4 0 0 0 -1 2a2.4 2.4 0 0 0 1 2" />
                        <path d="M12 3a2.4 2.4 0 0 0 -1 2a2.4 2.4 0 0 0 1 2" />
                        <path d="M3 10h14v5a6 6 0 0 1 -6 6h-2a6 6 0 0 1 -6 -6v-5z" />
                        <path d="M16.746 16.726a3 3 0 1 0 .252 -5.555" />
                    </svg>
                    <input type="text" class="grow" placeholder="Masukkan Nama Menu" wire:model='name' />
                </label>
                @error('name')
                    <span class="text-sm italic text-red-500 font-bold">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex flex-col gap-2">
                <span class="text-[#db8957] text-sm font-bold">Stok</span>
                <label class="input w-full">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"
                        class="icon icon-tabler icons-tabler-outline icon-tabler-brand-unsplash opacity-50">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M4 11h5v4h6v-4h5v9h-16zm5 -7h6v4h-6z" />
                    </svg>
                    <input type="number" class="grow" placeholder="Masukkan Stok Menu" wire:model='stock' />
                </label>
                @error('stock')
                    <span class="text-sm italic text-red-500 font-bold">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="flex flex-col gap-2">
                <span class="text-[#db8957] text-sm font-bold">Kategori</span>
                <select class="select w-full" wire:model='category_id'>
                    <option disabled selected class="text-slate-500">Pilih Menu Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('name')
                    <span class="text-sm italic text-red-500 font-bold">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex flex-col gap-2">
                <span class="text-[#db8957] text-sm font-bold">Harga</span>
                <label class="input w-full">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"
                        class="icon icon-tabler icons-tabler-outline icon-tabler-receipt-2 opacity-50">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16l-3 -2l-2 2l-2 -2l-2 2l-2 -2l-3 2" />
                        <path d="M14 8h-2.5a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3h-2.5m2 0v1.5m0 -9v1.5" />
                    </svg>
                    <input type="number" class="grow" placeholder="Masukkan Harga Menu" wire:model='price' />
                </label>
                @error('price')
                    <span class="text-sm italic text-red-500 font-bold">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="flex flex-col gap-4 justify-between">
            <div class="flex flex-col gap-2 order-2">
                <span class="text-[#db8957] text-sm font-bold">Foto</span>
                <input type="file" id="image" class="hidden" wire:model='image'>
                <label class="w-32 h-32 bg-slate-200 rounded-md flex justify-center items-center cursor-pointer"
                    for="image">
                    @if ($image)
                        <img src="{{ $image->temporaryUrl() }}" alt=""
                            class="object-cover w-full h-full overflow-hidden rounded-md">
                    @else
                        @if (!is_null($imagePreview))
                            <img src="{{ asset('storage/images/' . $imagePreview) }}" alt=""
                                class="object-cover w-full h-full overflow-hidden rounded-md">
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-polaroid opacity-50">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path
                                    d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                <path d="M4 16l16 0" />
                                <path d="M4 12l3 -3c.928 -.893 2.072 -.893 3 0l4 4" />
                                <path d="M13 12l2 -2c.928 -.893 2.072 -.893 3 0l2 2" />
                                <path d="M14 7l.01 0" />
                            </svg>
                        @endif
                    @endif
                </label>
            </div>
            <div class="flex flex-col gap-2 order-1">
                <span class="text-[#db8957] text-sm font-bold">Deskripsi</span>
                <textarea class="textarea w-full" placeholder="Deskripsi Menu" wire:model='description'></textarea>
            </div>
        </div>

        <button class="btn btn-success text-white mt-4">{{ $newItem->id ? 'Simpan Data' : 'Tambah Data' }}</button>
    </form>
</div>
