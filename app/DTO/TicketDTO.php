<?php

namespace App\DTO;

use Carbon\Carbon;

class TicketDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $customer_id,
        public readonly ?int $engineer_id,
        public readonly string $title,
        public readonly string $content,
        public readonly int $required_level,
        public readonly string $status,
        public readonly ?Carbon $start_time,
        public readonly ?Carbon $end_time,
        public readonly ?string $solution,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            customer_id: $data['customer_id'],
            engineer_id: $data['engineer_id'] ?? null,
            title: $data['title'],
            content: $data['content'],
            required_level: $data['required_level'],
            status: $data['status'] ?? 'pending',
            start_time: isset($data['start_time']) ? Carbon::parse($data['start_time']) : null,
            end_time: isset($data['end_time']) ? Carbon::parse($data['end_time']) : null,
            solution: $data['solution'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customer_id,
            'engineer_id' => $this->engineer_id,
            'title' => $this->title,
            'content' => $this->content,
            'required_level' => $this->required_level,
            'status' => $this->status,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'solution' => $this->solution,
        ];
    }
}