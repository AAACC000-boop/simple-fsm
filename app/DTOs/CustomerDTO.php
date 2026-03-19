<?php

namespace App\DTOs;

class CustomerDTO
{
    public function __construct(
        public string $name,
        public string $location,
        public string $contactPerson,
        public string $contactPhone,
        public ?int $id = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            location: $data['location'],
            contactPerson: $data['contact_person'],
            contactPhone: $data['contact_phone'],
            id: $data['id'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'location' => $this->location,
            'contact_person' => $this->contactPerson,
            'contact_phone' => $this->contactPhone,
        ];
    }
}
