<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\WorkOrderDTO;
use App\Http\Controllers\Controller;
use App\Services\CustomerService;
use App\Services\EngineerService;
use App\Services\WorkOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkOrderController extends Controller
{
    public function __construct(
        private WorkOrderService $workOrderService,
        private CustomerService $customerService,
        private EngineerService $engineerService
    ) {}

    public function index(Request $request): View
    {
        $filters = [];
        if ($request->has('status')) {
            $filters['status'] = $request->input('status');
        }

        $workOrders = $this->workOrderService->getAll($filters);
        return view('admin.work-orders.index', compact('workOrders'));
    }

    public function create(): View
    {
        $customers = $this->customerService->getAll();
        $engineers = $this->engineerService->getAll();
        return view('admin.work-orders.create', compact('customers', 'engineers'));
    }

    public function getAvailableEngineers(Request $request)
    {
        $level = $request->input('level', 1);
        $engineers = $this->engineerService->getAvailableForLevel($level);
        return response()->json($engineers);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'customer_id' => 'required|exists:customers,id',
            'required_level' => 'required|integer|between:1,5',
            'engineer_id' => 'nullable|exists:engineers,id',
        ]);

        $dto = WorkOrderDTO::fromArray($validated);
        $this->workOrderService->create($dto);

        return redirect()->route('admin.work-orders.index')
            ->with('success', '工单创建成功');
    }

    public function show(int $id): View
    {
        $workOrder = $this->workOrderService->findById($id);
        if (!$workOrder) {
            abort(404);
        }
        return view('admin.work-orders.show', compact('workOrder'));
    }
}
