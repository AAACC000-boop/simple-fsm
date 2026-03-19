<?php

namespace App\DTOs;

class WorkOrderDTO
{
    public function __construct(
        public string $title,
        public string $content,
        public int $customerId,
        public int $requiredLevel,
        public ?int $engineerId = null,
        public ?string $status = null,
        public ?string $solution = null,
        public ?int $id = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            content: $data['content'],
            customerId: (int) $data['customer_id'],
            requiredLevel: (int) $data['required_level'],
            engineerId: isset($data['engineer_id']) ? (int) $data['engineer_id'] : null,
            status: $data['status'] ?? null,
            solution: $data['solution'] ?? null,
            id: $data['id'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'content' => $this->content,
            'customer_id' => $this->customerId,
            'required_level' => $this->requiredLevel,
            'engineer_id' => $this->engineerId,
            'status' => $this->status,
            'solution' => $this->solution,
        ];
    }
}
