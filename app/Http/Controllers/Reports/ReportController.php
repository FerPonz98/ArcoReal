<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Documento;
use App\Models\AuditLog;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
 
    protected function authorizeAdmin($user): void
    {
        if (! $user || !method_exists($user, 'isAdmin') || !$user->isAdmin()) {
            abort(403, 'No autorizado.');
        }
    }

    
    public function index(Request $request)
    {
        $this->authorizeAdmin($request->user());

        $logias = User::select('logia')->distinct()->whereNotNull('logia')->pluck('logia');
        $valles = User::select('valle')->distinct()->whereNotNull('valle')->pluck('valle');
        $roles = ['admin', 'secretario', 'miembro'];

        return view('reportes.index', compact('logias', 'valles', 'roles'));
    }

    
    public function usuarios(Request $request)
    {
        $this->authorizeAdmin($request->user());

        $query = User::query();

        if ($request->filled('rol')) {
            $query->where('rol', $request->rol);
        }

        if ($request->filled('logia')) {
            $query->where('logia', $request->logia);
        }

        if ($request->filled('valle')) {
            $query->where('valle', $request->valle);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('fecha_desde')) {
            $query->where('created_at', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('created_at', '<=', $request->fecha_hasta .  ' 23:59:59');
        }

        if ($request->has('export')) {
            $usuarios = $query->orderBy('created_at', 'desc')->get();

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'report. exported',
                'ip' => $request->ip(),
                'meta' => json_encode([
                    'report_type' => 'usuarios',
                    'filters' => $request->only(['rol', 'logia', 'valle', 'estado', 'fecha_desde', 'fecha_hasta']),
                    'total_records' => $usuarios->count(),
                ]),
            ]);

            return $this->exportCSV($usuarios, 'reporte_usuarios', [
                'ID', 'CI', 'Nombre', 'Apellido', 'Correo', 'Rol', 'Logia', 'Valle', 
                'Grado', 'Teléfono', 'Fecha Iniciación', 'Estado', 'Creado'
            ], function($user) {
                return [
                    $user->id,
                    $user->ci,
                    $user->nombre,
                    $user->apellido,
                    $user->correo,
                    $user->rol,
                    $user->logia,
                    $user->valle,
                    $user->grado,
                    $user->telefono,
                    $user->fecha_iniciacion ?  $user->fecha_iniciacion->format('Y-m-d') : '',
                    $user->estado,
                    $user->created_at->format('Y-m-d H:i'),
                ];
            });
        }
        $usuarios = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        $logias = User::select('logia')->distinct()->whereNotNull('logia')->pluck('logia');
        $valles = User::select('valle')->distinct()->whereNotNull('valle')->pluck('valle');

        return view('reportes.usuarios', compact('usuarios', 'logias', 'valles'));
    }

  
    public function documentos(Request $request)
    {
        $this->authorizeAdmin($request->user());

        $query = Documento::with('uploader');

        if ($request->filled('tipo_documento')) {
            $query->where('tipo_documento', $request->tipo_documento);
        }

        if ($request->filled('logia')) {
            $query->where('logia', $request->logia);
        }

        if ($request->filled('grado')) {
            $query->where('grado', 'LIKE', '%' . $request->grado . '%');
        }

        if ($request->filled('fecha_desde')) {
            $query->where('created_at', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('created_at', '<=', $request->fecha_hasta . ' 23:59:59');
        }
        if ($request->has('export')) {
            $documentos = $query->orderBy('created_at', 'desc')->get();

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'report.exported',
                'ip' => $request->ip(),
                'meta' => json_encode([
                    'report_type' => 'documentos',
                    'filters' => $request->only(['tipo_documento', 'logia', 'grado', 'fecha_desde', 'fecha_hasta']),
                    'total_records' => $documentos->count(),
                ]),
            ]);

            return $this->exportCSV($documentos, 'reporte_documentos', [
                'ID', 'Título', 'Tipo', 'Logia', 'Grado', 'Tamaño (MB)', 'Subido Por', 'Fecha Subida'
            ], function($doc) {
                return [
                    $doc->id,
                    $doc->titulo,
                    $doc->tipo_documento,
                    $doc->logia,
                    $doc->grado,
                    round($doc->tamanio / 1024 / 1024, 2),
                    $doc->uploader ?  $doc->uploader->nombre .  ' ' . $doc->uploader->apellido : 'N/A',
                    $doc->created_at->format('Y-m-d H:i'),
                ];
            });
        }

        $documentos = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        $logias = User::select('logia')->distinct()->whereNotNull('logia')->pluck('logia');

        return view('reportes.documentos', compact('documentos', 'logias'));
    }

   
    public function auditoria(Request $request)
    {
        $this->authorizeAdmin($request->user());

        $query = AuditLog::with(['user', 'handler']);

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('handled')) {
            $query->where('handled', $request->handled === '1');
        }

        if ($request->filled('fecha_desde')) {
            $query->where('created_at', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('created_at', '<=', $request->fecha_hasta . ' 23:59:59');
        }

        if ($request->has('export')) {
            $logs = $query->orderBy('created_at', 'desc')->get();

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'report.exported',
                'ip' => $request->ip(),
                'meta' => json_encode([
                    'report_type' => 'auditoria',
                    'filters' => $request->only(['action', 'handled', 'fecha_desde', 'fecha_hasta']),
                    'total_records' => $logs->count(),
                ]),
            ]);

            return $this->exportCSV($logs, 'reporte_auditoria', [
                'ID', 'Usuario', 'Acción', 'IP', 'Gestionado', 'Gestionado Por', 'Fecha'
            ], function($log) {
                return [
                    $log->id,
                    $log->user ?  $log->user->nombre . ' ' . $log->user->apellido : 'Sistema',
                    $log->action,
                    $log->ip ??  'N/A',
                    $log->handled ?  'Sí' : 'No',
                    $log->handler ? $log->handler->nombre .  ' ' . $log->handler->apellido : 'N/A',
                    $log->created_at->format('Y-m-d H:i: s'),
                ];
            });
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('reportes.auditoria', compact('logs'));
    }

  
    public function conversaciones(Request $request)
    {
        $this->authorizeAdmin($request->user());

        $query = Conversation::with(['user', 'messages']);

        if ($request->filled('fecha_desde')) {
            $query->where('created_at', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('created_at', '<=', $request->fecha_hasta .  ' 23:59:59');
        }

        if ($request->has('export')) {
            $conversations = $query->orderBy('created_at', 'desc')->get();

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'report.exported',
                'ip' => $request->ip(),
                'meta' => json_encode([
                    'report_type' => 'conversaciones',
                    'filters' => $request->only(['fecha_desde', 'fecha_hasta']),
                    'total_records' => $conversations->count(),
                ]),
            ]);

            return $this->exportCSV($conversations, 'reporte_conversaciones', [
                'ID', 'Usuario', 'Título', 'Total Mensajes', 'Fecha Inicio', 'Última Actividad'
            ], function($conv) {
                return [
                    $conv->id,
                    $conv->user ? $conv->user->nombre .  ' ' . $conv->user->apellido : 'N/A',
                    $conv->title,
                    $conv->messages->count(),
                    $conv->created_at->format('Y-m-d H:i'),
                    $conv->updated_at->format('Y-m-d H:i'),
                ];
            });
        }

        $conversations = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('reportes.conversaciones', compact('conversations'));
    }

    private function exportCSV($data, string $filename, array $headers, callable $mapper)
    {
        $filename = $filename . '_' . date('Y-m-d_His') . '.csv';

        $callback = function() use ($data, $headers, $mapper) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, $headers);

            foreach ($data as $item) {
                fputcsv($file, $mapper($item));
            }

            fclose($file);
        };

        return Response::stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}