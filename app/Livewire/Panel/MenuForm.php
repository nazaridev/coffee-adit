<?php

namespace App\Livewire\Panel;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class MenuForm extends Component
{
    use WithFileUploads;

    public $newItem;
    public $categories;
    public $imagePreview;

    #[Validate('required|min:3')]
    public $name;
    
    public $description;
    
    #[Validate('required')]
    public $price;
    
    #[Validate('required')]
    public $stock;
    
    #[Validate('required')]
    public $category_id;

    #[Validate('nullable|image|max:2048')]
    public $image;

    public function __construct()
    {
        $this->categories = Category::get();
    }

    public function onSubmitMenu()
    {
        $this->validate();

        if (!is_null($this->image)) {
            $newName = "item"."-".time().".".$this->image->getClientOriginalExtension();
            
            $this->image->storeAs("images", $newName);
            $this->image = $newName;
        }

        if (is_null($this->newItem->id)) {
            Item::create([
                "name" => $this->name,
                "description" => $this->description,
                "price" => $this->price,
                "stock" => $this->stock,
                "category_id" => $this->category_id,
                "image" => $this->image
            ]);

            Session::flash('message', 'Tambah Data berhasil');
        }else {
            if (!is_null($this->image) && $this->image != $this->imagePreview) {
                Storage::disk('public')->delete('images/'.$this->imagePreview);
            }
            
            $this->newItem->update([
                "name" => $this->name,
                "description" => $this->description,
                "price" => $this->price,
                "stock" => $this->stock,
                "category_id" => $this->category_id,
                "image" => !is_null($this->image) && $this->image != $this->imagePreview ? $this->image : $this->imagePreview
            ]);

            Session::flash('message', 'Data berhasil diperbarui');
        }

        return $this->redirect(route('dashboard.menu'), true);
    }

    public function mount(Item $item)
    {
        if (!is_null($item)) {
            $this->newItem = $item;

            $this->name = $this->newItem->name;
            $this->stock = $this->newItem->stock;
            $this->category_id = $this->newItem->category_id;
            $this->price = $this->newItem->price;
            $this->description = $this->newItem->description;
            $this->imagePreview = $this->newItem->image;
        }
    }

    public function render()
    {
        return view('livewire.panel.menu-form')->title(!is_null($this->newItem->id) ? "Edit Menu" : "Tambah Menu");
    }
}
