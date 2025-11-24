# Sobre el Auth y los Roles

Aquí explico un poco cómo estructuré la seguridad y los usuarios. La implementación la hice con herramientas nativas de Laravel para cumplir con el aprendizaje que se me asignó.

## ¿Cómo lo pensé?

### 1. Login Personalizado
Como el requerimiento pedía entrar con **Username** y no con correo, personalicé el `AuthController`.
* **El cambio clave:** Modifiqué el `Auth::attempt` para que verifique dos cosas: las credenciales y que el campo `is_active` sea `true`.
* **¿Por qué?** Así podemos "dar de baja" a un empleado (bloquear su acceso) sin tener que borrar su registro de la base de datos.

### 2. Permisos con Gates
Para no llenar los controladores de condicionales, centralicé toda la lógica de permisos en el `AppServiceProvider` usando **Gates**.
Definí 3 reglas principales:
* `admin-access`: La llave maestra para gestionar usuarios.
* `create-task`: Quiénes tienen permiso de escribir en la BD.
* `manage-task`: Quiénes pueden editar o borrar (Soft Delete como acordamos).

### 3. Los 4 Roles
Manejé una jerarquía de roles/permisos simple guardada como *string* en la BD.
* **Viewer:** Solo mira el tablero (Read-only).
* **Creator:** Puede ver y crear nuevas tareas.
* **Editor:** Tiene permisos de Creator + Editar y Borrar.
* **Admin:** Hace todo lo anterior + tiene acceso al portal de gestión de usuarios.

### 4. Seguridad en "Capas"
Apliqué la seguridad en dos niveles para evitar huecos:
1.  **Visual (Blade):** Usé directivas `@can` para que la interfaz se adapte. Si el usuario es "Viewer", el formulario de crear tareas y los botones de edición simplemente no se renderizan (para mejorar la UX y no mostrar cosas que no pueden usar).
2.  **Backend (Controller):** Por seguridad, protegí cada método del controlador con `Gate::authorize()`. Así, si alguien intenta forzar la URL `/todos/create` sin permisos, el servidor lo rebota con un 403.

---

## Cambios en la Base de Datos

* **Usuarios:** Adapté la tabla por defecto para usar `username`, `role` y `is_active`.
* **Soft Deletes:** Implementé borrado suave en las tareas (`todos`). Me pareció una buena práctica (y más segura) marcar la fecha de eliminación (`deleted_at`) en lugar de destruir el dato permanentemente, por si necesitamos recuperar algo después.

---

## UI & Gestión
Creé un pequeño CRUD de usuarios exclusivo para el Admin.
* **Estilo:** Me animé a hacer el CSS manual por mejores prácticas, para probar un diseño tipo "Folder/Agenda" y mantener el proyecto liviano e intuitivo.
* **Dashboard:** Agregué una barra superior que te dice con qué usuario estás y tu rol, para que sea fácil identificar tu nivel de acceso.
