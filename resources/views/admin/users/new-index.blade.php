@extends('layouts.app')

@section('title', 'Gestión de Usuarios')

@section('styles')
<style>
/* Estilos para la tabla tipo Gmail */
.users-table {
    width: 100%;
    border-collapse: collapse;
}

.users-table th {
    text-align: left;
    padding: 12px 15px;
    background-color: #f8f9fa;
    color: #495057;
    font-weight: 500;
    border-bottom: 2px solid #dee2e6;
}

.users-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.users-table tr:hover {
    background-color: rgba(0, 0, 0, 0.03);
}

.users-table .badge {
    padding: 5px 10px;
    border-radius: 30px;
    font-weight: 500;
    font-size: 11px;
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
.users-container {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 1px 2px 0 rgba(60, 64, 67, 0.3), 0 1px 3px 1px rgba(60, 64, 67, 0.15);
    overflow: hidden;
    margin-bottom: 20px;
}

.users-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
}

.users-actions {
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
    <div class="users-container">
        <div class="users-header">
            <h1>Gestión de Usuarios</h1>
            <div class="users-actions">
                @can('crear_usuarios')
                <button type="button" class="btn-create" id="createUserBtn">
                    <i class="fas fa-user-plus"></i> Nuevo Usuario
                </button>
                @endcan
                <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-user-shield"></i> Gestionar Roles
                </a>
            </div>
        </div>

        <div class="search-container">
            <i class="fas fa-search"></i>
            <input type="text" id="searchUsers" class="search-input" placeholder="Buscar usuarios...">
        </div>

        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Fecha Registro</th>
                        <th width="100">Acciones</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @foreach($user->roles as $role)
                            <span class="badge bg-primary">{{ $role->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="d-flex">
                                @can('editar_usuarios')
                                <button type="button" class="action-button edit edit-user-btn" 
                                        data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                                        data-email="{{ $user->email }}" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                @endcan
                                
                                @can('eliminar_usuarios')
                                @if($user->id != auth()->id())
                                <button type="button" class="action-button delete delete-user-btn" 
                                        data-id="{{ $user->id }}" data-name="{{ $user->name }}" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-users"></i>
                                <p>No hay usuarios registrados</p>
                                @can('crear_usuarios')
                                <button type="button" class="btn-create" id="emptyCreateUserBtn">
                                    <i class="fas fa-user-plus"></i> Crear Primer Usuario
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

<!-- Modal Crear Usuario -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear Nuevo Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createUserForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                        <div class="invalid-feedback" id="name-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                        <div class="invalid-feedback" id="email-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback" id="password-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Roles</label>
                        <div class="roles-container">
                            @foreach($roles as $role)
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="role{{ $role->id }}" name="roles[]" value="{{ $role->name }}">
                                <label class="form-check-label" for="role{{ $role->id }}">{{ $role->name }}</label>
                            </div>
                            @endforeach
                        </div>
                        <div class="invalid-feedback" id="roles-error"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar Usuario -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editUserForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_user_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                        <div class="invalid-feedback" id="edit_name-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="edit_email" name="email" required>
                        <div class="invalid-feedback" id="edit_email-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_password" class="form-label">Contraseña</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="edit_password" name="password">
                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Dejar en blanco para mantener la contraseña actual.</div>
                        <div class="invalid-feedback" id="edit_password-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Roles</label>
                        <div class="roles-container" id="edit_roles_container">
                            @foreach($roles as $role)
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="edit_role{{ $role->id }}" name="roles[]" value="{{ $role->name }}">
                                <label class="form-check-label" for="edit_role{{ $role->id }}">{{ $role->name }}</label>
                            </div>
                            @endforeach
                        </div>
                        <div class="invalid-feedback" id="edit_roles-error"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Eliminar Usuario -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Eliminar Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro que deseas eliminar al usuario <strong id="delete_user_name"></strong>?</p>
                <p class="text-danger"><i class="fas fa-exclamation-triangle"></i> Esta acción no se puede deshacer.</p>
                <input type="hidden" id="delete_user_id">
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
    const createUserModal = new bootstrap.Modal(document.getElementById('createUserModal'));
    const editUserModal = new bootstrap.Modal(document.getElementById('editUserModal'));
    const deleteUserModal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
    
    // Botón crear usuario
    document.getElementById('createUserBtn').addEventListener('click', function() {
        document.getElementById('createUserForm').reset();
        
        // Limpiar errores
        document.querySelectorAll('.invalid-feedback').forEach(el => {
            el.textContent = '';
        });
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        
        createUserModal.show();
    });
    
    // También para el botón de crear primer usuario (vista vacía)
    if (document.getElementById('emptyCreateUserBtn')) {
        document.getElementById('emptyCreateUserBtn').addEventListener('click', function() {
            document.getElementById('createUserForm').reset();
            createUserModal.show();
        });
    }
    
    // Función para alternar visibilidad de contraseñas
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });
    
    // Buscar usuarios
    document.getElementById('searchUsers').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#usersTableBody tr:not(.empty-row)');
        
        rows.forEach(row => {
            if (row.querySelector('td:nth-child(6)')) { // Asegurarse que es una fila con datos
                const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const email = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                const roles = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
                
                if (name.includes(searchTerm) || email.includes(searchTerm) || roles.includes(searchTerm)) {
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
                const tbody = document.getElementById('usersTableBody');
                const noResultsRow = document.createElement('tr');
                noResultsRow.className = 'no-results';
                noResultsRow.innerHTML = `
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="fas fa-search"></i>
                            <p>No se encontraron usuarios que coincidan con "${searchTerm}"</p>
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
    
    // Crear usuario
    document.getElementById('createUserForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Limpiar errores
        document.querySelectorAll('.invalid-feedback').forEach(el => {
            el.textContent = '';
        });
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        
        const formData = new FormData(this);
        
        fetch('{{ route("admin.users.store") }}', {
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
                createUserModal.hide();
                showAlert('Usuario creado correctamente', 'success');
                
                // Recargar página para mostrar el nuevo usuario
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                showAlert(data.message || 'Error al crear usuario', 'danger');
                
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
    
    // Editar usuario - mostrar modal
    document.querySelectorAll('.edit-user-btn').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-id');
            
            // Limpiar formulario
            document.getElementById('editUserForm').reset();
            
            // Limpiar errores
            document.querySelectorAll('.invalid-feedback').forEach(el => {
                el.textContent = '';
            });
            document.querySelectorAll('.is-invalid').forEach(el => {
                el.classList.remove('is-invalid');
            });
            
            // Cargar datos del usuario
            fetch(`{{ route('admin.users.edit', '') }}/${userId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Rellenar formulario
                    document.getElementById('edit_user_id').value = data.user.id;
                    document.getElementById('edit_name').value = data.user.name;
                    document.getElementById('edit_email').value = data.user.email;
                    
                    // Marcar roles del usuario
                    document.querySelectorAll('#edit_roles_container input[type="checkbox"]').forEach(checkbox => {
                        checkbox.checked = data.userRoles.includes(checkbox.value);
                    });
                    
                    // Mostrar modal
                    editUserModal.show();
                } else {
                    showAlert(data.message || 'Error al cargar usuario', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Error en el servidor', 'danger');
            });
        });
    });
    
    // Actualizar usuario
    document.getElementById('editUserForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Limpiar errores
        document.querySelectorAll('.invalid-feedback').forEach(el => {
            el.textContent = '';
        });
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        
        const userId = document.getElementById('edit_user_id').value;
        const formData = new FormData(this);
        
        fetch(`{{ route('admin.users.update', '') }}/${userId}`, {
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
                editUserModal.hide();
                showAlert('Usuario actualizado correctamente', 'success');
                
                // Recargar página para mostrar cambios
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                showAlert(data.message || 'Error al actualizar usuario', 'danger');
                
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
    
    // Eliminar usuario - mostrar confirmación
    document.querySelectorAll('.delete-user-btn').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-id');
            const userName = this.getAttribute('data-name');
            
            document.getElementById('delete_user_id').value = userId;
            document.getElementById('delete_user_name').textContent = userName;
            
            deleteUserModal.show();
        });
    });
    
    // Confirmar eliminación
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        const userId = document.getElementById('delete_user_id').value;
        
        fetch(`{{ route('admin.users.destroy', '') }}/${userId}`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            deleteUserModal.hide();
            
            if (data.success) {
                showAlert('Usuario eliminado correctamente', 'success');
                
                // Recargar página para mostrar cambios
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
                
                // Si no quedan usuarios, mostrar mensaje
                if (document.querySelectorAll('#usersTableBody tr').length === 0) {
                    const tbody = document.getElementById('usersTableBody');
                    const emptyRow = document.createElement('tr');
                    emptyRow.innerHTML = `
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-users"></i>
                                <p>No hay usuarios registrados</p>
                                @can('crear_usuarios')
                                <button type="button" class="btn-create" id="emptyCreateUserBtn">
                                    <i class="fas fa-user-plus"></i> Crear Primer Usuario
                                </button>
                                @endcan
                            </div>
                        </td>
                    `;
                    tbody.appendChild(emptyRow);
                    
                    // Agregar evento al nuevo botón
                    document.getElementById('emptyCreateUserBtn').addEventListener('click', function() {
                        document.getElementById('createUserForm').reset();
                        createUserModal.show();
                    });
                }
            } else {
                showAlert(data.message || 'Error al eliminar usuario', 'danger');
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