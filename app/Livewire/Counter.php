<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public $title = "Halaman Counter";

    public function render()
    {
        return view('livewire.counter')->title($this->title);
    }
}
