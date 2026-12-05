<?php

namespace App\Livewire\Public;

use Livewire\Component;
use App\Models\Product;
use App\Models\Coupon;
use App\Services\CartService;
use Illuminate\Support\Facades\Session;

class Cart extends Component
{
    public array $cartItems = [];
    public int $subtotal = 0;
    public int $discount = 0;
    public int $total = 0;

    public string $couponCode = '';
    public ?array $appliedCoupon = null;

    public function mount()
    {
        $this->loadCartData();
    }

    public function loadCartData()
    {
        $cartService = new CartService();
        $sessionCart = $cartService->getCart();
        
        if (empty($sessionCart)) {
            $this->cartItems = [];
            $this->subtotal = 0;
            $this->discount = 0;
            $this->total = 0;
            return;
        }

        $productIds = array_keys($sessionCart);
        $products = Product::whereIn('id', $productIds)->get();

        $this->cartItems = [];
        $this->subtotal = 0;

        foreach ($products as $product) {
            $quantity = $sessionCart[$product->id]['quantity'];
            
            if ($product->is_active && $product->stock_quantity > 0) {
                $actualQuantity = min($quantity, $product->stock_quantity);
                
                $this->cartItems[] = [
                    'product' => $product,
                    'quantity' => $actualQuantity,
                    'line_total' => $product->price * $actualQuantity
                ];
                $this->subtotal += ($product->price * $actualQuantity);
            }
        }

        $this->appliedCoupon = Session::get('applied_coupon');
        $this->calculateTotals();
    }

    public function updateQuantity(int $productId, int $newQuantity)
    {
        $cartService = new CartService();
        $cartService->updateQuantity($productId, $newQuantity);
        $this->dispatch('cart-updated');
        $this->loadCartData();
    }

    public function removeItem(int $productId)
    {
        $cartService = new CartService();
        $cartService->remove($productId);
        $this->dispatch('cart-updated');
        $this->loadCartData();
    }

    public function applyCoupon()
    {
        $this->resetErrorBag('couponCode');
        
        if (empty($this->cartItems)) {
            $this->addError('couponCode', 'El carrito está vacío.');
            return;
        }

        $coupon = Coupon::with('products')->where('code', strtoupper($this->couponCode))->first();

        if (!$coupon) {
            $this->addError('couponCode', 'El código de cupón no es válido.');
            return;
        }

        if ($coupon->max_uses !== null && $coupon->used_count >= $coupon->max_uses) {
            $this->addError('couponCode', 'Este cupón ha superado su límite de uso.');
            return;
        }

        $now = now();
        if ($coupon->valid_from && $now->lt($coupon->valid_from)) {
            $this->addError('couponCode', 'Este cupón aún no es válido.');
            return;
        }
        if ($coupon->valid_until && $now->gt($coupon->valid_until)) {
            $this->addError('couponCode', 'Este cupón ha expirado.');
            return;
        }

        if ($coupon->min_purchase_amount && $this->subtotal < $coupon->min_purchase_amount) {
            $minNeeded = number_format($coupon->min_purchase_amount / 100, 2);
            $this->addError('couponCode', "Este cupón requiere una compra mínima de $ {$minNeeded} CAD.");
            return;
        }

        $couponData = [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value,
            'restricted_product_ids' => $coupon->products->pluck('id')->toArray(),
        ];

        Session::put('applied_coupon', $couponData);
        $this->appliedCoupon = $couponData;
        $this->couponCode = '';
        
        session()->flash('coupon_message', 'Cupón aplicado con éxito.');
        $this->calculateTotals();
    }

    public function removeCoupon()
    {
        Session::forget('applied_coupon');
        $this->appliedCoupon = null;
        $this->discount = 0;
        $this->calculateTotals();
    }

    private function calculateTotals()
    {
        $this->total = $this->subtotal;
        $this->discount = 0;

        if ($this->appliedCoupon) {
            $applicableSubtotal = 0;
            $restrictedIds = $this->appliedCoupon['restricted_product_ids'];

            if (!empty($restrictedIds)) {
                foreach ($this->cartItems as $item) {
                    if (in_array($item['product']->id, $restrictedIds)) {
                        $applicableSubtotal += $item['line_total'];
                    }
                }
            } else {
                $applicableSubtotal = $this->subtotal;
            }

            if ($applicableSubtotal === 0 && !empty($restrictedIds)) {
                $this->removeCoupon();
                return;
            }

            if ($this->appliedCoupon['type'] === 'percent') {
                $this->discount = (int) round($applicableSubtotal * ($this->appliedCoupon['value'] / 100));
            } else {
                $this->discount = $this->appliedCoupon['value'];
            }

            if ($this->discount > $applicableSubtotal) {
                $this->discount = $applicableSubtotal;
            }

            $this->total = $this->subtotal - $this->discount;
        }
    }

    public function render()
    {
        return view('livewire.public.cart')->layout('layouts.app');
    }
}