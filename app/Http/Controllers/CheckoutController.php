<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $total = collect($cart)->sum(function($item){ return $item['price'] * $item['quantity']; });
        return view('checkout.index', compact('cart','total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        $cart = Session::get('cart', []);
        if(empty($cart)){
            return redirect()->back()->with('error','Keranjang kosong!');
        }

        $total = collect($cart)->sum(function($item){ return $item['price'] * $item['quantity']; });

        $order = Order::create([
            'user_id' => Auth::id() ?? 1, // sementara pakai user 1
            'no_pesanan' => 'ORD-'.strtoupper(uniqid()),
            'total_harga' => $total,
            'status' => 'pending',
            'catatan' => $request->catatan,
            'metode_pembayaran' => $request->metode_pembayaran
        ]);

        Session::forget('cart'); // kosongkan keranjang

        return redirect()->route('order.show',$order->id)->with('success','Pesanan berhasil dibuat!');
    }

    public function show(Order $order)
    {
        return view('checkout.show', compact('order'));
    }
}
