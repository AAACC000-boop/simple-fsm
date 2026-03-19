<?php

namespace App\DTOs;

class EngineerDTO
{
    public function __construct(
        public ?int $id = null,
        public string $name = '',
        public int $level = 1,
        public string $contactPhone = '',
        public string $username = '',
        public ?string $password = null,
        public string $status = 'idle',
        public ?string $deletedAt = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? '',
            level: $data['level'] ?? 1,
            contactPhone: $data['contact_phone'] ?? '',
            username: $data['username'] ?? '',
            password: $data['password'] ?? null,
            status: $data['status'] ?? 'idle',
            deletedAt: $data['deleted_at'] ?? null,
        );
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'level' => $this->level,
            'contact_phone' => $this->contactPhone,
            'username' => $this->username,
            'status' => $this->status,
            'deleted_at' => $this->deletedAt,
        ];

        if ($this->password !== null) {
            $data['password'] = $this->password;
        }

        return $data;
    }
}
