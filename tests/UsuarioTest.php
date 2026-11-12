<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../models/Usuario.php';

class UsuarioTest extends TestCase
{
    private Usuario $usuario;

    protected function setUp(): void
    {
        $this->usuario = new Usuario();
    }

    public function testHashPassword()
    {
        $password = '123456';

        $hash = $this->usuario->hashPassword($password);

        $this->assertNotEquals($password, $hash);
        $this->assertTrue(password_verify($password, $hash));
    }

    public function testVerifyPasswordCorrecta()
    {
        $password = 'admin123';
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $this->assertTrue(
            $this->usuario->verifyPassword($password, $hash)
        );
    }

    public function testVerifyPasswordIncorrecta()
    {
        $hash = password_hash('admin123', PASSWORD_BCRYPT);

        $this->assertFalse(
            $this->usuario->verifyPassword('claveIncorrecta', $hash)
        );
    }
}