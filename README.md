# Prueba Cuantico - Por Jhonny Ibañez

## Cómo correrlo (rápido)

- Instala dependencias PHP y JS:

```bash
composer install
npm install
```
- Copia el archivo de entorno y configura tus credenciales:

```bash
cp .env.example .env
php artisan key:generate
```
- Ejecuta migraciones (base de datos sqlite):

```bash
php artisan migrate
```
- Arranca el servidor local:

### Datos de prueba

Primero, crea algunos clientes, servicios y profesionales con:


```bash
php artisan migrate:fresh --seed
```
```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Endpoints principales (sin autenticación):
- `POST /api/reservations` — crear reserva
- `DELETE /api/reservations/{id}` — cancelar reserva
- `GET /api/customers/{customer}/reservations?from=...&to=...&timezone=...` — listar reservas

Formato de fecha: `Y-m-d H:i:s` (ej. `2026-06-18 10:00:00`). Timezone por defecto: `America/Bogota`.

## Prueba Endpoints

### Usando cURL

#### Crear una reserva
```bash
curl -X POST http://127.0.0.1:8000/api/reservations \
  -H "Content-Type: application/json" \
  -d '{
    "customer_id": 1,
    "service_id": 1,
    "professional_id": 1,
    "start_at": "2026-06-18 10:00:00",
    "timezone": "America/Bogota"
  }'
```

#### Listar reservas de un cliente
```bash
curl -X GET "http://127.0.0.1:8000/api/customers/1/reservations?from=2026-06-15%2000:00:00&to=2026-06-30%2023:59:59&timezone=America/Bogota"
```

#### Cancelar una reserva
```bash
curl -X DELETE http://127.0.0.1:8000/api/reservations/1
```

---

### Usando Postman

1. **Crear una colección** llamada "Prueba Cuántico"
2. **Crear requests** con esta información:

| Método | URL | Body (JSON) |
|--------|-----|-------------|
| `POST` | `http://127.0.0.1:8000/api/reservations` | Ver ejemplo abajo |
| `GET` | `http://127.0.0.1:8000/api/customers/1/reservations?from=2026-06-15%2000:00:00&to=2026-06-30%2023:59:59` | — |
| `DELETE` | `http://127.0.0.1:8000/api/reservations/1` | — |

**Body para POST (crear reserva):**
```json
{
  "customer_id": 1,
  "service_id": 1,
  "professional_id": 1,
  "start_at": "2026-06-18 10:00:00",
  "timezone": "America/Bogota"
}
```

---

### Parámetros requeridos

**Crear reserva (`POST /api/reservations`)**
| Campo | Tipo | Ejemplo | Notas |
|-------|------|---------|-------|
| `customer_id` | integer | `1` | Debe existir en tabla `customers` |
| `service_id` | integer | `1` | Debe existir en tabla `services` |
| `professional_id` | integer | `1` | Debe existir en tabla `professionals` |
| `start_at` | datetime | `2026-06-18 10:00:00` | Formato: `Y-m-d H:i:s` |
| `timezone` | string | `America/Bogota` | Opcional (default: `America/Bogota`) |

**Listar reservas (`GET /api/customers/{id}/reservations`)**
| Parámetro | Tipo | Ejemplo | Notas |
|-----------|------|---------|-------|
| `from` | datetime | `2026-06-15 00:00:00` | Formato: `Y-m-d H:i:s` |
| `to` | datetime | `2026-06-30 23:59:59` | Formato: `Y-m-d H:i:s` |
| `timezone` | string | `America/Bogota` | Opcional (default: `America/Bogota`) |


---

### Respuestas esperadas

**Reserva creada (201 Created):**
```json
{
  "id": 1,
  "customer_id": 1,
  "service_id": 1,
  "professional_id": 1,
  "start_at": "2026-06-18 10:00:00",
  "end_at": "2026-06-18 11:00:00",
  "status": "confirmed",
  "created_at": "2026-06-16 10:30:00",
  "updated_at": "2026-06-16 10:30:00"
}
```

**Listar reservas (200 OK):**
```json
[
  {
    "id": 1,
    "customer_id": 1,
    "professional_id": 1,
    "start_at": "2026-06-18 10:00:00",
    "end_at": "2026-06-18 11:00:00",
    "status": "confirmed"
  }
]
```

---

## Decisiones técnicas (qué elegí y por qué)

- Framework: **Laravel 13** — elegido por su ecosistema, Eloquent ORM y facilidad para prototipos rápidos.
- Time handling: **Carbon** con timezone `America/Bogota` — para respetar reglas de negocio.
- Estructura de dominio: clases en `app/Domain/Reservation/` (`ReservationPolicy`, `RefundCalculator`, `ReservationService`) — separación de responsabilidades y testabilidad.
- API docs: **swagger-php** me habia quedado algo de tiempo e iba a documentar la api pero no alcance.
- Tests: Pest + PHPUnit — pruebas unitarias para reglas críticas (política de reservas y cálculo de reembolso).
- Use Customer class ya que el framework me entrega un user class que funciona para el auth del framework y no quise o no vi la necesidad ni de borrarlo ni de usarlo, por eso escoji crear una clase customer

## Reglas tomadas

- Zona horaria default: `America/Bogota`.
- Horario de atención: lunes a sábado, 07:00–19:00 (local). Citas fuera de ese rango son inválidas.
- Tiempo mínimo de anticipación para crear reserva: 2 horas.
- Un `Professional` no puede tener reservas con solapamiento; un `Customer` no puede tener más de 3 reservas activas.
- Días festivos: lista limitada y codificada en `ReservationPolicy::holidayDates()` (no hay servicio externo de calendario).
- No hay autenticación en las rutas API.
- si hay datos faltantes la api entrega error, ya que valida campos obligatorios customer,service,profesional,inicio(date).

## Qué dejé por fuera (y por qué)

- En mi analisis inicial determine que la prueba se basaba mucho en el tema de los datos de tipo date, timezone, fechas en diferentes formatos y sobre los datos faltantes. Asi que lo que deje por fuera por tiempo fue un convertidor de fechas aunque esto no es obligatorio del backend ya que considero que al construir una api como mi caso, la api da instrucciones sobre como se debe enviar la data (formato, tipo de dato y estructura) entonces es responsabilidad de quien envia la informacion enviarla correctamente.
- Por tiempo no pude hacer el tema de bloquear las transacciones para manejar el tema de la concurrencia pero lo tuve presente y decidi seguir sin eso.


## Qué haría diferente con más tiempo

- Extender la lista hardcodeada de los festivos por algun calendar service.
- Mejorar validaciones y mensajes de error para consumidores de la API.
- si es necesario y obligatorio construir el convertidor de fechas para que cualquier tipo o formato de fecha sea aceptado.
- concurrencia, crear un look de las transacciones para eitar 100% el solapamiento ya que el orm de laravel puede fallar si dos solicitudes se generan al mismo tiempo.
- agregaria mas estados de una reserva por el momento solo hay active y cancelled pero pues existen mas.

## Archivos relevantes
- `app/Domain/Reservation/ReservationPolicy.php` — reglas de creación de reserva
- `app/Domain/Reservation/ReservationStatus.php` — Enum de estados de la reserva
- `app/Domain/Reservation/RefundCalculator.php` — lógica de reembolso
- `app/Domain/Reservation/ReservationService.php` — orquestador
- `app/Http/Controllers/ReservationController.php` — endpoints y anotaciones Swagger
- `routes/api.php` — rutas expuestas

---

Lee `NOTAS.md` para detalles sobre la asistencia con IA y cambios manuales.
