<?php

namespace App\Livewire\Public;

use Livewire\Component;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Coupon;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class Checkout extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';

    public int $displayTotal = 0;

    public function mount()
    {
        $cartService = new CartService();
        if ($cartService->getTotalItems() === 0) {
            return redirect()->route('cart');
        }

        if (auth()->check()) {
            $this->name = auth()->user()->name;
            $this->email = auth()->user()->email;
        }
    }

    public function processOrder(CartService $cartService)
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string|max:500',
        ]);

        $sessionCart = $cartService->getCart();
        
        if (empty($sessionCart)) {
            return redirect()->route('cart');
        }

        try {
            $order = DB::transaction(function () use ($sessionCart, $cartService) {
                $productIds = array_keys($sessionCart);
                $products = Product::whereIn('id', $productIds)->lockForUpdate()->get();
                
                $subtotal = 0;
                $orderItemsData = [];

                foreach ($products as $product) {
                    $requestedQuantity = $sessionCart[$product->id]['quantity'];
                    
                    if (!$product->is_active || $product->stock_quantity < $requestedQuantity) {
                        throw new \Exception("El producto '{$product->getTranslation('name', 'en')}' no tiene stock suficiente.");
                    }

                    $subtotal += ($product->price * $requestedQuantity);
                    
                    $orderItemsData[] = [
                        'product_id' => $product->id,
                        'quantity' => $requestedQuantity,
                        'unit_price' => $product->price,
                        'product_model' => $product
                    ];
                }

                $appliedCoupon = Session::get('applied_coupon');
                $discount = 0;
                $couponId = null;

                if ($appliedCoupon) {
                    $coupon = Coupon::where('id', $appliedCoupon['id'])->lockForUpdate()->first();
                    
                    if ($coupon && ($coupon->max_uses === null || $coupon->used_count < $coupon->max_uses)) {
                        $couponId = $coupon->id;
                        
                        $applicableSubtotal = 0;
                        if (!empty($appliedCoupon['restricted_product_ids'])) {
                            foreach ($orderItemsData as $item) {
                                if (in_array($item['product_id'], $appliedCoupon['restricted_product_ids'])) {
                                    $applicableSubtotal += ($item['unit_price'] * $item['quantity']);
                                }
                            }
                        } else {
                            $applicableSubtotal = $subtotal;
                        }

                        if ($coupon->type === 'percent') {
                            $discount = (int) round($applicableSubtotal * ($coupon->value / 100));
                        } else {
                            $discount = $coupon->value;
                        }
                        
                        $discount = min($discount, $applicableSubtotal);
                        $coupon->increment('used_count');
                    }
                }

                $totalAmount = $subtotal - $discount;

                // Creamos el pedido como PENDIENTE
                $order = Order::create([
                    'user_id' => auth()->id(),
                    'customer_name' => $this->name,
                    'customer_email' => $this->email,
                    'customer_phone' => $this->phone,
                    'shipping_address' => $this->address,
                    'subtotal' => $subtotal,
                    'discount_amount' => $discount,
                    'total_amount' => $totalAmount,
                    'coupon_id' => $couponId,
                    'status' => 'pending', 
                ]);

                foreach ($orderItemsData as $itemData) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $itemData['product_id'],
                        'quantity' => $itemData['quantity'],
                        'unit_price' => $itemData['unit_price'],
                    ]);

                    // Descontamos stock preventivamente
                    $itemData['product_model']->decrement('stock_quantity', $itemData['quantity']);
                }

                $cartService->clear();
                
                return $order;
            });

            // Configurar Stripe y crear sesión de pago
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $checkoutSession = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'cad',
                        'product_data' => [
                            'name' => 'Pedido #' . $order->id . ' - eCommerce Canadá',
                        ],
                        'unit_amount' => $order->total_amount, // Nuestro monto ya está en centavos, perfecto para Stripe
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('checkout.cancel'),
                'customer_email' => $order->customer_email,
                'metadata' => [
                    'order_id' => $order->id, // Metadato crucial para identificar el pedido en el Webhook
                ],
            ]);

            // Redirigir al cliente a la pasarela
            return redirect($checkoutSession->url);

        } catch (\Exception $e) {
            $this->addError('checkout_error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.public.checkout')->layout('layouts.app');
    }
}