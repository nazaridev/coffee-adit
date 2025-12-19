<?php

namespace App\Livewire\Panel;

use App\Models\Item;
use Livewire\Attributes\Title;
use Livewire\Component;

class Menu extends Component
{
    public $items;

    public function __construct()
    {
        $this->items = Item::with('category')->get();
    }

    #[Title("Menu")]
    public function render()
    {
        return view('livewire.panel.menu');
    }
}
