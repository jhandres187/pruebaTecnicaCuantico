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

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Endpoints principales (sin autenticación):
- `POST /api/reservations` — crear reserva
- `DELETE /api/reservations/{id}` — cancelar reserva
- `GET /api/customers/{customer}/reservations?from=...&to=...&timezone=...` — listar reservas

Formato de fecha: `Y-m-d H:i:s` (ej. `2026-06-18 10:00:00`). Timezone por defecto: `America/Bogota`.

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
