<?php

namespace App\Services;

use App\DTOs\CustomerDTO;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Collection;

class CustomerService
{
    public function getAll(): Collection
    {
        return Customer::all();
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
        return $customer->fresh();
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
