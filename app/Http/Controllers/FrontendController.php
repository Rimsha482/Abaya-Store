<?php

namespace App\Http\Controllers;

use App\Models\Abaya;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FrontendController extends Controller
{
    /**
     * Storefront home page: Hero, Sale Highlights, Categories, Latest Products.
     */
    public function index(Request $request)
    {
        $categories = Category::withCount('abayas')->get();

        // Active sale items for Flash Sale section
        $saleProducts = Abaya::with('category')
            ->whereNotNull('sale_price')
            ->where('sale_price', '>', 0)
            ->whereColumn('sale_price', '<', 'price')
            ->latest()
            ->take(4)
            ->get();

        $query = Abaya::with('category');
        $this->applyProductFilters($query, $request);

        $products = $query->paginate(12)->withQueryString();
        $cart = session()->get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        $selectedCategory = $request->filled('category')
            ? $categories->firstWhere('id', $request->input('category'))
            : null;

        return view('frontend.home', compact(
            'categories',
            'saleProducts',
            'products',
            'cartCount',
            'selectedCategory'
        ));
    }

    /**
     * Full Shop & Sale Catalog Page.
     */
    public function shop(Request $request)
    {
        $categories = Category::withCount('abayas')->get();
        $fabrics = Abaya::whereNotNull('fabric')
            ->where('fabric', '!=', '')
            ->distinct()
            ->pluck('fabric');

        $query = Abaya::with('category');
        $this->applyProductFilters($query, $request);

        $products = $query->paginate(12)->withQueryString();
        $selectedCategory = $request->filled('category')
            ? $categories->firstWhere('id', $request->input('category'))
            : null;

        return view('frontend.shop', compact(
            'categories',
            'fabrics',
            'products',
            'selectedCategory'
        ));
    }

    /**
     * Dedicated Sale Page (shortcut to shop with on-sale filter).
     */
    public function sale(Request $request)
    {
        $request->merge(['sale' => 1]);
        return $this->shop($request);
    }

    /**
     * Product Detail Page.
     */
    public function show(Abaya $abaya)
    {
        $abaya->load('category');

        $relatedProducts = Abaya::with('category')
            ->where('id', '!=', $abaya->id)
            ->where('category_id', $abaya->category_id)
            ->latest()
            ->take(4)
            ->get();

        if ($relatedProducts->count() < 4) {
            $more = Abaya::with('category')
                ->where('id', '!=', $abaya->id)
                ->whereNotIn('id', $relatedProducts->pluck('id'))
                ->latest()
                ->take(4 - $relatedProducts->count())
                ->get();
            $relatedProducts = $relatedProducts->concat($more);
        }

        return view('frontend.product', compact('abaya', 'relatedProducts'));
    }

    /**
     * Store Info, Boutique Address & Contact Page.
     */
    public function about()
    {
        $categories = Category::withCount('abayas')->get();
        return view('frontend.about', compact('categories'));
    }

    /**
     * Dedicated Shopping Cart Page.
     */
    public function cart()
    {
        $cart = session()->get('cart', []);
        $summary = $this->calculateCartSummary($cart);

        return view('frontend.cart', [
            'cart' => $cart,
            'subtotal' => $summary['subtotal'],
            'shippingFee' => $summary['shippingFee'],
            'grandTotal' => $summary['grandTotal'],
            'savings' => $summary['savings'],
        ]);
    }

    /**
     * Add an item to the shopping cart session.
     */
    public function addToCart(Request $request, $id)
    {
        $abaya = Abaya::findOrFail($id);

        if ($abaya->stock <= 0) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sorry, this abaya is currently out of stock.',
                ], 422);
            }
            return redirect()->back()->with('error', 'Sorry, this abaya is currently out of stock.');
        }

        $cart = session()->get('cart', []);
        $size = trim((string) $request->input('size', $abaya->size_list[0] ?? 'Standard'));
        $quantity = max(1, (int) $request->input('quantity', 1));
        $cartKey = $abaya->id . '-' . $size;

        $currentQty = isset($cart[$cartKey]) ? $cart[$cartKey]['quantity'] : 0;
        $newQty = min($abaya->stock, $currentQty + $quantity);

        $cart[$cartKey] = [
            'id' => $abaya->id,
            'title' => $abaya->title,
            'price' => $abaya->effective_price,
            'original_price' => (float) $abaya->price,
            'is_on_sale' => $abaya->is_on_sale,
            'discount_percent' => $abaya->discount_percentage,
            'fabric' => $abaya->fabric,
            'color' => $abaya->color,
            'size' => $size,
            'image' => $abaya->image,
            'stock' => $abaya->stock,
            'quantity' => $newQty,
        ];

        session()->put('cart', $cart);
        $summary = $this->calculateCartSummary($cart);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "{$abaya->title} (Size {$size}) added to bag!",
                'cartCount' => $summary['count'],
                'subtotal' => $summary['subtotal'],
                'cartHtml' => view('partials.cart-drawer-body', compact('cart'))->render(),
            ]);
        }

        return redirect()->back()->with('success', "{$abaya->title} added to your shopping bag!");
    }

    /**
     * Update quantity for a specific cart item.
     */
    public function updateCart(Request $request, $key)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            $action = $request->input('action');
            $qty = (int) $cart[$key]['quantity'];

            if ($action === 'increase') {
                $maxStock = (int) ($cart[$key]['stock'] ?? 99);
                $qty = min($maxStock, $qty + 1);
            } elseif ($action === 'decrease') {
                $qty = $qty - 1;
            } elseif ($request->filled('quantity')) {
                $maxStock = (int) ($cart[$key]['stock'] ?? 99);
                $qty = min($maxStock, max(0, (int) $request->input('quantity')));
            }

            if ($qty <= 0) {
                unset($cart[$key]);
            } else {
                $cart[$key]['quantity'] = $qty;
            }

            session()->put('cart', $cart);
        }

        $summary = $this->calculateCartSummary($cart);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'cartCount' => $summary['count'],
                'subtotal' => $summary['subtotal'],
                'cartHtml' => view('partials.cart-drawer-body', compact('cart'))->render(),
            ]);
        }

        return redirect()->back()->with('success', 'Shopping bag updated.');
    }

    /**
     * Remove an item from the cart.
     */
    public function removeFromCart(Request $request, $key)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('cart', $cart);
        }

        $summary = $this->calculateCartSummary($cart);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Item removed from bag.',
                'cartCount' => $summary['count'],
                'subtotal' => $summary['subtotal'],
                'cartHtml' => view('partials.cart-drawer-body', compact('cart'))->render(),
            ]);
        }

        return redirect()->back()->with('success', 'Item removed from your shopping bag.');
    }

    /**
     * Clear the entire shopping cart.
     */
    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Your shopping bag has been cleared.');
    }

    /**
     * Display the Checkout Page.
     */
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop')->with('error', 'Your shopping bag is empty. Please add an abaya before checking out.');
        }

        $summary = $this->calculateCartSummary($cart);

        return view('frontend.checkout', [
            'cart' => $cart,
            'subtotal' => $summary['subtotal'],
            'shippingFee' => $summary['shippingFee'],
            'grandTotal' => $summary['grandTotal'],
            'savings' => $summary['savings'],
        ]);
    }

    /**
     * Process Cart Checkout and create Order + OrderItems.
     */
    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop')->with('error', 'Your shopping bag is empty.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:25',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:600',
            'payment_method' => 'required|in:COD,Bank Transfer,Boutique Pickup',
            'notes' => 'nullable|string|max:500',
        ]);

        $summary = $this->calculateCartSummary($cart);
        $shippingFee = $validated['payment_method'] === 'Boutique Pickup' ? 0 : $summary['shippingFee'];
        $grandTotal = $summary['subtotal'] + $shippingFee;

        $firstItem = reset($cart);

        $order = DB::transaction(function () use ($validated, $cart, $firstItem, $shippingFee, $grandTotal) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ALM-' . strtoupper(Str::random(6)),
                'abaya_id' => $firstItem['id'] ?? null,
                'size' => $firstItem['size'] ?? null,
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'city' => $validated['city'],
                'address' => $validated['address'],
                'payment_method' => $validated['payment_method'],
                'shipping_fee' => $shippingFee,
                'total_amount' => $grandTotal,
                'notes' => $validated['notes'] ?? null,
                'status' => 'Pending',
            ]);

            foreach ($cart as $item) {
                $abaya = Abaya::find($item['id']);
                $unitPrice = $abaya ? $abaya->effective_price : (float) $item['price'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'abaya_id' => $item['id'],
                    'abaya_title' => $item['title'],
                    'size' => $item['size'],
                    'quantity' => $item['quantity'],
                    'price' => $unitPrice,
                    'subtotal' => $unitPrice * $item['quantity'],
                ]);

                if ($abaya && $abaya->stock >= $item['quantity']) {
                    $abaya->decrement('stock', $item['quantity']);
                }
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('order.confirmation', $order->id)
            ->with('success', 'Thank you! Your order ' . $order->reference . ' has been placed.');
    }

    /**
     * Order Confirmation Receipt Page.
     */
    public function orderConfirmation(Order $order)
    {
        $order->load(['items', 'abaya']);
        return view('frontend.order-confirmation', compact('order'));
    }

    /**
     * Customer Order History (Authenticated Customers).
     */
    public function myOrders()
    {
        $orders = Order::with(['items', 'abaya'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('frontend.my-orders', compact('orders'));
    }

    /**
     * Public Order Tracking by Order Reference or Phone Number.
     */
    public function trackOrder(Request $request)
    {
        $orders = collect();
        $searched = false;

        if ($request->filled('query')) {
            $searched = true;
            $q = trim($request->input('query'));

            $orders = Order::with(['items', 'abaya'])
                ->where('order_number', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->orWhere('id', is_numeric($q) ? (int) $q : -1)
                ->latest()
                ->get();
        }

        return view('frontend.track-order', compact('orders', 'searched'));
    }

    /**
     * Shared query filters for Home and Shop views.
     */
    protected function applyProductFilters($query, Request $request): void
    {
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('fabric', 'like', "%{$search}%")
                  ->orWhere('color', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        if ($request->boolean('sale')) {
            $query->whereNotNull('sale_price')
                  ->where('sale_price', '>', 0)
                  ->whereColumn('sale_price', '<', 'price');
        }

        if ($request->filled('fabric')) {
            $query->where('fabric', $request->input('fabric'));
        }

        if ($request->filled('min_price')) {
            $query->whereRaw('COALESCE(sale_price, price) >= ?', [(float) $request->input('min_price')]);
        }

        if ($request->filled('max_price')) {
            $query->whereRaw('COALESCE(sale_price, price) <= ?', [(float) $request->input('max_price')]);
        }

        switch ($request->input('sort')) {
            case 'price_low':
                $query->orderByRaw('COALESCE(sale_price, price) ASC');
                break;
            case 'price_high':
                $query->orderByRaw('COALESCE(sale_price, price) DESC');
                break;
            case 'sale_first':
                $query->orderByRaw('CASE WHEN sale_price IS NOT NULL AND sale_price < price THEN 0 ELSE 1 END ASC')
                      ->latest();
                break;
            default:
                $query->latest();
                break;
        }
    }

    /**
     * Calculate cart totals and free shipping eligibility.
     */
    protected function calculateCartSummary(array $cart): array
    {
        $subtotal = 0;
        $originalSubtotal = 0;
        $count = 0;

        foreach ($cart as $item) {
            $qty = (int) ($item['quantity'] ?? 1);
            $price = (float) ($item['price'] ?? 0);
            $originalPrice = (float) ($item['original_price'] ?? $price);

            $subtotal += $price * $qty;
            $originalSubtotal += $originalPrice * $qty;
            $count += $qty;
        }

        $shippingFee = ($subtotal >= 5000 || $subtotal === 0) ? 0 : 250;
        $grandTotal = $subtotal + $shippingFee;
        $savings = max(0, $originalSubtotal - $subtotal);

        return compact('subtotal', 'shippingFee', 'grandTotal', 'savings', 'count');
    }
}
