# JedaStudio Inventario

Sistema empresarial modular en Laravel (PHP 8.2+) con arquitectura inspirada en NestJS:

- Modulos por dominio: Clientes, Notas, Inventario, Envios
- Capas por modulo: Controllers, Services, Repositories, Models, DTOs, Requests
- API REST versionada: `/api/v1`
- Reglas de negocio con transacciones para asegurar consistencia de stock

## Arquitectura

Estructura principal:

```
app/
	Modules/
		Clientes/
		Notas/
		Inventario/
		Envios/
routes/
	api.php
database/
	migrations/
docker/
	php/
	nginx/
```

Patrones aplicados:

- SOLID y separacion de responsabilidades
- Validaciones centralizadas con FormRequest
- Manejo de errores global para API
- Repositories para acceso a datos
- Services para reglas de negocio

## Modelo de Datos

Tablas:

1. `clients`
2. `movement_notes`
3. `products`
4. `shipments`
5. `shipment_items`

Relaciones:

- `clients` 1:N `movement_notes`
- `clients` 1:N `shipments`
- `shipments` 1:N `shipment_items`
- `products` 1:N `shipment_items`

Reglas clave:

- `type = CREDITO` aumenta deuda
- `type = PAGO` reduce deuda
- No se puede enviar mas stock del disponible
- Cada envio genera ticket y descuenta inventario en transaccion

## Endpoints

Base URL: `http://localhost:8080/api/v1`

Clientes:

- `GET /clients`
- `POST /clients`
- `GET /clients/{id}`
- `PUT /clients/{id}`
- `DELETE /clients/{id}`

Notas por cliente:

- `GET /clients/{clientId}/movement-notes`
- `POST /clients/{clientId}/movement-notes`

Inventario:

- `GET /products`
- `POST /products`
- `GET /products/{id}`
- `PUT /products/{id}`
- `DELETE /products/{id}`

Envios y tickets:

- `GET /shipments`
- `POST /shipments`
- `GET /shipments/{id}`

## Interfaces web Blade

Base URL web: `http://localhost:18080`

Paginas principales:

- `GET /` Panel principal
- `GET /clientes` Listado de clientes
- `GET /clientes/crear` Formulario de cliente
- `GET /clientes/{id}` Detalle de cliente y formulario de movimientos
- `GET /inventario` Listado de inventario
- `GET /inventario/crear` Formulario de producto
- `GET /envios` Historial de tickets
- `GET /envios/crear` Carrito de envio

Autenticacion y usuarios:

- `GET /login` Inicio de sesion
- `POST /logout` Cerrar sesion
- `GET /usuarios` Gestion de usuarios (solo admin)

Credenciales iniciales (seed):

- Admin: `admin@gestion.com` / `Admin12345`
- Usuario: `usuario@gestion.com` / `User12345`

Permisos:

- Admin: puede gestionar usuarios + todos los modulos operativos
- Usuario normal: puede usar clientes, inventario, envios y notas, pero no puede gestionar usuarios

Payload ejemplo de envio:

```json
{
	"client_id": 1,
	"remarks": "Entrega parcial",
	"sent_at": "2026-03-27 15:30:00",
	"items": [
		{ "product_id": 1, "quantity": 2 },
		{ "product_id": 3, "quantity": 1.5 }
	]
}
```

## Seguridad

- Proteccion contra SQL Injection via Eloquent y bindings
- Validacion server-side con FormRequest
- Salida JSON controlada con excepciones globales
- CSRF disponible para rutas web (middleware `web`)
- Para API stateless se usa validacion de entrada y throttle

## Docker Desktop

1. Copiar entorno base:

```bash
cp .env.example .env
```

2. Levantar contenedores:

```bash
docker compose up -d --build
```

3. Instalar dependencias PHP en el contenedor:

```bash
docker compose exec app composer install
```

4. Generar clave y migrar:

```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

5. Acceder al sistema:

- API: `http://localhost:8080/api/v1`
- Health: `http://localhost:8080/up`

## Hostinger (produccion)

Para hosting compartido:

- Publicar el contenido de `public/` como carpeta publica
- Configurar `APP_ENV=production`, `APP_DEBUG=false`
- Ajustar `.env` de MySQL segun credenciales reales
- Ejecutar migraciones en el entorno de destino
