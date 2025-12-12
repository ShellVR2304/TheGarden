<table>
    <thead>
        <tr>
            <th>ID Sesión</th>
            <th>ID Usuario</th>
            <th>Usuario</th>
            <th>Hora Ingreso</th>
            <th>Hora Salida</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sesiones as $s)
            <tr>
                <td>{{ $s->ID_SESION }}</td>
                <td>{{ $s->ID_USUARIO }}</td>
                <td>{{ $s->NOMBRE_USUARIO }}</td>
                <td>{{ $s->HORA_INGRESO }}</td>
                <td>{{ $s->HORA_SALIDA ?? '' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
