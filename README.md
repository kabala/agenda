# Agenda - Ionic + Angular + PHP

Aplicación móvil de agenda desarrollada con **Ionic Angular (NgModules)**, **`@capacitor/preferences`** y un servicio web en **PHP + MySQL**.

## Estructura
- `agenda/`: Aplicación Ionic + Angular (`AccesoServicio`, login en `/home`, modal de registro en `CuentaPage` y módulos de navegación).
- `ws26/`: Web service PHP con conexión MySQL (`config/`, `Modelo/`, `persona.php`, `Containerfile`).
- `database/db_agenda.sql`: Script de base de datos `db_agenda`.
- `podman-up.ps1` / `podman-down.ps1`: Scripts para levantar PHP + Apache y MariaDB con Podman.

## Funcionalidades
- **Servicio centralizado (`AccesoServicio`)**: Peticiones HTTP POST con `HttpClient`, control de espera y errores con RxJS (`switchMap`, `timeout`, `catchError`, `finalize`), `LoadingController` y `ToastController`.
- **Sesiones locales**: Gestión de sesión (`crearSesion`, `obtenerSesion`, `cerrarSesion`) mediante `@capacitor/preferences`.
- **Autenticación**: Validación de usuario y clave contra `ws26/persona.php` y redirección con `NavController`.
- **Crear cuenta (Modal)**: Vista `CuentaPage` abierta mediante `ModalController` desde el botón `Crear Cuenta` en `/home`, con validación de cédula (`vcedula`), confirmación de clave y registro (`crear`).

## Ejecución

### Backend PHP + MySQL con Podman
```powershell
.\podman-up.ps1
```
Esto inicia MariaDB con `database/db_agenda.sql` cargado automáticamente y expone `http://localhost/ws26/persona.php`. Para detenerlos:
```powershell
.\podman-down.ps1
```

### Alternativa con XAMPP
1. Importar `database/db_agenda.sql` en MySQL/phpMyAdmin.
2. Copiar `ws26/` en `htdocs/` de XAMPP.

### Aplicación Ionic
```bash
cd agenda
npm install
ionic serve
```
