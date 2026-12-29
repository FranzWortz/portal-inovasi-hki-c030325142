<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InnovationRequest;
use App\Models\Innovation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InnovationController extends Controller
{
    /**
     * Display a listing of all innovations for management.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $ipType = (string) $request->query('ip_type', 'Semua');
        $status = (string) $request->query('status', 'Semua');

        $innovations = Innovation::query()
            ->search($search)
            ->ofIpType($ipType)
            ->ofStatus($status)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.innovations.index', [
            'innovations' => $innovations,
            'ipTypes' => Innovation::IP_TYPES,
            'statuses' => Innovation::STATUSES,
            'filters' => [
                'q' => $search,
                'ip_type' => in_array($ipType, Innovation::IP_TYPES, true) ? $ipType : 'Semua',
                'status' => in_array($status, Innovation::STATUSES, true) ? $status : 'Semua',
            ],
        ]);
    }

    /**
     * Show the form for creating a new innovation.
     */
    public function create(): View
    {
        return view('admin.innovations.create', [
            'innovation' => new Innovation(['status' => 'Draft', 'ip_type' => 'Paten']),
            'ipTypes' => Innovation::IP_TYPES,
            'statuses' => Innovation::STATUSES,
        ]);
    }

    /**
     * Store a newly created innovation in storage.
     */
    public function store(InnovationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ! empty($data['slug'])
            ? $data['slug']
            : Innovation::generateUniqueSlug($data['title']);

        Innovation::query()->create($data);

        return redirect()
            ->route('admin.innovations.index')
            ->with('success', 'Data inovasi berhasil ditambahkan.');
    }

    /**
     * Display the specified innovation details in admin area.
     */
    public function show(Innovation $innovation): View
    {
        return view('admin.innovations.show', [
            'innovation' => $innovation,
            'statuses' => Innovation::STATUSES,
        ]);
    }

    /**
     * Show the form for editing the specified innovation.
     */
    public function edit(Innovation $innovation): View
    {
        return view('admin.innovations.edit', [
            'innovation' => $innovation,
            'ipTypes' => Innovation::IP_TYPES,
            'statuses' => Innovation::STATUSES,
        ]);
    }

    /**
     * Update the specified innovation in storage.
     */
    public function update(InnovationRequest $request, Innovation $innovation): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ! empty($data['slug'])
            ? $data['slug']
            : Innovation::generateUniqueSlug($data['title'], $innovation->id);

        $innovation->update($data);

        return redirect()
            ->route('admin.innovations.index')
            ->with('success', 'Perubahan data inovasi berhasil disimpan.');
    }

    /**
     * Quick-update only the HKI status of an innovation.
     */
    public function updateStatus(Request $request, Innovation $innovation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Innovation::STATUSES)],
        ]);

        $innovation->update(['status' => $validated['status']]);

        return back()->with('success', "Status HKI untuk \"{$innovation->title}\" diperbarui menjadi {$innovation->status}.");
    }

    /**
     * Remove the specified innovation from storage.
     */
    public function destroy(Innovation $innovation): RedirectResponse
    {
        $title = $innovation->title;
        $innovation->delete();

        return redirect()
            ->route('admin.innovations.index')
            ->with('success', "Data inovasi \"{$title}\" berhasil dihapus.");
    }
}
