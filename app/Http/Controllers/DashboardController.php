<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboard) {}

    public function index(Request $request): View
    {
        $data = $this->dashboard->forUser(
            $request->user(),
            $request->only(['period', 'from', 'to'])
        );

        return view('dashboard.index', $data);
    }
}
