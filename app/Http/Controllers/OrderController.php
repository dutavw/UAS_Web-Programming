<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return view('order.index', [
            'makanan' => Menu::where('category','makanan')->get(),
            'minuman' => Menu::where('category','minuman')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required',
            'total' => 'required|numeric'
        ]);

        $items = [];

        DB::transaction(function () use ($request, &$items) {

            $order = Order::create([
                'total_price' => $request->total
            ]);

            foreach ($request->items as $item) {
                $data = json_decode($item, true);

                $order->items()->create([
                    'menu_id' => $data['menu_id'],
                    'quantity' => $data['quantity'],
                    'price' => $data['price']
                ]);

                // simpan untuk popup
                $menu = Menu::find($data['menu_id']);
                $items[] = [
                    'name' => $menu->name,
                    'quantity' => $data['quantity'],
                    'price' => $data['price']
                ];
            }
        });

        return redirect()
            ->route('order.index')
            ->with('order_success', true)
            ->with('order_items', $items)
            ->with('order_total', $request->total);
    }

}
