# Instalación y operación de MMM Galeana

## Requisitos

- PHP 8.3 o superior con PDO SQLite, fileinfo, mbstring, OpenSSL, DOM/XML y GD para las pruebas de imágenes.
- Composer 2, Node.js 22 o superior y npm.
- Para MySQL/MariaDB, habilitar `pdo_mysql`.

## Primera instalación

Desde la raíz del proyecto:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
php artisan storage:link
npm ci
npm run build
php artisan church:superadmin
php artisan serve
```

Abre http://127.0.0.1:8000. El comando `church:superadmin` pide nombre, correo y contraseña con confirmación; crea una cuenta activa y verificada. No incluye credenciales predeterminadas. Si el correo ya existe, el comando rechaza la creación; un superadministrador existente puede promover esa cuenta desde el panel.

En esta entrega ya se instalaron dependencias y se preparó SQLite; no copies de nuevo `.env` ni vuelvas a generar la clave de una instalación que ya esté en uso. Para continuar aquí, crea tu superadministrador y ejecuta `php artisan serve`.

Para desarrollo de recursos puedes usar `npm run dev` junto con `php artisan serve`. El comando `composer dev` del esqueleto incluye Pail, que requiere extensiones de proceso no disponibles normalmente en Windows; utiliza los dos comandos anteriores en Windows.

## Variables de entorno

Configura `APP_NAME`, `APP_URL`, `APP_LOCALE=es` y `DB_CONNECTION=sqlite`. La aplicación conserva UTC para persistencia y presenta las fechas en `America/Mexico_City`. Los horarios de culto son horas locales de Morelos.

En desarrollo `MAIL_MAILER=log` escribe los correos en `storage/logs/laravel.log`: allí están los enlaces de verificación y recuperación. No se envían correos reales con ese transporte. Para entrega real configura `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_SCHEME` y un remitente autorizado en `MAIL_FROM_ADDRESS`. El destinatario del formulario es el correo de la iglesia editable en el panel; el correo del visitante se utiliza como Reply-To. El envío es síncrono y el mensaje no se guarda en una tabla.

Sesiones y caché usan la base de datos. Las migraciones incluyen también las tablas de trabajos. Los archivos se guardan en `storage/app/public` y se sirven mediante `public/storage`; ambos directorios y `bootstrap/cache` deben permitir escritura al proceso PHP.

## Uso del panel

- `/cuenta`: panel personal; `/cuenta/perfil`: nombre, correo y contraseña. Cambiar el correo exige una nueva verificación.
- `/admin`: resumen; `/admin/blogs`: artículos. Cualquier administrador puede editar los artículos de los demás. El autor original se conserva y se registra el último editor.
- Guardar conserva el estado actual del artículo. Publicar y retirar son acciones independientes que trabajan sobre la última versión guardada. Tras la primera publicación el slug no puede cambiar, incluso después de retirar el artículo.
- Eliminar artículos usa eliminación lógica; sus imágenes se conservan. No hay interfaz de restauración en esta versión.
- `/superadmin/usuarios`: consultar cuentas, cambiar roles y suspenderlas. No se permite cambiar el rol o estado propios. Las cuentas suspendidas no pueden entrar al panel ni continuar con una sesión existente.
- `/superadmin/iglesia`: nombre, presentación, lema, dirección, teléfono, correo y enlaces.
- `/superadmin/secciones`: portada, nosotros, concilio, fundadores y lema. En portada el título es la primera frase grande y el contenido es la segunda frase resaltada. Las claves de sección son fijas.
- `/superadmin/pastores` y `/superadmin/horarios`: crear, editar, ordenar, ocultar o eliminar elementos.
- Imágenes: JPEG, PNG o WebP de hasta 5 MB, acompañadas de descripción. Los archivos reemplazados se conservan para no invalidar respaldos o registros de artículos eliminados; revisar y depurar archivos huérfanos manualmente cuando corresponda.

Los seeders no crean usuarios ni artículos ficticios. Se pueden repetir sin sobrescribir los textos y horarios editados; recrean registros institucionales iniciales que se hayan eliminado. Las fotografías y el logotipo incluidos provienen de la página actual: `https://mmmgaleana.com/images/`. No se dispone del repositorio Astro original.

