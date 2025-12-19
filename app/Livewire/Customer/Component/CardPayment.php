<?php

namespace App\Livewire\Customer\Component;

use Livewire\Component;

class CardPayment extends Component
{
    public $order;

    public function mount($order)
    {
        $this->order = $order;
    }

    public function render()
    {
        return view('livewire.customer.component.card-payment');
    }
}
