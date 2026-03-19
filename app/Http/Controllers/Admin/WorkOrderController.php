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

    public function index(): View
    {
        $workOrders = $this->workOrderService->getAllPaginated();
        return view('admin.work-orders.index', compact('workOrders'));
    }

    public function create(): View
    {
        $customers = $this->customerService->getAll();
        return view('admin.work-orders.create', compact('customers'));
    }

    public function getAvailableEngineers(Request $request): \Illuminate\Http\JsonResponse
    {
        $level = $request->input('level');
        $engineers = $this->engineerService->getAvailableEngineers($level);
        return response()->json($engineers);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'customer_id' => 'required|exists:customers,id',
            'required_level' => 'required|integer|min:1|max:5',
            'engineer_id' => 'nullable|exists:engineers,id',
        ]);

        $dto = WorkOrderDTO::fromArray($validated);
        $workOrder = $this->workOrderService->create($dto);

        if (!$workOrder->engineer_id) {
            return redirect()->route('admin.work-orders.index')
                ->with('warning', '工单创建成功，但没有符合条件的空闲工程师');
        }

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

    public function destroy(int $id): RedirectResponse
    {
        $this->workOrderService->delete($id);
        return redirect()->route('admin.work-orders.index')
            ->with('success', '工单删除成功');
    }
}
