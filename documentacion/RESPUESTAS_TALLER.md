# Respuestas orientativas — Tarea Laravel Café BLCK CO

Estas respuestas siguen las preguntas de la guía. Conviene leerlas y expresarlas con tus propias palabras al sustentar.

## Parte 1. Cambiar y observar

### Ejercicio 1. Límite de intentos
1. `throttle:3,1` permite hasta 3 intentos durante 1 minuto. Al superar ese límite, Laravel bloquea temporalmente las solicitudes.
2. Ayuda a frenar ataques de fuerza bruta, en los que se prueban muchas contraseñas hasta acertar.

### Ejercicio 2. La URL cambia, el nombre no
1. Siguió funcionando porque el nombre de ruta `dashboard` se mantuvo. Laravel genera el nuevo enlace `/panel` a partir de ese nombre.
2. En el proyecto, `route('dashboard')` se utiliza en `app/Http/Controllers/AuthController.php` para construir el destino después del inicio de sesión. También se usa en el enlace de regreso de la vista `acerca.blade.php`.

### Ejercicio 3. Cambiar la vista
1. No hizo falta Artisan porque Blade es una vista y Laravel vuelve a leerla cuando se solicita la página; no se cambió una ruta, migración ni configuración compilada.
2. Se modificó la capa de presentación, que corresponde a la vista en MVC.

### Ejercicio 4. Mostrar el último acceso
1. `ultimo_acceso` puede usar `format()` porque el modelo `User` lo convierte a un objeto de fecha mediante el cast `datetime`.
2. Se debe configurar la zona horaria de la aplicación como `America/Bogota` en `config/app.php` y limpiar la configuración si estaba cacheada.

### Ejercicio 5. Duración de la sesión
1. `SESSION_LIFETIME` se expresa en minutos.
2. `config:clear` elimina la configuración cacheada para que Laravel vuelva a leer el valor actualizado del archivo `.env`.

### Ejercicio 6. Mensaje de error propio
1. Un mensaje genérico evita revelar si el correo existe o si la contraseña fue la que falló. Así se ofrece menos información a alguien que intenta descubrir cuentas válidas.
2. Aparece bajo el correo porque el error se agrega a la clave `email` dentro de `withErrors()`.
3. `onlyInput('email')` conserva el correo escrito para volver a mostrarlo, pero no conserva la contraseña, por seguridad.

## Parte 2. Romper y arreglar

### Ejercicio 7. Quitar el token CSRF
1. Falló porque Laravel espera el token CSRF en la solicitud POST. Las credenciales correctas no reemplazan esa comprobación.
2. `@csrf` incluye el token asociado a la sesión para que Laravel pueda validar que el formulario envió una solicitud con el token esperado y reducir solicitudes falsificadas desde otros sitios.

### Ejercicio 8. Logout con el método equivocado
1. El error 405 significa `Method Not Allowed`: la ruta existe, pero no acepta el método HTTP que recibió.
2. Cerrar sesión cambia el estado de autenticación. POST requiere un envío explícito del formulario y evita que una visita accidental a un enlace o recurso GET cierre la sesión.

### Ejercicio 9. Cambiar el nombre de una ruta
1. La referencia `route('dashboard')` se encuentra en `app/Http/Controllers/AuthController.php`, dentro de la redirección después del login.
2. En el ejercicio 2 cambió la URL y se conservó el nombre de ruta; en el ejercicio 9 cambió el nombre y el código que busca `dashboard` dejó de encontrarlo.

### Ejercicio 10. Usuario desactivado
1. Entró porque al quitar `'activo' => true`, la autenticación solo comprobó el correo y la contraseña, sin filtrar el estado del usuario.
2. Un empleado desactivado podría conservar acceso a información y funciones internas, aunque ya no deba utilizar el sistema.

### Ejercicio 11. Qué hace `$fillable`
1. Laravel descartó `role_id` al realizar la asignación masiva, porque el campo no estaba permitido en `$fillable`. Si la columna es obligatoria y no tiene valor predeterminado, la base de datos rechaza el registro.
2. Si una aplicación acepta sin control todos los campos recibidos, alguien podría enviar un `role_id` con el valor de administrador y elevar sus privilegios. Se deben validar y autorizar explícitamente los campos sensibles.

## Parte 3. Construir

### Ejercicio 12. Un rol nuevo sin duplicar
1. `updateOrCreate()` busca por los atributos indicados y actualiza el registro si existe; de lo contrario, lo crea.
2. Con `create()` se intentaría insertar una fila nueva cada vez. Podrían aparecer roles duplicados o errores si `nombre` tiene una restricción de unicidad.

### Ejercicio 13. Un segundo usuario con otro rol
1. La palabra `cajero` sale del nombre del rol asociado al usuario mediante la relación `role`.
2. No se cifra manualmente porque el modelo `User` tiene el cast `password => hashed`, que aplica el hash al asignar la contraseña.
3. `firstOrFail()` no encontraría el rol cajero y lanzaría una excepción. Por eso `DatabaseSeeder` debe ejecutar `RoleSeeder` antes de `UserSeeder`.

### Ejercicio 14. Una columna nueva con migración
1. Se crea una migración nueva para registrar el cambio del esquema y aplicarlo también en otros entornos. Editar una migración que ya fue ejecutada no actualiza automáticamente la base de datos existente.
2. `nullable()` permite que el teléfono quede sin dato mientras el usuario no lo haya registrado.
3. `migrate:rollback` revierte el último lote de migraciones; para esta migración, ejecuta `down()` y elimina la columna `telefono`.

### Ejercicio 15. Tu propia ruta, de principio a fin
1. Quedó protegida porque fue declarada dentro del grupo de rutas que tiene el middleware `auth`.
2. Si estuviera fuera del grupo, un visitante sin iniciar sesión podría acceder a la página, salvo que tuviera otra protección.

### Ejercicio 16. Mostrar algo solo al administrador
1. `esAdministrador()` está definido en `app/Models/User.php` y compara el nombre del rol relacionado con el texto `administrador`.
2. No. El `@if` solo oculta el contenido de la vista; no bloquea una URL. Se necesita autorización del lado del servidor, por ejemplo middleware, Gate o Policy en la ruta o controlador.

### Ejercicio 17. Volver a donde querías ir
1. `intended()` conserva la URL protegida que la persona intentó abrir antes de iniciar sesión. `route('dashboard')` solo genera una ruta de destino fija.
2. La ruta de respaldo se usa cuando Laravel no tiene una URL intended guardada.

### Ejercicio 18. Ver la cookie de “mantener sesión”
1. La cookie adicional tiene un nombre que empieza por `remember_web_`.
2. El controlador lee la casilla con `$request->boolean('recordar')`.
3. Corresponde al atributo `name="recordar"` del checkbox del formulario.
