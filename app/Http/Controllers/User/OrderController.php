<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreCheckoutRequest;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with(['items.product'])
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('user.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $cartItems = $request->user()
            ->cartItems()
            ->with('product.category')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang Anda masih kosong. Pilih produk terlebih dahulu sebelum checkout.');
        }

        $totalPrice = (int) $cartItems->sum(fn (CartItem $item): int => $item->subtotal());

        return view('user.orders.checkout', [
            'cartItems' => $cartItems,
            'totalPrice' => $totalPrice,
            'paymentMethods' => Order::PAYMENT_METHODS,
        ]);
    }

    public function store(StoreCheckoutRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        try {
            $order = DB::transaction(function () use ($user, $validated): Order {
                $cartItems = $user->cartItems()
                    ->with('product')
                    ->get();

                if ($cartItems->isEmpty()) {
                    throw new RuntimeException('Keranjang belanja kosong.');
                }

                $totalPrice = 0;
                $orderLines = [];

                foreach ($cartItems as $item) {

                    $product = Product::query()->lockForUpdate()->find($item->product_id);

                    if ($product === null || ! $product->is_active) {
                        throw new RuntimeException('Salah satu produk di keranjang sudah tidak aktif.');
                    }

                    if ($product->stock < $item->quantity) {
                        throw new RuntimeException("Stok {$product->name} hanya tersisa {$product->stock} unit.");
                    }

                    $lineSubtotal = (int) $product->price * (int) $item->quantity;
                    $totalPrice += $lineSubtotal;

                    $orderLines[] = [
                        'product' => $product,
                        'quantity' => (int) $item->quantity,
                        'price' => (int) $product->price,
                    ];
                }

                $order = Order::query()->create([
                    'user_id' => $user->id,
                    'order_code' => Order::generateOrderCode(),
                    'total_price' => $totalPrice,
                    'status' => Order::STATUS_PENDING,
                    'address' => $validated['address'],
                    'payment_method' => $validated['payment_method'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                foreach ($orderLines as $line) {
                    OrderItem::query()->create([
                        'order_id' => $order->id,
                        'product_id' => $line['product']->id,
                        'quantity' => $line['quantity'],
                        'price' => $line['price'],
                    ]);

                    $line['product']->decrement('stock', $line['quantity']);
                }

                $user->cartItems()->delete();

                return $order;
            });
        } catch (RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order)
            ->with('success', "Pesanan {$order->order_code} berhasil dibuat.");
    }

    public function show(Request $request, Order $order): View
    {
        if ($order->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403, 'Anda tidak berhak melihat detail pesanan ini.');
        }

        $order->load(['items.product.category', 'user']);

        return view('user.orders.show', [
            'order' => $order,
        ]);
    }
}
