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
 * ============================================================
 */

// Importamos las clases que vamos a usar
require_once 'Estudiante.php';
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
// 7. RESUMEN FINAL
// ─────────────────────────────────────────────────────────────
echo "\n─── Resumen final ───\n\n";
echo "Total de estudiantes registrados: " . $gestor->totalEstudiantes() . "\n";
echo "Promedio general del grupo     : " . $gestor->calcularPromedioGeneral() . "\n\n";

echo "╔══════════════════════════════════════════╗\n";
echo "║        Programa ejecutado con éxito      ║\n";
echo "╚══════════════════════════════════════════╝\n\n";
