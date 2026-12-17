<?php

/**
 * Este archivo es parte del proyecto PIPE.
 * 
 * PHP version 8.
 * 
 * @author    Juan Felipe Valencia Murillo  <juanfe0245@gmail.com>
 * @copyright 2018 - presente  Juan Felipe Valencia Murillo
 * @license   https://opensource.org/licenses/MIT  MIT License
 * @version   GIT:  8.2.0
 * @link      https://pipe.proes.io
 * @since     Fecha inicio de creación del proyecto  2018-09-13
 */

namespace PIPE\Tests\Pruebas;

use PIPE\PIPE;
use Modelos\Usuario;
use PIPE\Configuracion;
use PHPUnit\Framework\TestCase;
use PIPE\Excepciones\ORMExcepcion;

class MapearTest extends TestCase
{
    public $conexiones = [];

    public $configGlobal = [];

    public function setUp(): void
    {
        $this->conexiones = $GLOBALS['CONEXIONES'];
        $this->configGlobal = $GLOBALS['CONFIG_GLOBAL'];
    }

    public function testDeMapeoDeDatos()
    {
        foreach ($this->conexiones as $conexion) {
            Configuracion::inicializar($this->configGlobal, $conexion, true);

            $this->_generarRegistros();

            // Prueba de constructor de consulta.

            $usuarios = PIPE::tabla('usuarios')
                ->dondeEn('id', [1, 2])
                ->mapear(
                    function ($elemento, $clave) {
                        if ($clave == 0) {
                            $elemento->nombres = 'Juan';
                        } else if ($clave == 1) {
                            $elemento->nombres = 'Felipe';
                        }

                        return $elemento;
                    }
                );

            $this->assertEquals('Juan', $usuarios[0]->nombres);
            $this->assertEquals('Felipe', $usuarios[1]->nombres);

            // Prueba de modelo.

            $usuarios = Usuario::dondeEn('id', [1, 2])
                ->mapear(
                    function ($elemento, $clave) {
                        if ($clave == 0) {
                            $elemento->nombres = 'Juan';
                        } else if ($clave == 1) {
                            $elemento->nombres = 'Felipe';
                        }

                        return $elemento;
                    }
                );

            $this->assertEquals('Juan', $usuarios[0]->nombres);
            $this->assertEquals('Felipe', $usuarios[1]->nombres);
        }
    }

    public function testDeMapeoDeDatosDefiniendoTipoDeRetorno()
    {
        foreach ($this->conexiones as $conexion) {
            Configuracion::inicializar($this->configGlobal, $conexion, true);

            $this->_generarRegistros();

            // Prueba de constructor de consulta.

            $usuarios = PIPE::tabla('usuarios')
                ->dondeEn('id', [1, 2])
                ->mapear(
                    function ($elemento, $clave) {
                        if ($clave == 0) {
                            $elemento['nombres'] = 'Juan';
                        } else if ($clave == 1) {
                            $elemento['nombres'] = 'Felipe';
                        }

                        return $elemento;
                    }, PIPE::ARREGLO
                );

            $this->assertEquals('Juan', $usuarios[0]['nombres']);
            $this->assertEquals('Felipe', $usuarios[1]['nombres']);

            // Prueba de modelo.

            $usuarios = Usuario::dondeEn('id', [1, 2])
                ->mapear(
                    function ($elemento, $clave) {
                        if ($clave == 0) {
                            $elemento['nombres'] = 'Juan';
                        } else if ($clave == 1) {
                            $elemento['nombres'] = 'Felipe';
                        }

                        return $elemento;
                    }, PIPE::ARREGLO
                );

            $this->assertEquals('Juan', $usuarios[0]['nombres']);
            $this->assertEquals('Felipe', $usuarios[1]['nombres']);
        }
    }

    public function testDeFalloAlEstablecerAccionDiferenteAClosurePorConstructor()
    {
        $conexion = $this->conexiones[rand(1, 4) - 1];

        Configuracion::inicializar($this->configGlobal, $conexion, true);

        $this->expectException(ORMExcepcion::class);

        PIPE::tabla('usuarios')
            ->dondeEn('id', [1, 2])
            ->mapear('acción');
    }

    public function testDeFalloAlEstablecerTipoDeRetornoJSON()
    {
        $conexion = $this->conexiones[rand(1, 4) - 1];

        Configuracion::inicializar($this->configGlobal, $conexion, true);

        $this->expectException(ORMExcepcion::class);

        PIPE::tabla('usuarios')
            ->dondeEn('id', [1, 2])
            ->mapear(fn ($elemento) => $elemento, PIPE::JSON);
    }

    public function testDeFalloAlEstablecerTipoDeRetornoSQL()
    {
        $conexion = $this->conexiones[rand(1, 4) - 1];

        Configuracion::inicializar($this->configGlobal, $conexion, true);

        $this->expectException(ORMExcepcion::class);

        PIPE::tabla('usuarios')
            ->dondeEn('id', [1, 2])
            ->mapear(fn ($elemento) => $elemento, PIPE::SQL);
    }

    private function _generarRegistros()
    {
        vaciarTablas();

        generarRegistros('telefonos', 2);
        generarRegistros('usuarios', 2);
    }
}
