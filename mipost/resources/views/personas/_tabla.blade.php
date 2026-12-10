<div class="table-wrap">
    @if ($personas->isEmpty())
        <p class="empty">{{ $trashed ? 'La papelera está vacía.' : 'No hay personas que coincidan con la búsqueda.' }}</p>
    @else
        <table>
            <thead><tr><th>DNI</th><th>Nombre</th><th>Fecha de nacimiento</th><th>Departamento</th><th>Acciones</th></tr></thead>
            <tbody>
                @foreach ($personas as $persona)
                    <tr>
                        <td>{{ $persona->dni }}</td>
                        <td>{{ $persona->nombre }}</td>
                        <td>{{ $persona->fecha_nacimiento?->format('d/m/Y') }}</td>
                        <td>{{ $persona->departamento?->nombre ?? 'Departamento no disponible' }}{{ $persona->departamento?->trashed() ? ' (en papelera)' : '' }}</td>
                        <td>
                            <div class="actions">
                                @if ($trashed)
                                    <form method="POST" action="{{ route('personas.restore', $persona->id) }}">
                                        @csrf
                                        <button class="button-small" type="submit">Restaurar</button>
                                    </form>
                                @else
                                    <a class="button button-small" href="{{ route('personas.show', $persona) }}">Ver</a>
                                    <a class="button button-small" href="{{ route('personas.edit', $persona) }}">Editar</a>
                                    <form method="POST" action="{{ route('personas.destroy', $persona) }}" onsubmit="return confirm('¿Mover esta persona a la papelera?')">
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
        <span>{{ $personas->total() }} persona(s) · página {{ $personas->currentPage() }} de {{ max(1, $personas->lastPage()) }}</span>
        <nav class="pagination" role="navigation" aria-label="Paginación de personas">
            @if ($personas->onFirstPage())<span class="button" aria-disabled="true">Anterior</span>@else<a class="button" data-page-link href="{{ $personas->previousPageUrl() }}">Anterior</a>@endif
            @if ($personas->hasMorePages())<a class="button" data-page-link href="{{ $personas->nextPageUrl() }}">Siguiente</a>@else<span class="button" aria-disabled="true">Siguiente</span>@endif
        </nav>
    </div>
</div>
