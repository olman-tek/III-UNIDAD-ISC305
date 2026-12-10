<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Departamento\IndexDepartamentoRequest;
use App\Http\Requests\Departamento\StoreDepartamentoRequest;
use App\Http\Requests\Departamento\UpdateDepartamentoRequest;
use App\Models\Departamento;
use App\Queries\DepartamentoQuery;
use App\Services\DepartamentoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DepartamentoController extends Controller
{
    public function index(IndexDepartamentoRequest $request, DepartamentoQuery $query): View
    {
        $departamentos = $query->paginate($request->validated());

        if ($request->ajax()) {
            return view('departamentos._tabla', [
                'departamentos' => $departamentos,
                'trashed' => false,
            ]);
        }

        return view('departamentos.index', [
            'departamentos' => $departamentos,
            'filters' => $request->validated(),
            'trashed' => false,
        ]);
    }

    public function trash(IndexDepartamentoRequest $request, DepartamentoQuery $query): View
    {
        $departamentos = $query->paginate($request->validated(), trashed: true);

        if ($request->ajax()) {
            return view('departamentos._tabla', [
                'departamentos' => $departamentos,
                'trashed' => true,
            ]);
        }

        return view('departamentos.index', [
            'departamentos' => $departamentos,
            'filters' => $request->validated(),
            'trashed' => true,
        ]);
    }

    public function create(): View
    {
        return view('departamentos.create');
    }

    public function store(StoreDepartamentoRequest $request, DepartamentoService $service): RedirectResponse
    {
        $departamento = $service->create($request->validated());

        return redirect()->route('departamentos.show', $departamento)
            ->with('status', 'Departamento creado correctamente.');
    }

    public function show(Departamento $departamento): View
    {
        return view('departamentos.show', [
            'departamento' => $departamento->loadCount('personas'),
        ]);
    }

    public function edit(Departamento $departamento): View
    {
        return view('departamentos.edit', compact('departamento'));
    }

    public function update(
        UpdateDepartamentoRequest $request,
        Departamento $departamento,
        DepartamentoService $service,
    ): RedirectResponse {
        $departamento = $service->update($departamento->id, $request->validated());

        return redirect()->route('departamentos.show', $departamento)
            ->with('status', 'Departamento actualizado correctamente.');
    }

    public function destroy(Departamento $departamento, DepartamentoService $service): RedirectResponse
    {
        $service->delete($departamento->id);

        return redirect()->route('departamentos.index')
            ->with('status', 'Departamento movido a la papelera.');
    }

    public function restore(int $departamento, DepartamentoService $service): RedirectResponse
    {
        $service->restore($departamento);

        return redirect()->route('departamentos.trash')
            ->with('status', 'Departamento restaurado correctamente.');
    }
}
