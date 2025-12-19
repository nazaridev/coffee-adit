<?php

namespace App\Livewire\Customer;

use App\Models\Cart as ModelsCart;
use Livewire\Component;

class Cart extends Component
{
    protected $listeners = ['cartUpdated' => '$refresh', 'onAmountPrice' => 'onAmountCart'];

    public $carts;
    public $amountCart;

    public function mount()
    {
        $this->carts = ModelsCart::with('item.category')->where('customer_id', 1)->get();
        $this->onAmountCart();
    }

    public function onCheckout()
    {
        if (count($this->carts) == 0) {
            return $this->redirect(route('customer.home'), true);
        }

        return $this->redirect(route('customer.option-order'), true);
    }

    public function onAmountCart()
    {
        $this->amountCart = ModelsCart::where('customer_id', 1)->get()->sum(function($i) {
            return $i->qty * $i->item->price;
        });
    }

    public function render()
    {
        return view('livewire.customer.cart');
    }
}
