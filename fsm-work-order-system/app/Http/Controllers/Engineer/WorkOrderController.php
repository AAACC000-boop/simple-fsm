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
        if (!$engineerId) {
            return redirect()->route('login');
        }

        $filters = [];
        if ($request->has('status')) {
            $filters['status'] = $request->input('status');
        }

        $workOrders = $this->workOrderService->getForEngineer($engineerId, $filters);
        return view('engineer.work-orders.index', compact('workOrders'));
    }

    public function show(int $id): View
    {
        $engineerId = session('engineer_id');
        if (!$engineerId) {
            abort(403);
        }

        $workOrder = $this->workOrderService->findById($id);
        if (!$workOrder || $workOrder->engineer_id !== $engineerId) {
            abort(404);
        }

        return view('engineer.work-orders.show', compact('workOrder'));
    }

    public function accept(int $id): RedirectResponse
    {
        $engineerId = session('engineer_id');
        if (!$engineerId) {
            return redirect()->route('login');
        }

        $result = $this->workOrderService->accept($id, $engineerId);

        if (!$result) {
            return redirect()->route('engineer.work-orders.index')
                ->with('error', '接单失败，工单不存在或状态不正确');
        }

        return redirect()->route('engineer.work-orders.index')
            ->with('success', '接单成功');
    }

    public function reject(int $id): RedirectResponse
    {
        $engineerId = session('engineer_id');
        if (!$engineerId) {
            return redirect()->route('login');
        }

        $result = $this->workOrderService->reject($id, $engineerId);

        if (!$result['success']) {
            return redirect()->route('engineer.work-orders.show', $id)
                ->with('error', $result['message']);
        }

        return redirect()->route('engineer.work-orders.index')
            ->with('success', $result['message']);
    }

    public function complete(Request $request, int $id): RedirectResponse
    {
        $engineerId = session('engineer_id');
        if (!$engineerId) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'solution' => 'required|string|min:10',
        ]);

        $result = $this->workOrderService->complete($id, $engineerId, $validated['solution']);

        if (!$result) {
            return redirect()->route('engineer.work-orders.show', $id)
                ->with('error', '完成工单失败');
        }

        return redirect()->route('engineer.work-orders.index')
            ->with('success', '工单已完成');
    }
}
