<?php

namespace App\Services;

use App\DTOs\WorkOrderDTO;
use App\Models\WorkOrder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class WorkOrderService
{
    public function __construct(
        private EngineerService $engineerService
    ) {}

    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return WorkOrder::with(['customer', 'engineer'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getEngineerWorkOrders(int $engineerId, ?string $status = null): LengthAwarePaginator
    {
        $query = WorkOrder::with(['customer'])
            ->where('engineer_id', $engineerId)
            ->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        return $query->paginate(10);
    }

    public function findById(int $id): ?WorkOrder
    {
        return WorkOrder::with(['customer', 'engineer'])->find($id);
    }

    public function create(WorkOrderDTO $dto): WorkOrder
    {
        $engineerId = $dto->engineerId;

        if (!$engineerId) {
            $engineer = $this->engineerService->findAvailableEngineer($dto->requiredLevel);
            $engineerId = $engineer?->id;
        }

        $workOrder = WorkOrder::create([
            'title' => $dto->title,
            'content' => $dto->content,
            'customer_id' => $dto->customerId,
            'required_level' => $dto->requiredLevel,
            'engineer_id' => $engineerId,
            'status' => 'pending',
        ]);

        if ($engineerId) {
            $this->engineerService->setBusy($engineerId);
        }

        return $workOrder;
    }

    public function accept(int $workOrderId, int $engineerId): ?WorkOrder
    {
        $workOrder = WorkOrder::find($workOrderId);
        if (!$workOrder || !$workOrder->isPending()) {
            return null;
        }

        $workOrder->update([
            'engineer_id' => $engineerId,
            'status' => 'processing',
            'started_at' => now(),
        ]);

        $this->engineerService->setBusy($engineerId);

        return $workOrder;
    }

    public function reject(int $workOrderId, int $currentEngineerId): array
    {
        $workOrder = WorkOrder::find($workOrderId);
        if (!$workOrder || !$workOrder->isPending()) {
            return ['success' => false, 'message' => '工单不存在或状态不正确'];
        }

        $newEngineer = $this->engineerService->findAvailableEngineer(
            $workOrder->required_level,
            $currentEngineerId
        );

        if (!$newEngineer) {
            return ['success' => false, 'message' => '没有其他符合条件的工程师，无法拒单'];
        }

        $this->engineerService->setIdle($currentEngineerId);

        $workOrder->update([
            'engineer_id' => $newEngineer->id,
        ]);

        $this->engineerService->setBusy($newEngineer->id);

        return ['success' => true, 'message' => '已拒单，工单已分配给其他工程师'];
    }

    public function complete(int $workOrderId, string $solution): ?WorkOrder
    {
        $workOrder = WorkOrder::find($workOrderId);
        if (!$workOrder || !$workOrder->isProcessing()) {
            return null;
        }

        $workOrder->update([
            'status' => 'completed',
            'completed_at' => now(),
            'solution' => $solution,
        ]);

        if ($workOrder->engineer_id) {
            $this->engineerService->setIdle($workOrder->engineer_id);
        }

        return $workOrder;
    }

    public function delete(int $id): bool
    {
        $workOrder = WorkOrder::find($id);
        if (!$workOrder) {
            return false;
        }

        if ($workOrder->engineer_id && !$workOrder->isCompleted()) {
            $this->engineerService->setIdle($workOrder->engineer_id);
        }

        return $workOrder->delete();
    }
}
