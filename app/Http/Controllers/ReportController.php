<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private ReportService $reports,
        private CategoryService $categories,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['category_id', 'from', 'to', 'type', 'tab']);
        $report = $this->reports->generate($filters);

        return view('reports.index', [
            ...$report,
            'categories' => $this->categories->all(),
            'filters' => $filters,
            'activeTab' => $filters['tab'] ?? 'stok',
        ]);
    }
}
