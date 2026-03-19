<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CustomerService;
use App\Services\EngineerService;
use App\Services\WorkOrderService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private CustomerService $customerService,
        private EngineerService $engineerService,
        private WorkOrderService $workOrderService
    ) {}

    public function index(): View
    {
        $customerCount = $this->customerService->getAll()->count();
        $engineerCount = $this->engineerService->getAll()->count();
        $pendingCount = $this->workOrderService->getAllPaginated(1000)->where('status', 'pending')->count();
        $processingCount = $this->workOrderService->getAllPaginated(1000)->where('status', 'processing')->count();
        $completedCount = $this->workOrderService->getAllPaginated(1000)->where('status', 'completed')->count();

        return view('admin.dashboard', compact(
            'customerCount',
            'engineerCount',
            'pendingCount',
            'processingCount',
            'completedCount'
        ));
    }
}
