<?php

namespace App\Http\Controllers;

use App\Http\Requests\BiodataRequest;
use App\Models\Biodata;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BiodataController extends Controller
{
    /**
     * Display a listing of the biodata records.
     */
    public function index(Request $request): View
    {
        $biodataList = Biodata::query()
            ->with('user')
            ->latest('id')
            ->get();

        return view('biodata.index', [
            'biodataList' => $biodataList,
            'biodataSaya' => $request->user()->biodata,
        ]);
    }

    /**
     * Show the form for creating a new biodata record.
     */
    public function create(): View
    {
        Gate::authorize('create', Biodata::class);

        return view('biodata.create');
    }

    /**
     * Store a newly created biodata record.
     */
    public function store(BiodataRequest $request): RedirectResponse
    {
        Gate::authorize('create', Biodata::class);

        $data = $request->safe()->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-biodata', 'public');
        }

        $biodata = $request->user()->biodata()->create($data);

        return redirect()->route('biodata.show', $biodata)
            ->with('success', 'Biodata berhasil ditambahkan.');
    }

    /**
     * Display the specified biodata record.
     */
    public function show(Biodata $biodata): View
    {
        Gate::authorize('view', $biodata);

        $biodata->loadMissing('user');

        return view('biodata.show', [
            'biodata' => $biodata,
        ]);
    }

    /**
     * Show the form for editing the specified biodata record.
     */
    public function edit(Biodata $biodata): View
    {
        Gate::authorize('update', $biodata);

        return view('biodata.edit', [
            'biodata' => $biodata,
        ]);
    }

    /**
     * Update the specified biodata record.
     */
    public function update(BiodataRequest $request, Biodata $biodata): RedirectResponse
    {
        Gate::authorize('update', $biodata);

        $data = $request->safe()->except('foto');
        $fotoLama = $biodata->foto;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-biodata', 'public');
        }

        $biodata->update($data);

        if (isset($data['foto']) && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('biodata.show', $biodata)
            ->with('success', 'Biodata berhasil diperbarui.');
    }

    /**
     * Remove the specified biodata record.
     */
    public function destroy(Biodata $biodata): RedirectResponse
    {
        Gate::authorize('delete', $biodata);

        $foto = $biodata->foto;
        $biodata->delete();

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()->route('biodata.index')
            ->with('success', 'Biodata berhasil dihapus.');
    }
}
