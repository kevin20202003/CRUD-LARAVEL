@extends('layouts.app')

@section('title', 'Listado de Personas')

@section('content')
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h1>Personas</h1>
		<a href="{{ route('persona.create') }}" class="btn btn-primary">+ Agregar Persona</a>
	</div>

	<div class="table-responsive">
		<table class="table table-striped table-hover align-middle">
			<thead>
				<tr>
					<th>ID</th>
					<th>Nombre</th>
					<th>Email</th>
					<th>Fecha de Nacimiento</th>
					<th>Acciones</th>
				</tr>
			</thead>
			<tbody>
				@forelse($persona as $p)
					<tr>
						<td>{{ $p->id }}</td>
						<td>{{ $p->name }}</td>
						<td>{{ $p->email }}</td>
						<td>{{ $p->birthdate ?? '-' }}</td>
						<td>
							<a href="{{ route('persona.show', $p->id) }}" class="btn btn-sm btn-info">Ver</a>
							<a href="{{ route('persona.edit', $p->id) }}" class="btn btn-sm btn-warning">Editar</a>
							<form action="{{ route('persona.destroy', $p->id) }}" method="POST" style="display:inline-block;" class="delete-form">
								@csrf
								@method('DELETE')
								<button type="button" class="btn btn-sm btn-danger delete-btn">Eliminar</button>
							</form>
						</td>
					</tr>
				@empty
					<tr>
						<td colspan="5" class="text-center">No hay personas registradas.</td>
					</tr>
				@endforelse
			</tbody>
		</table>
	</div>

	<script>
		document.querySelectorAll('.delete-btn').forEach(btn => {
			btn.addEventListener('click', function(e) {
				e.preventDefault();
				const form = this.closest('.delete-form');
				const personName = form.closest('tr').querySelector('td:nth-child(2)').textContent;

				Swal.fire({
					title: '¿Estás seguro?',
					text: `¿Eliminar a ${personName}? Esta acción no se puede deshacer.`,
					icon: 'warning',
					showCancelButton: true,
					confirmButtonColor: '#d33',
					cancelButtonColor: '#3085d6',
					confirmButtonText: 'Sí, eliminar',
					cancelButtonText: 'Cancelar'
				}).then((result) => {
					if (result.isConfirmed) {
						form.submit();
					}
				});
			});
		});
	</script>
@endsection
