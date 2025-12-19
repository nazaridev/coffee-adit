<?php

namespace App\Livewire\Panel;

use Livewire\Attributes\Title;
use Livewire\Component;

class OrderConfirm extends Component
{
    #[Title("Konfirmasi Pesanan")]
    public function render()
    {
        return view('livewire.panel.order-confirm');
    }
}
