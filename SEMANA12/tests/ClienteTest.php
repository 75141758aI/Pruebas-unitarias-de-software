<?php

namespace Tests;

use App\Cliente;
use Exception;
use PHPUnit\Framework\TestCase;

/**
 * @covers \App\Cliente
 * @group cliente
 */
class ClienteTest extends TestCase
{
    public function test_nombre_vacio(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("El nombre no puede estar vacío");

        new Cliente("", "cliente@gmail.com", "987654321");
    }

    public function test_email_invalido(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("El email no tiene un formato válido");

        new Cliente("Carlos Ruiz", "correo-invalido", "987654321");
    }
}