@extends('layouts.app')

@section('title', 'Ver Persona')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Persona: {{ $persona->name }}</h1>
    <div>
      <a href="{{ route('persona.edit', $persona->id) }}" class="btn btn-sm btn-warning">Editar</a>
      <a href="{{ route('persona.index') }}" class="btn btn-sm btn-secondary">Volver</a>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Datos</h5>
      <p><strong>ID:</strong> {{ $persona->id }}</p>
      <p><strong>Nombre:</strong> {{ $persona->name }}</p>
      <p><strong>Email:</strong> {{ $persona->email }}</p>
      <p><strong>Fecha de Nacimiento:</strong> {{ $persona->birthdate ?? '-' }}</p>
    </div>
  </div>
@endsection
