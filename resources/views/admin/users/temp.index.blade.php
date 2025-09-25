@extends('layouts.dashboard')

@section('title', 'Gestión de Usuarios')

@section('styles')
<style>
    /* Estilo tipo Gmail para tabla de usuarios */
    .email-container {
        background-color: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    
    .email-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px;
        background-color: #f9f9f9;
        border-bottom: 1px solid #e0e0e0;
    }
    
    .toolbar-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .toolbar-actions button {
        background: transparent;
        border: none;
        padding: 6px 10px;
        border-radius: 4px;
        cursor: pointer;
        color: #444;
    }
    
    .toolbar-actions button:hover {
        background-color: rgba(0,0,0,0.05);
    }
    
    .search-container {
        position: relative;
        flex: 1;
        max-width: 600px;
    }
    
    .search-input {
        width: 100%;
        padding: 8px 35px;
        border: 1px solid #ddd;
        border-radius: 20px;
        outline: none;
        background-color: #f1f3f4;
        transition: background-color 0.2s;
    }
    
    .search-input:focus {
        background-color: white;
        box-shadow: 0 1px 2px rgba(0,0,0,0.2);
    }
    
    .search-icon {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #555;
    }
    
    .clear-search {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #555;
        cursor: pointer;
        display: none;
    }
    
    .search-input:valid ~ .clear-search {
        display: block;
    }
    
    .user-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .user-table th {
        text-align: left;
        padding: 12px;
        color: #555;
        font-weight: 600;
        border-bottom: 1px solid #e0e0e0;
        background-color: #f9f9f9;
    }
    
    .user-table tr {
        border-bottom: 1px solid #f0f0f0;
        transition: background-color 0.2s;
    }
    
    .user-table tr:hover {
        background-color: #f9f9f9;
    }
    
    .user-table tr.selected {
        background-color: rgba(66,133,244,0.1);
    }
    
    .user-table td {
        padding: 12px;
        vertical-align: middle;
    }
    
    .checkbox-cell {
        width: 24px;
        padding-right: 0;
    }
    
    .role-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
        background-color: #4285f4;
        color: white;
        margin-right: 4px;
    }
    
    .role-Admin {
        background-color: #4285f4;
    }
    
    .role-Editor {
        background-color: #34a853;
    }
    
    .role-Consultor {
        background-color: #fbbc05;
    }
    
    .action-cell {
        text-align: right;
        white-space: nowrap;
    }
    
    .action-btn {
        background: transparent;
        border: none;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        cursor: pointer;
        color: #555;
        margin-left: 5px;
        visibility: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    tr:hover .action-btn {
        visibility: visible;
    }
    
    .action-btn:hover {
        background-color: rgba(0,0,0,0.08);
    }
    
    .empty-message {
        text-align: center;
        padding: 40px 0;
        color: #666;
        font-style: italic;
    }
    
    .footer-bar {
        display: flex;
        justify-content: space-between;
        padding: 12px;
        background-color: #f9f9f9;
        border-top: 1px solid #e0e0e0;
        font-size: 14px;
        color: #555;
    }
    
    /* Modales */
    .modal-header {
        background-color: #f9f9f9;
        border-bottom: 1px solid #e0e0e0;
    }
    
    .modal-footer {
        background-color: #f9f9f9;
        border-top: 1px solid #e0e0e0;
    }
    
    .roles-container {
        max-height: 150px;
        overflow-y: auto;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 10px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Gestión de Usuarios</h1>
        
        <div>
            @can('crear_usuarios')
            <button class="btn btn-primary" id="createUserBtn">
                <i class="fas fa-user-plus me-2"></i> Nuevo Usuario
            </button>
            @endcan
            
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary ms-2">
                <i class="fas fa-user-shield me-2"></i> Gestionar Roles
            </a>
        </div>
    </div>
    
    <div class="email-container">
        <div class="email-toolbar">
            <div class="toolbar-actions">
                <button type="button" id="selectAllBtn" title="Seleccionar todos">
                    <i class="far fa-square"></i>
                </button>
                
                @can('eliminar_usuarios')
                <button type="button" id="deleteSelectedBtn" disabled title="Eliminar seleccionados">
                    <i class="fas fa-trash-alt"></i>
                </button>
                @endcan
            </div>
            
            <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" id="searchInput" placeholder="Buscar usuarios..." required>
                <i class="fas fa-times clear-search" id="clearSearch"></i>
            </div>
            
            <div class="toolbar-actions">
                <button type="button" id="refreshBtn" title="Actualizar">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="user-table">
                <thead>
                    <tr>
                        <th class="checkbox-cell">
                            <input type="checkbox" id="selectAll" class="form-check-input">
                        </th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Fecha Registro</th>
                        <th class="action-cell">Acciones</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    @forelse($users as $user)
                    <tr class="user-row" data-id="{{ $user->id }}">
                        <td class="checkbox-cell">
                            <input type="checkbox" class="form-check-input user-checkbox" data-id="{{ $user->id }}">
                        </td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @foreach($user->roles as $role)
                            <span class="role-badge role-{{ $role->name }}">{{ $role->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        <td class="action-cell">
                            @can('editar_usuarios')
                            <button type="button" class="action-btn edit-user" data-id="{{ $user->id }}" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            @endcan
                            
                            @can('eliminar_usuarios')
                            @if(auth()->id() != $user->id)
                            <button type="button" class="action-btn delete-user" data-id="{{ $user->id }}" data-name="{{ $user->name }}" title="Eliminar">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            @endif
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-message">No hay usuarios registrados</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="footer-bar">
            <div>
                Total: <strong>{{ count($users) }}</strong> usuarios
            </div>
        </div>
    </div>
</div>

<!-- Modal para crear usuario -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus me-2"></i> Crear Usuario
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="createUserForm">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                        <div class="text-danger small" id="name-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                        <div class="text-danger small" id="email-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        <div class="text-danger small" id="password-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Rol</label>
                        <div class="roles-container">
                            @foreach($roles as $role)
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->name }}" id="role-{{ $role->id }}">
                                <label class="form-check-label" for="role-{{ $role->id }}">
                                    {{ $role->name }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                        <div class="text-danger small" id="roles-error"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="saveUserBtn">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para editar usuario -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-edit me-2"></i> Editar Usuario
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    @csrf
                    <input type="hidden" id="edit-user-id" name="id">
                    
                    <div class="mb-3">
                        <label for="edit-name" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="edit-name" name="name" required>
                        <div class="text-danger small" id="edit-name-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit-email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="edit-email" name="email" required>
                        <div class="text-danger small" id="edit-email-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit-password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="edit-password" name="password" placeholder="Dejar en blanco para mantener la actual">
                        <div class="text-danger small" id="edit-password-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Rol</label>
                        <div class="roles-container">
                            @foreach($roles as $role)
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->name }}" id="edit-role-{{ $role->id }}">
                                <label class="form-check-label" for="edit-role-{{ $role->id }}">
                                    {{ $role->name }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                        <div class="text-danger small" id="edit-roles-error"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="updateUserBtn">Actualizar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para eliminar usuario -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i> Eliminar Usuario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar al usuario <strong id="delete-user-name"></strong>?</p>
                <p class="text-danger">Esta acción no se puede deshacer.</p>
                <input type="hidden" id="delete-user-id">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Eliminar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para eliminar usuarios seleccionados -->
<div class="modal fade" id="deleteSelectedModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i> Eliminar Usuarios
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar los <strong id="selected-count"></strong> usuarios seleccionados?</p>
                <p class="text-danger">Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteSelectedBtn">Eliminar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Referencias DOM
        const searchInput = document.getElementById('searchInput');
        const clearSearch = document.getElementById('clearSearch');
        const selectAll = document.getElementById('selectAll');
        const selectAllBtn = document.getElementById('selectAllBtn');
        const userCheckboxes = document.querySelectorAll('.user-checkbox');
        const deleteSelectedBtn = document.getElementById('deleteSelectedBtn');
        const refreshBtn = document.getElementById('refreshBtn');
        
        // Modales Bootstrap
        const createUserModal = new bootstrap.Modal(document.getElementById('createUserModal'));
        const editUserModal = new bootstrap.Modal(document.getElementById('editUserModal'));
        const deleteUserModal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
        const deleteSelectedModal = new bootstrap.Modal(document.getElementById('deleteSelectedModal'));
        
        // Actualizar estado del botón de eliminar seleccionados
        function updateDeleteSelectedBtn() {
            const checkedCount = document.querySelectorAll('.user-checkbox:checked').length;
            deleteSelectedBtn.disabled = checkedCount === 0;
            document.getElementById('selected-count').textContent = checkedCount;
            
            // Actualizar ícono del botón de seleccionar todos
            if (checkedCount === 0) {
                selectAllBtn.innerHTML = '<i class="far fa-square"></i>';
            } else if (checkedCount === userCheckboxes.length) {
                selectAllBtn.innerHTML = '<i class="fas fa-check-square"></i>';
            } else {
                selectAllBtn.innerHTML = '<i class="fas fa-minus-square"></i>';
            }
        }
        
        // Seleccionar/Deseleccionar todos
        selectAllBtn.addEventListener('click', function() {
            const checkboxes = document.querySelectorAll('.user-checkbox');
            const allChecked = document.querySelectorAll('.user-checkbox:checked').length === checkboxes.length;
            
            checkboxes.forEach(checkbox => {
                checkbox.checked = !allChecked;
                
                // Actualizar clase de la fila
                const row = checkbox.closest('tr');
                row.classList.toggle('selected', !allChecked);
            });
            
            selectAll.checked = !allChecked;
            updateDeleteSelectedBtn();
        });
        
        // Manejar selección con checkbox
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('user-checkbox')) {
                const row = e.target.closest('tr');
                row.classList.toggle('selected', e.target.checked);
                updateDeleteSelectedBtn();
            }
        });
        
        // Hacer clic en la fila para seleccionar
        document.querySelectorAll('.user-row').forEach(row => {
            row.addEventListener('click', function(e) {
                // No activar si se hizo clic en botones o checkboxes
                if (e.target.closest('button') || e.target.closest('input[type="checkbox"]')) {
                    return;
                }
                
                const checkbox = this.querySelector('.user-checkbox');
                checkbox.checked = !checkbox.checked;
                this.classList.toggle('selected', checkbox.checked);
                updateDeleteSelectedBtn();
            });
        });
        
        // Búsqueda en tiempo real
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            document.querySelectorAll('.user-row').forEach(row => {
                const name = row.children[1].textContent.toLowerCase();
                const email = row.children[2].textContent.toLowerCase();
                
                if (name.includes(searchTerm) || email.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Mostrar/ocultar botón para limpiar búsqueda
            clearSearch.style.display = searchTerm ? 'block' : 'none';
        });
        
        // Limpiar búsqueda
        clearSearch.addEventListener('click', function() {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input'));
        });
        
        // Actualizar tabla
        refreshBtn.addEventListener('click', function() {
            window.location.reload();
        });
        
        // Abrir modal para crear usuario
        document.getElementById('createUserBtn').addEventListener('click', function() {
            document.getElementById('createUserForm').reset();
            
            // Limpiar mensajes de error
            document.querySelectorAll('#createUserForm .text-danger').forEach(el => {
                el.textContent = '';
            });
            
            createUserModal.show();
        });
        
        // Guardar nuevo usuario
        document.getElementById('saveUserBtn').addEventListener('click', function() {
            const form = document.getElementById('createUserForm');
            const formData = new FormData(form);
            
            // Limpiar mensajes de error
            document.querySelectorAll('#createUserForm .text-danger').forEach(el => {
                el.textContent = '';
            });
            
            // Enviar solicitud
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
                    showToast('Usuario creado exitosamente', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    // Mostrar errores
                    const errors = data.errors || {};
                    for (const field in errors) {
                        const errorEl = document.getElementById(`${field}-error`);
                        if (errorEl) {
                            errorEl.textContent = errors[field][0];
                        }
                    }
                    showToast(data.message || 'Error al crear usuario', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Error al procesar la solicitud', 'danger');
            });
        });
        
        // Editar usuario - Cargar datos
        document.querySelectorAll('.edit-user').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const userId = this.getAttribute('data-id');
                
                // Limpiar mensajes de error
                document.querySelectorAll('#editUserForm .text-danger').forEach(el => {
                    el.textContent = '';
                });
                
                // Obtener datos del usuario
                fetch(`{{ url('admin/users') }}/${userId}/edit`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const user = data.user;
                            const userRoles = data.userRoles;
                            
                            // Llenar formulario
                            document.getElementById('edit-user-id').value = user.id;
                            document.getElementById('edit-name').value = user.name;
                            document.getElementById('edit-email').value = user.email;
                            document.getElementById('edit-password').value = '';
                            
                            // Marcar roles
                            document.querySelectorAll('#editUserForm [name="roles[]"]').forEach(checkbox => {
                                checkbox.checked = userRoles.includes(checkbox.value);
                            });
                            
                            editUserModal.show();
                        } else {
                            showToast(data.message || 'Error al cargar datos del usuario', 'danger');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('Error al procesar la solicitud', 'danger');
                    });
            });
        });
        
        // Actualizar usuario
        document.getElementById('updateUserBtn').addEventListener('click', function() {
            const form = document.getElementById('editUserForm');
            const formData = new FormData(form);
            const userId = document.getElementById('edit-user-id').value;
            formData.append('_method', 'PUT');
            
            // Limpiar mensajes de error
            document.querySelectorAll('#editUserForm .text-danger').forEach(el => {
                el.textContent = '';
            });
            
            // Enviar solicitud
            fetch(`{{ url('admin/users') }}/${userId}`, {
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
                    showToast('Usuario actualizado exitosamente', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    // Mostrar errores
                    const errors = data.errors || {};
                    for (const field in errors) {
                        const errorEl = document.getElementById(`edit-${field}-error`);
                        if (errorEl) {
                            errorEl.textContent = errors[field][0];
                        }
                    }
                    showToast(data.message || 'Error al actualizar usuario', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Error al procesar la solicitud', 'danger');
            });
        });
        
        // Eliminar usuario - Abrir modal
        document.querySelectorAll('.delete-user').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const userId = this.getAttribute('data-id');
                const userName = this.getAttribute('data-name');
                
                document.getElementById('delete-user-id').value = userId;
                document.getElementById('delete-user-name').textContent = userName;
                
                deleteUserModal.show();
            });
        });
        
        // Confirmar eliminación de usuario
        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            const userId = document.getElementById('delete-user-id').value;
            
            fetch(`{{ url('admin/users') }}/${userId}`, {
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
                    // Eliminar fila
                    const row = document.querySelector(`.user-row[data-id="${userId}"]`);
                    if (row) row.remove();
                    
                    showToast('Usuario eliminado exitosamente', 'success');
                } else {
                    showToast(data.message || 'Error al eliminar usuario', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Error al procesar la solicitud', 'danger');
            });
        });
        
        // Eliminar usuarios seleccionados - Abrir modal
        deleteSelectedBtn.addEventListener('click', function() {
            deleteSelectedModal.show();
        });
        
        // Confirmar eliminación de usuarios seleccionados
        document.getElementById('confirmDeleteSelectedBtn').addEventListener('click', function() {
            const selectedIds = Array.from(document.querySelectorAll('.user-checkbox:checked'))
                .map(checkbox => checkbox.getAttribute('data-id'));
                
            if (selectedIds.length === 0) return;
            
            Promise.all(selectedIds.map(id => {
                return fetch(`{{ url('admin/users') }}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).then(res => res.json());
            }))
            .then(() => {
                deleteSelectedModal.hide();
                
                // Eliminar filas
                selectedIds.forEach(id => {
                    const row = document.querySelector(`.user-row[data-id="${id}"]`);
                    if (row) row.remove();
                });
                
                showToast('Usuarios eliminados exitosamente', 'success');
                updateDeleteSelectedBtn();
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Error al eliminar algunos usuarios', 'danger');
            });
        });
        
        // Función para mostrar notificaciones toast
        function showToast(message, type) {
            const toastContainer = document.createElement('div');
            toastContainer.style.position = 'fixed';
            toastContainer.style.top = '20px';
            toastContainer.style.right = '20px';
            toastContainer.style.zIndex = '9999';
            
            const toast = document.createElement('div');
            toast.className = `toast align-items-center text-white bg-${type} border-0`;
            toast.setAttribute('role', 'alert');
            toast.setAttribute('aria-live', 'assertive');
            toast.setAttribute('aria-atomic', 'true');
            
            const toastBody = document.createElement('div');
            toastBody.className = 'd-flex';
            
            const content = document.createElement('div');
            content.className = 'toast-body';
            content.textContent = message;
            
            const closeButton = document.createElement('button');
            closeButton.type = 'button';
            closeButton.className = 'btn-close btn-close-white me-2 m-auto';
            closeButton.setAttribute('data-bs-dismiss', 'toast');
            closeButton.setAttribute('aria-label', 'Close');
            
            toastBody.appendChild(content);
            toastBody.appendChild(closeButton);
            toast.appendChild(toastBody);
            toastContainer.appendChild(toast);
            document.body.appendChild(toastContainer);
            
            const bsToast = new bootstrap.Toast(toast, {
                delay: 5000
            });
            
            bsToast.show();
            
            toast.addEventListener('hidden.bs.toast', function() {
                toastContainer.remove();
            });
        }
        
        // Inicializar estado de botones
        updateDeleteSelectedBtn();
    });
</script>
@endsection