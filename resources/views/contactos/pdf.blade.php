<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Exportación PDF - Contactos</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; }
        .header p { margin: 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f3f3f3; text-align: left; }
        .badge { display: inline-block; padding: 2px 6px; font-size: 10px; color: white; text-transform: uppercase; border-radius: 3px; }
        .no-categories { color: #888; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Agenda de Contactos</h1>
        <p>Exportación en PDF generada el {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Ciudad / País</th>
                <th>Categorías</th>
                <th>Notas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contacts as $contact)
                <tr>
                    <td>{{ $contact->first_name }} {{ $contact->last_name }}</td>
                    <td>{{ $contact->phone }}</td>
                    <td>{{ $contact->email ?? '-' }}</td>
                    <td>{{ trim(trim($contact->city . ' / ' . $contact->country), ' / ') ?: '-' }}</td>
                    <td>
                        @if($contact->categories->isEmpty())
                            <span class="no-categories">Sin categorías</span>
                        @else
                            @foreach($contact->categories as $category)
                                <span class="badge" style="background-color: {{ $category->color }};">{{ $category->name }}</span>
                            @endforeach
                        @endif
                    </td>
                    <td>{{ $contact->notes ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
