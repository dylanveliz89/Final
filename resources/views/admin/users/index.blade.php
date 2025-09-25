@extends('layouts.app')@extends('layouts.app')



@section('title', 'Gestión de Usuarios - Administración')@section('title', 'Gestión de Usuarios')



@section('content')@section('styles')

<div class="admin-container"><style>

    <div class="admin-header">    /* Estilos específicos para la tabla de usuarios tipo Gmail */

        <h1 class="admin-title">Gestión de Usuarios</h1>    .users-table-container {

        <div class="admin-actions">        border-radius: 8px;

            @can('crear_usuarios')        overflow: hidden;

            <button class="btn btn-primary" onclick="openUserModal()">        box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);

                <i class="fas fa-user-plus"></i> Crear Usuario        background: white;

            </button>        margin-bottom: 20px;

            @endcan    }

            <a href="{{ route('admin.roles.index') }}" class="btn">    

                <i class="fas fa-user-shield"></i> Gestionar Roles    .users-toolbar {

            </a>        display: flex;

        </div>        justify-content: space-between;

    </div>        align-items: center;

            padding: 8px 16px;

    <div class="admin-content">        background-color: #f7f8f9;

        <div class="search-bar">        border-bottom: 1px solid #e0e0e0;

            <input type="text" id="search-input" class="search-input" placeholder="Buscar usuarios..." onkeyup="searchUsers()">    }

            <div>    

                Total usuarios: <strong>{{ count($users) }}</strong>    .toolbar-actions {

            </div>        display: flex;

        </div>        align-items: center;

                gap: 10px;

        <div class="table-responsive">    }

            <table class="itop-table">    

                <thead>    .toolbar-actions button {

                    <tr>        border: none;

                        <th width="50">#</th>        background: transparent;

                        <th>Nombre</th>        padding: 8px;

                        <th>Email</th>        border-radius: 4px;

                        <th>Roles</th>        cursor: pointer;

                        <th width="120">Acciones</th>        color: #5f6368;

                    </tr>    }

                </thead>    

                <tbody id="users-table">    .toolbar-actions button:hover {

                    @foreach($users as $user)        background-color: rgba(0,0,0,0.05);

                    <tr data-id="{{ $user->id }}">    }

                        <td>{{ $user->id }}</td>    

                        <td>{{ $user->name }}</td>    .toolbar-actions button i {

                        <td>{{ $user->email }}</td>        font-size: 18px;

                        <td>    }

                            @foreach($user->roles as $role)    

                                <span class="role-badge">{{ $role->name }}</span>    .search-container {

                            @endforeach        flex: 1;

                        </td>        margin: 0 16px;

                        <td>        max-width: 720px;

                            <div class="action-buttons">        position: relative;

                                @can('editar_usuarios')    }

                                <button class="btn-action btn-edit" onclick="editUser({{ $user->id }})" title="Editar">    

                                    <i class="fas fa-pencil-alt"></i>    .search-input {

                                </button>        width: 100%;

                                @endcan        padding: 8px 40px 8px 40px;

                                        border-radius: 24px;

                                @can('eliminar_usuarios')        border: 1px solid #e0e0e0;

                                @if($user->id != auth()->id())        background-color: #f1f3f4;

                                <button class="btn-action btn-delete" onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')" title="Eliminar">        font-size: 14px;

                                    <i class="fas fa-trash-alt"></i>        outline: none;

                                </button>        transition: background 0.2s;

                                @endif    }

                                @endcan    

                            </div>    .search-input:focus {

                        </td>        background-color: #fff;

                    </tr>        box-shadow: 0 1px 2px rgba(0,0,0,0.3);

                    @endforeach    }

                        

                    @if(count($users) == 0)    .search-icon {

                    <tr class="empty-row">        position: absolute;

                        <td colspan="5">No hay usuarios registrados</td>        left: 12px;

                    </tr>        top: 50%;

                    @endif        transform: translateY(-50%);

                </tbody>        color: #5f6368;

            </table>    }

        </div>    

    </div>    .clear-search {

</div>        position: absolute;

        right: 12px;

<!-- Modal para crear/editar usuario -->        top: 50%;

<div id="user-modal" class="modal-overlay" style="display: none;">        transform: translateY(-50%);

    <div class="modal">        color: #5f6368;

        <div class="modal-header">        cursor: pointer;

            <h3 class="modal-title" id="modal-title">Crear Usuario</h3>        display: none;

            <button class="modal-close" onclick="closeModal('user-modal')">&times;</button>    }

        </div>    

        <div class="modal-body">    .search-input:valid ~ .clear-search {

            <form id="user-form" onsubmit="saveUser(event)">        display: block;

                @csrf    }

                <input type="hidden" id="user-id" name="id" value="">    

                    .users-table {

                <div class="form-group">        width: 100%;

                    <label class="form-label" for="name">Nombre</label>        border-collapse: collapse;

                    <input type="text" id="name" name="name" class="form-input" required>    }

                    <div class="form-error" id="name-error"></div>    

                </div>    .users-table th {

                        text-align: left;

                <div class="form-group">        padding: 12px 16px;

                    <label class="form-label" for="email">Email</label>        color: #5f6368;

                    <input type="email" id="email" name="email" class="form-input" required>        font-weight: 500;

                    <div class="form-error" id="email-error"></div>        border-bottom: 1px solid #e0e0e0;

                </div>        white-space: nowrap;

                    }

                <div class="form-group">    

                    <label class="form-label" for="password">Contraseña</label>    .users-table tr {

                    <input type="password" id="password" name="password" class="form-input" autocomplete="new-password">        transition: background-color 0.2s;

                    <div class="form-error" id="password-error"></div>    }

                    <small>Dejar en blanco para mantener la contraseña actual al editar.</small>    

                </div>    .users-table tbody tr:hover {

                        background-color: rgba(0,0,0,0.02);

                <div class="form-group">    }

                    <label class="form-label">Roles</label>    

                    <div class="checkbox-list">    .users-table tbody tr.selected {

                        @foreach($roles as $role)        background-color: rgba(66,133,244,0.1);

                        <div class="checkbox-item">    }

                            <input type="checkbox" id="role-{{ $role->id }}" name="roles[]" value="{{ $role->name }}">    

                            <label for="role-{{ $role->id }}">{{ $role->name }}</label>    .users-table td {

                        </div>        padding: 12px 16px;

                        @endforeach        border-bottom: 1px solid #e0e0e0;

                    </div>        color: #202124;

                    <div class="form-error" id="roles-error"></div>        font-size: 14px;

                </div>    }

                    

                <div class="modal-footer">    .checkbox-cell {

                    <button type="button" class="btn" onclick="closeModal('user-modal')">Cancelar</button>        width: 20px;

                    <button type="submit" class="btn btn-primary">Guardar</button>        padding-right: 0;

                </div>    }

            </form>    

        </div>    .user-role-tag {

    </div>        display: inline-block;

</div>        padding: 2px 8px;

@endsection        border-radius: 12px;

        font-size: 12px;

@section('scripts')        font-weight: 500;

<script>        color: white;

    // Abrir modal para crear usuario    }

    function openUserModal() {    

        document.getElementById('modal-title').textContent = 'Crear Usuario';    .role-Admin {

        document.getElementById('user-form').reset();        background-color: #1a73e8;

        document.getElementById('user-id').value = '';    }

        document.getElementById('password').required = true;    

            .role-Editor {

        // Limpiar errores        background-color: #188038;

        clearErrors();    }

            

        // Mostrar modal    .role-Consulta {

        document.getElementById('user-modal').style.display = 'flex';        background-color: #e37400;

    }    }

        

    // Editar usuario    .action-cell {

    function editUser(userId) {        white-space: nowrap;

        // Limpiar errores        text-align: right;

        clearErrors();    }

            

        // Obtener datos del usuario    .action-btn {

        fetch(`{{ url('admin/users') }}/${userId}/edit`)        border: none;

            .then(response => response.json())        background: transparent;

            .then(data => {        padding: 6px;

                if (data.success) {        border-radius: 50%;

                    const user = data.user;        cursor: pointer;

                    const userRoles = data.userRoles;        color: #5f6368;

                            margin-left: 4px;

                    // Llenar formulario        visibility: hidden;

                    document.getElementById('user-id').value = user.id;    }

                    document.getElementById('name').value = user.name;    

                    document.getElementById('email').value = user.email;    tr:hover .action-btn {

                    document.getElementById('password').required = false;        visibility: visible;

                    document.getElementById('password').value = '';    }

                        

                    // Marcar roles    .action-btn:hover {

                    const roleCheckboxes = document.querySelectorAll('input[name="roles[]"]');        background-color: rgba(0,0,0,0.05);

                    roleCheckboxes.forEach(checkbox => {    }

                        checkbox.checked = userRoles.includes(checkbox.value);    

                    });    .users-table .status-active {

                            color: #188038;

                    // Cambiar título del modal    }

                    document.getElementById('modal-title').textContent = 'Editar Usuario';    

                        .users-table .status-inactive {

                    // Mostrar modal        color: #d93025;

                    document.getElementById('user-modal').style.display = 'flex';    }

                } else {    

                    showNotification(data.message || 'Error al cargar usuario', 'error');    /* Modal para confirmar eliminación */

                }    .modal-confirm {

            })        color: #636363;

            .catch(error => {        margin-top: 80px;

                console.error('Error:', error);    }

                showNotification('Error al cargar usuario', 'error');    .modal-confirm .modal-content {

            });        padding: 20px;

    }        border-radius: 8px;

            border: none;

    // Guardar usuario (crear o actualizar)    }

    function saveUser(event) {    .modal-confirm .modal-header {

        event.preventDefault();        border-bottom: none;   

                position: relative;

        // Limpiar errores        padding-bottom: 0;

        clearErrors();    }

            .modal-confirm .modal-body {

        const form = document.getElementById('user-form');        padding: 20px 30px;

        const formData = new FormData(form);    }

        const userId = document.getElementById('user-id').value;    .modal-confirm .modal-footer {

                border: none;

        let url = '{{ route("admin.users.store") }}';        text-align: center;

        let method = 'POST';        border-radius: 5px;

                font-size: 13px;

        // Si hay ID, es una actualización        padding-top: 0;

        if (userId) {    }

            url = `{{ url('admin/users') }}/${userId}`;    .modal-confirm .icon-box {

            formData.append('_method', 'PUT');        color: #fff;	

        }        position: absolute;

                margin: 0 auto;

        // Enviar solicitud        left: 0;

        fetch(url, {        right: 0;

            method: method,        top: -70px;

            body: formData,        width: 95px;

            headers: {        height: 95px;

                'X-Requested-With': 'XMLHttpRequest',        border-radius: 50%;

                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')        z-index: 9;

            }        background: #ef513a;

        })        padding: 15px;

        .then(response => response.json())        text-align: center;

        .then(data => {        box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.1);

            if (data.success) {    }

                // Cerrar modal    .modal-confirm .icon-box i {

                closeModal('user-modal');        font-size: 56px;

                        position: relative;

                // Mostrar notificación        top: 4px;

                showNotification(data.message, 'success');    }

                </style>

                // Recargar página para ver los cambios@endsection

                setTimeout(() => {

                    window.location.reload();@section('content')

                }, 1000);<div class="container-fluid px-4 py-4">

            } else {    <div class="users-table-container">

                // Mostrar errores        <!-- Barra de herramientas -->

                const errors = data.errors || {};        <div class="users-toolbar">

                for (const key in errors) {            <div class="toolbar-actions">

                    const errorElement = document.getElementById(`${key}-error`);                @can('create_users')

                    if (errorElement) {                <button id="create-user-btn" title="Nuevo usuario" data-bs-toggle="modal" data-bs-target="#createUserModal">

                        errorElement.textContent = errors[key][0];                    <i class="fas fa-user-plus"></i>

                    }                </button>

                }                @endcan

                                <button id="refresh-btn" title="Actualizar">

                showNotification(data.message || 'Error al guardar usuario', 'error');                    <i class="fas fa-sync-alt"></i>

            }                </button>

        })            </div>

        .catch(error => {            

            console.error('Error:', error);            <div class="search-container">

            showNotification('Error al guardar usuario', 'error');                <i class="fas fa-search search-icon"></i>

        });                <input type="text" id="search-users" class="search-input" placeholder="Buscar por nombre o correo" required>

    }                <i class="fas fa-times clear-search" id="clear-search"></i>

                </div>

    // Confirmar eliminación de usuario            

    function confirmDelete(userId, userName) {            <div class="toolbar-actions">

        if (confirm(`¿Estás seguro de que deseas eliminar al usuario "${userName}"?`)) {                @can('delete_users')

            // Enviar solicitud para eliminar                <button id="delete-selected-btn" title="Eliminar seleccionados" disabled>

            fetch(`{{ url('admin/users') }}/${userId}`, {                    <i class="fas fa-trash-alt"></i>

                method: 'DELETE',                </button>

                headers: {                @endcan

                    'X-Requested-With': 'XMLHttpRequest',                <button id="export-btn" title="Exportar">

                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')                    <i class="fas fa-download"></i>

                }                </button>

            })            </div>

            .then(response => response.json())        </div>

            .then(data => {        

                if (data.success) {        <!-- Tabla de usuarios -->

                    // Mostrar notificación        <div class="table-responsive">

                    showNotification(data.message, 'success');            <table class="users-table">

                                    <thead>

                    // Eliminar fila de la tabla                    <tr>

                    const row = document.querySelector(`tr[data-id="${userId}"]`);                        <th class="checkbox-cell">

                    if (row) {                            <input type="checkbox" id="select-all">

                        row.remove();                        </th>

                    }                        <th>Nombre</th>

                                            <th>Correo electrónico</th>

                    // Si no hay más filas, mostrar mensaje                        <th>Rol</th>

                    const tableBody = document.getElementById('users-table');                        <th>Estado</th>

                    if (tableBody.childElementCount === 0) {                        <th>Fecha Registro</th>

                        const emptyRow = document.createElement('tr');                        <th class="action-cell">Acciones</th>

                        emptyRow.className = 'empty-row';                    </tr>

                        emptyRow.innerHTML = '<td colspan="5">No hay usuarios registrados</td>';                </thead>

                        tableBody.appendChild(emptyRow);                <tbody id="users-table-body">

                    }                    @foreach ($users as $user)

                } else {                    <tr data-id="{{ $user->id }}" class="user-row">

                    showNotification(data.message || 'Error al eliminar usuario', 'error');                        <td class="checkbox-cell">

                }                            <input type="checkbox" class="user-checkbox" data-id="{{ $user->id }}">

            })                        </td>

            .catch(error => {                        <td>{{ $user->name }}</td>

                console.error('Error:', error);                        <td>{{ $user->email }}</td>

                showNotification('Error al eliminar usuario', 'error');                        <td>

            });                            @foreach ($user->roles as $role)

        }                                <span class="user-role-tag role-{{ $role->name }}">

    }                                    {{ ucfirst($role->name) }}

                                    </span>

    // Buscar usuarios                            @endforeach

    function searchUsers() {                        </td>

        const input = document.getElementById('search-input');                        <td>

        const filter = input.value.toLowerCase();                            <span class="status-active">

        const table = document.getElementById('users-table');                                <i class="fas fa-circle fa-xs me-1"></i> Activo

        const rows = table.getElementsByTagName('tr');                            </span>

                                </td>

        let noResults = true;                        <td>{{ $user->created_at->format('d/m/Y') }}</td>

                                <td class="action-cell">

        // Recorrer filas y ocultar las que no coincidan                            @can('edit_users')

        for (let i = 0; i < rows.length; i++) {                            <button class="action-btn edit-user" data-id="{{ $user->id }}" title="Editar">

            const row = rows[i];                                <i class="fas fa-edit"></i>

                                        </button>

            if (!row.classList.contains('empty-row')) {                            @endcan

                const name = row.cells[1].textContent.toLowerCase();                            @if(auth()->id() !== $user->id && auth()->user()->can('delete_users'))

                const email = row.cells[2].textContent.toLowerCase();                            <button class="action-btn delete-user" data-id="{{ $user->id }}" data-name="{{ $user->name }}" title="Eliminar">

                                                <i class="fas fa-trash-alt"></i>

                if (name.includes(filter) || email.includes(filter)) {                            </button>

                    row.style.display = '';                            @endif

                    noResults = false;                        </td>

                } else {                    </tr>

                    row.style.display = 'none';                    @endforeach

                }                </tbody>

            } else {            </table>

                // Es la fila de "No hay resultados"        </div>

                row.style.display = 'none';    </div>

            }</div>

        }

        <!-- Modal para crear usuarios -->

        // Si no hay resultados, mostrar mensaje@include('admin.users.partials.create-modal')

        if (noResults) {

            let emptyRow = table.querySelector('tr.empty-row');<!-- Modal para editar usuarios -->

            if (!emptyRow) {@include('admin.users.partials.edit-modal')

                emptyRow = document.createElement('tr');

                emptyRow.className = 'empty-row';<!-- Modal para eliminar usuarios -->

                table.appendChild(emptyRow);@include('admin.users.partials.delete-modal')

            }

            emptyRow.innerHTML = '<td colspan="5">No se encontraron resultados</td>';@endsection

            emptyRow.style.display = '';

        }@section('scripts')

    }<script>

        // Mostrar mensajes de notificación

    // Cerrar modal    function showNotification(message, type = 'success') {

    function closeModal(modalId) {        // Implementación simple de toast con Bootstrap

        document.getElementById(modalId).style.display = 'none';        const toastContainer = document.createElement('div');

    }        toastContainer.style.position = 'fixed';

            toastContainer.style.top = '20px';

    // Limpiar errores del formulario        toastContainer.style.right = '20px';

    function clearErrors() {        toastContainer.style.zIndex = '1050';

        const errorElements = document.querySelectorAll('.form-error');        

        errorElements.forEach(element => {        const toast = document.createElement('div');

            element.textContent = '';        toast.className = `toast align-items-center text-white bg-${type} border-0`;

        });        toast.setAttribute('role', 'alert');

    }        toast.setAttribute('aria-live', 'assertive');

            toast.setAttribute('aria-atomic', 'true');

    // Mostrar notificación        

    function showNotification(message, type = 'success') {        const toastBody = document.createElement('div');

        // Crear elemento de notificación        toastBody.className = 'd-flex';

        const notification = document.createElement('div');        

        notification.className = `notification notification-${type}`;        const toastContent = document.createElement('div');

                toastContent.className = 'toast-body';

        // Agregar icono según el tipo        toastContent.textContent = message;

        const icon = document.createElement('i');        

        if (type === 'success') {        const closeBtn = document.createElement('button');

            icon.className = 'fas fa-check-circle';        closeBtn.type = 'button';

        } else {        closeBtn.className = 'btn-close btn-close-white me-2 m-auto';

            icon.className = 'fas fa-exclamation-circle';        closeBtn.setAttribute('data-bs-dismiss', 'toast');

        }        closeBtn.setAttribute('aria-label', 'Close');

        notification.appendChild(icon);        

                toastBody.appendChild(toastContent);

        // Agregar mensaje        toastBody.appendChild(closeBtn);

        const text = document.createTextNode(' ' + message);        toast.appendChild(toastBody);

        notification.appendChild(text);        toastContainer.appendChild(toast);

                document.body.appendChild(toastContainer);

        // Agregar al DOM        

        document.body.appendChild(notification);        const bsToast = new bootstrap.Toast(toast, {

                    autohide: true,

        // Auto-eliminar después de 3 segundos            delay: 3000

        setTimeout(() => {        });

            notification.style.opacity = '0';        

            notification.style.transform = 'translateY(-20px)';        bsToast.show();

            setTimeout(() => {        

                notification.remove();        toast.addEventListener('hidden.bs.toast', function() {

            }, 300);            toastContainer.remove();

        }, 3000);        });

    }    }

        

    // Cerrar modales al hacer clic fuera    // Al cargar el documento

    document.addEventListener('click', function(event) {    document.addEventListener('DOMContentLoaded', function() {

        const modals = document.querySelectorAll('.modal-overlay');        // Referencias a elementos DOM

        modals.forEach(modal => {        const searchInput = document.getElementById('search-users');

            if (event.target === modal) {        const clearSearch = document.getElementById('clear-search');

                modal.style.display = 'none';        const selectAll = document.getElementById('select-all');

            }        const deleteSelectedBtn = document.getElementById('delete-selected-btn');

        });        const refreshBtn = document.getElementById('refresh-btn');

    });        const userRows = document.querySelectorAll('.user-row');

</script>        const createUserForm = document.getElementById('createUserForm');

@endsection        const editUserForm = document.getElementById('editUserForm');
        const deleteUserForm = document.getElementById('deleteUserForm');
        
        // Función para actualizar estado de botones según selección
        function updateButtonsState() {
            const checkedBoxes = document.querySelectorAll('.user-checkbox:checked').length;
            if (deleteSelectedBtn) {
                deleteSelectedBtn.disabled = checkedBoxes === 0;
            }
        }
        
        // Búsqueda de usuarios
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                
                userRows.forEach(row => {
                    const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    const email = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                    
                    if (name.includes(searchTerm) || email.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
        
        // Limpiar búsqueda
        if (clearSearch) {
            clearSearch.addEventListener('click', function() {
                searchInput.value = '';
                searchInput.dispatchEvent(new Event('input'));
                this.style.display = 'none';
            });
        }
        
        // Seleccionar todos los usuarios
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                const checkboxes = document.querySelectorAll('.user-checkbox');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                updateButtonsState();
            });
        }
        
        // Actualizar estado del botón cuando se selecciona un usuario
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('user-checkbox')) {
                updateButtonsState();
                
                // Actualizar checkbox "seleccionar todos"
                if (selectAll) {
                    const totalCheckboxes = document.querySelectorAll('.user-checkbox').length;
                    const checkedCheckboxes = document.querySelectorAll('.user-checkbox:checked').length;
                    
                    selectAll.checked = checkedCheckboxes > 0 && checkedCheckboxes === totalCheckboxes;
                    selectAll.indeterminate = checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes;
                }
            }
        });
        
        // Botón de actualizar
        if (refreshBtn) {
            refreshBtn.addEventListener('click', function() {
                location.reload();
            });
        }
        
        // Manejo de selección de fila
        userRows.forEach(row => {
            row.addEventListener('click', function(e) {
                // No activar si se hizo clic en un botón o en checkbox
                if (e.target.closest('button') || e.target.closest('input[type="checkbox"]')) {
                    return;
                }
                
                const checkbox = this.querySelector('.user-checkbox');
                if (checkbox) {
                    checkbox.checked = !checkbox.checked;
                    checkbox.dispatchEvent(new Event('change'));
                    
                    // Actualizar clase seleccionada
                    if (checkbox.checked) {
                        this.classList.add('selected');
                    } else {
                        this.classList.remove('selected');
                    }
                }
            });
        });
        
        // Eliminar usuarios seleccionados
        if (deleteSelectedBtn) {
            deleteSelectedBtn.addEventListener('click', function() {
                const selectedUsers = Array.from(document.querySelectorAll('.user-checkbox:checked')).map(checkbox => {
                    return checkbox.getAttribute('data-id');
                });
                
                if (selectedUsers.length === 0) return;
                
                if (confirm(`¿Estás seguro que deseas eliminar ${selectedUsers.length} usuario(s) seleccionado(s)?`)) {
                    Promise.all(selectedUsers.map(userId => {
                        return fetch(`{{ url('admin/users') }}/${userId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json'
                            }
                        }).then(res => res.json());
                    }))
                    .then(() => {
                        showNotification('Usuarios eliminados correctamente', 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showNotification('Error al eliminar algunos usuarios', 'danger');
                    });
                }
            });
        }
        
        // Exportar usuarios
        document.getElementById('export-btn')?.addEventListener('click', function() {
            showNotification('Función de exportación en desarrollo', 'info');
        });
        
        // Evento para crear un usuario
        if (createUserForm) {
            createUserForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Limpiar errores previos
                this.querySelectorAll('.is-invalid').forEach(el => {
                    el.classList.remove('is-invalid');
                });
                
                const formData = new FormData(this);
                
                // Petición para crear usuario
                fetch('{{ route('admin.users.store') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Cerrar modal
                        const modalElement = document.getElementById('createUserModal');
                        const modalInstance = bootstrap.Modal.getInstance(modalElement);
                        modalInstance.hide();
                        
                        // Mostrar mensaje de éxito
                        showNotification(data.message, 'success');
                        
                        // Recargar página
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        // Mostrar errores
                        showNotification('Error al crear usuario. Verifica los datos.', 'danger');
                        
                        // Mostrar errores específicos
                        const errorsObj = data.errors;
                        for (const field in errorsObj) {
                            const input = document.getElementById(field);
                            const errorDiv = document.getElementById(`${field}-error`);
                            
                            if (input) {
                                input.classList.add('is-invalid');
                                
                                if (errorDiv) {
                                    errorDiv.textContent = errorsObj[field][0];
                                }
                            }
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error en el servidor. Inténtalo más tarde.', 'danger');
                });
            });
        }
        
        // Evento para cargar datos al abrir modal de edición
        document.querySelectorAll('.edit-user').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const userId = this.getAttribute('data-id');
                const modalElement = document.getElementById('editUserModal');
                
                // Limpiar errores previos
                modalElement.querySelectorAll('.is-invalid').forEach(el => {
                    el.classList.remove('is-invalid');
                });
                
                // Cargar datos del usuario
                fetch(`{{ url('admin/users') }}/${userId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            const user = data.user;
                            
                            // Llenar formulario
                            document.getElementById('edit-user-id').value = user.id;
                            document.getElementById('edit-name').value = user.name;
                            document.getElementById('edit-email').value = user.email;
                            
                            // Limpiar campos de contraseña
                            document.getElementById('edit-password').value = '';
                            document.getElementById('edit-password_confirmation').value = '';
                            
                            // Seleccionar rol
                            if (user.roles && user.roles.length > 0) {
                                const rolesSelect = document.getElementById('edit-roles');
                                if (rolesSelect) {
                                    rolesSelect.value = user.roles[0].name;
                                }
                            }
                            
                            // Mostrar modal
                            const modal = new bootstrap.Modal(modalElement);
                            modal.show();
                        } else {
                            showNotification('Error al cargar datos del usuario', 'danger');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showNotification('Error de conexión al cargar datos', 'danger');
                    });
            });
        });
        
        // Evento para editar un usuario
        if (editUserForm) {
            editUserForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Limpiar errores previos
                this.querySelectorAll('.is-invalid').forEach(el => {
                    el.classList.remove('is-invalid');
                });
                
                const userId = document.getElementById('edit-user-id').value;
                const formData = new FormData(this);
                
                // Petición para actualizar usuario
                fetch(`{{ url('admin/users') }}/${userId}`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Cerrar modal
                        const modalElement = document.getElementById('editUserModal');
                        const modalInstance = bootstrap.Modal.getInstance(modalElement);
                        modalInstance.hide();
                        
                        // Mostrar mensaje de éxito
                        showNotification(data.message, 'success');
                        
                        // Recargar página
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        // Mostrar errores
                        showNotification('Error al actualizar usuario. Verifica los datos.', 'danger');
                        
                        // Mostrar errores específicos
                        const errorsObj = data.errors;
                        for (const field in errorsObj) {
                            const fieldId = `edit-${field}`;
                            const input = document.getElementById(fieldId);
                            const errorDiv = document.getElementById(`${fieldId}-error`);
                            
                            if (input) {
                                input.classList.add('is-invalid');
                                
                                if (errorDiv) {
                                    errorDiv.textContent = errorsObj[field][0];
                                }
                            }
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error en el servidor. Inténtalo más tarde.', 'danger');
                });
            });
        }
        
        // Evento para cargar datos al abrir modal de eliminación
        document.querySelectorAll('.delete-user').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const userId = this.getAttribute('data-id');
                const userName = this.getAttribute('data-name');
                
                document.getElementById('delete-user-id').value = userId;
                document.querySelector('.user-to-delete').textContent = userName;
                
                const modalElement = document.getElementById('deleteUserModal');
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
            });
        });
        
        // Evento para eliminar un usuario
        if (document.getElementById('confirm-delete')) {
            document.getElementById('confirm-delete').addEventListener('click', function() {
                const userId = document.getElementById('delete-user-id').value;
                
                // Petición para eliminar usuario
                fetch(`{{ url('admin/users') }}/${userId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    // Cerrar modal
                    const modalElement = document.getElementById('deleteUserModal');
                    const modalInstance = bootstrap.Modal.getInstance(modalElement);
                    modalInstance.hide();
                    
                    if (data.status === 'success') {
                        // Mostrar mensaje de éxito
                        showNotification(data.message, 'success');
                        
                        // Eliminar fila de la tabla
                        const row = document.querySelector(`tr[data-id="${userId}"]`);
                        if (row) {
                            row.remove();
                        }
                        
                        // Actualizar conteo y estado de botones
                        updateButtonsState();
                    } else {
                        // Mostrar error
                        showNotification(data.message, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error en el servidor. Inténtalo más tarde.', 'danger');
                });
            });
        }
    });
</script>
@endsection