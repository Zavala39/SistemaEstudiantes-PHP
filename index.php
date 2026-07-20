<?php

/**
 * ============================================================
 *  Sistema de Gestión de Estudiantes - Programa principal
 * ============================================================
 *  Materia  : Introducción al Desarrollo de Software
 *  Alumno   : Mario Alberto Zavala Gonzalez
 *  Docente  : Gustavo Alfredo Valdez Gonzalez
 *  Fecha    : Junio 2026
 * ============================================================
 *  Este archivo demuestra el uso de:
 *    - Declaración e instanciación de clases
 *    - Constructores con parámetros
 *    - Métodos públicos (getters, setters y de negocio)
 *    - Encapsulamiento con atributos privados
 *    - HERENCIA: subclases EstudianteBecado y
 *      EstudianteDeportista que extienden a Estudiante,
 *      reutilizan sus miembros, sobrescriben métodos y
 *      agregan métodos exclusivos (Actividad de Herencia)
 * ============================================================
 */

// Importamos las clases que vamos a usar
require_once 'Estudiante.php';
require_once 'EstudianteBecado.php';      // Subclase (herencia)
require_once 'EstudianteDeportista.php';  // Subclase (herencia)
require_once 'GestorEstudiantes.php';

echo "\n";
echo "╔══════════════════════════════════════════╗\n";
echo "║   SISTEMA DE GESTIÓN DE ESTUDIANTES      ║\n";
echo "║   Mario Alberto Zavala Gonzalez          ║\n";
echo "╚══════════════════════════════════════════╝\n\n";

// ─────────────────────────────────────────────────────────────
// 1. INSTANCIACIÓN DE OBJETOS
//    Creamos objetos de la clase Estudiante usando el constructor
// ─────────────────────────────────────────────────────────────
echo "─── Registrando estudiantes ───\n\n";

// Cada new Estudiante(...) llama al constructor con los parámetros definidos
$est1 = new Estudiante("Ana García López",    "IDS-001", 20, "Ingeniería en Sistemas", 9.2);
$est2 = new Estudiante("Carlos Martínez Ruiz","IDS-002", 22, "Ingeniería en Sistemas", 6.8);
$est3 = new Estudiante("Sofía Torres Vega",   "IDS-003", 19, "Ingeniería en Software", 8.5);
$est4 = new Estudiante("Luis Hernández Díaz", "IDS-004", 21, "Ingeniería en Sistemas", 5.9);

// ─────────────────────────────────────────────────────────────
// 2. USO DEL GESTOR
//    Creamos el objeto gestor e instanciamos la clase GestorEstudiantes
// ─────────────────────────────────────────────────────────────
$gestor = new GestorEstudiantes();

// Llamamos al método agregarEstudiante() para registrar cada objeto
$gestor->agregarEstudiante($est1);
$gestor->agregarEstudiante($est2);
$gestor->agregarEstudiante($est3);
$gestor->agregarEstudiante($est4);

// ─────────────────────────────────────────────────────────────
// 3. USO DE MÉTODOS
//    Mostramos todos los estudiantes con sus datos
// ─────────────────────────────────────────────────────────────
$gestor->mostrarTodos();

// ─────────────────────────────────────────────────────────────
// 4. BÚSQUEDA POR MATRÍCULA
//    Usamos el método buscarPorMatricula() para encontrar un estudiante
// ─────────────────────────────────────────────────────────────
echo "─── Búsqueda por matrícula ───\n\n";
$encontrado = $gestor->buscarPorMatricula("IDS-002");

if ($encontrado !== null) {
    echo "Estudiante encontrado:\n";
    $encontrado->mostrarInfo();
} else {
    echo "No se encontró el estudiante.\n";
}

// ─────────────────────────────────────────────────────────────
// 5. USO DE SETTER
//    Actualizamos el promedio de un estudiante usando setPromedio()
// ─────────────────────────────────────────────────────────────
echo "\n─── Actualizando promedio de estudiante ───\n\n";
$est4->setPromedio(7.5);
echo "Nuevo promedio de '{$est4->getNombre()}': {$est4->getPromedio()}\n";
echo "¿Está aprobado? " . ($est4->estaAprobado() ? "Sí ✓" : "No ✗") . "\n";

// ─────────────────────────────────────────────────────────────
// 6. ELIMINAR UN ESTUDIANTE
//    Usamos el método eliminarEstudiante()
// ─────────────────────────────────────────────────────────────
echo "\n─── Eliminando un estudiante ───\n\n";
$gestor->eliminarEstudiante("IDS-003");


