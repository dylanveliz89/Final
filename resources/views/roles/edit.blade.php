@extends('layouts.app_new')

@section('title', 'Editar Rol')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h2>Editar Rol: {{ $role->name }}</h2>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('roles.update', $role) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Nombre del Rol</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $role->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Permisos</label>
                    <div class="border p-3 rounded" style="max-height: 300px; overflow-y: auto;">
                        @php
                            $groupedPermissions = $permissions->groupBy(function ($permission) {
                                $parts = explode('_', $permission->name);
                                return $parts[0];
                            });
                        @endphp

                        @foreach($groupedPermissions as $group => $perms)
                            <h5 class="mt-3 mb-2">{{ ucfirst($group) }}</h5>
                            @foreach($perms as $permission)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" 
                                          value="{{ $permission->name }}" id="permission_{{ $permission->id }}"
                                          {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="permission_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection