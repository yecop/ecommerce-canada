<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Product;
use App\Exports\InventoryExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportManager extends Component
{
    /**
     * Genera y descarga el reporte de inventario en formato Excel (.xlsx)
     */
    public function downloadExcel()
    {
        // Retorna una respuesta de descarga directa al navegador utilizando la clase de exportación
        return Excel::download(new InventoryExport, 'inventario_'.date('Y_m_d').'.xlsx');
    }

    /**
     * Genera y descarga el reporte de inventario en formato PDF
     */
    public function downloadPDF()
    {
        // Traemos el catálogo completo con la relación de categorías para evitar problemas de N+1 queries
        $products = Product::with('type')->get();

        // Carga la vista, inyecta los datos y prepara el renderizado
        $pdf = Pdf::loadView('pdf.inventory-report', ['products' => $products]);
        
        // Usamos streamDownload para generar el archivo al vuelo y forzar la descarga sin guardarlo en disco
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'inventario_'.date('Y_m_d').'.pdf');
    }

    /**
     * Renderiza la vista del panel de reportes con las estadísticas base
     */
    public function render()
    {
        return view('livewire.admin.report-manager', [
            // Pasamos un resumen rápido para las tarjetas del dashboard
            'totalProducts' => Product::count(),
            'lowStockCount' => Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count(),
            'totalValueCents' => Product::sum('price') // Valor total del catálogo en centavos
        ])->layout('components.admin-layout');
    }
}