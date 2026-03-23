<?php

namespace App\Http\Controllers;

use App\Models\ImportException;

class ExceptionController extends Controller
{
    public function index()
    {
        $query = ImportException::query();

        if ($sheet = request('sheet')) {
            $query->where('source_sheet', $sheet);
        }

        if ($type = request('type')) {
            $query->where('error_type', $type);
        }

        $query->orderBy('source_sheet')->orderBy('source_row');

        $exceptions = $query->paginate(30)->withQueryString();

        $sheets = ImportException::distinct()->pluck('source_sheet')->sort()->values();
        $types  = ImportException::distinct()->pluck('error_type')->sort()->values();

        $totalCount = ImportException::count();
        $sheetCounts = [
            'CUSTOMER_MASTER' => ImportException::where('source_sheet', 'CUSTOMER_MASTER')->count(),
            'INVOICE'         => ImportException::where('source_sheet', 'INVOICE')->count(),
            'PAYMENT'         => ImportException::where('source_sheet', 'PAYMENT')->count(),
        ];

        return view('exceptions.index', compact(
            'exceptions', 'sheets', 'types',
            'totalCount', 'sheetCounts'
        ));
    }
}
