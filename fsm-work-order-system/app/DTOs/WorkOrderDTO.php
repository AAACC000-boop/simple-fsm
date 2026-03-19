<?php

namespace App\DTOs;

class WorkOrderDTO
{
    public function __construct(
        public ?int $id = null,
        public string $title = '',
        public string $content = '',
        public int $customerId = 0,
        public ?string $customerName = null,
        public int $requiredLevel = 1,
        public ?int $engineerId = null,
        public ?string $engineerName = null,
        public string $status = 'pending',
        public ?string $startedAt = null,
        public ?string $completedAt = null,
        public ?string $solution = null,
        public ?int $workDuration = null,
        public ?string $createdAt = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            title: $data['title'] ?? '',
            content: $data['content'] ?? '',
            customerId: $data['customer_id'] ?? 0,
            customerName: $data['customer_name'] ?? null,
            requiredLevel: $data['required_level'] ?? 1,
            engineerId: $data['engineer_id'] ?? null,
            engineerName: $data['engineer_name'] ?? null,
            status: $data['status'] ?? 'pending',
            startedAt: $data['started_at'] ?? null,
            completedAt: $data['completed_at'] ?? null,
            solution: $data['solution'] ?? null,
            workDuration: $data['work_duration'] ?? null,
            createdAt: $data['created_at'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'customer_id' => $this->customerId,
            'customer_name' => $this->customerName,
            'required_level' => $this->requiredLevel,
            'engineer_id' => $this->engineerId,
            'engineer_name' => $this->engineerName,
            'status' => $this->status,
            'started_at' => $this->startedAt,
            'completed_at' => $this->completedAt,
            'solution' => $this->solution,
            'work_duration' => $this->workDuration,
            'created_at' => $this->createdAt,
        ];
    }

    public function getStatusText(): string
    {
        return match ($this->status) {
            'pending' => '待接单',
            'processing' => '处理中',
            'completed' => '已完成',
            default => '未知',
        };
    }
}
