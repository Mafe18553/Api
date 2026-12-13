# MafeR Ropa Deportiva — Laravel 11 + API REST

Proyecto académico ADSO para gestionar productos, clientes, pedidos e inventario de MafeR, una distribuidora colombiana de ropa deportiva. Incluye panel web con Blade, API REST versionada, autenticación por tokens con Sanctum e integración con servicios externos.

## 1. Tecnologías

- PHP 8.2 o superior.
- Laravel 11 y Laravel Sanctum 4.
- MySQL / MariaDB (también se puede configurar SQLite).
- Composer, Postman y Git.
- CSS y JavaScript propios para el panel; no requiere Node ni `npm`.

> Versión alineada con la guía del taller (Laravel 11): `Http`, `Service`, `apiResource`, `Resource`, `Form Request` y Sanctum.

## 2. Funcionalidades implementadas

### Panel web

- Inicio de sesión con sesión Laravel.
- Resumen de productos, clientes y pedidos.
- CRUD web de productos (crear, listar, editar y eliminar cuando no existen detalles relacionados).
- Registro y consulta de clientes.
- Creación de pedidos con varios productos, detalle de pedido y descuento transaccional del inventario.
- Consulta del detalle del pedido y actualización del estado.
- Productos con categoría, talla y color.
- Pantalla de integraciones para consultar departamentos/ciudades, TRM y clima (Open-Meteo); el catálogo presenta el precio COP y su equivalente aproximado en USD cuando la TRM está disponible.

### API REST `/api/...` y `/api/v1/...`

Las mismas rutas están disponibles sin prefijo (como las pide la guía: `/api/login`, `/api/productos`) y con prefijo de versión `/api/v1/...` (reto avanzado). Toda ruta `/api/*` responde siempre JSON, aunque en Postman falte `Accept: application/json`.

- Login y logout mediante token Bearer de Sanctum.
- CRUD de productos, **categorías** (API interna nueva) y clientes con Resources y Form Requests.
- Reporte de inventario (`/api/reportes/inventario`): valor en COP, bajo stock y unidades por categoría.
- Consulta y creación de pedidos; actualización del estado.
- Filtro de productos por `buscar`, `precio_max`, `categoria_id`, `talla` y `color`, con paginación de 10 registros.
- Endpoint de estado, integraciones externas, versionado y throttle `60,1`.
- Creación de pedidos con transacción SQL, bloqueo de fila (`lockForUpdate`) y validación de stock.

### Integraciones externas

- API Colombia: departamentos y ciudades para el formulario de clientes.
- Datos Abiertos Colombia (Socrata): TRM más reciente para mostrar el equivalente aproximado en USD.
- **Open-Meteo (API externa nueva, gratuita y sin llave):** geocodifica la ciudad y consulta el clima actual; MafeR recomienda las categorías de ropa cuyo `clima_ideal` coincide (frío, templado, cálido o lluvia). Endpoint `GET /api/clima?ciudad=Cali`.
- Clientes HTTP con `timeout(10)`, verificación de respuesta, manejo de caída del servicio y caché de 10 minutos.
- URLs configuradas en `.env` a través de `config/services.php`.

## 3. Instalación en Windows (XAMPP / Laragon)

1. Instala PHP 8.2+, Composer y MySQL/MariaDB. Verifica en PowerShell:

   ```powershell
   php -v
   composer --version
   ```

2. Extrae la carpeta del proyecto y abre PowerShell dentro de `MafeR`.

3. Instala dependencias:

   ```powershell
   composer install
   ```

4. Crea el archivo de entorno y la llave:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

   Si `.env` ya existe, no lo sobrescribas; edítalo directamente.

5. En phpMyAdmin crea una base de datos llamada `mafer` con cotejamiento `utf8mb4_unicode_ci`. Revisa en `.env` `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`.

6. Ejecuta migraciones y datos de demostración (o, si prefieres, importa `database/mafer.sql` en phpMyAdmin; ya incluye la estructura, los datos y el registro de migraciones, por lo que **no** debes ejecutar ambos):

   ```powershell
   php artisan migrate --seed
   ```

7. Inicia Laravel:

   ```powershell
   php artisan serve
   ```

8. Abre `http://127.0.0.1:8000`.

