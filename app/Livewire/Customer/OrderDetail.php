<?php

namespace App\Livewire\Customer;

use App\Models\Order;
use Livewire\Component;

class OrderDetail extends Component
{
    public $order;
    public $orderStatus;
    
    public function mount(Order $order)
    {
        $this->order = $order;
        $this->orderStatus = ['wait', 'process', 'completed', 'done'];
    }

    public function render()
    {
        return view('livewire.customer.order-detail');
    }
}
