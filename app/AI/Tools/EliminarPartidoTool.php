<?php

namespace App\AI\Tools;

use App\Models\Evento;

class EliminarPartidoTool
{
    public function __invoke(string $id_evento): string
    {
        try {
            $evento = Evento::find($id_evento);

            if (!$evento) {
                return json_encode(['error' => "No se encontró el partido con ID: {$id_evento}"]);
            }

            $evento->delete();

            return json_encode([
                'success' => true,
                'mensaje' => "Partido {$id_evento} eliminado correctamente (soft delete).",
            ]);
        } catch (\Throwable $e) {
            return json_encode(['error' => 'No se pudo eliminar el partido: ' . $e->getMessage()]);
        }
    }
}
