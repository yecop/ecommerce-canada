<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\User;
use App\Mail\LowStockAlert;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log; // Importación añadida para trazabilidad

class CheckLowStock implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        // El constructor queda vacío ya que la evaluación se hace en tiempo real en el handle()
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // 1. Consultar productos activos cuyo stock sea menor o igual al umbral crítico
            $lowStockProducts = Product::where('is_active', true)
                ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
                ->get();

            // 2. Si el inventario está sano, terminamos la ejecución silenciosamente
            if ($lowStockProducts->isEmpty()) {
                return;
            }

            // 3. Obtener a todos los usuarios con el rol de 'Admin'
            $admins = User::role('Admin')->get();

            if ($admins->isEmpty()) {
                Log::warning('CheckLowStock: Se detectó inventario bajo, pero no hay administradores asignados para recibir la alerta.');
                return;
            }

            // 4. Despachar el correo a cada administrador encontrado
            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new LowStockAlert($lowStockProducts));
            }

            Log::info('CheckLowStock: Alerta de inventario crítico enviada exitosamente.');

        } catch (\Exception $e) {
            // 5. En caso de fallo (ej. caída del servidor SMTP), registramos el error sin interrumpir el worker
            Log::error('CheckLowStock Error: Falló la revisión o envío de inventario. Detalle: ' . $e->getMessage());
        }
    }
}