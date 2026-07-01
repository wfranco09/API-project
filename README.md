# 🔐 Laboratorio #4 - API REST con PHP y JWT

Este repositorio contiene la implementación de una **API REST desarrollada en PHP**, la cual incorpora autenticación mediante **JSON Web Token (JWT)** y operaciones CRUD para la gestión de productos utilizando una base de datos MySQL.

## 🎯 Objetivos

- 🔹 Comprender el funcionamiento de una API REST utilizando PHP.
- 🔹 Implementar autenticación segura mediante JSON Web Token (JWT).
- 🔹 Aplicar buenas prácticas de seguridad utilizando `password_hash()` y `password_verify()`.
- 🔹 Implementar operaciones CRUD (Crear, Consultar, Actualizar y Eliminar) protegidas mediante autenticación.
- 🔹 Aplicar validación y sanitización de datos para mejorar la seguridad de la aplicación.
- 🔹 Documentar el desarrollo del proyecto utilizando GitHub y un archivo README.

---

## 📖 Introducción

El presente laboratorio tiene como finalidad desarrollar una **API REST** utilizando PHP puro y MySQL, implementando un sistema de autenticación basado en **JSON Web Token (JWT)** para restringir el acceso a las operaciones del CRUD.

La aplicación permite registrar usuarios, iniciar sesión para obtener un token de autenticación y realizar operaciones sobre la tabla de productos únicamente cuando el usuario posee un token válido.

Además, se aplican buenas prácticas de desarrollo como el uso de consultas preparadas con PDO, validación y sanitización de datos de entrada y manejo adecuado de respuestas HTTP.

---

## 🚀 Funcionalidades

- 🔐 Registro de usuarios.
- 🔑 Inicio de sesión mediante JWT.
- 🛡️ Protección de rutas mediante autenticación.
- 📦 Crear productos.
- 📋 Consultar productos.
- ✏️ Actualizar productos.
- 🗑️ Eliminar productos.
- ✅ Validación y sanitización de datos.
- 🔒 Contraseñas protegidas mediante hash.
- 📡 Respuestas en formato JSON.

---

## 🧱 Arquitectura del proyecto

- 📁 **config/** → Configuración de la aplicación, base de datos y funciones auxiliares.
- 🔐 **src/AuthService.php** → Generación y validación de JSON Web Tokens.
- 📦 **api/products.php** → Contiene toda la lógica del CRUD de productos.
- 🔑 **login.php** → Autenticación del usuario.
- 👤 **register.php** → Registro de nuevos usuarios.
- 🚪 **index.php** → Front Controller encargado de validar el JWT antes de acceder al CRUD.

---

## ⚙️ Requisitos Previos

Para ejecutar este proyecto se requiere:

- PHP 8.2 o superior
- Composer
- XAMPP (Apache y MySQL)
- Base de datos MySQL
- Visual Studio Code
- Postman
- Sistema Operativo Windows

---

## 🌐 Tecnologías utilizadas

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![JWT](https://img.shields.io/badge/JWT-000000?style=for-the-badge&logo=jsonwebtokens&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-885630?style=for-the-badge&logo=composer&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00758F?style=for-the-badge&logo=mysql&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-F37623?style=for-the-badge&logo=xampp&logoColor=white)
![Postman](https://img.shields.io/badge/Postman-FF6C37?style=for-the-badge&logo=postman&logoColor=white)

---

## 🔑 Flujo de autenticación

1. El usuario se registra utilizando **register.php**.
2. La contraseña se almacena utilizando **password_hash()**.
3. El usuario inicia sesión mediante **login.php**.
4. El sistema valida la contraseña utilizando **password_verify()**.
5. Si las credenciales son correctas, se genera un **JWT**.
6. El cliente envía el token en el encabezado:

```
Authorization: Bearer TOKEN
```

7. **index.php** valida el token antes de permitir el acceso al CRUD.

---

## 📌 Endpoints disponibles

| Método | Endpoint | Descripción |
|---------|----------|-------------|
| POST | `/register.php` | Registrar usuario |
| POST | `/login.php` | Iniciar sesión |
| GET | `/index.php` | Obtener productos |
| POST | `/index.php` | Crear producto |
| PUT | `/index.php` | Actualizar producto |
| DELETE | `/index.php` | Eliminar producto |

---

## 🔒 Seguridad implementada

- Autenticación mediante JWT.
- Contraseñas encriptadas utilizando `password_hash()`.
- Validación mediante `password_verify()`.
- Consultas preparadas con PDO.
- Validación de datos.
- Sanitización de entradas mediante funciones auxiliares (`helpers.php`).
- Manejo de errores utilizando códigos HTTP.

---

## 👨‍💻 Autor

**Winstron Franco** <br>
**Joseph Córdoba**<br>
1GS131 - Desarrollo de Software VII 
Universidad Tecnológica de Panamá  

📧 **Email:** winston.franco@utp.ac.pa<br>
📧 **Email:** winstonfranco56@gmail.com<br>
🌐 **GitHub:** https://github.com/wfranco09<br>

**Instructor del Laboratorio::** Ing. Irina Fong

## Fecha de Ejecución del Laboratorio
28 de junio 2026
