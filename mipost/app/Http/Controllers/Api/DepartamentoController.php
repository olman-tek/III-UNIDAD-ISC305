<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Departamento\IndexDepartamentoRequest;
use App\Http\Requests\Departamento\StoreDepartamentoRequest;
use App\Http\Requests\Departamento\UpdateDepartamentoRequest;
use App\Http\Resources\DepartamentoResource;
use App\Models\Departamento;
use App\Queries\DepartamentoQuery;
use App\Services\DepartamentoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class DepartamentoController extends Controller
{
    public function index(IndexDepartamentoRequest $request, DepartamentoQuery $query): AnonymousResourceCollection
    {
        return DepartamentoResource::collection($query->paginate($request->validated()));
    }

    public function trash(IndexDepartamentoRequest $request, DepartamentoQuery $query): AnonymousResourceCollection
    {
        return DepartamentoResource::collection($query->paginate($request->validated(), trashed: true));
    }

    public function show(Departamento $departamento): DepartamentoResource
    {
        return new DepartamentoResource($departamento->loadCount('personas'));
    }

    public function store(StoreDepartamentoRequest $request, DepartamentoService $service): JsonResponse
    {
        $departamento = $service->create($request->validated());

        return (new DepartamentoResource($departamento))
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        UpdateDepartamentoRequest $request,
        Departamento $departamento,
        DepartamentoService $service,
    ): DepartamentoResource {
        return new DepartamentoResource($service->update($departamento->id, $request->validated()));
    }

    public function destroy(Departamento $departamento, DepartamentoService $service): Response
    {
        $service->delete($departamento->id);

        return response()->noContent();
    }

    public function restore(int $departamento, DepartamentoService $service): DepartamentoResource
    {
        return new DepartamentoResource($service->restore($departamento));
    }
}
