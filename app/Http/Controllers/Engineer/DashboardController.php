<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Services\WorkOrderService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private WorkOrderService $workOrderService
    ) {}

    public function index(): View
    {
        $engineerId = session('engineer_id');
        $pendingCount = $this->workOrderService->getEngineerWorkOrders($engineerId, 'pending')->total();
        $processingCount = $this->workOrderService->getEngineerWorkOrders($engineerId, 'processing')->total();
        $completedCount = $this->workOrderService->getEngineerWorkOrders($engineerId, 'completed')->total();

        return view('engineer.dashboard', compact(
            'pendingCount',
            'processingCount',
            'completedCount'
        ));
    }
}
