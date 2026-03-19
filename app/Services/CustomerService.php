<?php

namespace App\Services;

use App\DTOs\CustomerDTO;
use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CustomerService
{
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return Customer::orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getAll(): \Illuminate\Database\Eloquent\Collection
    {
        return Customer::orderBy('name')->get();
    }

    public function findById(int $id): ?Customer
    {
        return Customer::find($id);
    }

    public function create(CustomerDTO $dto): Customer
    {
        return Customer::create($dto->toArray());
    }

    public function update(int $id, CustomerDTO $dto): ?Customer
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return null;
        }
        $customer->update($dto->toArray());
        return $customer;
    }

    public function delete(int $id): bool
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return false;
        }
        return $customer->delete();
    }
}
