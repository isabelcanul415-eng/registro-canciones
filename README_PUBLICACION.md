# Registro de Canciones — guía de instalación

Proyecto académico desarrollado con Laravel 9, PHP, MySQL y Bootstrap.

## Requisitos
- PHP 8.0 o superior y extensiones requeridas por Laravel.
- Composer.
- MySQL o MariaDB.

## Instalación local
1. Descomprime el ZIP y abre la carpeta `registro-canciones` en Visual Studio Code.
2. En una terminal ejecuta `composer install`.
3. Copia `.env.example` como `.env`.
4. Genera la clave con `php artisan key:generate`.
5. Crea en MySQL una base de datos llamada `musica_cleu` (o cambia el nombre en `.env`).
6. Configura `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env` con los datos de TU computadora/servidor.
7. Ejecuta `php artisan migrate`.
8. Ejecuta `php artisan serve` y abre `http://127.0.0.1:8000`.

## Orden recomendado de uso
1. Registra artistas.
2. Registra álbumes y asigna cada álbum a un artista.
3. Registra canciones y selecciona el artista y un álbum que pertenezca a ese artista.

## Módulos
- Canciones: alta, consulta, búsqueda, detalle, edición y eliminación.
- Artistas: alta, consulta, búsqueda, edición y eliminación protegida si tiene álbumes/canciones.
- Álbumes: alta, consulta, búsqueda, edición y eliminación protegida si tiene canciones.
- Validación de campos y relaciones mediante Laravel.

## Publicación
No subas el archivo `.env` ni compartas claves, contraseñas o credenciales de MySQL. En el hosting crea una base de datos y configura las variables de entorno desde el panel del proveedor. El dominio público se obtiene después de completar el despliegue; `127.0.0.1` no es una URL pública.
