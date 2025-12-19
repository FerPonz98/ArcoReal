@extends('layouts.dashboard')

@section('title','Documentos')
@section('subtitle','Gestión de documentos')

@section('content')
  <div style="max-width:1100px;margin:0 auto">
    <div style="background:#fff;padding:18px;border-radius:12px;border:1px solid #eef3f6;box-shadow:0 8px 24px rgba(15,36,48,0.04)">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <h3 style="margin:0">Documentos</h3>
        <a href="#" class="btn-primary" style="background:#0f2430;color:#fff;padding:8px 12px;border-radius:8px;text-decoration:none">Nuevo</a>
      </div>

      <div style="color:#6b7280">
        Aquí va el listado de documentos. Implementa la lógica para mostrar documentos (modelo, búsqueda, paginación).
      </div>
    </div>
  </div>
@endsection