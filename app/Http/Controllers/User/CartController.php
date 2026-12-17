<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreCartRequest;
use App\Http\Requests\User\UpdateCartRequest;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cartItems = $request->user()
            ->cartItems()
            ->with('product.category')
            ->latest()
            ->get();

        $totalPrice = (int) $cartItems->sum(fn (CartItem $item): int => $item->subtotal());

        return view('user.cart.index', [
            'cartItems' => $cartItems,
            'totalPrice' => $totalPrice,
        ]);
    }

    public function store(StoreCartRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $product = Product::query()->findOrFail((int) $validated['product_id']);
        $requestedQty = (int) $validated['quantity'];

        if (! $product->is_active || $product->stock < 1) {
            return back()->with('error', 'Maaf, produk ini sedang tidak tersedia atau stok habis.');
        }

        $existingItem = CartItem::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        $newQty = $requestedQty + ($existingItem ? (int) $existingItem->quantity : 0);

        if ($newQty > $product->stock) {
            return back()->with('error', "Stok tidak mencukupi. Maksimal stok tersedia untuk {$product->name} adalah {$product->stock} unit.");
        }

        if ($existingItem !== null) {
            $existingItem->update(['quantity' => $newQty]);
        } else {
            CartItem::query()->create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'quantity' => $requestedQty,
            ]);
        }

        return back()->with('success', "{$product->name} berhasil ditambahkan ke keranjang.");
    }

    public function update(UpdateCartRequest $request, CartItem $cartItem): RedirectResponse
    {
        if ($cartItem->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke item keranjang ini.');
        }

        $cartItem->load('product');
        $newQty = (int) $request->validated()['quantity'];

        if ($cartItem->product === null || ! $cartItem->product->is_active) {
            $cartItem->delete();

            return redirect()->route('cart.index')->with('error', 'Produk sudah tidak tersedia dan dihapus dari keranjang.');
        }

        if ($newQty > $cartItem->product->stock) {
            return back()->with('error', "Jumlah melebihi stok tersedia ({$cartItem->product->stock} unit).");
        }

        $cartItem->update(['quantity' => $newQty]);

        return redirect()->route('cart.index')->with('success', 'Jumlah item keranjang berhasil diperbarui.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        if ($cartItem->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus item keranjang ini.');
        }

        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
