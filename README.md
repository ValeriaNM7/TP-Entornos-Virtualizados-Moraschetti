
# Registro de Producción de Huevos

Sistema web para registrar, consultar y realizar el seguimiento de la producción diaria de huevos en un establecimiento avícola.

El proyecto fue desarrollado como Trabajo Práctico Integrador de la asignatura **Entornos Virtualizados**, utilizando Docker para facilitar su instalación y ejecución en distintos equipos.

## Tecnologías utilizadas

- **PHP 8.2:** desarrollo de la aplicación web.
- **Apache:** servidor web.
- **MySQL 8.4:** almacenamiento de los registros de producción.
- **Docker:** creación y ejecución de los contenedores.
- **Docker Compose:** configuración y administración de los servicios.

## Funcionalidades

- Registrar la producción diaria de huevos.
- Consultar el historial de producción.
- Editar registros existentes.
- Eliminar registros.
- Visualizar indicadores y estadísticas de producción.

## Requisitos previos

Para ejecutar el proyecto se necesita:

- Una computadora con Windows, Linux o macOS.
- Docker Desktop instalado y funcionando.
- Docker Compose, incluido en Docker Desktop.

## Instalación y ejecución

### 1. Descargar el proyecto

Descargar el repositorio desde GitHub mediante la opción **Code → Download ZIP**.

Descomprimir el archivo descargado en una carpeta de la computadora.

### 2. Configurar las variables de entorno

En la carpeta principal del proyecto se encuentra el archivo `.env.example`.

Crear una copia de ese archivo y cambiarle el nombre a `.env`.

Abrir el archivo `.env` y completar las contraseñas de acuerdo con las necesidades del entorno:

```dotenv
MYSQL_ROOT_PASSWORD=CAMBIAR_CLAVE_ROOT
MYSQL_DATABASE=produccion_huevos
MYSQL_USER=app_huevos
MYSQL_PASSWORD=CAMBIAR_CLAVE_APP
```

Las contraseñas son configurables. El archivo `.env` contiene datos de configuración privados y no debe publicarse en GitHub.

### 3. Construir e iniciar los servicios

Abrir una terminal en la carpeta principal del proyecto, donde se encuentra el archivo `compose.yaml`, y ejecutar:

```bash
docker compose up -d --build
```

Docker construirá la imagen de la aplicación e iniciará los contenedores correspondientes al servidor web y a la base de datos.

### 4. Acceder a la aplicación

Una vez iniciados los servicios, abrir el navegador y acceder a:

http://localhost:8080

## Arquitectura del proyecto

La aplicación está compuesta por dos servicios principales:

- **web:** ejecuta PHP con Apache y permite acceder a la aplicación desde el puerto 8080 de la computadora.
- **db:** ejecuta MySQL 8.4 y almacena los registros de producción.

Docker Compose crea una red interna para que ambos servicios puedan comunicarse. La aplicación utiliza el nombre `db` para conectarse al servidor MySQL.

El servicio MySQL no publica un puerto hacia la computadora anfitriona, ya que la comunicación con la base de datos se realiza a través de la red interna de Docker.

## Persistencia de datos

Para conservar la información se utiliza un volumen persistente de Docker llamado `datos_mysql`.

Este volumen almacena los datos de MySQL fuera del ciclo de vida de los contenedores. Por eso, al detener y volver a iniciar los servicios, los registros permanecen guardados.

El archivo `database/init.sql` contiene la estructura inicial de la tabla y registros ficticios de demostración correspondientes a registros de Noviembre de 2026.

Este archivo se ejecuta automáticamente cuando MySQL inicializa una base de datos nueva. Si el volumen ya contiene una base de datos, el script no vuelve a ejecutarse automáticamente.

**Importante:** no utilizar `docker compose down -v` si se desea conservar la información, ya que esa opción elimina también los volúmenes.

## Detener y reiniciar el proyecto

Para detener los contenedores sin eliminar los datos:

```bash
docker compose stop
```

Para volver a iniciarlos:

```bash
docker compose start
```

Para detener y eliminar los contenedores y la red, conservando el volumen de datos:

```bash
docker compose down
```

## Estructura del proyecto

```text
TP-Entornos-Virtualizados/
│
├── app/
│   ├── index.php
│   ├── conexion.php
│   ├── guardar.php
│   ├── editar.php
│   ├── actualizar.php
│   ├── eliminar.php
│   └── estilos.css
│
├── database/
│   └── init.sql
│
├── .env.example
├── .gitignore
├── Dockerfile
└── compose.yaml
```

## Objetivo del proyecto

El objetivo es implementar una aplicación web funcional y reproducible mediante contenedores Docker, facilitando su despliegue en diferentes equipos sin necesidad de instalar y configurar manualmente PHP, Apache y MySQL.
