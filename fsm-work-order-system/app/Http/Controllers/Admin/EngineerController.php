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
        $engineers = $this->engineerService->getAll();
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
            'level' => 'required|integer|between:1,5',
            'contact_phone' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:engineers',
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
            'level' => 'required|integer|between:1,5',
            'contact_phone' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:engineers,username,' . $id,
            'password' => 'nullable|string|min:6',
        ]);

        $dto = EngineerDTO::fromArray($validated);
        $engineer = $this->engineerService->update($id, $dto);

        if (!$engineer) {
            return redirect()->route('admin.engineers.index')
                ->with('error', '工程师不存在');
        }

        return redirect()->route('admin.engineers.index')
            ->with('success', '工程师更新成功');
    }

    public function destroy(int $id): RedirectResponse
    {
        $result = $this->engineerService->delete($id);

        if (!$result) {
            return redirect()->route('admin.engineers.index')
                ->with('error', '工程师不存在');
        }

        return redirect()->route('admin.engineers.index')
            ->with('success', '工程师删除成功');
    }
}
