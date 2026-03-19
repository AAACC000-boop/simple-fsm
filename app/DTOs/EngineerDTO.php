<?php

namespace App\DTOs;

class EngineerDTO
{
    public function __construct(
        public string $name,
        public int $level,
        public string $phone,
        public string $username,
        public ?string $password = null,
        public ?int $id = null,
        public ?string $status = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            level: (int) $data['level'],
            phone: $data['phone'],
            username: $data['username'],
            password: $data['password'] ?? null,
            id: $data['id'] ?? null,
            status: $data['status'] ?? null,
        );
    }

    public function toArray(): array
    {
        $data = [
            'name' => $this->name,
            'level' => $this->level,
            'phone' => $this->phone,
            'username' => $this->username,
        ];

        if ($this->password) {
            $data['password'] = $this->password;
        }

        return $data;
    }
}
