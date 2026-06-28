# TurnosF112 — Guía de Instalación para Principiantes

## ¿Qué es esto?

TurnosF112 es una aplicación web para gestionar turnos de personal sanitario (médicos, TES, DUE) y vehículos. Reemplaza el uso de Excel.

---

## REQUISITOS PREVIOS

Necesitas tener instalado:

1. **Laragon** (incluye PHP, MySQL y Apache)
   - Descarga en: https://laragon.org/download/
   - Instala la versión "Full" (no Lite)

2. **Node.js** versión 18 o superior
   - Descarga en: https://nodejs.org/

---

## INSTALACIÓN PASO A PASO

### Paso 1 — Descomprime el ZIP

Extrae la carpeta `TurnosF112` en cualquier lugar de tu ordenador.  
Ejemplo: `C:\Proyectos\TurnosF112`

### Paso 2 — Abre Laragon

Haz doble clic en el icono de Laragon en el escritorio.  
Asegúrate de que aparece el botón verde **"Iniciar todo"** o que Apache y MySQL muestran luz verde.

### Paso 3 — Ejecuta el instalador

Dentro de la carpeta `TurnosF112`, haz **doble clic** en el archivo:

```
instalar.bat
```

Se abrirá una ventana negra (consola). Espera a que termine. Al final verás:

```
INSTALACION COMPLETADA
```

### Paso 4 — Recarga Apache en Laragon

Abre Laragon, haz clic derecho en el icono de la bandeja del sistema y selecciona **"Reload Apache"**.

### Paso 5 — Accede a la aplicación

Abre tu navegador y ve a:

```
http://turnosf112.test
```

---

## USUARIOS DE PRUEBA

| Usuario   | Contraseña | Rol           |
|-----------|-----------|---------------|
| `admin`   | `password` | Administrador |
| `oper1`   | `password` | Operador      |
| `roberto` | `password` | Médico        |
| `diana`   | `password` | DUE           |
| `carlos`  | `password` | TES           |

---

## SI NO FUNCIONA turnosf112.test

Abre una ventana de comandos (CMD) dentro de la carpeta TurnosF112 y escribe:

```
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan serve
```

Luego visita: **http://localhost:8000**

---

## CONFIGURAR EL CORREO (2FA)

Cuando estés listo para usar en producción, edita el archivo `.env` y cambia:

```
DISABLE_2FA=false

MAIL_MAILER=smtp
MAIL_HOST=tu-servidor-smtp
MAIL_PORT=587
MAIL_USERNAME=tu@correo.com
MAIL_PASSWORD=tu_contraseña
MAIL_FROM_ADDRESS=tu@correo.com
```

---

## ESTRUCTURA DE LA APLICACIÓN

| Sección        | URL                        | Roles            |
|----------------|----------------------------|------------------|
| Dashboard      | /                          | Admin, Operador  |
| Nuevo Servicio | /shifts/new                | Admin, Operador  |
| Base de Datos  | /shifts/database           | Admin, Operador  |
| Colores        | /settings/colors           | Admin, Operador  |
| Importar CSV   | /settings/import           | Admin            |
| Usuarios       | /settings/users            | Admin            |
| Mis Servicios  | /staff/dashboard           | Médico, DUE, TES |

---

## SOLUCIÓN DE PROBLEMAS

**"No se puede conectar a MySQL"**
→ Abre Laragon y verifica que MySQL esté en verde. Si no, haz clic en "Iniciar MySQL".

**"Página en blanco"**
→ Borra el caché: ejecuta `php artisan cache:clear` en la consola.

**"Error 500"**
→ Revisa el archivo `storage/logs/laravel.log` para ver el error exacto.

**"La URL turnosf112.test no funciona"**
→ En Laragon, ve a Menu → Apache → sites-enabled y verifica que aparezca `auto.turnosf112.test.conf`.  
→ Alternativa: usa `php artisan serve` y visita `http://localhost:8000`.
