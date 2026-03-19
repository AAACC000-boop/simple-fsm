<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Services\WorkOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkOrderController extends Controller
{
    public function __construct(
        private WorkOrderService $workOrderService
    ) {}

    public function index(Request $request): View
    {
        $engineerId = session('engineer_id');
        $status = $request->input('status');
        $workOrders = $this->workOrderService->getEngineerWorkOrders($engineerId, $status);
        return view('engineer.work-orders.index', compact('workOrders', 'status'));
    }

    public function show(int $id): View
    {
        $engineerId = session('engineer_id');
        $workOrder = $this->workOrderService->findById($id);

        if (!$workOrder || $workOrder->engineer_id !== $engineerId) {
            abort(404);
        }

        return view('engineer.work-orders.show', compact('workOrder'));
    }

    public function accept(int $id): RedirectResponse
    {
        $engineerId = session('engineer_id');
        $workOrder = $this->workOrderService->accept($id, $engineerId);

        if (!$workOrder) {
            return redirect()->back()
                ->with('error', '接单失败，工单不存在或状态不正确');
        }

        return redirect()->route('engineer.work-orders.show', $id)
            ->with('success', '接单成功');
    }

    public function reject(int $id): RedirectResponse
    {
        $engineerId = session('engineer_id');
        $result = $this->workOrderService->reject($id, $engineerId);

        if (!$result['success']) {
            return redirect()->back()
                ->with('error', $result['message']);
        }

        return redirect()->route('engineer.work-orders.index')
            ->with('success', $result['message']);
    }

    public function complete(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'solution' => 'required|string|min:10',
        ], [
            'solution.min' => '处理方案至少需要10个字符',
        ]);

        $workOrder = $this->workOrderService->complete($id, $validated['solution']);

        if (!$workOrder) {
            return redirect()->back()
                ->with('error', '完成工单失败，工单不存在或状态不正确');
        }

        return redirect()->route('engineer.work-orders.show', $id)
            ->with('success', '工单已完成');
    }
}
