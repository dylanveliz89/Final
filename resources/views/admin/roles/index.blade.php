@extends('layouts.dashboard')

@section('title', 'Gestión de Roles - Administración')

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <h1 class="admin-title">Gestión de Roles</h1>
        <div class="admin-actions">
            @can('crear_roles')
            <button class="btn btn-primary" onclick="openRoleModal()">
                <i class="fas fa-plus"></i> Crear Rol
            </button>
            @endcan
            <a href="{{ route('admin.users.index') }}" class="btn">
                <i class="fas fa-users"></i> Gestionar Usuarios
            </a>
        </div>
    </div>
    
    <div class="admin-content">
        <div class="search-bar">
            <input type="text" id="search-input" class="search-input" placeholder="Buscar roles..." onkeyup="searchRoles()">
            <div>
                Total roles: <strong>{{ count($roles) }}</strong>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="itop-table">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Nombre</th>
                        <th>Permisos</th>
                        <th width="120">Acciones</th>
                    </tr>
                </thead>
                <tbody id="roles-table">
                    @foreach($roles as $role)
                    <tr data-id="{{ $role->id }}">
                        <td>{{ $role->id }}</td>
                        <td>{{ $role->name }}</td>
                        <td>
                            @foreach($role->permissions as $permission)
                                <span class="permission-badge">{{ $permission->name }}</span>
                            @endforeach
                        </td>
                        <td>
                            <div class="action-buttons">
                                @can('editar_roles')
                                <button class="btn-action btn-edit" onclick="editRole({{ $role->id }})" title="Editar">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                @endcan
                                
                                @can('eliminar_roles')
                                <button class="btn-action btn-delete" onclick="confirmDelete({{ $role->id }}, '{{ $role->name }}')" title="Eliminar">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    
                    @if(count($roles) == 0)
                    <tr class="empty-row">
                        <td colspan="4">No hay roles registrados</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para crear/editar rol -->
