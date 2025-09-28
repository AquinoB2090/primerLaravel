<body>
    <!-- Vista creada en Blade y llamada desde el controlador -->

    <p>
        <a href="{{ route('gamesCreate') }}">➕ Nuevo Videojuego</a>
    </p>

    <h2>Listado de juegos</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>NOMBRE</th>
                <th>CATEGORIA ID</th>
                <th>CREADO</th>
                <th>ESTADO</th>
                <th>ACCIONES</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($games as $game)
                <tr>
                    <td>{{ $game->id }}</td>
                    <td>
                        <a href="{{ route('viewGame', $game->id) }}">
                            {{ $game->name }}
                        </a>
                    </td>
                    <td>{{ $game->category_id }}</td>
                    <td>{{ $game->created_at }}</td>
                    <td>

                    </td>
                    <td>
                        <a href="{{ route('deleteGame', $game->id) }}">Eliminar</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">⚠️ Sin videojuegos</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