### Usuarios de demostración

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@mafer.local` | `MafeR123!` |
| Vendedor | `vendedor@mafer.local` | `MafeR123!` |

Son credenciales iniciales para entorno local. Cámbialas antes de desplegar el proyecto y no uses estas contraseñas en producción.

## 4. Probar la API en Postman

1. Importa `postman/MafeR-API-v1.postman_collection.json`.
2. Importa `postman/MafeR-Local.postman_environment.json` y selecciónalo.
3. Ejecuta primero `04 - Login vendedor`; el script guarda el token de la respuesta en la variable `token`.
4. Ejecuta las demás peticiones. La colección (22 peticiones) prueba estado, integraciones, login, productos, clientes, pedidos, categorías, reporte de inventario, clima y cierre de sesión.
5. Para las rutas protegidas envía `Accept: application/json` y `Authorization: Bearer {{token}}`.

La colección usa registros semilla para los primeros productos/clientes; las peticiones de creación guardan sus propios identificadores en las variables de colección.

## 5. Endpoints principales

> Cada ruta de la tabla también funciona sin `v1` (por ejemplo `/api/productos`).

| Método | Ruta | Protección | Descripción |
|---|---|---|---|
| GET | `/api/v1/estado` | No | Estado del servicio y fecha |
| POST | `/api/v1/login` | No | Devuelve token Sanctum |
| GET | `/api/v1/departamentos` | No | Consulta departamentos externos |
| GET | `/api/v1/departamentos/{id}/ciudades` | No | Consulta ciudades de un departamento |
| GET | `/api/v1/trm` | No | Consulta TRM más reciente |
| GET | `/api/v1/clima?ciudad=` | Sí | Clima actual (Open-Meteo) y productos recomendados |
| POST | `/api/v1/logout` | Sí | Revoca el token actual |
| GET | `/api/v1/productos` | Sí | Lista productos, paginación y filtros |
| POST | `/api/v1/productos` | Sí | Crea producto (201) |
| GET | `/api/v1/productos/{id}` | Sí | Detalle de producto |
| PUT/PATCH | `/api/v1/productos/{id}` | Sí | Actualiza producto |
| DELETE | `/api/v1/productos/{id}` | Sí | Elimina si no está usado en pedidos |
| GET/POST | `/api/v1/categorias` | Sí | Lista y crea categorías (filtros `buscar`, `clima_ideal`) |
| GET/PUT/PATCH/DELETE | `/api/v1/categorias/{id}` | Sí | CRUD de categorías; no se elimina si tiene productos (409) |
| GET | `/api/v1/reportes/inventario` | Sí | Valor del inventario, bajo stock (`?umbral=`) y unidades por categoría |
| GET/POST | `/api/v1/clientes` | Sí | Lista y crea clientes |
| GET/PUT/PATCH/DELETE | `/api/v1/clientes/{id}` | Sí | CRUD de clientes |
| GET | `/api/v1/pedidos` | Sí | Lista pedidos del vendedor autenticado (admin ve todos) |
| POST | `/api/v1/pedidos` | Sí | Crea pedido y descuenta inventario |
| GET | `/api/v1/pedidos/{id}` | Sí | Detalle del pedido |
| PATCH | `/api/v1/pedidos/{id}/estado` | Sí | Cambia estado del pedido; al cancelar, el stock se repone |

Estados permitidos: `pendiente`, `confirmado`, `despachado`, `cancelado`.

### Ejemplos de filtros

```http
GET /api/v1/productos?buscar=camiseta
GET /api/v1/productos?categoria_id=4&talla=M&precio_max=150000
GET /api/v1/clima?ciudad=Medellín
```

### Ejemplo para crear un pedido

```json
{
  "cliente_id": 1,
  "items": [
    {"producto_id": 1, "cantidad": 2},
    {"producto_id": 3, "cantidad": 1}
  ]
}
```

El servidor toma el precio vigente de cada producto desde la base de datos. No confía en precios enviados por el cliente. Si falta stock, la transacción se revierte y no queda un pedido parcial.

## 6. Pruebas automáticas

```powershell
php artisan test
```

Las pruebas Feature verifican el endpoint de estado, la protección por token, paginación/filtro de productos y la transacción de pedidos (incluido el escenario de stock insuficiente).

## 7. Comandos útiles

```powershell
php artisan route:list --path=api
php artisan migrate:status
php artisan optimize:clear
```

## 8. Estructura del proyecto

```text
app/
  Http/Controllers/Api/V1/  # Controladores API versionados
  Http/Controllers/         # Controladores del panel web
  Http/Requests/            # Validaciones Form Request
  Http/Resources/           # Formato de respuestas JSON
  Models/                   # User, Categoria, Producto, Cliente, Pedido, DetallePedido
  Services/                 # ColombiaService, TrmService, ClimaService, PedidoService
bootstrap/                  # Configuración de arranque Laravel 11
config/                     # Configuración de aplicación y servicios
 database/migrations/       # Esquema relacional
 database/seeders/          # Datos de demostración
 database/mafer.sql         # Base de datos completa (estructura + datos) para phpMyAdmin
resources/views/             # Vistas Blade
routes/                      # web.php y api.php
postman/                     # Colección y entorno Postman
tests/Feature/               # Pruebas de API y transacciones
```

## 9. Seguridad y entrega

- No subas `.env`, credenciales ni tokens a GitHub. El repositorio incluye únicamente `.env.example`.
- Cambia las claves de demostración antes de desplegar.
- Los endpoints de negocio están bajo `auth:sanctum`; el token se envía como Bearer.
- Los pedidos filtran los datos por vendedor; el rol administrador puede consultar todos.
- La API aplica `throttle:60,1`; el login aplica un límite adicional.
- Revisa `git status` y el contenido del repositorio antes de hacer `git push`.

## 10. Correspondencia con los retos del taller

| Reto | Evidencia en el proyecto |
|---|---|
| 1. Consumo | `ColombiaService`, `TrmService`, `ClimaService` (Open-Meteo), `.env.example`, `config/services.php`, vista Integraciones y manejo de errores |
| 2. API propia | `apiResource` de productos/categorías/clientes, Resources, Form Requests, paginación y colección Postman |
| 3. Seguridad | Login/logout Sanctum, `auth:sanctum`, token Bearer, throttle y README |
| Básico | `/api/v1/estado` y mensajes amigables para los servicios externos |
| Intermedio | `buscar`, `precio_max` y `Cache::remember` por 10 minutos |
| Avanzado | prefijo `/api/v1`, `throttle:60,1` y pruebas Feature con `getJson` |

---

**Nota:** el directorio `vendor` no se incluye en el ZIP. Se genera localmente con `composer install`, que instala Laravel y Sanctum según `composer.json`.
