<?php

namespace Tests;

use App\Cliente;
use App\Habitacion;
use App\Reserva;
use Exception;
use PHPUnit\Framework\TestCase;

/**
 * @covers \App\Reserva
 * @group reserva
 */
class ReservaTest extends TestCase
{
    public function test_fecha_ingreso_invalida(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("La fecha debe tener el formato YYYY-MM-DD");

        $cliente = new Cliente("Carlos Ruiz", "carlos@gmail.com", "987654321");
        $habitacion = new Habitacion(301, "Simple", 100);

        new Reserva($cliente, $habitacion, "25-06-2026", "2026-06-28");
    }

    public function test_fecha_ingreso_pasado(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("La fecha de ingreso no puede estar en el pasado");

        $cliente = new Cliente("Carlos Ruiz", "carlos@gmail.com", "987654321");
        $habitacion = new Habitacion(302, "Doble", 150);

        $ayer = date('Y-m-d', strtotime('-1 day'));
        $manana = date('Y-m-d', strtotime('+1 day'));

        new Reserva($cliente, $habitacion, $ayer, $manana);
    }

    public function test_fecha_salida_anterior(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("La fecha de salida debe ser posterior a la fecha de ingreso");

        $cliente = new Cliente("Carlos Ruiz", "carlos@gmail.com", "987654321");
        $habitacion = new Habitacion(303, "Suite", 300);

        $ingreso = date('Y-m-d', strtotime('+3 days'));
        $salida = date('Y-m-d', strtotime('+1 day'));

        new Reserva($cliente, $habitacion, $ingreso, $salida);
    }

    public function test_calcular_total(): void
    {
        $cliente = new Cliente("Carlos Ruiz", "carlos@gmail.com", "987654321");
        $habitacion = new Habitacion(304, "Simple", 100);

        $ingreso = date('Y-m-d', strtotime('+1 day'));
        $salida = date('Y-m-d', strtotime('+4 days'));

        $reserva = new Reserva($cliente, $habitacion, $ingreso, $salida);

        $this->assertEquals(300, $reserva->calcularTotal());
    }
}