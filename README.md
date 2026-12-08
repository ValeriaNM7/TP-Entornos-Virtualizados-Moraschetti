# Registro de Producción de Huevos

Sistema web para registrar, consultar y realizar el seguimiento de la producción diaria de huevos en un establecimiento avícola.

## Requisitos previos

Para ejecutar el proyecto se necesita:

- Una computadora con Windows, Linux o macOS.
- Docker Desktop instalado y funcionando.
- Docker Compose, incluido en Docker Desktop.

## Instalación y ejecución

### 1. Descargar el proyecto

Ingresar al repositorio de GitHub y seleccionar **Code → Download ZIP**.

Descomprimir el archivo descargado en una carpeta de la computadora.

### 2. Configurar las variables de entorno

En la carpeta principal del proyecto se encuentra el archivo `.env.example`.

Crear una copia de ese archivo y cambiarle el nombre a `.env`.

Abrir el archivo `.env` y configurar las contraseñas:

```dotenv
MYSQL_ROOT_PASSWORD=CAMBIAR_CLAVE_ROOT
MYSQL_DATABASE=produccion_huevos
MYSQL_USER=app_huevos
MYSQL_PASSWORD=CAMBIAR_CLAVE_APP
```

Las contraseñas deben ser definidas por quien instala el proyecto.

### 3. Construir e iniciar los servicios

Abrir una terminal en la carpeta principal del proyecto, donde se encuentra el archivo `compose.yaml`, y ejecutar el siguiente comando:

```bash
docker compose up -d --build
```

Docker construirá la imagen de la aplicación e iniciará los contenedores necesarios para su funcionamiento.

### 4. Acceder a la aplicación

Una vez iniciados los servicios, abrir el navegador y acceder a la siguiente dirección:

http://localhost:8080

La aplicación estará disponible mientras los servicios de Docker permanezcan en ejecución.

## Detener y reiniciar la aplicación

Para detener los contenedores sin eliminar los datos almacenados:

```bash
docker compose stop
```

Para volver a iniciar los contenedores detenidos:

```bash
docker compose start
```
