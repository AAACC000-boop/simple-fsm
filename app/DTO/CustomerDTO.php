<?php

namespace App\DTO;

class CustomerDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $name,
        public readonly string $location,
        public readonly string $contact_person,
        public readonly string $contact_info,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'],
            location: $data['location'],
            contact_person: $data['contact_person'],
            contact_info: $data['contact_info'],
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'location' => $this->location,
            'contact_person' => $this->contact_person,
            'contact_info' => $this->contact_info,
        ];
    }
}