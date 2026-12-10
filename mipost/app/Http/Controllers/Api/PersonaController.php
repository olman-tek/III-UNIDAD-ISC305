<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Persona\IndexPersonaRequest;
use App\Http\Requests\Persona\StorePersonaRequest;
use App\Http\Requests\Persona\UpdatePersonaRequest;
use App\Http\Resources\PersonaResource;
use App\Models\Persona;
use App\Queries\PersonaQuery;
use App\Services\PersonaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PersonaController extends Controller
{
    public function index(IndexPersonaRequest $request, PersonaQuery $query): AnonymousResourceCollection
    {
        return PersonaResource::collection($query->paginate($request->validated()));
    }

    public function trash(IndexPersonaRequest $request, PersonaQuery $query): AnonymousResourceCollection
    {
        return PersonaResource::collection($query->paginate($request->validated(), trashed: true));
    }

    public function show(Persona $persona): PersonaResource
    {
        return new PersonaResource($persona->load('departamento'));
    }

    public function store(StorePersonaRequest $request, PersonaService $service): JsonResponse
    {
        $persona = $service->create($request->validated())->load('departamento');

        return (new PersonaResource($persona))
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        UpdatePersonaRequest $request,
        Persona $persona,
        PersonaService $service,
    ): PersonaResource {
        return new PersonaResource($service->update($persona->id, $request->validated()));
    }

    public function destroy(Persona $persona, PersonaService $service): Response
    {
        $service->delete($persona->id);

        return response()->noContent();
    }

    public function restore(int $persona, PersonaService $service): PersonaResource
    {
        return new PersonaResource($service->restore($persona));
    }
}
