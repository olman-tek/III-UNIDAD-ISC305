@csrf
@isset($departamento)
    @method('PUT')
@endisset
<div class="field">
    <label for="nombre">Nombre</label>
    <input id="nombre" name="nombre" type="text" maxlength="100" required value="{{ old('nombre', $departamento->nombre ?? '') }}">
    @error('nombre')<p class="field-error">{{ $message }}</p>@enderror
</div>
<div class="actions">
    <button class="primary" type="submit">{{ isset($departamento) ? 'Guardar cambios' : 'Crear departamento' }}</button>
    <a class="button" href="{{ route('departamentos.index') }}">Cancelar</a>
</div>
