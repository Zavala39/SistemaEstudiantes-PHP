# Sistema de Gestión de Estudiantes — PHP

**Alumno:** Mario Alberto Zavala Gonzalez  
**Docente:** Gustavo Alfredo Valdez Gonzalez  
**Materia:** Programación Orientada a Objetos (B) (2026-2)
**Fecha:** Junio 2026

---

## Descripción

Aplicación desarrollada en PHP que implementa los conceptos de Programación Orientada a Objetos (POO):

- Declaración de clases con atributos privados
- Constructores con parámetros
- Métodos getters, setters y de negocio
- Instanciación de objetos
- Encapsulamiento

## Clases del proyecto

| Clase | Descripción |
|-------|-------------|
| `Estudiante` | Representa a un estudiante con sus datos personales y promedio |
| `GestorEstudiantes` | Administra la lista de estudiantes (agregar, buscar, eliminar) |
| `index.php` | Programa principal que demuestra el uso de todas las clases |

## Estructura del proyecto

```
/
├── Estudiante.php          # Clase principal del estudiante
├── GestorEstudiantes.php   # Clase gestora de la colección
├── index.php               # Programa principal
└── README.md               # Este archivo
```

## Cómo ejecutar

### Con VS Code + extensión PHP
1. Instalar la extensión **PHP Debug** de Xdebug en VS Code
2. Abrir la carpeta del proyecto en VS Code
3. Abrir terminal integrada (`Ctrl + ñ`)
4. Ejecutar: `php index.php`

### Requisitos
- PHP 8.0 o superior instalado en el sistema

## Conceptos aplicados

- **Clases:** `Estudiante` y `GestorEstudiantes`
- **Constructor:** `__construct()` con parámetros tipados
- **Encapsulamiento:** atributos `private`, acceso mediante métodos públicos
- **Métodos de negocio:** `estaAprobado()`, `calcularPromedioGeneral()`
- **Tipo de retorno:** uso de tipos (`string`, `int`, `float`, `bool`, `void`, `?Estudiante`)
