@extends('layouts.app')

@section('title', 'Gestión de Roles')

@section('styles')
<style>
/* Estilos para la tabla tipo Gmail */
.roles-table {
    width: 100%;
    border-collapse: collapse;
}

.roles-table th {
    text-align: left;
    padding: 12px 15px;
    background-color: #f8f9fa;
    color: #495057;
    font-weight: 500;
    border-bottom: 2px solid #dee2e6;
}

.roles-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.roles-table tr:hover {
    background-color: rgba(0, 0, 0, 0.03);
}

/* Permisos */
.permission-badge {
    display: inline-block;
    padding: 2px 8px;
    margin: 2px;
    border-radius: 20px;
    background-color: #e1e6ef;
    color: #4b5563;
    font-size: 11px;
    font-weight: 500;
}

/* Barra de búsqueda estilo Gmail */
.search-container {
    display: flex;
    align-items: center;
    background-color: #f1f3f4;
    border-radius: 8px;
    padding: 0 10px;
    margin-bottom: 20px;
}

.search-container i {
    color: #5f6368;
    margin-right: 10px;
}

.search-input {
    flex: 1;
    border: none;
    background-color: transparent;
    padding: 10px 0;
    font-size: 14px;
    outline: none;
}

/* Botones de acción */
.action-button {
    background-color: transparent;
    border: none;
    padding: 5px;
    border-radius: 4px;
    cursor: pointer;
    color: #5f6368;
    transition: all 0.2s;
}

.action-button:hover {
    background-color: rgba(0, 0, 0, 0.05);
    color: #000;
}

.action-button.edit {
    color: #1a73e8;
}

.action-button.delete {
    color: #ea4335;
}

/* Contenedor principal */
.roles-container {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 1px 2px 0 rgba(60, 64, 67, 0.3), 0 1px 3px 1px rgba(60, 64, 67, 0.15);
    overflow: hidden;
    margin-bottom: 20px;
}

.roles-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
}

.roles-actions {
    display: flex;
    gap: 10px;
}

.btn-create {
    background-color: #1a73e8;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-create:hover {
    background-color: #1765cc;
}

/* Modales */
.modal-header {
    border-bottom: none;
    padding-bottom: 0;
}

.modal-footer {
    border-top: none;
    padding-top: 0;
}

.modal-body {
    padding: 20px;
}

/* Lista de permisos */
.permissions-container {
    max-height: 300px;
    overflow-y: auto;
    border: 1px solid #ced4da;
    border-radius: 4px;
    padding: 10px;
}

.permissions-group {
    margin-bottom: 15px;
}

.permissions-group-title {
    font-weight: 500;
    margin-bottom: 5px;
    color: #495057;
}

/* Vista vacía */
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 50px 0;
    color: #5f6368;
}

.empty-state i {
    font-size: 48px;
    margin-bottom: 15px;
    color: #dadce0;
}

.empty-state p {
    font-size: 16px;
    margin-bottom: 20px;
}
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="roles-container">
        <div class="roles-header">
            <h1>Gestión de Roles</h1>
            <div class="roles-actions">
                @can('crear_roles')
                <button type="button" class="btn-create" id="createRoleBtn">
                    <i class="fas fa-plus-circle"></i> Nuevo Rol
                </button>
                @endcan
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-users"></i> Gestionar Usuarios
                </a>
            </div>
        </div>

        <div class="search-container">
            <i class="fas fa-search"></i>
            <input type="text" id="searchRoles" class="search-input" placeholder="Buscar roles...">
        </div>

        <div class="table-responsive">
            <table class="roles-table">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Nombre</th>
                        <th>Permisos</th>
                        <th width="100">Acciones</th>
                    </tr>
                </thead>
                <tbody id="rolesTableBody">
                    @forelse($roles as $role)
                    <tr>
                        <td>{{ $role->id }}</td>
                        <td>{{ $role->name }}</td>
                        <td>
                            <div class="d-flex flex-wrap">
                                @foreach($role->permissions as $permission)
                                <span class="permission-badge">{{ $permission->name }}</span>
                                @endforeach
                                
                                @if($role->permissions->isEmpty())
                                <em class="text-muted">Sin permisos</em>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="d-flex">
                                @can('editar_roles')
                                <button type="button" class="action-button edit edit-role-btn" 
                                        data-id="{{ $role->id }}" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                @endcan
                                
                                @can('eliminar_roles')
                                <button type="button" class="action-button delete delete-role-btn" 
                                        data-id="{{ $role->id }}" data-name="{{ $role->name }}" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <i class="fas fa-user-shield"></i>
                                <p>No hay roles registrados</p>
                                @can('crear_roles')
                                <button type="button" class="btn-create" id="emptyCreateRoleBtn">
                                    <i class="fas fa-plus-circle"></i> Crear Primer Rol
                                </button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Crear Rol -->
