@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Gestión de Permisos</h4>
                    @can('crear_roles')
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPermissionModal">
                        <i class="fas fa-plus"></i> Nuevo Permiso
                    </button>
                    @endcan
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nombre</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permissions as $permission)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $permission->name)) }}</td>
                                    <td>
                                        <div class="btn-group">
                                            @can('editar_roles')
                                            <button type="button" class="btn btn-sm btn-warning edit-permission-btn" 
                                                    data-bs-toggle="modal" data-bs-target="#editPermissionModal" 
                                                    data-permission-id="{{ $permission->id }}"
                                                    data-permission-name="{{ $permission->name }}">
                                                <i class="fas fa-edit"></i> Editar
                                            </button>
                                            @endcan
                                            
                                            @can('eliminar_roles')
                                            <form action="{{ route('permissions.destroy', $permission) }}" method="POST" 
                                                  onsubmit="return confirm('¿Está seguro que desea eliminar este permiso?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Eliminar
                                                </button>
                                            </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Crear Permiso -->
<div class="modal fade" id="createPermissionModal" tabindex="-1" aria-labelledby="createPermissionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createPermissionModalLabel">Crear Nuevo Permiso</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('permissions.store') }}" method="POST">
                <div class="modal-body">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre del Permiso</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" required
                               placeholder="Ejemplo: ver_reportes">
                        <div class="form-text">
                            Use nombres en formato snake_case (minúsculas con guiones bajos).
                        </div>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para Editar Permiso -->
<div class="modal fade" id="editPermissionModal" tabindex="-1" aria-labelledby="editPermissionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPermissionModalLabel">Editar Permiso</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editPermissionForm" action="" method="POST">
                <div class="modal-body">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Nombre del Permiso</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="edit_name" name="name" required>
                        <div class="form-text">
                            Use nombres en formato snake_case (minúsculas con guiones bajos).
                        </div>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Configurar el modal de edición cuando se muestra
        const editPermissionButtons = document.querySelectorAll('.edit-permission-btn');
        editPermissionButtons.forEach(button => {
            button.addEventListener('click', function() {
                const permissionId = this.getAttribute('data-permission-id');
                const permissionName = this.getAttribute('data-permission-name');
                
                // Configurar el formulario de edición
                const form = document.getElementById('editPermissionForm');
                form.action = `/permissions/${permissionId}`;
                
                document.getElementById('edit_name').value = permissionName;
            });
        });
    });
</script>
@endsection