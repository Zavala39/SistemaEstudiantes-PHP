<?php

require_once 'Estudiante.php';

/**
 * Clase GestorEstudiantes
 * Administra una lista de estudiantes.
 * Permite agregar, buscar, eliminar y mostrar estudiantes.
 *
 * @author Mario Alberto Zavala Gonzalez
 */
class GestorEstudiantes {

    // Atributo: arreglo que guarda todos los estudiantes registrados
    private array $estudiantes = [];

    /**
     * Constructor de GestorEstudiantes.
     * Se puede inicializar con una lista de estudiantes o vacío.
     *
     * @param array $estudiantes Lista inicial de estudiantes (opcional)
     */
    public function __construct(array $estudiantes = []) {
        $this->estudiantes = $estudiantes;
    }

    /**
     * Agrega un nuevo estudiante al sistema.
     *
     * @param Estudiante $estudiante El objeto estudiante a agregar
     */
    public function agregarEstudiante(Estudiante $estudiante): void {
        $this->estudiantes[] = $estudiante;
        echo "✔ Estudiante '{$estudiante->getNombre()}' registrado correctamente.\n";
    }

    /**
     * Busca un estudiante por su número de matrícula.
     *
     * @param string $matricula La matrícula a buscar
     * @return Estudiante|null El estudiante encontrado o null si no existe
     */
    public function buscarPorMatricula(string $matricula): ?Estudiante {
        foreach ($this->estudiantes as $estudiante) {
            if ($estudiante->getMatricula() === $matricula) {
                return $estudiante;
            }
        }
        return null;
    }

    /**
     * Elimina un estudiante del sistema usando su matrícula.
     *
     * @param string $matricula La matrícula del estudiante a eliminar
     * @return bool true si se eliminó, false si no se encontró
     */
    public function eliminarEstudiante(string $matricula): bool {
        foreach ($this->estudiantes as $index => $estudiante) {
            if ($estudiante->getMatricula() === $matricula) {
                unset($this->estudiantes[$index]);
                $this->estudiantes = array_values($this->estudiantes);
                echo "✔ Estudiante con matrícula '{$matricula}' eliminado.\n";
                return true;
            }
        }
        echo "✘ No se encontró ningún estudiante con matrícula '{$matricula}'.\n";
        return false;
    }

    /**
     * Calcula el promedio general de todos los estudiantes registrados.
     *
     * @return float El promedio general, o 0 si no hay estudiantes
     */
    public function calcularPromedioGeneral(): float {
        if (empty($this->estudiantes)) return 0.0;

        $suma = 0.0;
        foreach ($this->estudiantes as $e) {
            $suma += $e->getPromedio();
        }
        return round($suma / count($this->estudiantes), 2);
    }

    /**
     * Muestra en pantalla la lista de todos los estudiantes registrados.
     */
    public function mostrarTodos(): void {
        if (empty($this->estudiantes)) {
            echo "No hay estudiantes registrados.\n";
            return;
        }

        echo "\n════════════════════════════════════════\n";
        echo "       LISTA DE ESTUDIANTES REGISTRADOS\n";
        echo "════════════════════════════════════════\n";

        foreach ($this->estudiantes as $i => $estudiante) {
            echo "\n  #" . ($i + 1) . "\n";
            $estudiante->mostrarInfo();
        }

        echo "\n  Promedio general del grupo: " . $this->calcularPromedioGeneral() . "\n";
        echo "════════════════════════════════════════\n\n";
    }

    /**
     * Retorna el total de estudiantes registrados en el sistema.
     *
     * @return int Cantidad de estudiantes
     */
    public function totalEstudiantes(): int {
        return count($this->estudiantes);
    }
}
