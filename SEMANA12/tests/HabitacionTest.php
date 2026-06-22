<?php

namespace Tests;

use App\Habitacion;
use Exception;
use PHPUnit\Framework\TestCase;

/**
 * @covers \App\Habitacion
 * @group habitacion
 */
class HabitacionTest extends TestCase
{
    public function test_numero_cero(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("El número de habitación debe ser positivo");

        new Habitacion(0, "Simple", 100);
    }

    public function test_numero_negativo(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("El número de habitación debe ser positivo");

        new Habitacion(-5, "Doble", 150);
    }

    public function test_precio_cero(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("El precio debe ser positivo");

        new Habitacion(101, "Simple", 0);
    }

    public function test_precio_negativo(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("El precio debe ser positivo");

        new Habitacion(102, "Doble", -120);
    }

    public function test_reservar_habitacion_disponible(): void
    {
        $habitacion = new Habitacion(201, "Matrimonial", 200);

        $habitacion->reservar();

        $this->assertFalse($habitacion->isDisponible());
    }

    public function test_reservar_habitacion_no_disponible(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("La habitación no está disponible");

        $habitacion = new Habitacion(202, "Suite", 300);
        $habitacion->reservar();
        $habitacion->reservar();
    }
}