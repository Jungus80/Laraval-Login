# 🔐 Laravel MVC Login - Laboratorio #2

<p align="center">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

<p align="center">
    <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
    <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
    <img src="https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
    <img src="https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap">
</p>

## 📋 Tabla de Contenidos

- [Introducción](#introducción)
- [Requisitos Previos](#requisitos-previos)
- [Instalación y Configuración](#instalación-y-configuración)
- [Arquitectura MVC](#arquitectura-mvc)
- [Resultados del Laboratorio](#resultados-del-laboratorio)
- [Base de Datos](#base-de-datos)
- [Dificultades y Soluciones](#dificultades-y-soluciones)
- [Referencias](#referencias)
- [Desarrollador](#desarrollador)

## 🎯 Introducción

Este repositorio contiene la implementación del **Laboratorio #2 - Implementación del Login en Laravel** como parte del curso de Ingeniería Web en la Universidad Tecnológica de Panamá. El proyecto demuestra la implementación del patrón **Modelo-Vista-Controlador (MVC)** utilizando el framework Laravel para crear un sistema completo de autenticación de usuarios.

### Objetivo del Laboratorio
Desarrollar un sistema de login funcional utilizando Laravel que permita:
- Registro de nuevos usuarios
- Autenticación de usuarios existentes
- Protección de rutas mediante middleware
- Implementación del patrón MVC

### Arquitectura MVC en Laravel

**🏗️ Modelo (Model)**: Representa la lógica de datos y las reglas de negocio.
- **Ubicación**: `app/Models/`
- **Función**: Gestiona la interacción con la base de datos, define relaciones y validaciones
- **Ejemplo**: `User.php` maneja los datos de usuarios

**👁️ Vista (View)**: Se encarga de la presentación y la interfaz de usuario.
- **Ubicación**: `resources/views/`
- **Función**: Renderiza HTML dinámico utilizando Blade Templates
- **Ejemplo**: `login.blade.php`, `register.blade.php`, `home.blade.php`

**🎮 Controlador (Controller)**: Gestiona la lógica de la aplicación y coordina Modelos y Vistas.
- **Ubicación**: `app/Http/Controllers/`
- **Función**: Procesa requests HTTP, interactúa con modelos y devuelve vistas
- **Ejemplo**: `LoginController.php`, `RegisterController.php`, `HomeController.php`

**🛣️ Rutas (Routes)**: Definen los endpoints de la aplicación.
- **Ubicación**: `routes/web.php`
- **Función**: Mapean URLs a controladores específicos

## 📋 Requisitos Previos

### 🔧 Prerrequisitos del Sistema

| Tecnología | Versión Requerida | Icono |
|------------|-------------------|-------|
| **PHP** | 8.0 o superior | ![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white) |
| **Composer** | Última versión estable | ![Composer](https://img.shields.io/badge/Composer-885630?style=flat&logo=composer&logoColor=white) |
| **Laravel** | 9.x o superior | ![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat&logo=laravel&logoColor=white) |
| **Apache/Nginx** | Cualquier versión estable | ![Apache](https://img.shields.io/badge/Apache-D22128?style=flat&logo=apache&logoColor=white) |
| **MySQL/MariaDB** | 5.7+ / 10.3+ | ![MySQL](https://img.shields.io/badge/MySQL-005C84?style=flat&logo=mysql&logoColor=white) |
| **Node.js** | 16.x o superior | ![Node.js](https://img.shields.io/badge/Node.js-339933?style=flat&logo=nodedotjs&logoColor=white) |
| **NPM** | 8.x o superior | ![NPM](https://img.shields.io/badge/NPM-CB3837?style=flat&logo=npm&logoColor=white) |

### 🖥️ Entorno de Desarrollo

**Sistema Operativo**: Compatible con Windows, macOS, Linux  
**Editor Recomendado**: Visual Studio Code  
**Servidor Local**: XAMPP, WampServer, Laragon o Herd  

## ⚙️ Instalación y Configuración

### 1. Clonación del Repositorio
```bash
git clone https://github.com/Jungus80/Laraval-Login.git
cd Laraval-Login
```

### 2. Instalación de Dependencias PHP
```bash
composer install
```

### 3. Configuración del Archivo de Entorno
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configuración de Base de Datos
Editar el archivo `.env` con la configuración de la base de datos:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3308
DB_DATABASE=dbmysql
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Instalación del Paquete de Autenticación Laravel UI
```bash
composer require laravel/ui
php artisan ui bootstrap --auth
```

### 6. Instalación de Dependencias Frontend
```bash
npm install && npm run dev
```

### 7. Migraciones de Base de Datos
```bash
php artisan migrate
```

### 8. Iniciar el Servidor de Desarrollo
```bash
php artisan serve
```

## 🎨 Resultados del Laboratorio

### Pantalla de Bienvenida
La página principal muestra opciones de login y registro para usuarios nuevos y existentes.

### Sistema de Registro
Formulario completo de registro con validación de datos:
- Nombre completo
- Dirección de correo electrónico
- Contraseña con confirmación
- Validación en tiempo real

### Sistema de Login
Interfaz de autenticación con:
- Campo de email
- Campo de contraseña
- Opción "Recordarme"
- Enlace de recuperación de contraseña

### Dashboard Protegido
Área privada accesible solo para usuarios autenticados, mostrando:
- Mensaje de bienvenida personalizado
- Información del usuario logueado
- Opciones de navegación segura

## 🗄️ Base de Datos

### Configuración de la Base de Datos

**Motor**: MySQL  
**Puerto**: 3308  
**Base de Datos**: `dbmysql`  
**Charset**: utf8mb4  
**Collation**: utf8mb4_unicode_ci  

### Migraciones Utilizadas

#### Tabla de Usuarios (`users`)
```sql
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->rememberToken();
    $table->timestamps();
});
```

#### Comandos de Migración Ejecutados
```bash
# Ejecutar migraciones
php artisan migrate

# Verificar estado de migraciones
php artisan migrate:status

# Rollback si es necesario
php artisan migrate:rollback
```

### 💾 Respaldo de Base de Datos

Para generar un respaldo de la base de datos:
```bash
mysqldump -u root -p dbmysql > database_backup.sql
```

## 🚧 Dificultades y Soluciones

### 1. **Error de Conexión a Base de Datos**
**Problema**: Error al conectar con MySQL en puerto 3308  
**Solución**: Verificar que el servicio MySQL esté ejecutándose y configurar correctamente el puerto en el archivo `.env`

### 2. **Problema con Laravel UI**
**Problema**: Comando `php artisan ui bootstrap --auth` no reconocido  
**Solución**: Instalar primero el paquete con `composer require laravel/ui`

### 3. **Errores de Compilación de Assets**
**Problema**: `npm run dev` falla al compilar  
**Solución**: Limpiar cache de npm y reinstalar dependencias:
```bash
npm cache clean --force
rm -rf node_modules package-lock.json
npm install
npm run dev
```

### 4. **Error de Clave de Aplicación**
**Problema**: "No application encryption key has been specified"  
**Solución**: Generar nueva clave de aplicación con `php artisan key:generate`

### 5. **Problemas de Permisos en Storage**
**Problema**: Errores de escritura en directorio storage  
**Solución**: Configurar permisos correctos:
```bash
chmod -R 775 storage bootstrap/cache
```

## 📚 Referencias

1. **Documentación Oficial de Laravel**  
   [https://laravel.com/docs/9.x](https://laravel.com/docs/9.x)  
   *Guía completa sobre instalación, configuración y características de Laravel*

2. **Laravel Authentication Documentation**  
   [https://laravel.com/docs/9.x/authentication](https://laravel.com/docs/9.x/authentication)  
   *Documentación específica sobre sistemas de autenticación en Laravel*

3. **Tutorial de Laravel UI**  
   [https://github.com/laravel/ui](https://github.com/laravel/ui)  
   *Repositorio oficial y guía de implementación de Laravel UI*

4. **Patrón MVC en Laravel - Guía Práctica**  
   [https://laravel.com/docs/9.x/structure](https://laravel.com/docs/9.x/structure)  
   *Explicación detallada de la estructura MVC en Laravel*

5. **Bootstrap Documentation**  
   [https://getbootstrap.com/docs/5.0/getting-started/introduction/](https://getbootstrap.com/docs/5.0/getting-started/introduction/)  
   *Documentación para la implementación de estilos con Bootstrap*

---

## 👨‍💻 Desarrollador

<div align="center">

### 🎓 Información del Estudiante

**Este laboratorio ha sido desarrollado por el estudiante de la Universidad Tecnológica de Panamá:**

| Campo | Información |
|-------|-------------|
| **Nombre** | Jabneel González |
| **Correo** | jabneelgonzalez21@gmail.com |
| **Curso** | Programación |
| **Contacto** | 6128-5835 |
| **Especialidad** | Desarrollador Backend |
| **Instructor del Laboratorio** | Ing. Irina Fong |

### 📅 Información del Laboratorio

**Fecha de Ejecución**: 28 de Septiembre de 2025  
**Fecha de Entrega**: 29 de Septiembre de 2025  
**Semestre**: II Semestre 2025

---

<p align="center">
    <img src="https://img.shields.io/badge/Universidad_Tecnológica_de_Panamá-0066CC?style=for-the-badge&logoColor=white" alt="UTP">
</p>

<p align="center">
    <strong>Facultad de Ingeniería Eléctrica</strong><br>
    <strong>Campus Victor Levis Sasso</strong><br>
    <strong>Ingeniería Web - Módulo I: Introducción a la Ingeniería Web</strong>
</p>

</div>
