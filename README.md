# Módulo 10 - Ambiente de desarrollo PHP

## Descripción

Proyecto correspondiente al módulo 10 del Diplomado
de Desarrollo de Aplicaciones Web de la UNAM.

El objetivo es configurar un ambiente de desarrollo
mediante Docker, PHP, PostgreSQL, Composer y herramientas
de control de versiones.

## Autor

Diego Alberto Martínez Ruiz

Correo electrónico: diegomaitmo223@gmail.com

## Tecnologías utilizadas

- Windows y WSL2 (Ubuntu)
- Docker y Docker Compose
- PHP 8.5.13
- Apache 2.4.71
- PostgreSQL 18.7
- Composer 2.11.2
- PsySH 0.12.24
- Mailpit
- DBeaver
- Visual Studio Code
- Git 2.53.0
- GitLab
- Git 2.53.0
- GitLab
- GitHub

## Arquitectura del proyecto

| Contenedor | Servicio | Puerto |
|---|---|---|
| webserver | PHP y Apache | 80 |
| postgres-18 | PostgreSQL | 5432 |
| mailpit | SMTP | 1025 |
| mailpit | Interfaz web | 8025 |

Los contenedores se comunican mediante la red mod10-net.

## Instalación y configuración

### 1. Clonar el repositorio

```bash
git clone -b develop https://gitlab.com/diegomartinez-group/modulo10.git
cd modulo10
```

### 2. Configurar las variables de entorno

Crear un archivo .env en la raíz del proyecto:

```dotenv
POSTGRES_PASSWORD=TU_CONTRASENA
```

Este archivo se excluye del control de versiones
mediante .gitignore.

### 3. Iniciar los contenedores

```bash
docker compose up -d
docker compose ps
```

### 4. Instalar las dependencias

```bash
docker exec webserver composer install
```

### 5. Verificar PHP

Acceder desde el navegador a:

http://localhost/info.php

### 6. Verificar PostgreSQL

```bash
docker exec -it postgres-18 psql -U postgres -d postgres
```

Ejecutar:

```sql
SELECT version();
SELECT current_database();
```

### 7. Acceder a Mailpit

http://localhost:8025

### 8. Ejecutar PsySH

```bash
docker exec -it webserver ./vendor/bin/psysh
```

### 9. Detener los contenedores

```bash
docker compose down
```

## Control de versiones

El proyecto utiliza Git, GitLab y GitHub.

La rama principal de trabajo es develop.

Repositorios remotos:

- GitLab (origin): conexión mediante HTTPS.
- GitHub (github): conexión mediante SSH.

## Configuración de seguridad

El servidor Apache utiliza el directorio public
como raíz de los documentos accesibles vía HTTP.

La configuración personalizada se encuentra en:

config/apache/000-default.conf

Esta configuración permite mantener los archivos
internos del proyecto fuera del acceso web,
incluyendo .env, .git y composer.json.

Las pruebas realizadas mediante curl confirmaron
que dichos archivos devuelven HTTP 404, mientras
que info.php devuelve HTTP 200.

## Conclusión

Se configuró un ambiente de desarrollo basado en
contenedores, verificando el funcionamiento de PHP,
PostgreSQL, Composer, PsySH y Mailpit, así como la
integración del repositorio local con GitLab y GitHub
mediante HTTPS y SSH, respectivamente.