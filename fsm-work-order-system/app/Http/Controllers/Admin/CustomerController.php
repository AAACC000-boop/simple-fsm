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
        $customers = $this->customerService->getAll();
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
        $customer = $this->customerService->update($id, $dto);

        if (!$customer) {
            return redirect()->route('admin.customers.index')
                ->with('error', '客户不存在');
        }

        return redirect()->route('admin.customers.index')
            ->with('success', '客户更新成功');
    }

    public function destroy(int $id): RedirectResponse
    {
        $result = $this->customerService->delete($id);

        if (!$result) {
            return redirect()->route('admin.customers.index')
                ->with('error', '客户不存在');
        }

        return redirect()->route('admin.customers.index')
            ->with('success', '客户删除成功');
    }
}
