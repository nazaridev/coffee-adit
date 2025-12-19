<?php

namespace App\Livewire\Customer;

use App\Models\Cart;
use App\Models\Item;
use Livewire\Attributes\Title;
use Livewire\Component;

class Home extends Component
{
    public $items;
    public $cartCount;

    public function mount()
    {
        $this->items = Item::with('category')->get();
    }

    public function onAddToCart(Item $item)
    {
        $cart = Cart::firstOrNew([
            "customer_id" => 1,
            "item_id" => $item->id,
        ]);

        if (!$cart->exists) {
            $cart->qty = 1;
        }else {
            $cart->increment('qty');
        }

        $cart->save();
        $this->dispatch('onCartCounter');

        $this->dispatch('swal:toast', [
            'type' => 'success',
            'message' => $item->name.' masuk ke keranjang!'
        ]);
    }

    #[Title("Angkringan WDW App")]
    public function render()
    {
        return view('livewire.customer.home');
    }
}
