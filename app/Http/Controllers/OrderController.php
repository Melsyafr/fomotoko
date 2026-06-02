<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        try {
            $order = DB::transaction(function () use ($request) {
                $product = Product::where('id', $request->product_id)->lockForUpdate()->first();

                if ($product->stock < $request->quantity) {
                    throw new \Exception('Insufficient inventory', 400);
                }

                $product->stock -= $request->quantity;
                $product->save();

                $order = Order::create([
                    'total_amount' => $product->price * $request->quantity
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $request->quantity,
                    'price' => $product->price
                ]);

                return $order;
            });

            return response()->json([
                'message' => 'Order successful',
                'order' => $order
            ], 201);

        } catch (\Exception $e) {
            $status = $e->getCode() == 400 ? 400 : 500;
            return response()->json(['error' => $e->getMessage()], $status);
        }
    }
}