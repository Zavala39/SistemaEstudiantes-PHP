<?php

require_once 'Estudiante.php';

/**
 * ============================================================
 *  Clase EstudianteBecado (CLASE DERIVADA / SUBCLASE)
 * ============================================================
 *  HERENCIA: esta clase EXTIENDE a la clase base Estudiante
 *  mediante la palabra reservada "extends".
 *
 *  Al heredar, EstudianteBecado obtiene automáticamente todos
 *  los atributos y métodos públicos de Estudiante (getNombre,
 *  getMatricula, getPromedio, estaAprobado, etc.) sin tener
 *  que volver a escribirlos: esto es REUTILIZACIÓN DE CÓDIGO.
 *
 *  Además agrega atributos y métodos EXCLUSIVOS de un becado.
 *
 * @author Mario Alberto Zavala Gonzalez
 */
class EstudianteBecado extends Estudiante {

    // ─── Atributos EXCLUSIVOS de la subclase ──────────────────
    // (la clase base no los tiene; solo existen en EstudianteBecado)
    private float  $porcentajeBeca;   // Ej. 50.0 = 50% de descuento
    private string $tipoBeca;         // Académica, Socioeconómica, etc.

    /**
     * Constructor de la subclase.
     *
     * HERENCIA: con parent::__construct(...) llamamos al
     * constructor de la CLASE BASE para que inicialice los
     * atributos heredados (nombre, matrícula, edad, carrera,
     * promedio). Así no duplicamos código.
     *
     * @param string $nombre         Nombre completo (heredado)
     * @param string $matricula      Matrícula (heredado)
     * @param int    $edad           Edad (heredado)
     * @param string $carrera        Carrera (heredado)
     * @param float  $promedio       Promedio (heredado)
     * @param float  $porcentajeBeca Porcentaje de beca (propio)
     * @param string $tipoBeca       Tipo de beca (propio)
     */
    public function __construct(
        string $nombre, string $matricula, int $edad,
        string $carrera, float $promedio,
        float $porcentajeBeca, string $tipoBeca
    ) {
        // Llamada al constructor de la clase base (Estudiante)
        parent::__construct($nombre, $matricula, $edad, $carrera, $promedio);

        // Inicialización de los atributos propios de la subclase
        $this->porcentajeBeca = $porcentajeBeca;
        $this->tipoBeca       = $tipoBeca;
    }

    // ─── Getters de los atributos propios ─────────────────────

    /** Retorna el porcentaje de beca del estudiante */
    public function getPorcentajeBeca(): float {
        return $this->porcentajeBeca;
    }

    /** Retorna el tipo de beca del estudiante */
    public function getTipoBeca(): string {
        return $this->tipoBeca;
    }

    // ─── Métodos EXCLUSIVOS de la subclase ────────────────────

    /**
     * MÉTODO EXCLUSIVO: calcula la colegiatura a pagar
     * aplicando el descuento de la beca.
     *
     * Combina el atributo propio porcentajeBeca con el
     * parámetro recibido para obtener el monto final.
     *
     * @param float $colegiaturaBase Costo normal de la colegiatura
     * @return float Monto final a pagar con el descuento aplicado
     */
    public function calcularColegiatura(float $colegiaturaBase): float {
        $descuento = $colegiaturaBase * ($this->porcentajeBeca / 100);
        return round($colegiaturaBase - $descuento, 2);
    }

    /**
     * MÉTODO EXCLUSIVO: verifica si el estudiante conserva su beca.
     * Reglamento: se conserva la beca con promedio >= 8.5.
     *
     * REUTILIZACIÓN: aquí usamos getPromedio(), un método HEREDADO
     * de la clase base, dentro de un método propio de la subclase.
     *
     * @return bool true si conserva la beca, false si la pierde
     */
    public function conservaBeca(): bool {
        return $this->getPromedio() >= 8.5;
    }

    // ─── Método SOBRESCRITO (override) ────────────────────────

    /**
     * SOBRESCRITURA: redefinimos mostrarInfo() de la clase base.
     *
     * Primero llamamos a parent::mostrarInfo() para REUTILIZAR
     * la impresión de los datos generales que ya hace la clase
     * base, y después agregamos la información de la beca que
     * solo tiene esta subclase.
     */
    public function mostrarInfo(): void {
        // Reutilizamos el método de la clase base
        parent::mostrarInfo();

        // Y agregamos lo propio de la subclase
        echo "│ Tipo beca : " . str_pad($this->tipoBeca, 24) . " │\n";
        echo "│ % Beca    : " . str_pad($this->porcentajeBeca . "%", 24) . " │\n";
        echo "│ Conserva  : " . str_pad($this->conservaBeca() ? "Sí, beca vigente ✓" : "No, pierde beca ✗", 24) . " │\n";
        echo "└─────────────────────────────────────┘\n";
    }
}
