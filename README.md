# Yachaykuna Cusco — Laravel

Aplicación web de clases virtuales gratuitas para conectar a estudiantes con docentes. El backend usa Laravel 13, autenticación de sesión y MySQL; la interfaz conserva el diseño original en Blade, CSS y JavaScript sin frameworks de frontend.

## Requisitos

- PHP 8.3 o superior con `pdo_mysql`, `mbstring`, `openssl`, `fileinfo` y `xml`.
- Composer 2.
- MySQL o MariaDB administrado con phpMyAdmin.

## Configuración local

1. En phpMyAdmin crea una base llamada `yachaykuna` con cotejamiento `utf8mb4_unicode_ci` y otorga a `rooter` permisos sobre esa base.
2. Configura `.env` (no se debe subir al repositorio):

   ```env
   APP_NAME="Yachaykuna Cusco"
   APP_URL=http://127.0.0.1:8000
   APP_TIMEZONE=America/Lima
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=yachaykuna
   DB_USERNAME=rooter
   DB_PASSWORD=tu_contraseña_local
   ```

3. Instala dependencias y prepara el esquema y los materiales iniciales:

   ```bash
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan storage:link
   ```

   Opcional: `php artisan db:seed` carga seis recursos de ejemplo en la biblioteca.

4. Inicia el servidor de desarrollo:

   ```bash
   php artisan serve
   ```

   Abre `http://127.0.0.1:8000`. Para Apache/Nginx, el document root debe apuntar a `yachaykuna/public`.

## Funcionalidades del backend

- Registro e inicio/cierre de sesión con validación de Laravel, contraseñas hasheadas, regeneración de sesión y límite de intentos.
- Perfiles de estudiante y docente con acceso separado. Para crear una cuenta docente se solicita experiencia y permite agregar hasta 5 evidencias independientes, cada una con su tipo (por ejemplo, DNI anverso/reverso, título o constancia) y su archivo PDF/JPG/PNG de hasta 1.5 MB.
- Las evidencias se guardan en el disco privado de Laravel, no en `public/storage`. Solo administradores autenticados pueden descargarlas desde la revisión de solicitudes.
- Panel privado `/admin` para aprobar/rechazar solicitudes, gestionar roles, moderar clases y recursos, y revisar suscripciones. El rol admin no está disponible en el registro público.
- El resumen administrativo presenta gráficos de cuentas de estudiantes/docentes, registros de los últimos seis meses, verificación docente, estado de clases y reservas, y recursos por asignatura. Las cuentas administradoras se excluyen de las métricas y del listado de usuarios de comunidad.
- Publicación y baja de clases online con fecha, curso, grado, capacidad y enlace HTTPS.
- Reservas transaccionales con control de cupos, duplicados y rol; las videollamadas solo se muestran dentro del aula correspondiente.
- Calendario y actividades, tareas y notas personales persistidas por cuenta.
- Las tareas se pueden marcar en lote y aplicar con un botón; las completadas se eliminan de la lista al confirmar los cambios.
- Biblioteca de recursos; cada material puede incluir un PDF, un enlace HTTPS o ambos, y los estudiantes pueden descargar/abrirlos.
- Suscripción al boletín y búsqueda de clases en la base de datos.

Las tablas se pueden consultar y gestionar desde phpMyAdmin. Las clases aparecerán en la página pública cuando un docente las publique. El seeder opcional carga materiales de ejemplo, no usuarios ni contraseñas de prueba.

Las reservas, suscripciones y avisos se guardan en la base de datos. Para enviar correos de confirmación o boletines, configura un proveedor SMTP en `.env`; no se envían correos hasta configurarlo. En producción define `APP_ENV=production`, `APP_DEBUG=false` y ejecuta `php artisan config:cache`.

## Administrador

Se crea una sola vez con `php artisan yachaykuna:create-admin [correo]`. El comando genera una contraseña aleatoria y la muestra una única vez. Inicia sesión desde `/login`; las cuentas administradoras entran a `/admin`. Cambia la contraseña temporal desde **Seguridad** y guárdala fuera del código fuente.

## Diseño original

Los HTML originales se conservaron en `prototype/` como referencia. La aplicación activa usa `resources/views/landing.blade.php` y `resources/views/dashboard.blade.php`; los assets servidos por Laravel están en `public/css` y `public/js`.

## Pruebas

Ejecuta `php artisan test` en un entorno con el controlador SQLite de PHP (`pdo_sqlite`) habilitado o configura una base exclusiva para pruebas. No apuntes las pruebas con `RefreshDatabase` a una base con datos que quieras conservar.
