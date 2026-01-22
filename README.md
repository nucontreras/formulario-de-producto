# Sistema de Registro de productos

Sistema web para el **registro de productos**, desarrollado con validaciones robustas tanto en **frontend (JavaScript)** como en **backend (PHP)**, con el objetivo de garantizar la integridad, consistencia y seguridad de los datos ingresados por el usuario.

El proyecto está pensado como una base sólida y extensible, donde actualmente los datos se manejan de forma simple, pero con una arquitectura preparada para evolucionar hacia un esquema con **base de datos relacional**.

<a id="F1"></a>
<div align="center">
  <img src="images/formulario.jpg" alt="flips">
  <br>
  <i>Figura 1 : Formulario de Registro de Productos.</i>
</div>

---

## Tabla de contenidos

- [Sistema de Registro de productos](#sistema-de-registro-de-productos)
  - [Tabla de contenidos](#tabla-de-contenidos)
  - [Descripción General](#descripción-general)
  - [Arquitectura y Seguridad](#arquitectura-y-seguridad)
  - [Modelo de Datos](#modelo-de-datos)
  - [Estructura de Carpetas](#estructura-de-carpetas)
    - [Ventajas de esta distribución](#ventajas-de-esta-distribución)
  - [Validaciones del Formulario](#validaciones-del-formulario)
    - [1. Código del Producto](#1-código-del-producto)
    - [2. Nombre del Producto](#2-nombre-del-producto)
    - [3. Precio del Producto](#3-precio-del-producto)
    - [4. Material del Producto](#4-material-del-producto)
    - [5. Bodega](#5-bodega)
    - [6. Sucursal](#6-sucursal)
    - [7. Moneda](#7-moneda)
    - [8. Descripción del Producto](#8-descripción-del-producto)
  - [Posibles Mejoras](#posibles-mejoras)
  - [Instalación y Ejecución](#instalación-y-ejecución)
    - [Requisitos Previos](#requisitos-previos)
    - [Tecnologías y Versiones Utilizadas](#tecnologías-y-versiones-utilizadas)
    - [Pasos de Instalación](#pasos-de-instalación)
    - [Acceso a la Aplicación](#acceso-a-la-aplicación)
    - [Configuración de la Base de Datos](#configuración-de-la-base-de-datos)
    - [Detener la Aplicación](#detener-la-aplicación)
    - [Notas Importantes](#notas-importantes)

---

## Descripción General

Este sistema permite registrar productos mediante un formulario web que aplica **validaciones personalizadas**, mostrando mensajes claros al usuario en caso de errores.

El enfoque principal es asegurar que **ninguna validación crítica dependa exclusivamente del frontend**, evitando manipulaciones del lado del cliente y reforzando la seguridad mediante comprobaciones adicionales en el backend.

---

## Arquitectura y Seguridad

- **Frontend (JavaScript)**
  - Validaciones en tiempo real.
  - Uso de expresiones regulares (regex).
  - Mensajes de error personalizados mediante `alert()`.

- **Backend (PHP)**
  - Revalidación completa de los datos recibidos.
  - Verificación de unicidad del código de producto.
  - Protección frente a envíos maliciosos o bypass de JavaScript.

Este doble nivel de validación garantiza que los datos sean confiables incluso si el usuario desactiva JavaScript o modifica el formulario manualmente.

---

## Modelo de Datos

Actualmente:

- Los **materiales del producto** están definidos y descritos en el frontend.
- Los materiales seleccionados se almacenan como una **cadena de texto separada por comas**, por ejemplo:

  ``` bash
  Madera, Metal, Vidrio
  ```

Evolución futura:

- El sistema está preparado para incorporar una **base de datos relacional**, donde:
  - Los productos se almacenen en una tabla principal.
  - Los materiales se manejen en una tabla independiente.
  - Se utilicen relaciones (muchos a muchos) mediante tablas intermedias.

Este enfoque permitiría mayor escalabilidad, normalización de datos y consultas más complejas.

---

## Estructura de Carpetas

``` bash
producto/
├── backend/
│   ├── controllers/
│   │   └── productoController.php
│   ├── helpers/
│   │   └── response.php
│   ├── repositories/
│   │   ├── bodegaRepository.php
│   │   ├── monedaRepository.php
│   │   ├── productoRepository.php
│   │   └── sucursalRepository.php
│   ├── validators/
│   │   └── productoValidator.php
│   ├── api.php
│   └── db.php
│
├── docker/
│   └── web/
│       └── Dockerfile
│
├── frontend/
│   ├── css/
│   │   └── styles.css
│   ├── js/
│   │   ├── api.js
│   │   ├── script.js
│   │   └── validations.js
│   └── index.html
│
├── images/
│   └── formulario.jpg
│
├── sql/
│   ├── 01_schema.sql
│   └── 02_seed.sql
│
├── docker-compose.yml
├── LEEME.txt
└── README.md

```


### Ventajas de esta distribución

- Separación clara de responsabilidades (frontend / backend).
- Código más mantenible y escalable.
- Facilita futuras migraciones a frameworks o arquitecturas MVC.
- Mejora la legibilidad del proyecto para otros desarrolladores.

---

## Validaciones del Formulario

### 1. Código del Producto

- **Obligatorio** (validación JavaScript).
- **Formato**:
  - Debe contener al menos una letra y un número.
  - No se permiten otros caracteres.
- **Longitud**: entre 5 y 15 caracteres.
- **Unicidad**: no puede repetirse.
- **Regex**: utilizada para validar el formato.

**Errores personalizados**:
- `ALERT("El código del producto no puede estar en blanco.")`
- `ALERT("El código del producto debe contener letras y números")`
- `ALERT("El código del producto debe tener entre 5 y 15 caracteres.")`
- `ALERT("El código del producto ya está registrado.")`

---

### 2. Nombre del Producto

- **Obligatorio**.
- **Longitud**: entre 2 y 50 caracteres.
- Debe ser claro y descriptivo.

**Errores personalizados**:
- `ALERT("El nombre del producto no puede estar en blanco.")`
- `ALERT("El nombre del producto debe tener entre 2 y 50 caracteres.")`

---

### 3. Precio del Producto

- **Obligatorio**.
- **Formato**:
  - Número positivo.
  - Hasta dos decimales (ej. `19.99`).
- **Regex** para validación.

**Errores personalizados**:
- `ALERT("El precio del producto no puede estar en blanco.")`
- `ALERT("El precio del producto debe ser un número positivo con hasta dos decimales.")`

---

### 4. Material del Producto

- **Obligatorio**.
- Se deben seleccionar **al menos dos materiales** mediante checkboxes.

**Error personalizado**:
- `ALERT("Debe seleccionar al menos dos materiales para el producto.")`

---

### 5. Bodega

- **Obligatorio**.
- Opciones cargadas automáticamente.
- Primera opción vacía.

**Error personalizado**:
- `ALERT("Debe seleccionar una bodega.")`

---

### 6. Sucursal

- **Condicional**:
  - Se carga dinámicamente según la bodega seleccionada.
- Primera opción vacía.

**Error personalizado**:
- `ALERT("Debe seleccionar una sucursal para la bodega seleccionada.")`

---

### 7. Moneda

- **Obligatorio**.
- Opciones cargadas automáticamente.
- Primera opción vacía.

**Error personalizado**:
- `ALERT("Debe seleccionar una moneda para el producto.")`

---

### 8. Descripción del Producto

- **Obligatoria**.
- **Longitud**: entre 10 y 1000 caracteres.
- Permite cualquier carácter, incluidos espacios y saltos de línea.

**Errores personalizados**:
- `ALERT("La descripción del producto no puede estar en blanco.")`
- `ALERT("La descripción del producto debe tener entre 10 y 1000 caracteres.")`

---

## Posibles Mejoras

- Integración con base de datos relacional (MySQL o PostgreSQL).
- Uso de prepared statements.
- Implementación de arquitectura MVC.
- Reemplazo de `alert()` por mensajes inline o modales.
- Validaciones asíncronas (AJAX) para unicidad de código.
- Tests automatizados de validaciones backend.


## Instalación y Ejecución
### Requisitos Previos

Antes de instalar y ejecutar el proyecto, es necesario contar con:

- Docker
- Docker Compose
- Un navegador web moderno (Chrome, Firefox, Edge, etc.)

No es necesario instalar PHP ni PostgreSQL localmente, ya que ambos servicios
se ejecutan dentro de contenedores Docker.

Por simplicidad, se recomienda descargar e instalar Docker Desktop desde su página oficial: 
https://www.docker.com/products/docker-desktop/.


### Tecnologías y Versiones Utilizadas

Backend:
- PHP 8.2
  Imagen utilizada: php:8.2-apache

Base de datos:
- PostgreSQL 15
  Imagen utilizada: postgres:15

Frontend:
- HTML5
- CSS3
- JavaScript (Vanilla JS)

Infraestructura:
- Docker
- Docker Compose (versión de archivo 3.8)


### Pasos de Instalación

1. Clonar o copiar el proyecto en tu máquina local.

2. Abrir una terminal y posicionarse en la raíz del proyecto
   (donde se encuentra el archivo ```docker-compose.yml```).

3. Construir e iniciar los contenedores ejecutando:

   ``` bash 
   docker-compose up --build
   ```

   Este comando:
   - Descarga las imágenes necesarias
   - Construye el contenedor del backend con PHP 8.2
   - Inicia la base de datos PostgreSQL
   - Ejecuta automáticamente los scripts SQL iniciales

4. Esperar a que Docker termine de levantar todos los servicios.


### Acceso a la Aplicación

Una vez levantados los contenedores, la aplicación estará disponible en:

```http://localhost:8080```


### Configuración de la Base de Datos

La base de datos se crea automáticamente con los siguientes parámetros:

- Motor: PostgreSQL
- Versión: 15
- Nombre de la base de datos: productos
- Usuario: postgres
- Contraseña: postgres

Los datos se almacenan en un volumen Docker, por lo que se conservan
aunque los contenedores se detengan.


### Detener la Aplicación

Para detener los contenedores, presiona:

```CTRL + C```

O bien, desde otra terminal:

``` bash 
docker-compose down
```

### Notas Importantes

- El puerto ```8080``` del host está mapeado al puerto 80 del contenedor web.
- Si el puerto ```8080``` está en uso, puede modificarse en el archivo
  docker-compose.yml.
- Los cambios en el frontend o backend se reflejan automáticamente gracias
  a los volúmenes montados.
- Si se desea reiniciar completamente la base de datos, se debe eliminar
  el volumen Docker asociado (pgdata).