# III-UNIDAD-ISC305

API REST CRUD de personas con Laravel y MySQL, protegida con Sanctum. Práctica de ISC-305 Programación Web.

**Autor:** Olman Fernando Moreno Izaguirre

## Requisitos

- PHP 8.3 o superior (con la extensión `pdo_mysql`)
- Composer 2
- Git
- MySQL activo
- Postman

## Estructura

- `backend/`: API en Laravel 13.
- `postman/`: colección de Postman exportada.

## Configuración de MySQL

Crear la base de datos:

```sql
CREATE DATABASE isc305_unidad3
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Copiar `backend/.env.example` como `backend/.env` y ajustar estas claves con los datos de tu MySQL local (no publicar el `.env`):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=isc305_unidad3
DB_USERNAME=TU_USUARIO_MYSQL
DB_PASSWORD=TU_CLAVE_MYSQL
```

## Instalación y ejecución

Desde la carpeta `backend`:

```
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed --class=UsuarioApiSeeder
php artisan serve
```

La API queda en `http://127.0.0.1:8000`.

## Modelo Persona

| Campo | Tipo | Regla |
|---|---|---|
| id | entero | automático |
| dni | texto | 13 dígitos, único |
| nombre | texto | hasta 100 caracteres |
| fecha_nacimiento | fecha | no puede ser futura |

## Endpoints

Enviar siempre el header `Accept: application/json`. POST y PUT también `Content-Type: application/json`.

| Método | Ruta | Acceso | Respuesta |
|---|---|---|---|
| GET | /api/hola | Público | 200 |
| POST | /api/login | Público (6 por minuto) | 200 / 401 / 422 / 429 |
| GET | /api/me | Con token | 200 / 401 |
| POST | /api/logout | Con token | 200 / 401 |
| GET | /api/personas | Con token | 200 / 401 |
| GET | /api/personas/{id} | Con token | 200 / 401 / 404 |
| POST | /api/personas | Con token | 201 / 401 / 422 |
| PUT | /api/personas/{id} | Con token | 200 / 401 / 404 / 422 |
| DELETE | /api/personas/{id} | Con token | 204 / 401 / 404 |

Ejemplo de cuerpo para POST y PUT de personas:

```json
{
  "dni": "0000000000001",
  "nombre": "Ana López",
  "fecha_nacimiento": "2000-05-15"
}
```

## Seguridad con Sanctum

El login es público y el CRUD de personas exige un token Bearer.

### Usuario de práctica (solo local)

| Campo | Valor |
|---|---|
| username | admin |
| password | 12345678 |

Estas credenciales son solo para pruebas en el entorno local del curso. El seeder `UsuarioApiSeeder` crea la cuenta; repetirlo restablece la contraseña de práctica.

### Uso del token

1. Enviar `POST /api/login` con el body `{"username": "admin", "password": "12345678"}`.
2. Copiar el valor de `access_token` (vigencia de 2 horas).
3. En las peticiones protegidas, enviar el header `Authorization: Bearer TU_TOKEN`.
4. `POST /api/logout` revoca el token usado.

## Pruebas

Probar las rutas con Postman usando los endpoints de la tabla anterior.