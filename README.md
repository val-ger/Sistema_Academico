# 🏫 Sistema de Gestión Académica - ISMEM

Sistema web desarrollado para el **Instituto María Elena Moyano (ISMEM)**, diseñado para centralizar y optimizar los procesos de control escolar, registros docentes y gestión de matrículas.

---

## 📊 Módulos del Sistema

* **Panel de Control (Dashboard):** Visualización general con acceso rápido a todas las áreas mediante una interfaz moderna y responsiva.
* **Gestión de Estudiantes:** Registro completo de alumnos, visualización en tablas dinámicas y control de datos personales.
* **Plana Docente:** Módulo para la administración de profesores, incluyendo DNI, especialidad y contacto.
* **Gestión de Carreras:** Administración de la oferta académica y cursos disponibles.
* **Control de Matrículas:** Sistema de vinculación alumno-curso mediante relaciones de base de datos (`INNER JOIN`), mostrando información en tiempo real.

---

## 🛠️ Stack Tecnológico

* **Lenguaje:** PHP 8.x
* **Base de Datos:** MySQL (Motor InnoDB para integridad referencial).
* **Diseño:** Bootstrap 5.3, Bootstrap Icons y Google Fonts (Poppins).
* **Arquitectura:** Basado en el patrón Modelo-Vista-Controlador (MVC) simplificado para alta legibilidad.

---

## ⚙️ Requisitos e Instalación

1.  **Entorno:** Servidor local como XAMPP, WAMP o Laragon.
2.  **Base de Datos:** * Crear una base de datos llamada `bd_academico`.
    * Importar las tablas (Estudiantes, Docentes, Cursos, Matrículas) desde el gestor SQL.
3.  **Configuración:** Verificar las credenciales en `config/Conexion.php`.
4.  **Acceso:** Colocar la carpeta en `htdocs` y acceder vía `http://localhost/nombre_de_tu_carpeta/`.

---

## 🔒 Seguridad Implementada

* **Control de Sesiones:** Protección de rutas mediante `session_start()` para evitar accesos no autorizados.
* **Consultas Seguras:** Uso de PDO (PHP Data Objects) con sentencias preparadas para prevenir ataques de Inyección SQL.
* **Integridad de Datos:** Uso de llaves foráneas (`Foreign Keys`) para asegurar que no existan matrículas sin alumnos o cursos válidos.

---

## 📁 Estructura del Proyecto
- `/assets`: Imágenes, logos y estilos CSS.
- `/config`: Conexión a la base de datos (PDO).
- `/controllers`: Lógica de control para insertar y cerrar sesión.
- `/models`: Clases y consultas SQL (Estudiante, Docente, Matricula).
- `/views`: Páginas del sistema (Dashboard, Listados, Formularios).

---


## 👨‍💻 Autor
**Estudiante de Computación e Informática - ISMEM 2026**