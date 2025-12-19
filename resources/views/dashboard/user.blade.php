@extends('layouts.dashboard')
@section('title','Mi Panel')

@section('hero')
  <section class="hero">
    <div>
      <span class="hero-chip">Usuario</span>
      <h1>Mi panel</h1>
      <p>Información personal.</p>
    </div>
  </section>
@endsection

@section('content')
  <div class="card">
    <h3>Mis datos</h3>
    <p>Contenido para usuarios.</p>
  </div>
@endsection