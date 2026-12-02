# Almacen - 2026-ii

Proyecto de ejemplo para el curso Desarrollo de Software I (UAC, Filial Quillabamba).

## Requisitos

Verifica que tengas todo instalado antes de empezar:

| Herramienta | Versión | Comando de verificación |
|---|---|---|
| PHP | 8.4 (obligatorio) | `php -v` |
| Composer | 2.x | `composer -V` |
| MySQL o MariaDB | 8.x / 10.x | `mysql --version` |
| Node.js y npm | 20 o superior | `node -v` y `npm -v` |
| Git | cualquiera | `git --version` |

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/RedyDelgado/almacen.git
cd example-ap
```

### 2. Instalar dependencias de PHP

```bash
composer install
```

### 3. Crear el archivo de entorno

Windows (CMD):

```cmd
copy .env.example .env
```

### 4. Generar la clave de la aplicación

```bash
php artisan key:generate
```

### 5. Crear la base de datos

Entra a MySQL y crea la base de datos vacía:

```sql
CREATE DATABASE db_almacen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Configurar el archivo `.env`

Edita estas líneas con tus datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_almacen
DB_USERNAME=root
DB_PASSWORD=
```

El nombre de `DB_DATABASE` debe ser igual al de la base creada en el paso 5.

### 7. Ejecutar migraciones y datos iniciales

```bash
php artisan migrate --seed
```
### 8. Instalar Vite

```bash
npm install tailwindcss @tailwindcss/vite
```

```bash
npm run dev
```

### 9. Iniciar el servidor

```bash
php artisan serve
```

Abre http://127.0.0.1:8000 en el navegador.

## Errores frecuentes

| Error | Causa | Solución |
|---|---|---|
| `Your PHP version does not satisfy that requirement` | PHP distinto de 8.4 | Instalar PHP 8.4 y verificar con `php -v` |
| `could not find driver` | Falta `pdo_mysql` | Activar la extensión en `php.ini` o instalar `php8.4-mysql` |
| `No application encryption key has been specified` | No se generó la clave | Ejecutar `php artisan key:generate` |
| `SQLSTATE[HY000] [1049] Unknown database` | La base de datos no existe | Crearla (paso 5) y revisar `DB_DATABASE` |
| `SQLSTATE[HY000] [1045] Access denied` | Usuario o contraseña incorrectos | Corregir `DB_USERNAME` y `DB_PASSWORD` en `.env` |
| `Vite manifest not found` | Frontend sin compilar | Ejecutar `npm install` y `npm run build` |
| `Class not found` o cambios que no se reflejan | Caché desactualizada | `composer dump-autoload` y `php artisan optimize:clear` |
| Error de permisos en `storage` o `bootstrap/cache` (Linux) | Permisos de escritura | `chmod -R 775 storage bootstrap/cache` |

## Actualizar el proyecto

Si el docente publica cambios:

```bash
git pull
composer install
php artisan migrate
npm install
npm run build
php artisan optimize:clear
```
## Filtro Propio Implementado (Tarea 02)
Se implementó un filtro por **Rango de Precios** (`$rango_precio`) persistido en la URL mediante el atributo `#[Url]`. Este filtro permite al almacenero segmentar el inventario directamente en SQL (`where` y `whereBetween`) entre productos económicos (< S/ 50), intermedios (S/ 50 - S/ 200) y costosos (> S/ 200), optimizando la consulta en catálogos extensos sin cargar colecciones completas en memoria.

## Validaciones y Datos Inválidos Bloqueados (Tarea 03)
| Dato inválido probado | Campo | Regla que lo impide | Resultado en Livewire y API |
| :--- | :--- | :--- | :--- |
| `-5.00` o `0` | `precio` | `gt:0` | Rechazado: *"El precio debe ser mayor que cero."* |
| `HER-0001` (código ya registrado) | `codigo` | `Rule::unique` / `unique:productos,codigo` | Rechazado: *"Ya existe un producto con ese código."* |
| Texto de más de 100 caracteres | `nombre` | `max:100` | Rechazado: *"El nombre admite como máximo 100 caracteres."* |

## Funcionalidades Implementadas — Unidad III (Livewire)

### Filtro Personalizado: Rango de Precios (Tarea 02)
Además de la búsqueda por nombre/código y los filtros por almacén y disponibilidad de stock, se implementó un filtro personalizado por **Rango de Precios** (`Económicos: < S/ 50`, `Intermedios: S/ 50 - S/ 200` y `Costosos: > S/ 200`), persistente en la URL mediante el atributo `#[Url]`. Este filtro resulta útil para el personal del almacén porque permite segmentar rápidamente el inventario según su valor unitario, facilitando auditorías prioritarias sobre mercancía de alto costo o consultas rápidas de insumos de baja rotación sin recorrer todo el catálogo.

### Pruebas de Validación en Formularios (Tarea 03)
Se realizaron pruebas de esfuerzo en los formularios de **Productos** y **Movimientos** utilizando reglas sincronizadas entre Livewire (`rules()` / `messages()`) y los `FormRequest` del API, verificando el bloqueo de datos inválidos con mensajes claros en español:

| Módulo / Campo | Dato Inválido Probado | Regla Aplicada | Mensaje de Error Mostrado al Usuario |
| :--- | :--- | :--- | :--- |
| **Productos** (`codigo`) | `FIJ-0255` (código ya registrado en la base de datos) | `unique:productos,codigo` | *"Ese código ya está registrado en el sistema."* |
| **Productos** (`precio`) | `-15.00` o `0` (valor negativo o nulo) | `numeric`, `min:0.01` | *"El precio debe ser mayor a cero."* |
| **Movimientos** (`producto_id`) | Campo vacío (intento de guardar sin elegir producto) | `required`, `exists:productos,id` | *"Debe seleccionar un producto."* |


### Autenticación y Rutas Protegidas (Tarea 07)
Se implementó el inicio de sesión con `Auth::attempt()`, regeneración de sesión (`session()->regenerate()`), cierre de sesión seguro vía `POST` y bloqueo contra fuerza bruta (`RateLimiter`: 5 intentos máximos / 60 segundos).

| Método | URI | Nombre | Middleware / Estado |
| :--- | :--- | :--- | :--- |
| `GET\|HEAD` | `login` | `login` | `web, guest` (**Pública / Solo invitados**) |
| `GET\|HEAD` | `productos` | `productos.index` | `web, auth` (**Protegida**) |
| `GET\|HEAD` | `movimientos` | `movimientos.index` | `web, auth` (**Protegida**) |
| `POST` | `logout` | `logout` | `web, auth` (**Protegida**) |

## Matriz rol por acción

| Acción | admin | almacenero |
| :--- | :---: | :---: |
| Ver el listado de productos | Sí | Sí |
| Registrar entrada o salida de stock | Sí | Sí |
| Crear o editar productos | Sí | No |
| Eliminar productos | Sí | No: 403 |
| Ver reportes y kardex | Sí | Sí |
