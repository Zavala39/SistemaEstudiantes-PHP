<?php

require_once 'Estudiante.php';

/**
 * ============================================================
 *  Clase EstudianteDeportista (CLASE DERIVADA / SUBCLASE)
 * ============================================================
 *  HERENCIA: EstudianteDeportista extiende a la clase base
 *  Estudiante con "extends", por lo que hereda todos sus
 *  atributos y métodos públicos (reutilización de código).
 *
 *  Esta subclase demuestra la SOBRESCRITURA de un método de
 *  negocio: estaAprobado() se redefine con una regla distinta
 *  a la de la clase base.
 *
 * @author Mario Alberto Zavala Gonzalez
 */
class EstudianteDeportista extends Estudiante {

    // ─── Atributos EXCLUSIVOS de la subclase ──────────────────
    private string $deporte;             // Deporte que practica
    private int    $horasEntrenamiento;  // Horas de entrenamiento por semana

    /**
     * Constructor de la subclase.
     * HERENCIA: parent::__construct() inicializa los atributos
     * heredados; después se inicializan los atributos propios.
     *
     * @param string $nombre             Nombre completo (heredado)
     * @param string $matricula          Matrícula (heredado)
     * @param int    $edad               Edad (heredado)
     * @param string $carrera            Carrera (heredado)
     * @param float  $promedio           Promedio (heredado)
     * @param string $deporte            Deporte que practica (propio)
     * @param int    $horasEntrenamiento Horas de entrenamiento semanales (propio)
     */
    public function __construct(
        string $nombre, string $matricula, int $edad,
        string $carrera, float $promedio,
        string $deporte, int $horasEntrenamiento
    ) {
        // Llamada al constructor de la clase base
        parent::__construct($nombre, $matricula, $edad, $carrera, $promedio);

        $this->deporte            = $deporte;
        $this->horasEntrenamiento = $horasEntrenamiento;
    }

    // ─── Getters de los atributos propios ─────────────────────

    /** Retorna el deporte que practica el estudiante */
    public function getDeporte(): string {
        return $this->deporte;
    }

    /** Retorna las horas de entrenamiento semanales */
    public function getHorasEntrenamiento(): int {
        return $this->horasEntrenamiento;
    }

    // ─── Métodos EXCLUSIVOS de la subclase ────────────────────

    /**
     * MÉTODO EXCLUSIVO: determina si el estudiante es
     * deportista de alto rendimiento (15 horas o más de
     * entrenamiento a la semana).
     *
     * @return bool true si es de alto rendimiento
     */
    public function esAltoRendimiento(): bool {
        return $this->horasEntrenamiento >= 15;
    }

    // ─── Método SOBRESCRITO (override) ────────────────────────

    /**
     * SOBRESCRITURA: redefinimos estaAprobado() de la clase base.
     *
     * Regla de la clase base   : aprobado con promedio >= 7.0
     * Regla de esta subclase   : por su carga deportiva, el
     * reglamento le permite aprobar con promedio >= 6.0.
     *
     * Cuando se llama estaAprobado() sobre un objeto de tipo
     * EstudianteDeportista, PHP ejecuta ESTA versión y no la de
     * la clase base (polimorfismo).
     *
     * @return bool true si está aprobado según la regla especial
     */
    public function estaAprobado(): bool {
        return $this->getPromedio() >= 6.0;
    }

    /**
     * SOBRESCRITURA: redefinimos mostrarInfo() reutilizando con
     * parent::mostrarInfo() la parte que ya hace la clase base y
     * agregando los datos deportivos propios de la subclase.
     */
    public function mostrarInfo(): void {
        // Reutilizamos el método de la clase base
        parent::mostrarInfo();

        // Y agregamos lo propio de la subclase
        echo "│ Deporte   : " . str_pad($this->deporte, 24) . " │\n";
        echo "│ Hrs/sem   : " . str_pad($this->horasEntrenamiento, 24) . " │\n";
        echo "│ Nivel     : " . str_pad($this->esAltoRendimiento() ? "Alto rendimiento ★" : "Formativo", 24) . " │\n";
        echo "└─────────────────────────────────────┘\n";
    }
}
