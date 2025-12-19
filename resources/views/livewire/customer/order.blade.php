<div class="max-w-md w-full h-[calc(100vh-64px)] flex flex-col p-4 gap-2 overflow-y-auto">
    @foreach ($orders as $order)
        @livewire('customer.component.card-payment', ['order' => $order])
    @endforeach
</div>
