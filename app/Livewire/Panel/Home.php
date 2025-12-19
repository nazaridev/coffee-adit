<?php

namespace App\Livewire\Panel;

use Livewire\Attributes\Title;
use Livewire\Component;

class Home extends Component
{
    #[Title("Beranda")]
    public function render()
    {
        return view('livewire.panel.home');
    }
}
