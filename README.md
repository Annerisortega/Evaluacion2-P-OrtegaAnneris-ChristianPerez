# Universidad UPTA “FEDERICO BRITO FIGUEROA”
## PNF: INFORMÁTICA T2-S1

## Evaluación 2 – Paradigmas de Programación II (Laravel 12)

### Integrantes 
- **ORTEGA ANNERIS** – C.I: 27.240.845 
- **CHRISTIAN PEREZ** – C.I: 31.704.996

### Enunciado seleccionado  
**Tienda – Gestión de Productos y Categorías**

---

## Descripción del Proyecto

Aplicación web desarrollada en **Laravel 12**, siguiendo el **patrón MVC (Modelo–Vista–Controlador)**.  

El sistema permite la **gestión de categorías y productos**, donde:

- Una categoría puede tener muchos productos (Relación Uno a Muchos)
- Se pueden crear, editar, eliminar y visualizar registros
- Se aplican validaciones en formularios
- Se utiliza protección CSRF
- Se trabaja con base de datos mediante migraciones

---

## Tecnologías Utilizadas

- PHP 8.2 / 8.3
- Laravel 12
- Composer
- Base de datos SQLite
- Blade Templates

---

## Requisitos Previos

Antes de ejecutar el proyecto, se debe tener instalado:

- PHP 8.2 o superior
- Composer
- Laravel 12
- XAMPP si usas mysql
- Git para clonar el repo

---

## Instrucciones para Ejecutar el Proyecto

### 1. Clonar el repositorio

```bash
git clone https://github.com/TUUSUARIO/tienda4.git

php artisan serve ---> para correr ingresar en el navegador la url donde desea navegar ej:  http://127.0.0.1:8000/categorias

