<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Persona\IndexPersonaRequest;
use App\Http\Requests\Persona\StorePersonaRequest;
use App\Http\Requests\Persona\UpdatePersonaRequest;
use App\Models\Departamento;
use App\Models\Persona;
use App\Queries\PersonaQuery;
use App\Services\PersonaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PersonaController extends Controller
{
    public function index(IndexPersonaRequest $request, PersonaQuery $query): View
    {
        $personas = $query->paginate($request->validated());

        if ($request->ajax()) {
            return view('personas._tabla', [
                'personas' => $personas,
                'trashed' => false,
            ]);
        }

        return view('personas.index', [
            'personas' => $personas,
            'departamentos' => Departamento::withTrashed()->orderBy('nombre')->get(),
            'filters' => $request->validated(),
            'trashed' => false,
        ]);
    }

    public function trash(IndexPersonaRequest $request, PersonaQuery $query): View
    {
        $personas = $query->paginate($request->validated(), trashed: true);

        if ($request->ajax()) {
            return view('personas._tabla', [
                'personas' => $personas,
                'trashed' => true,
            ]);
        }

        return view('personas.index', [
            'personas' => $personas,
            'departamentos' => Departamento::withTrashed()->orderBy('nombre')->get(),
            'filters' => $request->validated(),
            'trashed' => true,
        ]);
    }

    public function create(): View
    {
        return view('personas.create', [
            'departamentos' => Departamento::query()->orderBy('nombre')->get(),
        ]);
    }

    public function store(StorePersonaRequest $request, PersonaService $service): RedirectResponse
    {
        $persona = $service->create($request->validated());

        return redirect()->route('personas.show', $persona)
            ->with('status', 'Persona creada correctamente.');
    }

    public function show(Persona $persona): View
    {
        return view('personas.show', compact('persona'));
    }

    public function edit(Persona $persona): View
    {
        return view('personas.edit', [
            'persona' => $persona,
            'departamentos' => Departamento::query()->orderBy('nombre')->get(),
        ]);
    }

    public function update(
        UpdatePersonaRequest $request,
        Persona $persona,
        PersonaService $service,
    ): RedirectResponse {
        $persona = $service->update($persona->id, $request->validated());

        return redirect()->route('personas.show', $persona)
            ->with('status', 'Persona actualizada correctamente.');
    }

    public function destroy(Persona $persona, PersonaService $service): RedirectResponse
    {
        $service->delete($persona->id);

        return redirect()->route('personas.index')
            ->with('status', 'Persona movida a la papelera.');
    }

    public function restore(int $persona, PersonaService $service): RedirectResponse
    {
        $service->restore($persona);

        return redirect()->route('personas.trash')
            ->with('status', 'Persona restaurada correctamente.');
    }
}
