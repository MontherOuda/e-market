<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Symfony\Component\Intl\Countries;
use Throwable;

class CheckoutController extends Controller
{
    public function create()
    {
        $cart = Cart::with('product')->where('cookie_id','=', $this->getCookieId())->get();
        $total =  $cart->sum(function($item) {
            return $item->quantity * $item->product->price  ;
        });

        return view('Front.checkout.create', [
            'cart' => $cart,
            'total' => $total,
            'user' => Auth::check()? Auth::user() : new User(),
            'countries' => Countries::getNames('ar'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'billing_firstname' => 'required',
            'billing_lastname' => 'required',
            'billing_email' => 'required|email',
            'billing_phone' => 'required',
            'billing_address' => 'required',
            'billing_city' => 'required',
            'billing_postalcode' => 'required',
            'billing_country' => 'required',
        ]);

        $cookieId = $this->getCookieId();
        $cart = Cart::with('product')->where('cookie_id','=', $cookieId)->get();

        if ($cart->isEmpty()) {
            return Redirect::route('front.cart')->with('error', 'Your cart is empty.');
        }

        if ($cart->contains(fn ($item) => ! $item->product)) {
            return Redirect::route('front.cart')->with('error', 'One of the products in your cart is no longer available.');
        }

        $storeIds = $cart->pluck('product.store_id')->filter()->unique()->values();

        if ($storeIds->count() !== 1) {
            return Redirect::route('front.cart')->with('error', 'Please checkout products from one store at a time.');
        }

        $total =  $cart->sum(function($item) {
            return $item->quantity * $item->product->price  ;
        });


        $request->merge([
            'user_id' => Auth::id(),
            'store_id' => $storeIds->first(),
            'total' => $total,
        ]);

        DB::beginTransaction();
        try {
            $order = Order::create($request->only([
                'user_id',
                'store_id',
                'total',
                'billing_firstname',
                'billing_lastname',
                'billing_email',
                'billing_phone',
                'billing_address',
                'billing_city',
                'billing_postalcode',
                'billing_country',
                'shipping_firstname',
                'shipping_lastname',
                'shipping_email',
                'shipping_phone',
                'shipping_address',
                'shipping_city',
                'shipping_postalcode',
                'shipping_country',
            ]));
            foreach ($cart as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                ]);
            }

            Cart::where('cookie_id', $cookieId)->delete();

            DB::commit();

        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
         return Redirect::route('front.orders.show', $order->id);
        
    }

    protected function getCookieId()
    {
        $cookie_id = Cookie::get('cart_cookie_id');
        if (!$cookie_id) {
            $cookie_id = Str::uuid();
            Cookie::queue('cart_cookie_id', $cookie_id, 60 * 24 * 30);
        }
        return $cookie_id;
    }
}
