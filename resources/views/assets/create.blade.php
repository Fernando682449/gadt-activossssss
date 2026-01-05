<h2>Registrar Activo</h2>

@if($errors->any())
  <ul style="color:red">
    @foreach($errors->all() as $e)
      <li>{{ $e }}</li>
    @endforeach
  </ul>
@endif

<form method="POST" action="{{ route('assets.store') }}">
  @csrf

  <p>Código inventario:<br>
    <input name="inventory_code" value="{{ old('inventory_code') }}">
  </p>

  <p>Serial:<br>
    <input name="serial" value="{{ old('serial') }}">
  </p>

  <p>Marca:<br>
    <input name="brand" value="{{ old('brand') }}">
  </p>

  <p>Modelo:<br>
    <input name="model" value="{{ old('model') }}">
  </p>

  <p>Descripción:<br>
    <textarea name="description">{{ old('description') }}</textarea>
  </p>

  <p>Tipo:<br>
    <select name="asset_type_id">
      @foreach($types as $t)
        <option value="{{ $t->id }}">{{ $t->name }}</option>
      @endforeach
    </select>
  </p>

  <p>Ubicación:<br>
    <select name="location_id">
      @foreach($locations as $l)
        <option value="{{ $l->id }}">{{ $l->name }}</option>
      @endforeach
    </select>
  </p>

  <p>Estado:<br>
    <select name="status">
      <option value="operativo">Operativo</option>
      <option value="mantenimiento">Mantenimiento</option>
      <option value="baja">Baja</option>
    </select>
  </p>

  <p>Fecha compra:<br>
    <input type="date" name="purchase_date" value="{{ old('purchase_date') }}">
  </p>

  <p>Costo:<br>
    <input type="number" step="0.01" name="cost" value="{{ old('cost') }}">
  </p>

  <button type="submit">Guardar</button>
  <a href="{{ route('assets.index') }}">Volver</a>
</form>
