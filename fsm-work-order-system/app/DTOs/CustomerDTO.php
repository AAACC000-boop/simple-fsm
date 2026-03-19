<?php

namespace App\DTOs;

class CustomerDTO
{
    public function __construct(
        public ?int $id = null,
        public string $name = '',
        public string $location = '',
        public string $contactPerson = '',
        public string $contactPhone = '',
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? '',
            location: $data['location'] ?? '',
            contactPerson: $data['contact_person'] ?? '',
            contactPhone: $data['contact_phone'] ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'location' => $this->location,
            'contact_person' => $this->contactPerson,
            'contact_phone' => $this->contactPhone,
        ];
    }
}