<div class="modal fade" id="createRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear Nuevo Rol</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createRoleForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre del Rol</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                        <div class="invalid-feedback" id="name-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Permisos</label>
                        <div class="permissions-container">
                            @php
                            $groupedPermissions = $permissions->groupBy(function ($permission) {
                                // Agrupar permisos por el primer segmento (antes del primer "_")
                                $parts = explode('_', $permission->name);
                                return $parts[0];
                            });
                            @endphp

                            @foreach($groupedPermissions as $group => $perms)
                            <div class="permissions-group">
                                <div class="permissions-group-title">{{ ucfirst($group) }}</div>
                                @foreach($perms as $permission)
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="perm{{ $permission->id }}" name="permissions[]" value="{{ $permission->name }}">
                                    <label class="form-check-label" for="perm{{ $permission->id }}">{{ $permission->name }}</label>
                                </div>
                                @endforeach
                            </div>
                            @endforeach
                        </div>
                        <div class="invalid-feedback" id="permissions-error"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Rol</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar Rol -->
<div class="modal fade" id="editRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Rol</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editRoleForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_role_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Nombre del Rol</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                        <div class="invalid-feedback" id="edit_name-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Permisos</label>
                        <div class="permissions-container">
                            @php
                            $groupedPermissions = $permissions->groupBy(function ($permission) {
                                // Agrupar permisos por el primer segmento (antes del primer "_")
                                $parts = explode('_', $permission->name);
                                return $parts[0];
                            });
                            @endphp

                            @foreach($groupedPermissions as $group => $perms)
                            <div class="permissions-group">
                                <div class="permissions-group-title">{{ ucfirst($group) }}</div>
                                @foreach($perms as $permission)
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input edit-permission" id="edit_perm{{ $permission->id }}" name="permissions[]" value="{{ $permission->name }}">
                                    <label class="form-check-label" for="edit_perm{{ $permission->id }}">{{ $permission->name }}</label>
                                </div>
                                @endforeach
                            </div>
                            @endforeach
                        </div>
                        <div class="invalid-feedback" id="edit_permissions-error"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar Rol</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Eliminar Rol -->
