<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Stripe\Stripe;
use Stripe\Webhook;
use Illuminate\Support\Facades\Log;

class StripeController extends Controller
{
    /**
     * Vista de éxito cuando el usuario retorna de Stripe
     */
    public function success(Request $request)
    {
        // Podríamos verificar la sesión con Stripe aquí, pero confiaremos en el Webhook 
        // para la lógica de negocio. Esto es solo una vista de agradecimiento.
        return view('checkout.success', ['sessionId' => $request->query('session_id')]);
    }

    /**
     * Vista de cancelación si el usuario se arrepiente
     */
    public function cancel()
    {
        return view('checkout.cancel');
    }

    /**
     * Endpoint Asíncrono para recibir eventos de Stripe
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = env('STRIPE_WEBHOOK_SECRET');

        try {
            // Verificación criptográfica de la firma de Stripe
            $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\UnexpectedValueException $e) {
            Log::error('Stripe Webhook: Payload inválido');
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            Log::error('Stripe Webhook: Firma inválida');
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        // Manejar el evento de pago completado
        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $orderId = $session->metadata->order_id ?? null;

            if ($orderId) {
                $order = Order::find($orderId);
                if ($order && $order->status === 'pending') {
                    // Actualizamos el pedido a 'processing' (pagado y listo para empacar)
                    $order->update(['status' => 'processing']);
                    Log::info("Pedido #{$orderId} pagado con éxito vía Stripe.");
                }
            }
        }

        // Retornar 200 OK para que Stripe no reintente enviar el evento
        return response()->json(['status' => 'success'], 200);
    }
}