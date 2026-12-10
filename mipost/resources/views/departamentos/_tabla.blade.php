<div class="table-wrap">
    @if ($departamentos->isEmpty())
        <p class="empty">{{ $trashed ? 'La papelera está vacía.' : 'No hay departamentos que coincidan con la búsqueda.' }}</p>
    @else
        <table>
            <thead><tr><th>Nombre</th><th>Personas activas</th><th>Creado</th><th>Acciones</th></tr></thead>
            <tbody>
                @foreach ($departamentos as $departamento)
                    <tr>
                        <td>
                            @if ($trashed)
                                {{ $departamento->nombre }}
                            @else
                                <a href="{{ route('departamentos.show', $departamento) }}">{{ $departamento->nombre }}</a>
                            @endif
                        </td>
                        <td>{{ $departamento->personas_count }}</td>
                        <td>{{ $departamento->created_at?->format('d/m/Y') }}</td>
                        <td>
                            <div class="actions">
                                @if ($trashed)
                                    <form method="POST" action="{{ route('departamentos.restore', $departamento->id) }}">
                                        @csrf
                                        <button class="button-small" type="submit">Restaurar</button>
                                    </form>
                                @else
                                    <a class="button button-small" href="{{ route('departamentos.show', $departamento) }}">Ver</a>
                                    <a class="button button-small" href="{{ route('departamentos.edit', $departamento) }}">Editar</a>
                                    <form method="POST" action="{{ route('departamentos.destroy', $departamento) }}" onsubmit="return confirm('¿Mover este departamento a la papelera?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button-small button-danger" type="submit">Eliminar</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    <div class="table-summary">
        <span>{{ $departamentos->total() }} departamento(s) · página {{ $departamentos->currentPage() }} de {{ max(1, $departamentos->lastPage()) }}</span>
        <nav class="pagination" role="navigation" aria-label="Paginación de departamentos">
            @if ($departamentos->onFirstPage())<span class="button" aria-disabled="true">Anterior</span>@else<a class="button" data-page-link href="{{ $departamentos->previousPageUrl() }}">Anterior</a>@endif
            @if ($departamentos->hasMorePages())<a class="button" data-page-link href="{{ $departamentos->nextPageUrl() }}">Siguiente</a>@else<span class="button" aria-disabled="true">Siguiente</span>@endif
        </nav>
    </div>
</div>
