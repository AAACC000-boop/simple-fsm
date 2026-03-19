<?php

namespace App\Services;

use App\DTOs\WorkOrderDTO;
use App\Models\WorkOrder;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class WorkOrderService
{
    public function __construct(
        private EngineerService $engineerService
    ) {}

    public function getAll(array $filters = []): Collection
    {
        $query = WorkOrder::with(['customer', 'engineer']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderByDesc('created_at')->get();
    }

    public function findById(int $id): ?WorkOrder
    {
        return WorkOrder::with(['customer', 'engineer'])->find($id);
    }

    public function create(WorkOrderDTO $dto): WorkOrder
    {
        $data = [
            'title' => $dto->title,
            'content' => $dto->content,
            'customer_id' => $dto->customerId,
            'required_level' => $dto->requiredLevel,
            'status' => 'pending',
        ];

        if ($dto->engineerId) {
            $data['engineer_id'] = $dto->engineerId;
        } else {
            $engineer = $this->engineerService->findAvailableForWorkOrder($dto->requiredLevel);
            if ($engineer) {
                $data['engineer_id'] = $engineer->id;
            }
        }

        return WorkOrder::create($data);
    }

    public function getForEngineer(int $engineerId, array $filters = []): Collection
    {
        $query = WorkOrder::with('customer')
            ->where('engineer_id', $engineerId);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderByDesc('created_at')->get();
    }

    public function accept(int $id, int $engineerId): ?WorkOrder
    {
        $workOrder = WorkOrder::find($id);

        if (!$workOrder || !$workOrder->isPending() || $workOrder->engineer_id !== $engineerId) {
            return null;
        }

        $workOrder->update([
            'status' => 'processing',
            'started_at' => Carbon::now(),
        ]);

        $this->engineerService->updateStatus($engineerId, 'busy');

        return $workOrder->fresh();
    }

    public function reject(int $id, int $engineerId): array
    {
        $workOrder = WorkOrder::find($id);

        if (!$workOrder || !$workOrder->isPending() || $workOrder->engineer_id !== $engineerId) {
            return ['success' => false, 'message' => '工单不存在或状态不正确'];
        }

        $alternativeEngineer = $this->engineerService->findAvailableForWorkOrder(
            $workOrder->required_level,
            $engineerId
        );

        if (!$alternativeEngineer) {
            return ['success' => false, 'message' => '系统中没有其他符合要求的工程师，无法拒单'];
        }

        $workOrder->update([
            'engineer_id' => $alternativeEngineer->id,
        ]);

        return ['success' => true, 'message' => '工单已分配给其他工程师'];
    }

    public function complete(int $id, int $engineerId, string $solution): ?WorkOrder
    {
        $workOrder = WorkOrder::find($id);

        if (!$workOrder || !$workOrder->isProcessing() || $workOrder->engineer_id !== $engineerId) {
            return null;
        }

        $completedAt = Carbon::now();
        $workDuration = $workOrder->started_at->diffInMinutes($completedAt);

        $workOrder->update([
            'status' => 'completed',
            'completed_at' => $completedAt,
            'solution' => $solution,
            'work_duration' => $workDuration,
        ]);

        $this->engineerService->updateStatus($engineerId, 'idle');

        return $workOrder->fresh();
    }

    public function reassignEngineer(int $workOrderId, ?int $engineerId = null): ?WorkOrder
    {
        $workOrder = WorkOrder::find($workOrderId);

        if (!$workOrder) {
            return null;
        }

        if ($engineerId) {
            $workOrder->update(['engineer_id' => $engineerId]);
        } else {
            $engineer = $this->engineerService->findAvailableForWorkOrder($workOrder->required_level);
            if ($engineer) {
                $workOrder->update(['engineer_id' => $engineer->id]);
            } else {
                $workOrder->update(['engineer_id' => null]);
            }
        }

        return $workOrder->fresh();
    }
}
