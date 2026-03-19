<?php

namespace App\Services;

use App\DTOs\EngineerDTO;
use App\Models\Engineer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class EngineerService
{
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return Engineer::orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getAll(): \Illuminate\Database\Eloquent\Collection
    {
        return Engineer::orderBy('name')->get();
    }

    public function findById(int $id): ?Engineer
    {
        return Engineer::find($id);
    }

    public function create(EngineerDTO $dto): Engineer
    {
        $data = $dto->toArray();
        $data['password'] = Hash::make($dto->password);
        $data['status'] = 'idle';
        return Engineer::create($data);
    }

    public function update(int $id, EngineerDTO $dto): ?Engineer
    {
        $engineer = Engineer::find($id);
        if (!$engineer) {
            return null;
        }
        $data = $dto->toArray();
        if ($dto->password) {
            $data['password'] = Hash::make($dto->password);
        } else {
            unset($data['password']);
        }
        $engineer->update($data);
        return $engineer;
    }

    public function delete(int $id): bool
    {
        $engineer = Engineer::find($id);
        if (!$engineer) {
            return false;
        }
        return $engineer->delete();
    }

    public function getAvailableEngineers(int $level): \Illuminate\Database\Eloquent\Collection
    {
        return Engineer::where('level', '>=', $level)
            ->where('status', 'idle')
            ->orderBy('level')
            ->get();
    }

    public function findAvailableEngineer(int $level, ?int $excludeId = null): ?Engineer
    {
        $query = Engineer::where('level', '>=', $level)
            ->where('status', 'idle');

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->orderBy('level')->first();
    }

    public function setBusy(int $id): bool
    {
        $engineer = Engineer::find($id);
        if (!$engineer) {
            return false;
        }
        $engineer->status = 'busy';
        return $engineer->save();
    }

    public function setIdle(int $id): bool
    {
        $engineer = Engineer::find($id);
        if (!$engineer) {
            return false;
        }
        $engineer->status = 'idle';
        return $engineer->save();
    }
}
