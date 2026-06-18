<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Gate::authorize('orders.index');

        $orders = $this->ordersForCurrentUser()->get();

        return view('Admin.orders.index',[
            'orders' => $orders,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('orders.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        Gate::authorize('orders.create');

    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        // Gate::authorize('orders.view');

        return view('Admin.orders.show',[
            'order' => $order,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $status)
    {
        // Gate::authorize('orders.update');

        $orders = $this->ordersForCurrentUser()
            ->where('status', $status)
            ->get();

        return view('Admin.orders.index',[
            'orders' => $orders,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderRequest $request, Order $order)
    {
        Gate::authorize('orders.update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        Gate::authorize('orders.delete');
    }

    private function ordersForCurrentUser()
    {
        if (Auth::user()->type === 'seller') {
            $store = Store::where('user_id', Auth::id())->first();

            return Order::query()->when(
                $store,
                fn ($query) => $query->where('store_id', $store->id),
                fn ($query) => $query->whereRaw('1 = 0')
            );
        }

        return Order::query();
    }
}
