<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Indicator;
use App\Models\Phenomenon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'categories' => Category::count(),
                'indicators' => Indicator::count(),
                'phenomena' => Phenomenon::count(),
            ],
        ]);
    }
}
