# Pruebas del módulo Personal médico (Guía 04)

Fecha: 29/11/2026 · Responsable: JUAN CARLOS QUISPE CUSIHUAMAN

| Caso | Resultado | Observación |
|------|-----------|-------------|
| CP01 | OK        | Listado inicial muestra 5 activos con etiqueta verde y conteo de citas |
| CP02 | OK        | Filtros Inactivos (1) y Todos (6) funcionan correctamente |
| CP03 | OK        | Filtro combinado de especialidad + búsqueda respeta agrupación AND |
| CP04 | OK        | Formulario vacío muestra mensajes de validación en español; cuenta opcional |
| CP05 | OK        | Colegiatura menor a 4 dígitos rechazada con mensaje en español |
| CP06 | OK        | DNI y colegiatura duplicados rechazados (RN01) |
| CP07 | OK        | Manipulación de especialidad vía F12 bloqueada por Rule::in |
| CP08 | OK        | Registro con cuenta medico2@posta.test exitoso; total activos sube a 6 |
| CP09 | OK        | Cuenta medico2@posta.test ya no aparece en selector (relación 1:1) |
| CP10 | OK        | Edición de especialidad sin falsos errores de duplicado |
| CP11 | OK        | Edición con colegiatura existente rechazada (RN01) |
| CP12 | OK        | Baja lógica de Dra. Huamán informa citas próximas y cambia a Inactivo (RF09) |
| CP13 | OK        | Reactivación de Dra. Huamán cambia estado a Activo (RF09) |
| CP14 | OK        | route:list confirma 7 rutas sin verbo DELETE (RF09) |