<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Indicator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IndicatorController extends Controller
{
    public function index(): View
    {
        return view('admin.indicators.index', [
            'indicators' => Indicator::with('category')
                ->orderByDesc('updated_at')
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.indicators.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'value' => ['required', 'numeric'],
            'unit' => ['required', 'string', 'max:50'],
            'year' => ['required', 'integer'],
            'trend' => ['nullable', 'numeric'],
            'is_higher_better' => ['required', 'boolean'],
            'description' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:255'],
        ]);

        Indicator::create($data);

        return redirect()
            ->route('admin.indicators.index')
            ->with('status', 'Indikator berhasil dibuat.');
    }

    public function edit(Indicator $indicator): View
    {
        return view('admin.indicators.edit', [
            'indicator' => $indicator,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Indicator $indicator): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'value' => ['required', 'numeric'],
            'unit' => ['required', 'string', 'max:50'],
            'year' => ['required', 'integer'],
            'trend' => ['nullable', 'numeric'],
            'is_higher_better' => ['required', 'boolean'],
            'description' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:255'],
        ]);

        $indicator->update($data);

        return redirect()
            ->route('admin.indicators.index')
            ->with('status', 'Indikator berhasil diperbarui.');
    }

    public function destroy(Indicator $indicator): RedirectResponse
    {
        $indicator->delete();

        return redirect()
            ->route('admin.indicators.index')
            ->with('status', 'Indikator berhasil dihapus.');
    }
}
