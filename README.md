# Sistema de Gestión de Estudiantes — PHP (v2: Herencia)

**Alumno:** Mario Alberto Zavala Gonzalez
**Docente:** Gustavo Alfredo Valdez Gonzalez
**Materia:** Programación Orientada a Objetos (B) (2026-2)
**Actividad:** Actividad formativa 3 — Herencia
**Fecha:** Julio 2026

---

## Descripción

Extensión del Sistema de Gestión de Estudiantes de la Unidad 2. En esta versión
se aplica **HERENCIA**: se crean dos clases derivadas que extienden a la clase
base `Estudiante`, reutilizan sus atributos y métodos, **sobrescriben** métodos
cuando la regla de negocio cambia y agregan **métodos exclusivos**.

## Jerarquía de clases (herencia)

```
                 ┌────────────────────┐
                 │     Estudiante     │   ← CLASE BASE
                 │────────────────────│
                 │ - nombre           │
                 │ - matricula        │
                 │ - edad             │
                 │ - carrera          │
                 │ - promedio         │
                 │────────────────────│
                 │ + getters/setters  │
                 │ + estaAprobado()   │
                 │ + mostrarInfo()    │
                 └─────────┬──────────┘
                           │  extends (herencia)
            ┌──────────────┴───────────────┐
┌───────────▼───────────┐      ┌───────────▼────────────┐
│   EstudianteBecado    │      │  EstudianteDeportista  │   ← SUBCLASES
│───────────────────────│      │────────────────────────│
│ - porcentajeBeca      │      │ - deporte              │
│ - tipoBeca            │      │ - horasEntrenamiento   │
│───────────────────────│      │────────────────────────│
│ + calcularColegiatura │      │ + esAltoRendimiento()  │
│ + conservaBeca()      │      │ + estaAprobado()  ⟲    │
│ + mostrarInfo()  ⟲    │      │ + mostrarInfo()   ⟲    │
└───────────────────────┘      └────────────────────────┘
                        ⟲ = método sobrescrito (override)
```

## Conceptos de herencia aplicados

| Concepto | Dónde se aplica |
|----------|-----------------|
| Clase base | `Estudiante.php` |
| Clases derivadas (`extends`) | `EstudianteBecado.php`, `EstudianteDeportista.php` |
| Llamada al constructor base | `parent::__construct(...)` en ambas subclases |
| Reutilización de miembros | `getNombre()`, `getPromedio()`, etc. usados desde las subclases |
| Métodos exclusivos | `calcularColegiatura()`, `conservaBeca()`, `esAltoRendimiento()` |
| Sobrescritura (override) | `estaAprobado()` en Deportista; `mostrarInfo()` en ambas (con `parent::mostrarInfo()`) |

## Estructura del proyecto

```
/
├── Estudiante.php            # CLASE BASE
├── EstudianteBecado.php      # SUBCLASE (nueva)
├── EstudianteDeportista.php  # SUBCLASE (nueva)
├── GestorEstudiantes.php     # Clase gestora de la colección
├── index.php                 # Programa principal (demuestra la herencia)
└── README.md                 # Este archivo
```

## Cómo ejecutar

1. Tener PHP 8.0+ instalado (o usar XAMPP/WAMP)
2. Abrir la carpeta del proyecto en VS Code
3. Abrir la terminal integrada (`Ctrl + ñ`)
4. Ejecutar: `php index.php`

## Cómo se subió a GitHub

```bash
git init
git add .
git commit -m "Sistema de gestión de estudiantes v1 (Unidad 2)"
git branch -M main
git remote add origin https://github.com/USUARIO/gestion-estudiantes-php.git
git push -u origin main
git checkout -b herencia
git add .
git commit -m "Agrega herencia: EstudianteBecado y EstudianteDeportista"
git push -u origin herencia
```
