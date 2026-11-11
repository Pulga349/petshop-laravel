<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Client;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    /**
     * Filtros admitidos por el reporte de ventas.
     */
    private const FILTERS = ['from', 'to', 'client_id', 'category_id'];

    /**
     * Reporte de ventas por período con filtros (fecha, cliente, categoría).
     */
    public function index(Request $request): View
    {
        $data = $this->buildReport($request);

        return view('reports.sales', $data);
    }

    /**
     * Exporta el reporte filtrado a PDF e inicia la descarga.
     */
    public function pdf(Request $request): Response
    {
        $data = $this->buildReport($request);

        $pdf = Pdf::loadView('reports.pdf.sales', $data);

        return $pdf->download('reporte-ventas-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Construye el reporte: aplica filtros y calcula totales.
     */
    private function buildReport(Request $request): array
    {
        $from = trim((string) $request->query('from', ''));
        $to = trim((string) $request->query('to', ''));
        $clientId = $request->query('client_id');
        $categoryId = $request->query('category_id');

        $sales = Sale::with(['client', 'details.product'])
            ->when($from !== '', fn ($query) => $query->whereDate('date', '>=', $from))
            ->when($to !== '', fn ($query) => $query->whereDate('date', '<=', $to))
            ->when($clientId, fn ($query) => $query->where('client_id', $clientId))
            ->when($categoryId, fn ($query) => $query->whereHas('details.product', fn ($product) => $product->where('category_id', $categoryId)))
            ->orderBy('date', 'desc')
            ->get();

        $totals = [
            'count' => $sales->count(),
            'subtotal' => $sales->sum('total'),
            'iva' => $sales->sum('iva_amount'),
            'discount' => $sales->sum('discount_amount'),
        ];

        return [
            'sales' => $sales,
            'totals' => $totals,
            'filters' => [
                'from' => $from,
                'to' => $to,
                'client_id' => $clientId,
                'category_id' => $categoryId,
            ],
            'clients' => Client::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ];
    }
}
