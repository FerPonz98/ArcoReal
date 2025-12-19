@extends('layouts.dashboard')

@section('title','Datos de empresa')

@section('hero')
  <section class="hero">
    <div>
      <span class="hero-chip">Perfil</span>
      <h1>Empresa</h1>
      <p>Actualiza el nombre y el logo de tu empresa.</p>
    </div>
    <div style="text-align:right">
      <img src="{{ auth()->user()->empresa_logo_url }}" alt="Logo actual" style="width:72px;height:72px;border-radius:12px;border:3px solid #fff;object-fit:cover;box-shadow:0 6px 14px rgba(0,0,0,.15)">
    </div>
  </section>
@endsection

@section('content')
  <div class="card" style="max-width:720px;margin-top:16px;">
    @if(session('status'))
      <div style="background:#ECFDF5;color:#065F46;border:1px solid #A7F3D0;padding:.6rem .8rem;border-radius:10px;margin-bottom:.6rem">
        {{ session('status') }}
      </div>
    @endif

    <form method="POST" action="{{ route('profile.company.update') }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div style="display:grid;gap:12px">
        <label style="display:flex;flex-direction:column;gap:6px">
          <span style="font-weight:600;color:#13283A">Nombre de empresa</span>
          <input type="text" name="empresa" value="{{ old('empresa', auth()->user()->empresa) }}"
                 style="border:1px solid #E2E8F0;border-radius:10px;padding:.6rem .7rem;outline:none">
          @error('empresa') <small style="color:#B91C1C">{{ $message }}</small> @enderror
        </label>

        <label style="display:flex;flex-direction:column;gap:6px">
          <span style="font-weight:600;color:#13283A">Logo de la empresa (PNG/JPG/WEBP, máx. 2MB)</span>
          <input type="file" name="empresa_logo" accept="image/png,image/jpeg,image/webp"
                 style="border:1px solid #E2E8F0;border-radius:10px;padding:.55rem .7rem;background:#fff">
          @error('empresa_logo') <small style="color:#B91C1C">{{ $message }}</small> @enderror
        </label>

        <div>
          <button type="submit" style="background:#13283A;color:#fff;border:none;border-radius:10px;padding:.6rem 1rem;cursor:pointer">
            Guardar cambios
          </button>
        </div>
      </div>
    </form>
  </div>
@endsection