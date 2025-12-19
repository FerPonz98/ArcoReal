<?php

namespace App\Http\Controllers\Documents;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request): View
    {
        $query = Documento::query()->latest();

        // Filtro por búsqueda
        if ($q = $request->query('q')) {
            $query->where(function ($w) use ($q) {
                $w->where('titulo', 'like', "%{$q}%")
                  ->orWhere('descripcion', 'like', "%{$q}%")
                  ->orWhere('tipo_documento', 'like', "%{$q}%");
            });
        }

        // Filtro por tipo
        if ($tipo = $request->query('tipo')) {
            $query->where('tipo_documento', $tipo);
        }

        // Filtro por logia
        if ($logia = $request->query('logia')) {
            $query->where('logia', $logia);
        }

        // Filtro por grado
        if ($grado = $request->query('grado')) {
            $query->where('grado', $grado);
        }

        $documentos = $query->with('uploader')->paginate(25)->appends($request->query());

        return view('documentos.index', compact('documentos'));
    }

    public function create(): View
    {
        return view('documentos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:1000',
            'archivo' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt|max:20480', 
            'tipo_documento' => 'required|string|max:100',
            'logia' => 'nullable|string|max:100',
            'grado' => 'nullable|string|max:50',
            'tags' => 'nullable|string|max:500',
        ]);

        $file = $request->file('archivo');
        $originalName = $file->getClientOriginalName();
        $path = $file->store('documentos', 'private');

        $documento = Documento::create([
            'titulo' => $validated['titulo'],
            'descripcion' => $validated['descripcion'] ?? null,
            'ruta' => $path,
            'nombre_archivo' => $originalName,
            'tamanio' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'tipo_documento' => $validated['tipo_documento'],
            'logia' => $validated['logia'] ?? null,
            'grado' => $validated['grado'] ?? null,
            'tags' => $validated['tags'] ?? null,
            'uploaded_by' => auth()->id(),
        ]);

        // ✅ AUDITORÍA:  documento subido
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'document.uploaded',
            'ip' => $request->ip(),
            'meta' => json_encode([
                'document_id' => $documento->id,
                'filename' => $documento->titulo,
                'original_name' => $originalName,
                'size_bytes' => $file->getSize(),
                'size_mb' => round($file->getSize() / 1024 / 1024, 2),
                'mime_type' => $file->getMimeType(),
                'tipo_documento' => $documento->tipo_documento,
                'logia' => $documento->logia,
                'grado' => $documento->grado,
                'ruta' => $path,
            ]),
        ]);

        return redirect()->route('documentos.index')->with('success', 'Documento subido correctamente.');
    }

    public function edit(Documento $documento): View
    {
        return view('documentos.edit', compact('documento'));
    }

    public function update(Request $request, Documento $documento): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max: 255',
            'descripcion' => 'nullable|string|max:1000',
            'tipo_documento' => 'required|string|max:100',
            'logia' => 'nullable|string|max:100',
            'grado' => 'nullable|string|max:50',
            'tags' => 'nullable|string|max:500',
        ]);

        $old = $documento->only(['titulo', 'tipo_documento', 'logia', 'grado']);

        $documento->update($validated);

        if ($old !== $documento->only(['titulo', 'tipo_documento', 'logia', 'grado'])) {
            AuditLog:: create([
                'user_id' => auth()->id(),
                'action' => 'document. updated',
                'ip' => $request->ip(),
                'meta' => json_encode([
                    'document_id' => $documento->id,
                    'filename' => $documento->titulo,
                    'old' => $old,
                    'new' => $documento->only(['titulo', 'tipo_documento', 'logia', 'grado']),
                ]),
            ]);
        }

        return redirect()->route('documentos. index')->with('success', 'Documento actualizado correctamente.');
    }

    public function destroy(Documento $documento): RedirectResponse
    {
        // Verificar permisos (solo admin o quien lo subió)
        if (auth()->user()->rol !== 'admin' && $documento->uploaded_by !== auth()->id()) {
            abort(403, 'No autorizado para eliminar este documento.');
        }

        $meta = [
            'document_id' => $documento->id,
            'filename' => $documento->titulo,
            'tipo' => $documento->tipo_documento,
            'logia' => $documento->logia,
            'grado' => $documento->grado,
        ];

        if (Storage::disk('private')->exists($documento->ruta)) {
            Storage::disk('private')->delete($documento->ruta);
        }

        $documento->delete();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'document.deleted',
            'ip' => request()->ip(),
            'meta' => json_encode($meta),
        ]);

        return redirect()->route('documentos.index')->with('success', 'Documento eliminado correctamente.');
    }

    public function download(Documento $documento)
    {

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'document.downloaded',
            'ip' => request()->ip(),
            'meta' => json_encode([
                'document_id' => $documento->id,
                'filename' => $documento->titulo,
                'original_name' => $documento->nombre_archivo,
                'tipo_documento' => $documento->tipo_documento,
                'logia' => $documento->logia,
                'grado' => $documento->grado,
                'size_mb' => round($documento->tamanio / 1024 / 1024, 2),
            ]),
        ]);

        $filePath = storage_path('app/' . $documento->ruta);

        if (! file_exists($filePath)) {
            abort(404, 'Archivo no encontrado.');
        }

        return response()->download($filePath, $documento->nombre_archivo);
    }

    public function preview(Documento $documento): View
    {
        return view('documentos. preview', compact('documento'));
    }
}