## Pruebas

```powershell
php artisan test
php vendor/bin/pint --test
npm run build
```

PHPUnit usa SQLite en memoria, sin tocar la base local. Cubre autenticación, recuperación, verificación, perfiles, matriz de permisos, suspensión, cambios de rol, publicación, slugs, archivos, Markdown, metadatos, Livewire, contenido, contacto y CSRF.

Para comprobar MySQL/MariaDB crea una base **desechable** llamada `mmmgaleana_test` y proporciona un usuario con permisos únicamente sobre ella. Configura `DB_HOST`, `DB_PORT`, `DB_USERNAME` y `DB_PASSWORD` en un archivo `.env.testing` local e ignorado, conservando `APP_KEY` para las sesiones de prueba. Ejecuta:

```powershell
php artisan config:clear
php artisan test --configuration=phpunit.mysql.xml
```

La configuración fuerza el nombre `mmmgaleana_test`: `RefreshDatabase` reconstruye sus tablas. No apuntar a una base con datos reales. La compatibilidad MySQL/MariaDB debe considerarse pendiente hasta ejecutar esta suite contra el motor elegido.

## Despliegue y respaldos

1. Preparar un hosting con PHP compatible y raíz web en `public/`; configurar HTTPS, `APP_URL`, SMTP, `APP_ENV=production`, `APP_DEBUG=false` y `SESSION_SECURE_COOKIE=true`.
2. Respaldar datos y archivos. Instalar con `composer install --no-dev --optimize-autoloader`, compilar con `npm ci` y `npm run build`, y ejecutar `php artisan migrate --force` y `php artisan storage:link`.
3. En una primera instalación cargar contenido con `php artisan db:seed --force` y crear el superadministrador. No regenerar `APP_KEY` al actualizar.
4. Ejecutar `php artisan optimize`; comprobar `/up`, login, correo, imágenes, artículos y enlaces. Los errores se registran en `storage/logs`; supervisar errores HTTP y fallos SMTP.
5. Revisar el sitio de pruebas y las anclas `#nosotros`, `#servicios`, `#contacto`, `#ubicacion` y `#pastores` antes de cambiar el dominio. También se conservan `#concilio`, `#fundadores` y `#lema`. Revisar enlaces existentes adicionales con el código Astro si se facilita.

Respaldar `database/database.sqlite`, `storage/app/public` y la clave de aplicación en un lugar protegido. Para una copia consistente de SQLite detener escrituras con modo mantenimiento y usar su API de backup o una herramienta de respaldo compatible con SQLite; una copia de un archivo activo puede ser inconsistente. Verificar periódicamente la restauración en otro entorno.

## Migración futura a MySQL o MariaDB

La configuración de Laravel ya incluye la conexión MySQL. No basta con cambiar `.env`:

1. Ensayar primero en un entorno separado y ejecutar la suite MySQL anterior.
2. Crear el esquema destino con las mismas migraciones, sin seeders que puedan duplicar datos.
3. Detener escrituras, respaldar SQLite y exportar mediante un comando de transferencia que lea y escriba por conexiones Laravel separadas. Transferir usuarios, perfil, secciones, pastores, horarios y artículos en ese orden, conservando IDs, hashes, estados, fechas y artículos eliminados lógicamente. No copiar sesiones, tokens de recuperación, caché ni trabajos transitorios.
4. Comparar conteos, claves foráneas, correos y slugs únicos, verificar contadores autoincrementales y copiar íntegramente `storage/app/public` conservando rutas.
5. Cambiar conexión y credenciales, limpiar caché de configuración, comprobar acceso y publicaciones y reabrir escrituras. Conservar el respaldo SQLite para revertir antes de admitir nuevas escrituras si falla la validación.

El comando de transferencia se implementará al preparar la migración, con la versión del motor y los datos reales disponibles. Esta entrega contiene migraciones portables y la configuración de pruebas, no una migración ejecutada a MySQL.