<div class="modal fade" id="deleteRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Eliminar Rol</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro que deseas eliminar el rol <strong id="delete_role_name"></strong>?</p>
                <p class="text-danger"><i class="fas fa-exclamation-triangle"></i> Esta acción no se puede deshacer.</p>
                <input type="hidden" id="delete_role_id">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Eliminar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Referencias modales
    const createRoleModal = new bootstrap.Modal(document.getElementById('createRoleModal'));
    const editRoleModal = new bootstrap.Modal(document.getElementById('editRoleModal'));
    const deleteRoleModal = new bootstrap.Modal(document.getElementById('deleteRoleModal'));
    
    // Botón crear rol
    document.getElementById('createRoleBtn').addEventListener('click', function() {
        document.getElementById('createRoleForm').reset();
        
        // Limpiar errores
        document.querySelectorAll('.invalid-feedback').forEach(el => {
            el.textContent = '';
        });
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        
        createRoleModal.show();
    });
    
    // También para el botón de crear primer rol (vista vacía)
    if (document.getElementById('emptyCreateRoleBtn')) {
        document.getElementById('emptyCreateRoleBtn').addEventListener('click', function() {
            document.getElementById('createRoleForm').reset();
            createRoleModal.show();
        });
    }
    
    // Buscar roles
    document.getElementById('searchRoles').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#rolesTableBody tr:not(.empty-row)');
        
        rows.forEach(row => {
            if (row.querySelector('td:nth-child(3)')) { // Asegurarse que es una fila con datos
                const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const permissions = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                
                if (name.includes(searchTerm) || permissions.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
        
        // Mostrar mensaje si no hay resultados
        const visibleRows = Array.from(rows).filter(row => row.style.display !== 'none');
        
        if (visibleRows.length === 0 && searchTerm !== '') {
            // Si ya existe el mensaje, no lo añadimos de nuevo
            if (!document.querySelector('.no-results')) {
                const tbody = document.getElementById('rolesTableBody');
                const noResultsRow = document.createElement('tr');
                noResultsRow.className = 'no-results';
                noResultsRow.innerHTML = `
                    <td colspan="4">
                        <div class="empty-state">
                            <i class="fas fa-search"></i>
                            <p>No se encontraron roles que coincidan con "${searchTerm}"</p>
                        </div>
                    </td>
                `;
                tbody.appendChild(noResultsRow);
            }
        } else {
            // Eliminar mensaje si existe
            const noResults = document.querySelector('.no-results');
            if (noResults) {
                noResults.remove();
            }
        }
    });
    
    // Crear rol
    document.getElementById('createRoleForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Limpiar errores
        document.querySelectorAll('.invalid-feedback').forEach(el => {
            el.textContent = '';
        });
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        
        const formData = new FormData(this);
        
        fetch('{{ route("admin.roles.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                createRoleModal.hide();
                showAlert('Rol creado correctamente', 'success');
                
                // Recargar página para mostrar el nuevo rol
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                showAlert(data.message || 'Error al crear rol', 'danger');
                
                // Mostrar errores en el formulario
                if (data.errors) {
                    Object.keys(data.errors).forEach(key => {
                        const input = document.getElementById(key);
                        if (input) {
                            input.classList.add('is-invalid');
                            document.getElementById(`${key}-error`).textContent = data.errors[key][0];
                        }
                    });
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error en el servidor', 'danger');
        });
    });
    
    // Editar rol - mostrar modal
    document.querySelectorAll('.edit-role-btn').forEach(button => {
        button.addEventListener('click', function() {
            const roleId = this.getAttribute('data-id');
            
            // Limpiar formulario
            document.getElementById('editRoleForm').reset();
            
            // Limpiar errores
            document.querySelectorAll('.invalid-feedback').forEach(el => {
                el.textContent = '';
            });
            document.querySelectorAll('.is-invalid').forEach(el => {
                el.classList.remove('is-invalid');
            });
            
            // Cargar datos del rol
            fetch(`{{ route('admin.roles.edit', '') }}/${roleId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Rellenar formulario
                    document.getElementById('edit_role_id').value = data.role.id;
                    document.getElementById('edit_name').value = data.role.name;
                    
                    // Marcar permisos del rol
                    document.querySelectorAll('.edit-permission').forEach(checkbox => {
                        checkbox.checked = data.rolePermissions.includes(checkbox.value);
                    });
                    
                    // Mostrar modal
                    editRoleModal.show();
                } else {
                    showAlert(data.message || 'Error al cargar rol', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Error en el servidor', 'danger');
            });
        });
    });
    
    // Actualizar rol
    document.getElementById('editRoleForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Limpiar errores
        document.querySelectorAll('.invalid-feedback').forEach(el => {
            el.textContent = '';
        });
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        
        const roleId = document.getElementById('edit_role_id').value;
        const formData = new FormData(this);
        
        fetch(`{{ route('admin.roles.update', '') }}/${roleId}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                editRoleModal.hide();
                showAlert('Rol actualizado correctamente', 'success');
                
                // Recargar página para mostrar cambios
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                showAlert(data.message || 'Error al actualizar rol', 'danger');
                
                // Mostrar errores en el formulario
                if (data.errors) {
                    Object.keys(data.errors).forEach(key => {
                        const input = document.getElementById('edit_' + key);
                        if (input) {
                            input.classList.add('is-invalid');
                            document.getElementById(`edit_${key}-error`).textContent = data.errors[key][0];
                        }
                    });
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error en el servidor', 'danger');
        });
    });
    
    // Eliminar rol - mostrar confirmación
    document.querySelectorAll('.delete-role-btn').forEach(button => {
        button.addEventListener('click', function() {
            const roleId = this.getAttribute('data-id');
            const roleName = this.getAttribute('data-name');
            
            document.getElementById('delete_role_id').value = roleId;
            document.getElementById('delete_role_name').textContent = roleName;
            
            deleteRoleModal.show();
        });
    });
    
    // Confirmar eliminación
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        const roleId = document.getElementById('delete_role_id').value;
        
        fetch(`{{ route('admin.roles.destroy', '') }}/${roleId}`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            deleteRoleModal.hide();
            
            if (data.success) {
                showAlert('Rol eliminado correctamente', 'success');
                
                // Recargar página para mostrar cambios
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
                
                // Si no quedan roles, mostrar mensaje
                if (document.querySelectorAll('#rolesTableBody tr').length === 0) {
                    const tbody = document.getElementById('rolesTableBody');
                    const emptyRow = document.createElement('tr');
                    emptyRow.innerHTML = `
                        <td colspan="4">
                            <div class="empty-state">
                                <i class="fas fa-user-shield"></i>
                                <p>No hay roles registrados</p>
                                @can('crear_roles')
                                <button type="button" class="btn-create" id="emptyCreateRoleBtn">
                                    <i class="fas fa-plus-circle"></i> Crear Primer Rol
                                </button>
                                @endcan
                            </div>
                        </td>
                    `;
                    tbody.appendChild(emptyRow);
                    
                    // Agregar evento al nuevo botón
                    document.getElementById('emptyCreateRoleBtn').addEventListener('click', function() {
                        document.getElementById('createRoleForm').reset();
                        createRoleModal.show();
                    });
                }
            } else {
                showAlert(data.message || 'Error al eliminar rol', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error en el servidor', 'danger');
        });
    });
    
    // Función para mostrar alertas
    function showAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
        alertDiv.style.zIndex = '9999';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        document.body.appendChild(alertDiv);
        
        // Auto cerrar después de 3 segundos
        setTimeout(() => {
            if (alertDiv) {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alertDiv);
                bsAlert.close();
            }
        }, 3000);
        
        // Eliminar del DOM al cerrarse
        alertDiv.addEventListener('closed.bs.alert', () => {
            document.body.removeChild(alertDiv);
        });
    }
    
    // Helper para querySelector 
    if (!Element.prototype.matches) {
        Element.prototype.matches = Element.prototype.msMatchesSelector || 
                                  Element.prototype.webkitMatchesSelector;
    }
    
    if (!Element.prototype.closest) {
        Element.prototype.closest = function(s) {
            var el = this;
            do {
                if (el.matches(s)) return el;
                el = el.parentElement || el.parentNode;
            } while (el !== null && el.nodeType === 1);
            return null;
        };
    }
});
</script>
@endsection