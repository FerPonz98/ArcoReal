@extends('layouts.dashboard')
@section('title','Dashboard')

@section('hero')
  <section class="hero">
    <div>
      <span class="hero-chip">Panel</span>
      <h1>Dashboard</h1>
      <p>Resumen general.</p>
    </div>
  </section>
@endsection

@section('content')
  <div class="card">
    <h3>Bienvenido</h3>
    <p>Este es tu panel principal.</p>
  </div>
@endsection