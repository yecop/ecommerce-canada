<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo de Compra #{{ $order->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .header { border-bottom: 2px solid #2563eb; padding-bottom: 10px; margin-bottom: 20px; }
        .company { font-size: 18px; font-weight: bold; color: #1e3a8a; }
        .invoice-details { text-align: right; float: right; }
        .section-title { font-weight: bold; margin-top: 15px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f3f4f6; }
        .totals { margin-top: 20px; width: 40%; float: right; }
        .totals table { width: 100%; }
        .clear { clear: both; }
    </style>
</head>
<body>
    <div class="header">
        <div class="invoice-details">
            <p><strong>Recibo #:</strong> {{ $order->id }}</p>
            <p><strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y') }}</p>
        </div>
        <div class="company">eCommerce Canadá</div>
        <p>Comprobante de Pago Oficial</p>
        <div class="clear"></div>
    </div>

    <div class="section-title">Información del Cliente</div>
    <p><strong>Nombre:</strong> {{ $order->customer_name }}</p>
    <p><strong>Correo:</strong> {{ $order->customer_email }}</p>
    <p><strong>Dirección de Envío:</strong> {{ $order->shipping_address }}</p>

    <div class="section-title">Detalle del Pedido</div>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unit. (CAD)</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product ? $item->product->getTranslation('name', 'en') : 'N/A' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->unit_price / 100, 2) }}</td>
                    <td>${{ number_format(($item->quantity * $item->unit_price) / 100, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <table>
            <tr>
                <td>Subtotal:</td>
                <td>${{ number_format($order->subtotal / 100, 2) }} CAD</td>
            </tr>
            @if($order->discount_amount > 0)
                <tr>
                    <td>Descuento:</td>
                    <td>-${{ number_format($order->discount_amount / 100, 2) }} CAD</td>
                </tr>
            @endif
            <tr>
                <td><strong>Total:</strong></td>
                <td><strong>${{ number_format($order->total_amount / 100, 2) }} CAD</strong></td>
            </tr>
        </table>
    </div>
    <div class="clear"></div>
</body>
</html>