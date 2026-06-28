<?php

/**
 * Clase Estudiante
 * Representa a un estudiante dentro del sistema de gestión escolar.
 * Contiene sus datos personales y métodos para manejar su información.
 * 
 * @author Mario Alberto Zavala Gonzalez
 */
class Estudiante {

    // Atributos de la clase
    private string $nombre;
    private string $matricula;
    private int    $edad;
    private string $carrera;
    private float  $promedio;

    /**
     * Constructor de la clase Estudiante.
     * Se ejecuta automáticamente al crear un objeto nuevo.
     *
     * @param string $nombre    Nombre completo del estudiante
     * @param string $matricula Número de matrícula
     * @param int    $edad      Edad del estudiante
     * @param string $carrera   Carrera que cursa
     * @param float  $promedio  Promedio actual
     */
    public function __construct(string $nombre, string $matricula, int $edad, string $carrera, float $promedio) {
        $this->nombre    = $nombre;
        $this->matricula = $matricula;
        $this->edad      = $edad;
        $this->carrera   = $carrera;
        $this->promedio  = $promedio;
    }

    // ─── Getters ───────────────────────────────────────────────────────────────

    /** Retorna el nombre del estudiante */
    public function getNombre(): string {
        return $this->nombre;
    }

    /** Retorna la matrícula del estudiante */
    public function getMatricula(): string {
        return $this->matricula;
    }

    /** Retorna la edad del estudiante */
    public function getEdad(): int {
        return $this->edad;
    }

    /** Retorna la carrera del estudiante */
    public function getCarrera(): string {
        return $this->carrera;
    }

    /** Retorna el promedio del estudiante */
    public function getPromedio(): float {
        return $this->promedio;
    }

    // ─── Setters ───────────────────────────────────────────────────────────────

    /** Actualiza el promedio del estudiante */
    public function setPromedio(float $promedio): void {
        $this->promedio = $promedio;
    }

    /** Actualiza la carrera del estudiante */
    public function setCarrera(string $carrera): void {
        $this->carrera = $carrera;
    }

    // ─── Métodos ───────────────────────────────────────────────────────────────

    /**
     * Verifica si el estudiante está aprobado.
     * Se considera aprobado si su promedio es mayor o igual a 7.0
     *
     * @return bool true si está aprobado, false si no
     */
    public function estaAprobado(): bool {
        return $this->promedio >= 7.0;
    }

    /**
     * Muestra todos los datos del estudiante en pantalla de forma ordenada.
     */
    public function mostrarInfo(): void {
        echo "┌─────────────────────────────────────┐\n";
        echo "│         DATOS DEL ESTUDIANTE         │\n";
        echo "├─────────────────────────────────────┤\n";
        echo "│ Nombre    : " . str_pad($this->nombre,    24) . " │\n";
        echo "│ Matrícula : " . str_pad($this->matricula, 24) . " │\n";
        echo "│ Edad      : " . str_pad($this->edad,      24) . " │\n";
        echo "│ Carrera   : " . str_pad($this->carrera,   24) . " │\n";
        echo "│ Promedio  : " . str_pad($this->promedio,  24) . " │\n";
        echo "│ Estado    : " . str_pad($this->estaAprobado() ? "Aprobado ✓" : "Reprobado ✗", 24) . " │\n";
        echo "└─────────────────────────────────────┘\n";
    }
}
