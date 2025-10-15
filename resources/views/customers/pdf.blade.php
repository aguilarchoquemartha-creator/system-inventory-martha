<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Clientes</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; margin: 20px; }
        h1 { color: #4F46E5; text-align: center; margin-bottom: 5px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #4F46E5; padding-bottom: 10px; }
        .info { margin-bottom: 15px; font-size: 9px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #4F46E5; color: white; padding: 8px; text-align: left; font-size: 9px; }
        td { border: 1px solid #ddd; padding: 6px; font-size: 9px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .total { font-weight: bold; background-color: #f0f0f0; }
        .footer { margin-top: 30px; text-align: center; font-size: 8px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
        .debt-badge { padding: 2px 6px; border-radius: 3px; font-size: 8px; }
        .no-debt { background-color: #dcfce7; color: #16a34a; }
        .has-debt { background-color: #fee2e2; color: #dc2626; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REPORTE DE CLIENTES</h1>
        <p style="margin: 0; color: #666;">Base de Datos - Tienda de Barrio Martha</p>
    </div>

    <div class="info">
        <strong>Fecha de generación:</strong> {{ now()->format('d/m/Y H:i') }}<br>
        <strong>Total de clientes:</strong> {{ $customers->count() }}<br>
        <strong>Clientes activos:</strong> {{ $customers->where('active', true)->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 25%;">Nombre</th>
                <th style="width: 15%;">Documento</th>
                <th style="width: 15%;">Teléfono</th>
                <th style="width: 20%;">Email</th>
                <th style="width: 10%;">Deuda</th>
                <th style="width: 15%;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $customer)
            <tr>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->document ?? 'N/A' }}</td>
                <td>{{ $customer->phone ?? 'N/A' }}</td>
                <td>{{ $customer->email ?? 'N/A' }}</td>
                <td style="text-align: right;">{{ currency($customer->current_debt) }}</td>
                <td style="text-align: center;">
                    <span class="debt-badge {{ $customer->current_debt > 0 ? 'has-debt' : 'no-debt' }}">
                        {{ $customer->current_debt > 0 ? 'Con Deuda' : 'Al Día' }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Documento generado automáticamente por el Sistema de Gestión</p>
        <p>© {{ date('Y') }} Tienda de Barrio Martha - Todos los derechos reservados</p>
    </div>
</body>
</html>
