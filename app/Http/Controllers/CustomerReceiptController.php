<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CustomerReceiptController extends Controller
{
    /**
     * Valida la propiedad del pedido y transmite el archivo PDF sin guardarlo permanentemente en disco.
     */
    public function downloadReceipt(int $orderId)
    {
        $order = Order::with(['items.product', 'coupon'])
            ->where('user_id', auth()->id())
            ->where('id', $orderId)
            ->firstOrFail();

        $pdf = Pdf::loadView('pdf.customer-receipt', ['order' => $order]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'recibo_pedido_#' . $order->id . '.pdf');
    }
}