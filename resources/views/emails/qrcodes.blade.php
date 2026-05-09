<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tus QRs para el Evento - OnAPB</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #198754 0%, #157347 100%); color: #fff; padding: 30px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .content { padding: 30px; }
        .event-card { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 10px; padding: 20px; margin: 20px 0; text-align: center; }
        .event-name { font-size: 20px; font-weight: bold; color: #198754; margin-bottom: 5px; }
        .event-details { color: #666; font-size: 14px; }
        .qr-count { font-size: 50px; font-weight: bold; color: #198754; margin: 15px 0; }
        .footer { background: #222; color: #888; text-align: center; padding: 20px; font-size: 12px; }
        .btn { display: inline-block; padding: 12px 25px; background: #198754; color: #fff; text-decoration: none; border-radius: 6px; font-weight: bold; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>TUS ENTRADAS LISTAS</h1>
        </div>
        <div class="content">
            <p>¡Hola, <strong>{{ $user->nombre }}</strong>!</p>
            <p>Se han generado exitosamente tus QRs para el siguiente evento:</p>
            
            <div class="event-card">
                <div class="event-name">{{ $evento->nombre_evento }}</div>
                <div class="event-details">
                    Fecha: {{ \Carbon\Carbon::parse($evento->fecha_evento)->format('d/m/Y') }}<br>
                    Sede: {{ $evento->sede ?? 'A confirmar' }}
                </div>
                <div class="qr-count">{{ $cantidad }}</div>
                <p>QRs Generados</p>
            </div>

            <p>Ya podés verlos y descargarlos desde la sección "Mis QRs" en tu panel personal:</p>
            <center>
                <a href="{{ route('panel.mis.qrs', ['evento' => $evento->id_evento]) }}" class="btn">VER MIS ENTRADAS</a>
            </center>
            
            <p style="margin-top:20px; font-size: 14px; color: #777;">Recordá presentar estos QRs en la entrada del estadio para su escaneo.</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} OnAPB - Asociación Paranaense de Básquetbol.<br>
            Este es un correo automático, por favor no lo respondas.
        </div>
    </div>
</body>
</html>
