# MMM Galeana

Aplicación de la Iglesia Cristiana MMM Galeana con Laravel 13, Fortify, Blade, Livewire 4 y Tailwind CSS 4. Incluye landing editable, blog público, registro, verificación de correo y paneles de usuario, administrador y superadministrador.

La base inicial es SQLite. Los modelos Eloquent y las migraciones están preparados para comprobar una futura migración a MySQL/MariaDB.

Consulta [la guía de instalación y operación](docs/OPERACION.md) para configurar correo, crear el primer superadministrador, ejecutar pruebas, desplegar y respaldar datos.

En este entorno las dependencias y SQLite ya están preparados. Para comenzar:

```powershell
php artisan church:superadmin
php artisan serve
```

Comprobaciones:

```powershell
php artisan test
php vendor/bin/pint --test
npm run build
```

No se incluyen cuentas ni contraseñas predeterminadas. En desarrollo los correos se escriben en el log hasta configurar SMTP.
