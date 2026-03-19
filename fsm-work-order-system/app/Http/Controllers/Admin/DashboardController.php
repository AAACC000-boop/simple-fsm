<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Engineer;
use App\Models\WorkOrder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'customers' => Customer::count(),
            'engineers' => Engineer::count(),
            'work_orders' => WorkOrder::count(),
            'pending_orders' => WorkOrder::pending()->count(),
            'processing_orders' => WorkOrder::processing()->count(),
            'completed_orders' => WorkOrder::completed()->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
