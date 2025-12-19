<?php

namespace App\Livewire\Panel;

use Livewire\Attributes\Title;
use Livewire\Component;

class Order extends Component
{
    #[Title("Pesanan")]
    public function render()
    {
        return view('livewire.panel.order');
    }
}
