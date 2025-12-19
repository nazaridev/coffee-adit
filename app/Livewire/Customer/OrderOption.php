<?php

namespace App\Livewire\Customer;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class OrderOption extends Component
{
    public function mount()
    {
        $this->isCartEmpty();
    }

    public function onOrderOption($orderType)
    {
        $cart = Cart::with('item')->where('customer_id', 1);

        $validOrderType = ['dinein' => 'dine_in', 'takeaway' => 'takeaway'];
        $mappedType = $validOrderType[$orderType] ?? abort(400, "Invalid Order Type");

        $orderItem = $cart->get()->map(function ($model, $key) {
            return [
                'item_id' => $model->item->id,
                'qty' => $model->qty,
                'price' => $model->item->price,
            ];
        })->toArray();

        try {
            DB::transaction(function() use($cart, $mappedType, $orderItem) {
                $order = Order::create([
                    'customer_id' => 1,
                    'total_amount' => $cart->get()->sum(function($i){return $i->qty * $i->item->price;}),
                    'payment_method' => 'midtrans',
                    'order_type' => $mappedType,
                ]);

                $order->items()->createMany($orderItem);

                $cart->delete();

                return $this->redirect(route('customer.home'), true);
            });
        } catch (\Throwable $th) {
            abort(500, "Internal Server Error");
        }
    }

    public function isCartEmpty()
    {
        $cart = Cart::where('customer_id', 1)->count();

        if($cart < 1) {
            return $this->redirect(route('customer.home'), true);
        }
    }

    public function render()
    {
        return view('livewire.customer.order-option');
    }
}
