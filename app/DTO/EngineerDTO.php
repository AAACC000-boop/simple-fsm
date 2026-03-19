<?php

namespace App\DTO;

class EngineerDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $name,
        public readonly int $level,
        public readonly string $contact_info,
        public readonly string $account,
        public readonly ?string $password,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'],
            level: $data['level'],
            contact_info: $data['contact_info'],
            account: $data['account'],
            password: $data['password'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'level' => $this->level,
            'contact_info' => $this->contact_info,
            'account' => $this->account,
            'password' => $this->password,
        ];
    }
}