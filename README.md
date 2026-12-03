# Sistema web de la Posta de Salud Comunitaria
 
Proyecto integrador de DSI406 Tecnología Backend (Laravel + PostgreSQL).
 
## Requisitos
- PHP 8.3 o superior con pdo_pgsql
- Composer 2 y PostgreSQL
 
## Instalación
1. git clone https://github.com/jquispe251ds23-boop/posta-salud.git
2. cd posta-salud
3. composer install
4. copy .env.example .env   (y completar DB_PASSWORD)
5. php artisan key:generate
6. Crear la base de datos posta_salud en PostgreSQL
7. php artisan migrate
8. php artisan serve
 
Autor: Juan Carlos Quispe cusihuaman

## Datos de prueba
Comando: php artisan migrate:fresh --seed

| Usuario               | Rol             | Contraseña |
|-----------------------|-----------------|------------|
| admin@posta.test      | administrador   | password   |
| medico@posta.test     | personal_medico | password   |
| recepcion@posta.test  | recepcion       | password   |

## Cuentas de prueba (Guía 05)

Todas las cuentas sembradas usan la contraseña `password`:

| Rol | Correo | Contraseña |
|-----|--------|------------|
| Administrador | `admin@posta.test` | `password` |
| Recepción | `recepcion@posta.test` | `password` |
| Médico | `medico@posta.test` | `password` |

## Matriz de permisos por rol (RF03)

| Módulo / Acción | Administrador | Recepción | Médico |
|-----------------|:-------------:|:---------:|:------:|
| Pacientes — ver listado y ficha (`index`, `show`) | Sí | Sí | Sí |
| Pacientes — registrar y editar (`create`, `store`, `edit`, `update`) | Sí | Sí | No (403) |
| Pacientes — eliminar (`destroy`) | Sí | No (403) | No (403) |
| Personal médico — gestión completa | Sí | No (403) | No (403) |
| Usuarios — gestión completa (RF02) | Sí | No (403) | No (403) |