// ─────────────────────────────────────────────────────────────
// 7. HERENCIA: INSTANCIACIÓN DE LAS SUBCLASES
//    Creamos objetos de las clases DERIVADAS. Cada constructor
//    llama internamente a parent::__construct() para inicializar
//    los atributos heredados de la clase base Estudiante.
// ─────────────────────────────────────────────────────────────
echo "\n═══════════ DEMOSTRACIÓN DE HERENCIA ═══════════\n\n";
echo "─── Registrando estudiantes de las subclases ───\n\n";

$becado     = new EstudianteBecado("María Fernanda Solís", "IDS-005", 20,
                                   "Ingeniería en Software", 9.1, 60.0, "Académica");
$deportista = new EstudianteDeportista("Diego Ramírez Peña", "IDS-006", 21,
                                       "Ingeniería en Sistemas", 6.4, "Futbol", 18);

// El gestor acepta objetos Estudiante; como las subclases
// HEREDAN de Estudiante, también puede administrarlas
// (una subclase "es un" Estudiante).
$gestor->agregarEstudiante($becado);
$gestor->agregarEstudiante($deportista);

// ─────────────────────────────────────────────────────────────
// 8. REUTILIZACIÓN DE MIEMBROS HEREDADOS
//    Llamamos métodos definidos en la CLASE BASE sobre objetos
//    de las SUBCLASES: no fue necesario reescribirlos.
// ─────────────────────────────────────────────────────────────
echo "\n─── Reutilización de métodos heredados de la clase base ───\n\n";
echo "Nombre (heredado)    : " . $becado->getNombre() . "\n";
echo "Matrícula (heredado) : " . $becado->getMatricula() . "\n";
echo "Carrera (heredado)   : " . $deportista->getCarrera() . "\n";
echo "Promedio (heredado)  : " . $deportista->getPromedio() . "\n";

// ─────────────────────────────────────────────────────────────
// 9. MÉTODOS EXCLUSIVOS DE CADA SUBCLASE
//    Estos métodos NO existen en la clase base.
// ─────────────────────────────────────────────────────────────
echo "\n─── Métodos exclusivos de las subclases ───\n\n";
echo "Colegiatura de {$becado->getNombre()} con beca del {$becado->getPorcentajeBeca()}%:\n";
echo "  Colegiatura base: $12,500.00  →  A pagar: $" . number_format($becado->calcularColegiatura(12500), 2) . "\n";
echo "  ¿Conserva la beca (promedio >= 8.5)? " . ($becado->conservaBeca() ? "Sí ✓" : "No ✗") . "\n\n";
echo "{$deportista->getNombre()} practica {$deportista->getDeporte()} ({$deportista->getHorasEntrenamiento()} hrs/semana)\n";
echo "  ¿Es de alto rendimiento? " . ($deportista->esAltoRendimiento() ? "Sí ★" : "No") . "\n";

// ─────────────────────────────────────────────────────────────
// 10. SOBRESCRITURA DE MÉTODOS (OVERRIDE)
//     estaAprobado() se comporta DIFERENTE según la clase:
//     - Clase base Estudiante      : aprueba con promedio >= 7.0
//     - Subclase EstudianteDeportista: aprueba con promedio >= 6.0
// ─────────────────────────────────────────────────────────────
echo "\n─── Sobrescritura del método estaAprobado() ───\n\n";
$comparacion = new Estudiante("Alumno Regular", "IDS-000", 20, "Ing. en Sistemas", 6.4);
echo "Con el MISMO promedio (6.4):\n";
echo "  Estudiante (clase base)        → " . ($comparacion->estaAprobado() ? "Aprobado ✓" : "Reprobado ✗") . " (regla: >= 7.0)\n";
echo "  EstudianteDeportista (subclase) → " . ($deportista->estaAprobado() ? "Aprobado ✓" : "Reprobado ✗") . " (regla especial: >= 6.0)\n";

// mostrarInfo() también está sobrescrito: cada subclase llama a
// parent::mostrarInfo() y agrega sus datos propios.
echo "\n─── mostrarInfo() sobrescrito con parent:: ───\n\n";
$becado->mostrarInfo();
echo "\n";
$deportista->mostrarInfo();

// ─────────────────────────────────────────────────────────────
// 11. RESUMEN FINAL
// ─────────────────────────────────────────────────────────────
echo "\n─── Resumen final ───\n\n";
echo "Total de estudiantes registrados: " . $gestor->totalEstudiantes() . "\n";
echo "Promedio general del grupo     : " . $gestor->calcularPromedioGeneral() . "\n\n";

echo "╔══════════════════════════════════════════╗\n";
echo "║        Programa ejecutado con éxito      ║\n";
echo "╚══════════════════════════════════════════╝\n\n";
