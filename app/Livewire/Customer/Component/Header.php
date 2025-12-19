<?php

namespace App\Livewire\Customer\Component;

use App\Models\Cart;
use App\Models\Category;
use Livewire\Component;

class Header extends Component
{
    protected $listeners = ['onCartCounter' => 'refreshCounter'];

    public $categories;
    public $countCart;

    public function mount()
    {
        $this->categories = Category::get();
        $this->refreshCounter();
    }

    public function refreshCounter()
    {
        $this->countCart = Cart::where('customer_id', 1)->sum('qty');
    }

    public function render()
    {
        return view('livewire.customer.component.header');
    }
}
