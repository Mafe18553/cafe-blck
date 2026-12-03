# Café BLCK CO — entrega de la tarea Laravel

Este paquete contiene los archivos que se deben incorporar al repositorio existente `Mafe18553/cafe-blck`. No es una copia completa del framework Laravel: es un paquete de actualización (overlay) para aplicar sobre el proyecto que ya tienes.

## Funcionalidades incluidas

- Rutas protegidas para el panel y la página `/acerca`.
- Controlador del dashboard con los métodos `index()` y `acerca()`.
- Cuatro roles gestionados de forma repetible: administrador, cajero, mesero y supervisor.
- Usuarios de prueba administrador y cajero, usando `updateOrCreate`.
- Campos para rol, estado activo, último acceso y teléfono mediante migraciones nuevas.
- Panel con correo, último acceso, teléfono, rol y aviso exclusivo para administrador.
- Modelo `User` con `telefono` en `$fillable`, conversión de fechas y método `esAdministrador()`.

## Aplicar los archivos

1. Haz una copia de seguridad de tu carpeta local `cafe-blck`.
2. Descomprime este ZIP dentro de la carpeta del proyecto, conservando las rutas. Acepta reemplazar los archivos indicados.
3. El paquete ya incluye `config/app.php` con la zona horaria `America/Bogota`.
4. Verifica que el archivo `app/Http/Controllers/AuthController.php` conserve la condición `'activo' => true`, la actualización de `ultimo_acceso`, `redirect()->intended(route('dashboard'))` y el cierre de sesión por POST. Esas piezas ya estaban en el repositorio revisado y no necesitan reemplazarse.
5. Ejecuta en la terminal:

   ```bash
   composer install
   php artisan optimize:clear
   php artisan migrate
   php artisan db:seed
   php artisan route:list
   php artisan serve
   ```

6. Abre `http://127.0.0.1:8000`.

> Antes de migrar, revisa que tu conexión de base de datos en `.env` funcione y que la base de datos exista. No se incluye `.env`, claves privadas, `vendor` ni `node_modules`.

## Usuarios de prueba de la guía

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@blckco.test` | `Cambiar_2026*` |
| Cajero | `cajero@blckco.test` | `Cajero_2026*` |

Son credenciales académicas de demostración. No las uses en producción.

## Subir los cambios a GitHub

Desde la carpeta local del proyecto:

```bash
git status
git add .
git commit -m "Completar tarea Laravel rutas login y sesion segura"
git push origin main
```

Si `git status` muestra otros cambios tuyos que no pertenecen a esta tarea, revísalos antes de usar `git add .`.

## Nota sobre los ejercicios 1 al 11

La guía pide modificar temporalmente algunos archivos, probar el comportamiento y restaurarlos. Por eso el paquete mantiene el comportamiento correcto y funcional: no deja el límite de login reducido, CSRF quitado, logout en GET, rutas renombradas, ni controles de usuario desactivado eliminados. Las respuestas orientativas están en `documentacion/RESPUESTAS_TALLER.md`.
