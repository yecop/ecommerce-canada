<?php

namespace App\Livewire\Public;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;

class CustomerDashboard extends Component
{
    use WithPagination;

    public ?Order $selectedOrder = null;

    /**
     * Permite al cliente cargar y visualizar el desglose completo de un pedido específico.
     */
    public function viewOrderDetails(int $orderId)
    {
        // Garantizamos por seguridad que solo pueda consultar pedidos vinculados a su id de usuario
        $this->selectedOrder = Order::with(['items.product', 'coupon'])
            ->where('user_id', auth()->id())
            ->where('id', $orderId)
            ->firstOrFail();
    }

    /**
     * Cierra la vista de detalle y retorna al listado general.
     */
    public function closeDetails()
    {
        $this->selectedOrder = null;
    }

    public function render()
    {
        // Paginación eficiente con Eager Loading para evitar N+1 queries
        $orders = Order::with('items')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('livewire.public.customer-dashboard', [
            'orders' => $orders
        ])->layout('layouts.app');
    }
}