# Agenda - Ionic + Angular + PHP

Aplicación móvil de agenda desarrollada con **Ionic Angular (NgModules)**, **`@capacitor/preferences`** y un servicio web en **PHP + MySQL**.

## Estructura
- `agenda/`: Aplicación Ionic + Angular (`AccesoServicio`, login en `/home`, modal de registro en `CuentaPage` y módulos de navegación).
- `ws26/`: Web service PHP con conexión MySQL (`config/`, `Modelo/`, `persona.php`).
- `database/db_agenda.sql`: Script de base de datos `db_agenda`.

## Funcionalidades
- **Servicio centralizado (`AccesoServicio`)**: Peticiones HTTP POST con `HttpClient`, control de espera y errores con RxJS (`switchMap`, `timeout`, `catchError`, `finalize`), `LoadingController` y `ToastController`.
- **Sesiones locales**: Gestión de sesión (`crearSesion`, `obtenerSesion`, `cerrarSesion`) mediante `@capacitor/preferences`.
- **Autenticación**: Validación de usuario y clave contra `ws26/persona.php` y redirección con `NavController`.
- **Crear cuenta (Modal)**: Vista `CuentaPage` abierta mediante `ModalController` desde el botón `Crear Cuenta` en `/home`, con validación de cédula (`vcedula`), confirmación de clave y registro (`crear`).

## Ejecución
1. Importar `database/db_agenda.sql` en MySQL/phpMyAdmin y copiar `ws26/` en `htdocs/` de XAMPP.
2. Iniciar la app Ionic:
```bash
cd agenda
npm install
ionic serve
```
