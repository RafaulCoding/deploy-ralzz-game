<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create($slug)
    {
        $game = Game::where('slug', $slug)
            ->with(['products' => function ($q) {
                $q->where('is_active', true)->orderBy('price');
            }])
            ->firstOrFail();

        $paymentMethods = [
            ['id' => 'qris', 'name' => 'QRIS', 'icon' => 'fas fa-qrcode'],
            ['id' => 'gopay', 'name' => 'GoPay', 'icon' => 'fas fa-wallet'],
            ['id' => 'ovo', 'name' => 'OVO', 'icon' => 'fas fa-wallet'],
            ['id' => 'dana', 'name' => 'DANA', 'icon' => 'fas fa-wallet'],
            ['id' => 'shopeepay', 'name' => 'ShopeePay', 'icon' => 'fas fa-wallet'],
            ['id' => 'bca', 'name' => 'BCA Virtual Account', 'icon' => 'fas fa-university'],
            ['id' => 'bni', 'name' => 'BNI Virtual Account', 'icon' => 'fas fa-university'],
            ['id' => 'bri', 'name' => 'BRI Virtual Account', 'icon' => 'fas fa-university'],
            ['id' => 'mandiri', 'name' => 'Mandiri Virtual Account', 'icon' => 'fas fa-university'],
            ['id' => 'indomaret', 'name' => 'Indomaret', 'icon' => 'fas fa-store'],
            ['id' => 'alfamart', 'name' => 'Alfamart', 'icon' => 'fas fa-store'],
        ];

        return view('order.checkout', compact('game', 'paymentMethods'));
    }

    public function store(Request $request, $slug)
    {
        $game = Game::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'player_id' => 'required|string|min:3',
            'server_id' => 'nullable|string',
            'player_name' => 'nullable|string',
            'whatsapp' => 'required|string|min:10|max:15',
            'email' => 'nullable|email',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ]);

        $product = $game->products()->where('id', $validated['product_id'])->firstOrFail();

        $order = Order::create([
            'game_id' => $game->id,
            'product_id' => $product->id,
            'player_id' => $validated['player_id'],
            'server_id' => $validated['server_id'],
            'player_name' => $validated['player_name'],
            'whatsapp' => $validated['whatsapp'],
            'email' => $validated['email'],
            'payment_method' => $validated['payment_method'],
            'price' => $product->price,
            'status' => 'pending',
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('order.success', $order);
    }

    public function success(Order $order)
    {
        $order->load(['game', 'product']);
        return view('order.success', compact('order'));
    }
}