<?php

namespace App;

use DateTime;
use Exception;

class Reserva
{
    private Cliente $cliente;
    private Habitacion $habitacion;
    private string $fechaIngreso;
    private string $fechaSalida;

    public function __construct(
        Cliente $cliente,
        Habitacion $habitacion,
        string $fechaIngreso,
        string $fechaSalida
    ) {
        $ingreso = $this->validarFecha($fechaIngreso);
        $salida = $this->validarFecha($fechaSalida);

        $hoy = new DateTime('today');

        if ($ingreso < $hoy) {
            throw new Exception("La fecha de ingreso no puede estar en el pasado");
        }

        if ($salida <= $ingreso) {
            throw new Exception("La fecha de salida debe ser posterior a la fecha de ingreso");
        }

        $this->cliente = $cliente;
        $this->habitacion = $habitacion;
        $this->fechaIngreso = $fechaIngreso;
        $this->fechaSalida = $fechaSalida;
    }

    private function validarFecha(string $fecha): DateTime
    {
        $date = DateTime::createFromFormat('Y-m-d', $fecha);
        $errors = DateTime::getLastErrors();

        if (
            !$date ||
            ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) ||
            $date->format('Y-m-d') !== $fecha
        ) {
            throw new Exception("La fecha debe tener el formato YYYY-MM-DD");
        }

        return $date;
    }

    public function calcularTotal(): float
    {
        $ingreso = new DateTime($this->fechaIngreso);
        $salida = new DateTime($this->fechaSalida);

        $dias = $ingreso->diff($salida)->days;

        return $dias * $this->habitacion->getPrecio();
    }
}