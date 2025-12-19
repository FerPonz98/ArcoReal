<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Documento extends Model
{
    protected $table = 'documentos';

    protected $fillable = [
        'titulo',
        'descripcion',
        'ruta',
        'nombre_archivo',
        'tamanio',
        'mime_type',
        'tipo_documento',
        'logia',
        'grado',
        'tags',
        'uploaded_by',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'uploaded_by');
    }
}