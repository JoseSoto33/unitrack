# Changelog

Formato basado en [Keep a Changelog](https://keepachangelog.com/es-ES/1.1.0/).

## v1.0.0 — 2026-12-02

Primera versión estable. Roadmap funcional completo: panel de administración (Filament) y aplicación del estudiante (Livewire), fusionados en `develop` mediante los PR #1–#19.

### Panel de administración (Filament)

- Catálogos de universidades y carreras, con protección de los registros creados por cada usuario frente a la eliminación.
- Gestión de usuarios con salvaguardas: sin auto-eliminación, sin auto-degradación de rol y rol persistente.
- Gestión académica propia del administrador con propiedad estricta: períodos, materias, actividades y horarios.
- Calendario de actividades con FullCalendar: filtros por materia, tipo y estado de entrega; vistas mes, semana y día.
- Cuadro de horario semanal por período: franjas de 15 minutos, bloques con modalidad y rango de horas derivado.
- Dashboard con resumen académico y tema lima con modo claro/oscuro conmutables.

### Aplicación del estudiante (Livewire)

- Registro e inicio de sesión (redirige al dashboard); perfil con datos personales y avatar.
- Menú lateral izquierdo: Dashboard, Carreras, Períodos, Materias, Actividades, Horarios, Calendario y Perfil.
- Dashboard con el resumen académico propio.
- Carreras: inscripción al catálogo, estado por carrera (en curso, graduado, retirado, pausado) y fechas.
- Períodos: registro por carrera con tipo, número y fechas; período actual único por carrera.
- Materias: profesor, unidades curriculares, modalidad, escala de notas y estado automático (aprobada/reprobada) al registrar la nota final.
- Actividades: tipo, modalidad, fechas de asignación/límite/entrega, porcentaje (suma por materia ≤ 100), valor neto derivado y nota.
- Horarios: días de clase con modalidad y rangos de hora (mínimo 30 minutos, sin solapamientos entre materias del mismo día y período); cuadro semanal reutilizado.
- Calendario de actividades con vistas mensual y diaria, filtros por materia/tipo/estado y detalle de actividad.

### Técnico

- Laravel 13 (PHP 8.3), Filament 5, Livewire 4, Alpine.js y Tailwind CSS 4.
- Autorización con Policies; propiedad estricta de los datos del estudiante (directa o transitiva).
- 246 pruebas Pest en verde; PHPStan nivel 7 sin errores; estilo con Laravel Pint.
- MySQL en desarrollo; SQLite en memoria para la suite de pruebas; CI en GitHub Actions.