<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ordersQuery = Order::query();
        $productsQuery = Product::query();
        $storesQuery = Store::query();
        $sellerStore = null;

        if (Auth::user()->type === 'seller') {
            $sellerStore = Store::where('user_id', Auth::id())->first();

            if ($sellerStore) {
                $ordersQuery->where('store_id', $sellerStore->id);
                $productsQuery->where('store_id', $sellerStore->id);
                $storesQuery->whereKey($sellerStore->id);
            } else {
                $ordersQuery->whereRaw('1 = 0');
                $productsQuery->whereRaw('1 = 0');
                $storesQuery->whereRaw('1 = 0');
            }
        }

        $orders = (clone $ordersQuery)->get();
        $stores = $storesQuery->get();
        $products = $productsQuery->get();
        $total_customers = (clone $ordersQuery)->whereNotNull('user_id')->distinct('user_id')->count('user_id');
        $countPendingOrders = (clone $ordersQuery)->where('status', 'Pending')->count();
        $countProcessingOrders = (clone $ordersQuery)->where('status', 'Processing')->count();
        $countFailedOrders = (clone $ordersQuery)->where('status', 'Failed')->count();
        $countDeliveringOrders = (clone $ordersQuery)->where('status', 'Delivering')->count();
        $countCompletedOrders = (clone $ordersQuery)->where('status', 'Completed')->count();

        $mostFrequentCustomers = (clone $ordersQuery)
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->select('users.id', 'users.name', 'users.image', DB::raw('COUNT(orders.id) as total_orders'), DB::raw('SUM(orders.total) as total_price'))
            ->groupBy('users.id', 'users.name', 'users.image')
            ->orderBy('total_orders', 'desc')
            ->take(5)
            ->get();

        $mostFrequentStores = (clone $ordersQuery)
            ->join('stores', 'orders.store_id', '=', 'stores.id')
            ->whereNotNull('orders.store_id')
            ->select('stores.id', 'stores.name', 'stores.logo_image', DB::raw('COUNT(orders.id) as total_orders'),DB::raw('SUM(orders.total) as total_price'))
            ->groupBy('stores.id', 'stores.name', 'stores.logo_image')
            ->orderBy('total_orders', 'desc')
            ->take(5)
            ->get();



        return view('Admin.index',[
            'orders' => $orders,
            'stores' => $stores,
            'products' => $products,
            'total_customers' => $total_customers,
            'countPendingOrders' => $countPendingOrders,
            'countProcessingOrders' => $countProcessingOrders,
            'countFailedOrders' => $countFailedOrders,
            'countDeliveringOrders' => $countDeliveringOrders,
            'countCompletedOrders' => $countCompletedOrders,
            'mostFrequentCustomers' => $mostFrequentCustomers,
            'mostFrequentStores' => $mostFrequentStores,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
