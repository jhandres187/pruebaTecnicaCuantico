# NOTAS — Transparencia sobre el trabajo

En este archivo esta descrito qué partes fueron creadas con asistencia de IA, qué se ajustó manualmente y las decisiones relevantes sobre por qué.

Quiero indicar que como IA utilice la que viene nativa por VSCode quise configurar un Agente en el proyecto aprovechando la funcionalidad de laravel sdk nativa con codex pero por temas de tiempo no me hubiera alcanzado, pero estoy augusto con el resultado.

## Partes asistidas por IA

- Generación inicial de las clases de dominio y su estructura (`ReservationPolicy`, `RefundCalculator`, `ReservationService`).
- Estructuracion del `README.md`.

## Partes ajustadas y reescritas manualmente

- Validaciones de request y detalles de formato en `ReservationController::store` e `index` (se verificó el formato `Y-m-d H:i:s`).
- Correcciones relacionadas con zonas horarias y normalización a UTC en `ReservationService` para evitar errores de comparación de fechas.
- Ajustes en `RefundCalculator` para corregir la dirección del cálculo de minutos y manejar `non_refundable` correctamente.
- Tests unitarios (Pest) fueron reescritos y ajustados para usar `Tests\TestCase` y validar reglas de negocio críticas.

## Por qué se hicieron ajustes manuales

- Conocer el dominio es fundamental para poder usar la Ia como generadora de codigo, si sabes que hacer, como hacerlo la ia lo puede escribir mas rapido, pero es importante revisar que lo que escriba la Ia este acorde a lo que necesitas que que por la ventana de contexto puede cometer errores.
- La IA no da un mal código, el codigo es funcional pero el orm eloquent, casting de fechas y la integración con el framework requieren verificación manual y correcciones.
- Los tests muestran rápidamente dónde las suposiciones fallan (por ejemplo, timezone y diferencias de minutos), por lo que los cambios fueron guiados por fallos de test y conocimiento del framework.

