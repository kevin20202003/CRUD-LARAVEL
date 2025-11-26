@extends('layouts.app')

@section('title', 'Editar Persona')

@section('content')
	<h1>Editar Persona</h1>

	@if ($errors->any())
		<div class="alert alert-danger">
			<ul class="mb-0">
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
	@endif

	<form action="{{ route('persona.update', $persona->id) }}" method="POST">
		@csrf
		@method('PUT')

		<div class="mb-3">
			<label class="form-label">Nombre</label>
			<input type="text" name="name" class="form-control" value="{{ old('name', $persona->name) }}" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Email</label>
			<input type="email" name="email" class="form-control" value="{{ old('email', $persona->email) }}" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Fecha de Nacimiento</label>
			<input type="date" name="birthdate" class="form-control" value="{{ old('birthdate', $persona->birthdate) }}">
		</div>
		<div class="mb-3">
			<label class="form-label">Contraseña (dejar en blanco para mantener actual)</label>
			<input type="password" name="password" class="form-control">
		</div>

		<button class="btn btn-primary">Actualizar</button>
		<a href="{{ route('persona.index') }}" class="btn btn-secondary">Cancelar</a>
	</form>
@endsection
