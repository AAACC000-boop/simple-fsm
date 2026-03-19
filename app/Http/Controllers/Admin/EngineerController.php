<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\EngineerDTO;
use App\Http\Controllers\Controller;
use App\Services\EngineerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EngineerController extends Controller
{
    public function __construct(
        private EngineerService $engineerService
    ) {}

    public function index(): View
    {
        $engineers = $this->engineerService->getAllPaginated();
        return view('admin.engineers.index', compact('engineers'));
    }

    public function create(): View
    {
        return view('admin.engineers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|integer|min:1|max:5',
            'phone' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:engineers,username',
            'password' => 'required|string|min:6',
        ]);

        $dto = EngineerDTO::fromArray($validated);
        $this->engineerService->create($dto);

        return redirect()->route('admin.engineers.index')
            ->with('success', '工程师创建成功');
    }

    public function edit(int $id): View
    {
        $engineer = $this->engineerService->findById($id);
        if (!$engineer) {
            abort(404);
        }
        return view('admin.engineers.edit', compact('engineer'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|integer|min:1|max:5',
            'phone' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:engineers,username,' . $id,
            'password' => 'nullable|string|min:6',
        ]);

        $dto = EngineerDTO::fromArray($validated);
        $this->engineerService->update($id, $dto);

        return redirect()->route('admin.engineers.index')
            ->with('success', '工程师更新成功');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->engineerService->delete($id);
        return redirect()->route('admin.engineers.index')
            ->with('success', '工程师删除成功');
    }
}