<div id="role-modal" class="modal-overlay" style="display: none;">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title" id="modal-title">Crear Rol</h3>
            <button class="modal-close" onclick="closeModal('role-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="role-form" onsubmit="saveRole(event)">
                @csrf
                <input type="hidden" id="role-id" name="id" value="">
                
                <div class="form-group">
                    <label class="form-label" for="role-name">Nombre del Rol</label>
                    <input type="text" id="role-name" name="name" class="form-input" required>
                    <div class="form-error" id="name-error"></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Permisos</label>
                    <div class="checkbox-list">
                        @foreach($permissions as $permission)
                        <div class="checkbox-item">
                            <input type="checkbox" id="permission-{{ $permission->id }}" name="permissions[]" value="{{ $permission->name }}">
                            <label for="permission-{{ $permission->id }}">{{ $permission->name }}</label>
                        </div>
                        @endforeach
                    </div>
                    <div class="form-error" id="permissions-error"></div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn" onclick="closeModal('role-modal')">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Abrir modal para crear rol
    function openRoleModal() {
        document.getElementById('modal-title').textContent = 'Crear Rol';
        document.getElementById('role-form').reset();
        document.getElementById('role-id').value = '';
        
        // Limpiar errores
        clearErrors();
        
        // Mostrar modal
        document.getElementById('role-modal').style.display = 'flex';
    }
    
    // Editar rol
    function editRole(roleId) {
        // Limpiar errores
        clearErrors();
        
        // Obtener datos del rol
        fetch(`{{ url('admin/roles') }}/${roleId}/edit`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const role = data.role;
                    const rolePermissions = data.rolePermissions;
                    
                    // Llenar formulario
                    document.getElementById('role-id').value = role.id;
                    document.getElementById('role-name').value = role.name;
                    
                    // Marcar permisos
                    const permissionCheckboxes = document.querySelectorAll('input[name="permissions[]"]');
                    permissionCheckboxes.forEach(checkbox => {
                        checkbox.checked = rolePermissions.includes(checkbox.value);
                    });
                    
                    // Cambiar título del modal
                    document.getElementById('modal-title').textContent = 'Editar Rol';
                    
                    // Mostrar modal
                    document.getElementById('role-modal').style.display = 'flex';
                } else {
                    showNotification(data.message || 'Error al cargar rol', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error al cargar rol', 'error');
            });
    }
    
    // Guardar rol (crear o actualizar)
    function saveRole(event) {
        event.preventDefault();
        
        // Limpiar errores
        clearErrors();
        
        const form = document.getElementById('role-form');
        const formData = new FormData(form);
        const roleId = document.getElementById('role-id').value;
        
        let url = '{{ route("admin.roles.store") }}';
        let method = 'POST';
        
        // Si hay ID, es una actualización
        if (roleId) {
            url = `{{ url('admin/roles') }}/${roleId}`;
            formData.append('_method', 'PUT');
        }
        
        // Enviar solicitud
        fetch(url, {
            method: method,
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Cerrar modal
                closeModal('role-modal');
                
                // Mostrar notificación
                showNotification(data.message, 'success');
                
                // Recargar página para ver los cambios
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                // Mostrar errores
                const errors = data.errors || {};
                for (const key in errors) {
                    const errorElement = document.getElementById(`${key}-error`);
                    if (errorElement) {
                        errorElement.textContent = errors[key][0];
                    }
                }
                
                showNotification(data.message || 'Error al guardar rol', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error al guardar rol', 'error');
        });
    }
    
    // Confirmar eliminación de rol
    function confirmDelete(roleId, roleName) {
        if (confirm(`¿Estás seguro de que deseas eliminar el rol "${roleName}"?`)) {
            // Enviar solicitud para eliminar
            fetch(`{{ url('admin/roles') }}/${roleId}`, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Mostrar notificación
                    showNotification(data.message, 'success');
                    
                    // Eliminar fila de la tabla
                    const row = document.querySelector(`tr[data-id="${roleId}"]`);
                    if (row) {
                        row.remove();
                    }
                    
                    // Si no hay más filas, mostrar mensaje
                    const tableBody = document.getElementById('roles-table');
                    if (tableBody.childElementCount === 0) {
                        const emptyRow = document.createElement('tr');
                        emptyRow.className = 'empty-row';
                        emptyRow.innerHTML = '<td colspan="4">No hay roles registrados</td>';
                        tableBody.appendChild(emptyRow);
                    }
                } else {
                    showNotification(data.message || 'Error al eliminar rol', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error al eliminar rol', 'error');
            });
        }
    }
    
    // Buscar roles
    function searchRoles() {
        const input = document.getElementById('search-input');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('roles-table');
        const rows = table.getElementsByTagName('tr');
        
        let noResults = true;
        
        // Recorrer filas y ocultar las que no coincidan
        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            
            if (!row.classList.contains('empty-row')) {
                const name = row.cells[1].textContent.toLowerCase();
                
                if (name.includes(filter)) {
                    row.style.display = '';
                    noResults = false;
                } else {
                    row.style.display = 'none';
                }
            } else {
                // Es la fila de "No hay resultados"
                row.style.display = 'none';
            }
        }
        
        // Si no hay resultados, mostrar mensaje
        if (noResults) {
            let emptyRow = table.querySelector('tr.empty-row');
            if (!emptyRow) {
                emptyRow = document.createElement('tr');
                emptyRow.className = 'empty-row';
                table.appendChild(emptyRow);
            }
            emptyRow.innerHTML = '<td colspan="4">No se encontraron resultados</td>';
            emptyRow.style.display = '';
        }
    }
    
    // Cerrar modal
    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }
    
    // Limpiar errores del formulario
    function clearErrors() {
        const errorElements = document.querySelectorAll('.form-error');
        errorElements.forEach(element => {
            element.textContent = '';
        });
    }
    
    // Mostrar notificación
    function showNotification(message, type = 'success') {
        // Crear elemento de notificación
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        
        // Agregar icono según el tipo
        const icon = document.createElement('i');
        if (type === 'success') {
            icon.className = 'fas fa-check-circle';
        } else {
            icon.className = 'fas fa-exclamation-circle';
        }
        notification.appendChild(icon);
        
        // Agregar mensaje
        const text = document.createTextNode(' ' + message);
        notification.appendChild(text);
        
        // Agregar al DOM
        document.body.appendChild(notification);
        
        // Auto-eliminar después de 3 segundos
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }
    
    // Cerrar modales al hacer clic fuera
    document.addEventListener('click', function(event) {
        const modals = document.querySelectorAll('.modal-overlay');
        modals.forEach(modal => {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
    });
</script>
@endsection