<?php

namespace App\Livewire\Customer\Component;

use App\Models\Cart;
use Livewire\Component;

class CardCart extends Component
{
    public $cart;

    public function mount($cart)
    {
        $this->cart = $cart;
    }

    public function onIncrement()
    {
        $this->cart->increment('qty');
        $this->cart->save();

        $this->dispatch('onAmountPrice');
    }

    public function onDecrement()
    {
        if ($this->cart->qty > 1) {
            $this->cart->decrement('qty');
            $this->cart->save();
        }else {
            $this->cart->delete();

            $this->dispatch('cartUpdated');
        }

        $this->dispatch('onAmountPrice');
    }

    public function render()
    {
        return view('livewire.customer.component.card-cart');
    }
}
