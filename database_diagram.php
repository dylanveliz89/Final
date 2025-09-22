/**
 * DIAGRAMA DE RELACIONES - PROYECTO FINAL
 * =====================================
 * 
 * TABLAS PRINCIPALES:
 * 
 * 👤 USERS (Usuarios)
 * ├── id (clave primaria)
 * ├── name (nombre)
 * ├── email (correo único)
 * ├── password (contraseña hasheada)
 * └── timestamps (created_at, updated_at)
 * 
 * 🔐 ROLES (Roles de usuario)
 * ├── id (clave primaria)
 * ├── name (nombre del rol: admin, editor, viewer)
 * ├── guard_name (web)
 * └── timestamps
 * 
 * 🛡️ PERMISSIONS (Permisos)
 * ├── id (clave primaria)
 * ├── name (nombre del permiso: create_posts, edit_users)
 * ├── guard_name (web)
 * └── timestamps
 * 
 * TABLAS DE RELACIÓN (PIVOTS):
 * 
 * 🔗 MODEL_HAS_ROLES (Usuario ↔ Rol)
 * ├── role_id → roles.id
 * ├── model_type (App\Models\User)
 * └── model_id → users.id
 * 
 * 🔗 MODEL_HAS_PERMISSIONS (Usuario ↔ Permiso directo)
 * ├── permission_id → permissions.id
 * ├── model_type (App\Models\User)
 * └── model_id → users.id
 * 
 * 🔗 ROLE_HAS_PERMISSIONS (Rol ↔ Permiso)
 * ├── permission_id → permissions.id
 * └── role_id → roles.id
 * 
 * OTRAS TABLAS:
 * 
 * 🔄 PASSWORD_RESETS (Reseteo de contraseñas)
 * ├── email
 * ├── token
 * └── created_at
 * 
 * ❌ FAILED_JOBS (Trabajos fallidos)
 * ├── id, uuid, connection, queue
 * ├── payload, exception
 * └── failed_at
 * 
 * 🎫 PERSONAL_ACCESS_TOKENS (Tokens API)
 * ├── id, tokenable_id, tokenable_type
 * ├── name, token, abilities
 * └── timestamps
 */