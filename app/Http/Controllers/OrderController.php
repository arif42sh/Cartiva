<?php

namespace App\Http\Controllers;

use App\Models\GroupBuyMember;
use App\Models\GroupBuySession;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $user = Auth::user();
        $fromCart = $request->boolean('from_cart');
        $cartCheckoutItems = [];

        if ($fromCart && $request->filled('items')) {
            $rawItems = json_decode($request->input('items'), true);
            if (is_array($rawItems)) {
                foreach ($rawItems as $rawItem) {
                    $pid = $rawItem['id'] ?? null;
                    $qty = max(1, (int) ($rawItem['quantity'] ?? 1));
                    if (!$pid) {
                        continue;
                    }
                    $prod = Product::where('is_active', true)->find($pid);
                    if (!$prod || $prod->stock <= 0 || ($user && $user->id === $prod->seller_id)) {
                        continue;
                    }
                    $qty = min($qty, $prod->stock);
                    $uPrice = $prod->getSoloUnitPrice($qty);
                    $cartCheckoutItems[] = [
                        'product' => $prod,
                        'quantity' => $qty,
                        'unit_price' => $uPrice,
                        'subtotal' => $uPrice * $qty,
                    ];
                }
            }

            if (empty($cartCheckoutItems)) {
                return redirect()->route('cart.index')
                    ->with('error', 'কার্টে কোনো বৈধ বা স্টকে থাকা পণ্য পাওয়া যায়নি।');
            }

            $subtotal = array_sum(array_column($cartCheckoutItems, 'subtotal'));
            $shipping = 0.00;
            $total = $subtotal + $shipping;
            $quantity = array_sum(array_column($cartCheckoutItems, 'quantity'));
            $product = $cartCheckoutItems[0]['product'];
            $unitPrice = $cartCheckoutItems[0]['unit_price'];
            $orderType = 'single';
            $action = 'cart_checkout';
            $session = null;

            return view('orders.checkout', compact(
                'product', 'orderType', 'action', 'session', 'unitPrice',
                'quantity', 'subtotal', 'shipping', 'total', 'user',
                'fromCart', 'cartCheckoutItems'
            ));
        }

        $productId = $request->input('product_id');
        if (!$productId) {
            return redirect()->route('cart.index')
                ->with('info', 'চেকআউট করতে অনুগ্রহ করে কার্ট বা প্রোডাক্ট পেজ থেকে পণ্য নির্বাচন করুন।');
        }

        $product = Product::findOrFail($productId);

        // Global Anti-Fraud Rule: Sellers cannot checkout their own listed inventory
        if (Auth::check() && Auth::id() === $product->seller_id) {
            return redirect()->route('products.show', $product->slug)
                ->with('error', '⚠️ আপনি এই প্রোডাক্টের সেলার। সেলাররা নিজের প্রোডাক্ট নিজে ক্রয় করতে পারেন না।');
        }

        $orderType = $request->input('type', 'single'); // single or group_buy
        $action = $request->input('action', 'buy_single'); // buy_single, join_existing
        $sessionId = $request->input('session_id');

        $session = null;
        if ($orderType === 'group_buy') {
            if ($sessionId) {
                $session = GroupBuySession::find($sessionId);
            }
            if (!$session || $session->isExpired() || $session->isCompleted()) {
                // Find or auto-spawn the seller's active official campaign pool
                $session = GroupBuySession::where('product_id', $product->id)
                    ->where('status', 'active')
                    ->where('expires_at', '>', now())
                    ->whereColumn('current_members', '<', 'required_members')
                    ->oldest()
                    ->first();
                if (!$session) {
                    $session = GroupBuySession::autoSpawnNextPool($product);
                }
            }
            $action = 'join_existing';
        }

        $quantity = max(1, min((int) $request->input('quantity', 1), max(1, $product->stock)));

        if ($orderType === 'group_buy') {
            $unitPrice = (float) $product->group_price;
            if ($session) {
                $remaining = $session->remainingSlots();
                $quantity = min($quantity, max(1, $remaining));
            }
        } else {
            // Method 2: Dynamic Bulk Tier Pricing for Solo Buy
            $unitPrice = $product->getSoloUnitPrice($quantity);
        }

        $subtotal = $unitPrice * $quantity;
        $shipping = 0.00; // Free shipping promo
        $total = $subtotal + $shipping;

        return view('orders.checkout', compact('product', 'orderType', 'action', 'session', 'unitPrice', 'quantity', 'subtotal', 'shipping', 'total', 'user', 'fromCart', 'cartCheckoutItems'));
    }

    public function processCheckout(Request $request)
    {
        $user = Auth::user();

        if ($request->boolean('from_cart') && $request->filled('cart_items')) {
            $request->validate([
                'cart_items' => 'required|string',
                'shipping_name' => 'required|string|max:255',
                'shipping_phone' => 'required|string|max:20',
                'shipping_address' => 'required|string|max:500',
                'payment_method' => 'required|string',
            ]);

            $rawItems = json_decode($request->input('cart_items'), true);
            if (!is_array($rawItems) || empty($rawItems)) {
                return redirect()->route('cart.index')->with('error', 'কার্টে কোনো বৈধ পণ্য পাওয়া যায়নি।');
            }

            $order = DB::transaction(function () use ($request, $user, $rawItems) {
                $lineItems = [];
                $grandTotal = 0;

                foreach ($rawItems as $rawItem) {
                    $pid = $rawItem['id'] ?? null;
                    $qty = max(1, (int) ($rawItem['quantity'] ?? 1));
                    $prod = Product::lockForUpdate()->findOrFail($pid);

                    if ($user->id === $prod->seller_id) {
                        throw new \Exception("⚠️ আপনি {$prod->title} পণ্যের সেলার। নিজের পণ্য ক্রয় করতে পারবেন না।");
                    }
                    if ($prod->stock < $qty) {
                        throw new \Exception("দুঃখিত, {$prod->title} পণ্যের মাত্র {$prod->stock}টি স্টকে রয়েছে।");
                    }

                    $uPrice = $prod->getSoloUnitPrice($qty);
                    $lineTotal = $uPrice * $qty;
                    $grandTotal += $lineTotal;
                    $lineItems[] = [
                        'product' => $prod,
                        'quantity' => $qty,
                        'unit_price' => $uPrice,
                        'subtotal' => $lineTotal,
                    ];
                }

                $order = Order::create([
                    'user_id' => $user->id,
                    'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                    'order_type' => 'single',
                    'group_buy_session_id' => null,
                    'total_amount' => $grandTotal,
                    'payment_method' => $request->payment_method,
                    'payment_status' => 'paid',
                    'order_status' => 'processing',
                    'shipping_name' => $request->shipping_name,
                    'shipping_phone' => $request->shipping_phone,
                    'shipping_address' => $request->shipping_address,
                    'order_notes' => $request->order_notes,
                ]);

                foreach ($lineItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product']->id,
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $item['subtotal'],
                    ]);
                    $item['product']->decrement('stock', $item['quantity']);
                    $item['product']->increment('sales_count', $item['quantity']);
                }

                return $order;
            });

            return redirect()->route('orders.show', $order)
                ->with('success', 'আপনার কার্টের সকল পণ্যের অর্ডার সফলভাবে সম্পন্ন হয়েছে!')
                ->with('clear_cart', true);
        }
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'order_type' => 'required|in:single,group_buy',
            'action' => 'required|string',
            'quantity' => 'nullable|integer|min:1',
            'session_id' => 'nullable|exists:group_buy_sessions,id',
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'payment_method' => 'required|string',
        ]);

        $user = Auth::user();
        $product = Product::findOrFail($request->product_id);

        if ($user->id === $product->seller_id) {
            return redirect()->route('products.show', $product->slug)
                ->with('error', '⚠️ আপনি এই প্রোডাক্টের সেলার। সেলাররা নিজের প্রোডাক্ট নিজে ক্রয় করতে পারেন না।');
        }

        $orderType = $request->order_type;
        $action = $request->action;

        $quantity = max(1, (int) $request->input('quantity', 1));

        // Real-time stock validation
        if ($product->stock < $quantity) {
            return back()->with('error', 'দুঃখিত, এই পণ্যের মাত্র ' . $product->stock . 'টি পণ্য স্টকে রয়েছে।');
        }

        if ($orderType === 'group_buy') {
            $unitPrice = (float) $product->group_price;
        } else {
            // Method 2: Dynamic Bulk Tier Pricing for Solo Buy
            $unitPrice = $product->getSoloUnitPrice($quantity);
        }

        $total = $unitPrice * $quantity;
        $createdSession = null;

        $order = DB::transaction(function () use ($request, $user, $product, $orderType, $action, $unitPrice, $quantity, $total, &$createdSession) {
            $sessionId = null;
            $orderStatus = 'processing';

            if ($orderType === 'group_buy') {
                // Rule: Customers NEVER create a group session.
                // Always join the seller's active official campaign pool.
                $existingSession = null;
                if ($request->session_id) {
                    $existingSession = GroupBuySession::lockForUpdate()->find($request->session_id);
                }

                if (!$existingSession || $existingSession->isExpired() || $existingSession->isCompleted()) {
                    $existingSession = GroupBuySession::lockForUpdate()
                        ->where('product_id', $product->id)
                        ->where('status', 'active')
                        ->where('expires_at', '>', now())
                        ->whereColumn('current_members', '<', 'required_members')
                        ->oldest()
                        ->first();
                }

                if (!$existingSession) {
                    $existingSession = GroupBuySession::autoSpawnNextPool($product);
                }

                if (!$existingSession || $existingSession->isExpired() || $existingSession->isCompleted()) {
                    throw new \Exception('বর্তমানে এই গ্রুপের সময় শেষ হয়ে গেছে অথবা সম্পূর্ণ হয়ে গেছে।');
                }

                $remaining = $existingSession->remainingSlots();
                if ($quantity > $remaining) {
                    throw new \Exception('এই গ্রুপটি সম্পন্ন করতে আর মাত্র ' . $remaining . 'টি স্লট বাকি আছে।');
                }

                $newTotalUnits = $existingSession->current_members + $quantity;
                $isCompleted = ($newTotalUnits >= $existingSession->required_members);

                // Note: Customer NEVER becomes leader of the seller pool.
                // leader_user_id remains null or seller_id, representing the store's pool.
                $existingSession->update([
                    'current_members' => $newTotalUnits,
                    'status' => $isCompleted ? 'completed' : 'active',
                ]);

                $sessionId = $existingSession->id;
                $createdSession = $existingSession;

                // Support multiple contributions by existing members without unique key conflict
                GroupBuyMember::firstOrCreate([
                    'group_buy_session_id' => $existingSession->id,
                    'user_id' => $user->id,
                ], [
                    'is_leader' => false,
                    'joined_at' => now(),
                ]);

                if ($isCompleted) {
                    $orderStatus = 'processing';
                    // Transition all previous members' orders in this session to processing
                    Order::where('group_buy_session_id', $existingSession->id)
                        ->where('order_status', 'pending_group')
                        ->update(['order_status' => 'processing']);

                    // Auto-open 2nd group (Round 2 / Next Group Pool) for this product
                    GroupBuySession::autoSpawnNextPool($product);
                } else {
                    $orderStatus = 'pending_group';
                }
            }

            // Create Order
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'order_type' => $orderType,
                'group_buy_session_id' => $sessionId,
                'total_amount' => $total,
                'payment_method' => $request->payment_method,
                'payment_status' => 'paid',
                'order_status' => $orderStatus,
                'shipping_name' => $request->shipping_name,
                'shipping_phone' => $request->shipping_phone,
                'shipping_address' => $request->shipping_address,
                'order_notes' => $request->order_notes,
            ]);

            // Create Order Item
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $total,
            ]);

            // Real-time stock decrement and sales increment
            $product->decrement('stock', $quantity);
            $product->increment('sales_count', $quantity);

            return $order;
        });

        if ($orderType === 'group_buy' && $createdSession) {
            if ($createdSession->status === 'completed') {
                return redirect()->route('group-buy.show', $createdSession->group_code)
                    ->with('success', 'অভিনন্দন! আপনার গ্রুপের সম্পূর্ণ কোটা পূরণ হয়েছে এবং অর্ডারটি প্রসেসিং শুরু হয়েছে।');
            }
            return redirect()->route('group-buy.show', $createdSession->group_code)
                ->with('success', 'গ্রুপ সফলভাবে শুরু হয়েছে! বাকি স্লট পূরণ করতে বন্ধুদের সাথে শেয়ার করুন।');
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'আপনার অর্ডারটি সফলভাবে সম্পন্ন হয়েছে!');
    }

    public function index(Request $request)
    {
        $tab = $request->input('tab', 'all');

        $query = Order::with(['items.product', 'groupSession.product'])
            ->where('user_id', Auth::id());

        if ($tab === 'groups') {
            $query->where('order_type', 'group_buy');
        } elseif ($tab === 'delivered') {
            $query->where('order_status', 'delivered');
        } elseif ($tab === 'single') {
            $query->where('order_type', 'single');
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        $totalCount = Order::where('user_id', Auth::id())->count();
        $groupsCount = Order::where('user_id', Auth::id())->where('order_type', 'group_buy')->count();
        $deliveredCount = Order::where('user_id', Auth::id())->where('order_status', 'delivered')->count();

        return view('orders.index', compact('orders', 'tab', 'totalCount', 'groupsCount', 'deliveredCount'));
    }

    public function trackOrder(Request $request)
    {
        $query = trim((string) $request->input('q', $request->input('order_number', '')));
        $trackedOrder = null;
        $searched = false;

        if (!empty($query)) {
            $searched = true;
            $trackedOrder = Order::with(['items.product.seller', 'groupSession.members.user', 'user'])
                ->where(function ($q) use ($query) {
                    $q->where('order_number', 'LIKE', '%' . $query . '%')
                      ->orWhere('shipping_phone', 'LIKE', '%' . $query . '%')
                      ->orWhere('tracking_number', 'LIKE', '%' . $query . '%');
                })
                ->latest()
                ->first();
        } elseif (Auth::check()) {
            // Default to user's most recent order
            $trackedOrder = Order::with(['items.product.seller', 'groupSession.members.user', 'user'])
                ->where('user_id', Auth::id())
                ->latest()
                ->first();
        }

        $recentOrders = Auth::check()
            ? Order::with('items.product')->where('user_id', Auth::id())->latest()->take(5)->get()
            : collect();

        return view('orders.track', compact('trackedOrder', 'query', 'searched', 'recentOrders'));
    }

    public function show(Order $order)
    {
        abort_unless($order->user_id === Auth::id() || Auth::user()->isAdmin(), 403);

        $order->load(['items.product.seller', 'groupSession.members.user']);

        return view('orders.show', compact('order'));
    }
}
