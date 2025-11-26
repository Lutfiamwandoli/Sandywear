<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
    use Barryvdh\DomPDF\Facade\Pdf;

use App\Http\Requests\CheckoutRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display user's order history
     */
    public function index()
    {
        $orders = Auth::user()->orders()
            ->with(['orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Show specific order details
     */
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to order');
        }

        $order->load(['orderItems.product', 'orderItems.variant']);

        return view('orders.show_detail', compact('order'));
    }

    /**
     * Show checkout page
     */
    public function checkout()
    {
        $cartItems = Auth::user()->cartItems()->with(['product', 'variant'])->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        foreach ($cartItems as $item) {
            $stock = $item->variant ? $item->variant->stock : $item->product->stock;
            if ($item->quantity > $stock) {
                $name = $item->product->name;
                $variant = $item->variant ? (" (" . $item->variant->name . ")") : '';
                return redirect()->route('cart.index')
                    ->with('error', "Insufficient stock for {$name}{$variant}. Only {$stock} items available.");
            }
        }

        $total = $cartItems->sum(function($item) {
            $price = $item->variant ? $item->variant->price : $item->product->price;
            return $item->quantity * $price;
        });
        $shippingCost = $total >= 500000 ? 0 : 25000;
        $grandTotal = $total + $shippingCost;

        $addresses = Auth::user()->addresses()->get();

        return view('checkout.index', compact('cartItems', 'total', 'shippingCost', 'grandTotal', 'addresses'));
    }

    /**
     * Process checkout and create order
     */
  public function processCheckout(CheckoutRequest $request)
{
    
    $cartItems = Auth::user()->cartItems()->with(['product', 'variant'])->get();

    if ($cartItems->isEmpty()) {
        return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
    }

    DB::beginTransaction();

    try {
        // Hitung subtotal
        $subtotal = $cartItems->sum(function($item) {
            $price = $item->variant ? $item->variant->price : $item->product->price;
            return $item->quantity * $price;
        });

        // Ongkir
        $shippingCost = $subtotal >= 500000 ? 0 : 25000;
        $total = $subtotal + $shippingCost;

        // Ambil alamat pengiriman
        $address = Auth::user()->addresses()->findOrFail($request->shipping_address_id);

        $fullAddress = $address->name . ', ' . $address->phone . ', ' .
                       $address->address_line_1 . ' ' . $address->address_line_2 . ', ' .
                       $address->city . ', ' . $address->state . ', ' . $address->country .
                       ' (' . $address->postal_code . ')';

        // Simpan order
        $order = Order::create([
            'user_id'          => Auth::id(),
            'order_number'     => Order::generateOrderNumber(),
            'total_amount'     => $total,
            'status'           => Order::STATUS_PENDING,
            'shipping_address' => $fullAddress,
            'shipping_method'  => $request->shipping_method,
            'payment_method'   => $request->payment_method,
            'notes'            => $request->notes,
        ]);

        // Simpan detail item
        foreach ($cartItems as $cartItem) {
            $stock = $cartItem->variant ? $cartItem->variant->stock : $cartItem->product->stock;

            if ($cartItem->quantity > $stock) {
                $name = $cartItem->product->name;
                $variant = $cartItem->variant ? (" (" . $cartItem->variant->name . ")") : '';
                throw new \Exception("Stok tidak mencukupi untuk {$name}{$variant}");
            }

            $price = $cartItem->variant ? $cartItem->variant->price : $cartItem->product->price;

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $cartItem->product_id,
                'variant_id' => $cartItem->variant_id,
                'quantity'   => $cartItem->quantity,
                'price'      => $price,
            ]);

            // Kurangi stok
            if ($cartItem->variant) {
                $cartItem->variant->decrement('stock', $cartItem->quantity);
            } else {
                $cartItem->product->decrement('stock', $cartItem->quantity);
            }
        }

        // Kosongkan keranjang
        Auth::user()->cartItems()->delete();

        DB::commit();

        return redirect()
            ->route('orders.confirmation', ['order' => $order->id])
            ->with('success', 'Pesanan berhasil dibuat!');

    } catch (\Exception $e) {
        // DB::rollBack();

        // return redirect()
        //     ->route('checkout.index')
        //     ->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        dd($e->getMessage());
    }
}
public function invoicePage(Order $order)
{
    return view('orders.invoice', compact('order'));
}

  /**
   * 
     * Show order confirmation page
     */
    public function confirmation(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to order');
        }

        $order->load(['orderItems.product', 'orderItems.variant']);

        return view('orders.confirmation_new', compact('order'));
    }

    /**
     * Show order detail page
     */
    public function showDetail(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to order');
        }

        $order->load(['orderItems.product', 'orderItems.variant']);

        return view('orders.show', compact('order'));
    }

    /**
     * Cancel an order (if allowed)
     */
    public function cancel(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to order');
        }

        if (!$order->canBeCancelled()) {
            return redirect()->route('orders.show', $order)
                ->with('error', 'This order cannot be cancelled');
        }

        DB::beginTransaction();

        try {
            foreach ($order->orderItems as $item) {
                if ($item->variant) {
                    $item->variant->increment('stock', $item->quantity);
                } else {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => Order::STATUS_CANCELLED]);

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'Order cancelled successfully');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('orders.show', $order)
                ->with('error', 'Failed to cancel order: ' . $e->getMessage());
        }
    }

    /**
     * Cancel a single order item
     */
    public function cancelItem(OrderItem $orderItem)
    {
        $order = $orderItem->order;

        if ($order->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($order->status !== Order::STATUS_PENDING) {
            return response()->json(['success' => false, 'message' => 'Order cannot be modified.'], 400);
        }

        DB::beginTransaction();

        try {
            if ($orderItem->variant) {
                $orderItem->variant->increment('stock', $orderItem->quantity);
            } else {
                $orderItem->product->increment('stock', $orderItem->quantity);
            }

            $orderItem->delete();
            
            $order->load('orderItems');

            if ($order->orderItems->isEmpty()) {
                $order->update([
                    'status' => Order::STATUS_CANCELLED,
                    'total_amount' => 0
                ]);
            } else {
                $newSubtotal = $order->orderItems->sum(function($item) {
                    return $item->price * $item->quantity;
                });
                
                $newShippingCost = $newSubtotal >= 500000 ? 0 : 25000;
                $newTotal = $newSubtotal + $newShippingCost;

                $order->update(['total_amount' => $newTotal]);
            }
            
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Item cancelled successfully.']);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Failed to cancel item: ' . $e->getMessage()], 500);
        }
    }

public function invoice(Order $order)
{
    $pdf = Pdf::loadView('orders.invoice', compact('order'))
              ->setPaper('a4');

    return $pdf->download('invoice-' . $order->order_number . '.pdf');
}

}
