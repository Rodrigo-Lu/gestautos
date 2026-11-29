# Publicar Gestautos en Render y TiDB Cloud

## Datos comprobados del proyecto

- El repositorio remoto ya está configurado en GitHub.
- El proyecto usa Laravel 13.32 y `composer.json` requiere PHP 8.3.
- El proyecto compila CSS y JavaScript con Vite.
- Laravel ya admite `MYSQL_ATTR_SSL_CA` para la conexión MySQL con TLS.
- Las fotos, archivos PDF y otros documentos se guardan actualmente en el disco local `public`.

## 1. Subir la configuración de Docker a GitHub

Después de revisar estos cambios, subí el `Dockerfile`, `.dockerignore`, `docker/` y este archivo al branch `main`. No subas `.env` ni pegues sus claves en GitHub.

## 2. Crear TiDB Cloud Starter

1. Crea una instancia Starter compatible con MySQL.
2. En la consola de TiDB, abre **Connect** y guarda el host, puerto, base de datos, usuario y contraseña.
3. Usa el puerto `4000`. El usuario de Starter suele incluir el prefijo de la instancia, por ejemplo `prefijo.root`; copia el valor que muestre TiDB.
4. TiDB Starter requiere TLS para las conexiones públicas. La imagen Docker incluye el almacén de certificados del sistema.

## 3. Crear el servicio en Render

1. En Render, elige **New > Web Service** y conecta el repositorio de GitHub.
2. Selecciona el branch `main` y el runtime **Docker**. El Dockerfile está en la raíz.
3. Selecciona el plan **Free** y configura `APP_KEY` y las variables de abajo en **Environment**.
4. Configura el health check como `/up`.
5. Usa el comando de inicio predeterminado de la imagen.

Variables de entorno:

| Variable | Valor |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Una clave Laravel estable, generada una sola vez con `php artisan key:generate --show` |
| `APP_URL` | La dirección `https://...onrender.com` que Render asigne al servicio |
| `LOG_LEVEL` | `warning` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | Host de la instancia TiDB |
| `DB_PORT` | `4000` |
| `DB_DATABASE` | Nombre de la base de datos en TiDB |
| `DB_USERNAME` | Usuario completo que entrega TiDB, con su prefijo |
| `DB_PASSWORD` | Contraseña de la base de datos |
| `MYSQL_ATTR_SSL_CA` | `/etc/ssl/certs/ca-certificates.crt` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |
| `FILESYSTEM_DISK` | `local` |

El contenedor ejecuta `php artisan migrate --force` al iniciar. Asegúrate de que las credenciales de TiDB estén cargadas antes del primer despliegue.

## 4. Carga inicial y persistencia de archivos

Las migraciones crean las tablas vacías; no copian automáticamente los vehículos, ventas ni clientes de la base local. Antes de importar datos, conserva un respaldo y quita cualquier dato personal que no quieras publicar.

No cargues todavía fotos ni PDF reales. El servicio gratuito de Render tiene disco efímero y no admite discos persistentes; las imágenes y los PDF guardados localmente se pueden perder al reiniciar, suspender o volver a desplegar la app. Antes de usar el catálogo con fotos reales, hay que configurar almacenamiento de objetos S3 compatible y migrar el disco `public` a ese almacenamiento. No uses el disco local como almacenamiento permanente.

El plan gratuito de Render también suspende el servicio tras 15 minutos sin tráfico; la primera visita posterior puede tardar cerca de un minuto.

## 5. Comprobar la publicación

Cuando termine el despliegue, abre la URL asignada por Render. Comprueba la página pública, el inicio de sesión, el catálogo y una carga de prueba sin datos personales. Revisa también los registros de Render si el primer despliegue falla.
