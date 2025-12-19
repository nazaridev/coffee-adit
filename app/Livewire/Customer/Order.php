<?php

namespace App\Livewire\Customer;

use App\Models\Order as ModelsOrder;
use Livewire\Component;

class Order extends Component
{
    public $orders;

    public function mount()
    {
        $this->orders = ModelsOrder::where('customer_id', 1)->get();
    }

    public function render()
    {
        return view('livewire.customer.order');
    }
}
