<?php

namespace App\Services;

use App\DTOs\EngineerDTO;
use App\Models\Engineer;
use Illuminate\Database\Eloquent\Collection;

class EngineerService
{
    public function getAll(): Collection
    {
        return Engineer::all();
    }

    public function findById(int $id): ?Engineer
    {
        return Engineer::withTrashed()->find($id);
    }

    public function create(EngineerDTO $dto): Engineer
    {
        return Engineer::create($dto->toArray());
    }

    public function update(int $id, EngineerDTO $dto): ?Engineer
    {
        $engineer = Engineer::find($id);
        if (!$engineer) {
            return null;
        }

        $data = [
            'name' => $dto->name,
            'level' => $dto->level,
            'contact_phone' => $dto->contactPhone,
            'username' => $dto->username,
        ];

        if ($dto->password) {
            $data['password'] = $dto->password;
        }

        $engineer->update($data);
        return $engineer->fresh();
    }

    public function delete(int $id): bool
    {
        $engineer = Engineer::find($id);
        if (!$engineer) {
            return false;
        }
        return $engineer->delete();
    }

    public function getIdleByLevel(int $level): Collection
    {
        return Engineer::idle()->byLevel($level)->get();
    }

    public function getAvailableForLevel(int $level): Collection
    {
        return Engineer::idle()->minLevel($level)->orderBy('level', 'asc')->get();
    }

    public function findAvailableForWorkOrder(int $level, ?int $excludeId = null): ?Engineer
    {
        $query = Engineer::idle()->minLevel($level)->orderBy('level', 'asc');

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->first();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $engineer = Engineer::find($id);
        if (!$engineer) {
            return false;
        }
        return $engineer->update(['status' => $status]);
    }
}
