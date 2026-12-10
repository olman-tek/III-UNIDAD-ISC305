@csrf
@isset($persona)
    @method('PUT')
@endisset
<div class="field">
    <label for="dni">DNI</label>
    <input id="dni" name="dni" type="text" maxlength="13" required value="{{ old('dni', $persona->dni ?? '') }}">
    @error('dni')<p class="field-error">{{ $message }}</p>@enderror
</div>
<div class="field">
    <label for="nombre">Nombre</label>
    <input id="nombre" name="nombre" type="text" maxlength="100" required value="{{ old('nombre', $persona->nombre ?? '') }}">
    @error('nombre')<p class="field-error">{{ $message }}</p>@enderror
</div>
<div class="field">
    <label for="fecha_nacimiento">Fecha de nacimiento</label>
    <input id="fecha_nacimiento" name="fecha_nacimiento" type="date" required value="{{ old('fecha_nacimiento', isset($persona) ? $persona->fecha_nacimiento?->toDateString() : '') }}">
    @error('fecha_nacimiento')<p class="field-error">{{ $message }}</p>@enderror
</div>
<div class="field">
    <label for="departamento_id">Departamento</label>
    <select id="departamento_id" name="departamento_id" required>
        <option value="">Selecciona un departamento</option>
        @foreach ($departamentos as $departamento)
            <option value="{{ $departamento->id }}" @selected((string) old('departamento_id', $persona->departamento_id ?? '') === (string) $departamento->id)>{{ $departamento->nombre }}</option>
        @endforeach
    </select>
    @error('departamento_id')<p class="field-error">{{ $message }}</p>@enderror
</div>
<div class="actions">
    <button class="primary" type="submit">{{ isset($persona) ? 'Guardar cambios' : 'Crear persona' }}</button>
    <a class="button" href="{{ route('personas.index') }}">Cancelar</a>
</div>
