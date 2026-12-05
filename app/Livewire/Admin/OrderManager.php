<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;

class OrderManager extends Component
{
    use WithPagination;

    // Propiedad para almacenar el pedido seleccionado para ver detalles
    public ?Order $selectedOrder = null;

    // Término de búsqueda para filtrar por nombre o correo
    public string $search = '';

    // Resetea la paginación cuando se realiza una búsqueda
    public function updatingSearch()
    {
        $this->resetPage();
    }

    /**
     * Actualiza el estado logístico del pedido.
     */
    public function updateStatus(int $orderId, string $newStatus)
    {
        $validStatuses = ['pending', 'processing', 'completed', 'cancelled'];

        if (!in_array($newStatus, $validStatuses)) {
            session()->flash('error', 'Estado no válido.');
            return;
        }

        $order = Order::findOrFail($orderId);
        $order->update(['status' => $newStatus]);

        // Si este pedido está actualmente seleccionado, actualizamos la vista de detalles
        if ($this->selectedOrder && $this->selectedOrder->id === $orderId) {
            $this->selectedOrder->refresh();
        }

        session()->flash('message', "El pedido #{$orderId} ha cambiado su estado a: {$newStatus}");
    }

    /**
     * Carga un pedido específico en memoria para mostrar su detalle completo.
     */
    public function viewDetails(int $orderId)
    {
        $this->selectedOrder = Order::with(['items.product', 'coupon'])->findOrFail($orderId);
    }

    /**
     * Cierra la vista de detalles.
     */
    public function closeDetails()
    {
        $this->selectedOrder = null;
    }

    public function render()
    {
        // Consulta base con Eager Loading para evitar N+1 queries
        $query = Order::with('items');

        // Búsqueda simple por nombre de cliente o correo
        if (!empty($this->search)) {
            $query->where('customer_name', 'like', '%' . $this->search . '%')
                  ->orWhere('customer_email', 'like', '%' . $this->search . '%')
                  ->orWhere('id', $this->search);
        }

        return view('livewire.admin.order-manager', [
            // Paginamos de 15 en 15 para un rendimiento óptimo
            'orders' => $query->latest()->paginate(15) 
        ])->layout('components.admin-layout');
    }
}