<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\CustomerDTO;
use App\Http\Controllers\Controller;
use App\Services\CustomerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function __construct(
        private CustomerService $customerService
    ) {}

    public function index(): View
    {
        $customers = $this->customerService->getAllPaginated();
        return view('admin.customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('admin.customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:255',
        ]);

        $dto = CustomerDTO::fromArray($validated);
        $this->customerService->create($dto);

        return redirect()->route('admin.customers.index')
            ->with('success', '客户创建成功');
    }

    public function edit(int $id): View
    {
        $customer = $this->customerService->findById($id);
        if (!$customer) {
            abort(404);
        }
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:255',
        ]);

        $dto = CustomerDTO::fromArray($validated);
        $this->customerService->update($id, $dto);

        return redirect()->route('admin.customers.index')
            ->with('success', '客户更新成功');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->customerService->delete($id);
        return redirect()->route('admin.customers.index')
            ->with('success', '客户删除成功');
    }
}
