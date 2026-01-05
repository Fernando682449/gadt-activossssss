<h1>Inventario de Activos</h1>
<a href="{{ route('assets.create') }}">Nuevo Activo</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Código</th>
        <th>Tipo</th>
        <th>Ubicación</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    @foreach($assets as $asset)
    <tr>
        <td>{{ $asset->id }}</td>
        <td>{{ $asset->inventory_code }}</td>
        <td>{{ $asset->type->name ?? '' }}</td>
        <td>{{ $asset->location->name ?? '' }}</td>
        <td>{{ $asset->status }}</td>
        <td>
            <a href="{{ route('assets.edit', $asset) }}">Editar</a>
        </td>
    </tr>
    @endforeach
</table>
