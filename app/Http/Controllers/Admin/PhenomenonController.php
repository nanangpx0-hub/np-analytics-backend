<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Indicator;
use App\Models\Phenomenon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PhenomenonController extends Controller
{
    public function index(): View
    {
        return view('admin.phenomena.index', [
            'phenomena' => Phenomenon::with('indicator')
                ->orderByDesc('updated_at')
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.phenomena.create', [
            'indicators' => Indicator::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'indicator_id' => ['required', 'exists:indicators,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'impact' => ['required', 'in:positive,negative,neutral'],
            'source' => ['nullable', 'string', 'max:255'],
            'order' => ['nullable', 'integer'],
        ]);

        $data['order'] = $data['order'] ?? 0;

        Phenomenon::create($data);

        return redirect()
            ->route('admin.phenomena.index')
            ->with('status', 'Fenomena berhasil dibuat.');
    }

    public function edit(Phenomenon $phenomenon): View
    {
        return view('admin.phenomena.edit', [
            'phenomenon' => $phenomenon,
            'indicators' => Indicator::orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, Phenomenon $phenomenon): RedirectResponse
    {
        $data = $request->validate([
            'indicator_id' => ['required', 'exists:indicators,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'impact' => ['required', 'in:positive,negative,neutral'],
            'source' => ['nullable', 'string', 'max:255'],
            'order' => ['nullable', 'integer'],
        ]);

        $data['order'] = $data['order'] ?? 0;

        $phenomenon->update($data);

        return redirect()
            ->route('admin.phenomena.index')
            ->with('status', 'Fenomena berhasil diperbarui.');
    }

    public function destroy(Phenomenon $phenomenon): RedirectResponse
    {
        $phenomenon->delete();

        return redirect()
            ->route('admin.phenomena.index')
            ->with('status', 'Fenomena berhasil dihapus.');
    }
}
