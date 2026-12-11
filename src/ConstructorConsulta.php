<?php

/**
 * Este archivo es parte del proyecto PIPE.
 * 
 * PHP version 8.
 * 
 * @author    Juan Felipe Valencia Murillo  <juanfe0245@gmail.com>
 * @copyright 2018 - presente  Juan Felipe Valencia Murillo
 * @license   https://opensource.org/licenses/MIT  MIT License
 * @version   GIT:  8.1.0
 * @link      https://pipe.proes.io
 * @since     Fecha inicio de creación del proyecto  2018-09-13
 */

namespace PIPE;

use PDO;
use Closure;
use DateTime;
use PIPE\PIPE;
use PIPE\Error;
use PIPE\Modelo;
use PDOException;
use PIPE\Mensaje;
use PIPE\Conexion;
use PIPE\Configuracion;
use PIPE\Conectores\MySQL;
use AllowDynamicProperties;
use PIPE\Conectores\SQLite;
use PIPE\Rasgos\Matrizable;
use PIPE\Rasgos\Encadenable;
use PIPE\Conectores\SQLServer;
use PIPE\Conectores\PostgreSQL;

#[AllowDynamicProperties]
class ConstructorConsulta
{
    use Matrizable, Encadenable;

    /**
     * Palabra reservada distinct.
     *
     * @var string
     */
    private $_distinto = '';

    /**
     * Campos seleccionados en la consulta SQL.
     *
     * @var string
     */
    private $_campos = '*';

    /**
     * Nombre de la tabla en la base de datos.
     *
     * @var string
     */
    private $_tabla = '';

    /**
     * Alias de la tabla en la base de datos.
     *
     * @var string
     */
    private $_alias = '';

    /**
     * Uniones con la cláusula inner join.
     *
     * @var string
     */
    private $_unir = '';

    /**
     * Uniones con la cláusula right join.
     *
     * @var string
     */
    private $_unirDerecha = '';

    /**
     * Uniones con la cláusula left join.
     *
     * @var string
     */
    private $_unirIzquierda = '';

    /**
     * Condiciones con la cláusula where.
     *
     * @var string
     */
    private $_condiciones = '';

    /**
     * Agrupaciones con la cláusula group by.
     *
     * @var string
     */
    private $_agrupar = '';

    /**
     * Condiciones con la cláusula having.
     *
     * @var string
     */
    private $_teniendo = '';

    /**
     * Ordenamiento de registros con la cláusula order by.
     *
     * @var string
     */
    private $_ordenar = '';

    /**
     * Limitación de registros con la cláusula limit.
     *
     * @var string
     */
    private $_limite = '';

    /**
     * Parámetros de la consulta SQL para ejecutar consultas preparadas.
     *
     * @var array
     */
    private $_parametros = [];

    /**
     * Propiedades personalizadas definidas por el 
     * modelo y el constructor de consulta.
     *
     * @var array
     */
    private $_propiedades = [];

    /**
     * Datos relacionados con el modelo(s) establecido.
     *
     * @var array
     */
    private $_relaciones = [];

    /**
     * Crea una nueva instancia de la clase ConstructorConsulta.
     *
     * @param array $propiedades propiedades
     * 
     * @return void
     * 
     * @throws \PIPE\Excepciones\ORMExcepcion
     */
    public function __construct($propiedades = [])
    {
        if (isset($propiedades['conexion'])) {
            PIPE::conexion($propiedades['conexion']);
        }

        $this->_propiedades = [
            'conexion' => $propiedades['conexion'] ?? null,
            'tabla' => $propiedades['tabla'] ?? '',
            'claseLlamada' => $propiedades['claseLlamada'] ?? self::class,
            'clase' => $propiedades['clase'] ?? self::class,
            'llavePrimaria' => $propiedades['llavePrimaria'] ?? 'id',
            'registroTiempo' => $propiedades['registroTiempo'] ?? true,
            'creadoEn' => $propiedades['creadoEn'] ?? 'creado_en',
            'actualizadoEn' => $propiedades['actualizadoEn'] ?? 'actualizado_en',
            'eliminadoEn' => $propiedades['eliminadoEn'] ?? 'eliminado_en',
            'eliminacionSuave' => $propiedades['eliminacionSuave'] ?? false,
            'tieneUno' => $propiedades['tieneUno'] ?? [],
            'tieneMuchos' => $propiedades['tieneMuchos'] ?? [],
            'perteneceAUno' => $propiedades['perteneceAUno'] ?? [],
            'perteneceAMuchos' => $propiedades['perteneceAMuchos'] ?? [],
            'insertables' => $propiedades['insertables'] ?? [],
            'actualizables' => $propiedades['actualizables'] ?? [],
            'visibles' => $propiedades['visibles'] ?? [],
            'ocultos' => $propiedades['ocultos'] ?? []
        ];

        $this->_tabla = $this->_propiedades['tabla'];

        if (isset($propiedades['RETORNO_CLASE'])) {
            $this->dondeCrudo(
                $this->_propiedades['llavePrimaria'] . ' = ?',
                [$this->{$this->_propiedades['llavePrimaria']}]
            );

            $this->relaciones(...$propiedades['relaciones']);
            $this->relacionar(...$propiedades['relaciones']);
        }

        if (!empty($this->_tabla) && !$this->_obtenerCamposTabla()) {
            Error::mostrar(Mensaje::$mensajes['TABLA_NO_EXISTE'].': '.$this->_tabla);
        }
    }

    // Inicio métodos públicos.

    /**
     * Inicio palabras reservadas representadas 
     * en métodos para construir una consulta SQL.
     */

    /**
     * Establece un alias al nombre de la tabla.
     *
     * @param string $alias alias
     * 
     * @return $this
     */
    public function alias($alias)
    {
        $this->_alias = $this->_delimitarIdentificador($alias);

        return $this;
    }

    /**
     * Obtiene todos los registros de la tabla seleccionada.
     *
     * @param array|string $campos      campos
     * @param string|null  $tipoRetorno tipoRetorno
     * 
     * @return array|string
     */
    public function todo($campos = [], $tipoRetorno = null)
    {
        if (is_array($campos) && !empty($campos)) {
            return $this->seleccionar($campos)->obtener($tipoRetorno);
        } else {
            if ($campos == PIPE::CLASE
                || $campos == PIPE::OBJETO
                || $campos == PIPE::ARREGLO
                || $campos == PIPE::JSON
                || $campos == PIPE::SQL
            ) {
                $tipoRetorno = $campos;
            }

            $tipoRetorno = $tipoRetorno ?? Configuracion::config(
                'TIPO_RETORNO', PIPE::CLASE
            );

            return $this->obtener($tipoRetorno);
        }
    }

    /**
     * Establece los campos que serán seleccionados.
     *
     * @param array|mixed $campos campos
     * 
     * @return $this
     */
    public function seleccionar($campos = ['*'])
    {
        $campos = is_array($campos) ? $campos : func_get_args();

        $campos = implode(',', $campos);
        
        $campos = str_replace('"', '__COMILLA_DOBLE__', $campos);

        $this->_campos = $this->_traducirConsultaSQL($campos);

        return $this;
    }

    /**
     * Elimina duplicados del conjunto de resultados.
     *
     * @return $this
     */
    public function distinto()
    {
        $this->_distinto = 'distinct';

        return $this;
    }

    /**
     * Combina registros de una o más tablas relacionadas.
     *
     * @param string      $tablaUnion    tablaUnion
     * @param string      $llaveForanea  llaveForanea
     * @param string      $union         union
     * @param string|null $llavePrimaria llavePrimaria
     * 
     * @return $this
     */
    public function unir($tablaUnion, $llaveForanea, $union, $llavePrimaria = null)
    {
        if (!$llavePrimaria) {
            $llavePrimaria = $union;
            $union = '=';
        }

        $llaveForaneaPartes = explode('.', $llaveForanea);
        $llavePrimariaPartes = explode('.', $llavePrimaria);

        $tablaUnion = $this->_delimitarIdentificador($tablaUnion);

        $llaveForanea = (
            $this->_delimitarIdentificador($llaveForaneaPartes[0])
            . '.' . $this->_delimitarIdentificador($llaveForaneaPartes[1])
        );

        $llavePrimaria = (
            $this->_delimitarIdentificador($llavePrimariaPartes[0])
            . '.' . $this->_delimitarIdentificador($llavePrimariaPartes[1])
        );

        $this->_unir = $this->_unir
            . ' inner join '
            . $tablaUnion
            . ' on '
            . $llaveForanea .' ' . $union . ' ' . $llavePrimaria;

        return $this;
    }

    /**
     * Combina registros de una o más tablas relacionadas 
     * obteniendo todos los registros de la tabla de la derecha.
     *
     * @param string $tablaUnion    tablaUnion
     * @param string $llaveForanea  llaveForanea
     * @param string $union         union
     * @param string $llavePrimaria llavePrimaria
     * 
     * @return \PIPE\ConstructorConsulta
     * 
     * @throws \PIPE\Excepciones\ORMExcepcion
     */
    public function unirDerecha(
        $tablaUnion, $llaveForanea, $union, $llavePrimaria = null
    ) {
        if (Configuracion::config('BD_CONTROLADOR') == 'sqlite') {
            Error::mostrar(
                Mensaje::$mensajes['METODO_NO_SOPORTADO'] . ': ' . __METHOD__
            );
        }

        if (!$llavePrimaria) {
            $llavePrimaria = $union;
            $union = '=';
        }

        $llaveForaneaPartes = explode('.', $llaveForanea);
        $llavePrimariaPartes = explode('.', $llavePrimaria);

        $tablaUnion = $this->_delimitarIdentificador($tablaUnion);

        $llaveForanea = (
            $this->_delimitarIdentificador($llaveForaneaPartes[0])
            . '.' . $this->_delimitarIdentificador($llaveForaneaPartes[1])
        );

        $llavePrimaria = (
            $this->_delimitarIdentificador($llavePrimariaPartes[0])
            . '.' . $this->_delimitarIdentificador($llavePrimariaPartes[1])
        );

        $this->_unirDerecha = $this->_unirDerecha
            . ' right join '
            . $tablaUnion
            . ' on '
            . $llaveForanea . ' ' . $union . ' ' . $llavePrimaria;

        return $this;
    }

    /**
     * Combina registros de una o más tablas relacionadas 
     * obteniendo todos los registros de la tabla de la izquierda.
     *
     * @param string      $tablaUnion    tablaUnion
     * @param string      $llaveForanea  llaveForanea
     * @param string      $union         union
     * @param string|null $llavePrimaria llavePrimaria
     * 
     * @return $this
     */
    public function unirIzquierda(
        $tablaUnion, $llaveForanea, $union, $llavePrimaria = null
    ) {
        if (!$llavePrimaria) {
            $llavePrimaria = $union;
            $union = '=';
        }

        $llaveForaneaPartes = explode('.', $llaveForanea);
        $llavePrimariaPartes = explode('.', $llavePrimaria);

        $tablaUnion = $this->_delimitarIdentificador($tablaUnion);

        $llaveForanea = (
            $this->_delimitarIdentificador($llaveForaneaPartes[0])
            . '.' . $this->_delimitarIdentificador($llaveForaneaPartes[1])
        );

        $llavePrimaria = (
            $this->_delimitarIdentificador($llavePrimariaPartes[0])
            . '.' . $this->_delimitarIdentificador($llavePrimariaPartes[1])
        );

        $this->_unirIzquierda = $this->_unirIzquierda
            . ' left join '
            . $tablaUnion
            . ' on '
            . $llaveForanea . ' ' . $union . ' ' . $llavePrimaria;

        return $this;
    }

    /**
     * Establece una condición con cláusula where y operador and en la consulta SQL.
     *
     * @param mixed $campo     campo
     * @param mixed $operador  operador
     * @param mixed $parametro parametro
     * 
     * @return $this
     */
    public function donde($campo, $operador = '=', $parametro = null)
    {
        return $this->_baseDonde($campo, $operador, $parametro, 'DONDE');
    }

    /**
     * Establece una condición con cláusula where y operador or en la consulta SQL.
     *
     * @param mixed $campo     campo
     * @param mixed $operador  operador
     * @param mixed $parametro parametro
     * 
     * @return $this
     */
    public function oDonde($campo, $operador = '=', $parametro = null)
    {
        return $this->_baseDonde($campo, $operador, $parametro, 'O_DONDE');
    }

    /**
     * Establece una condición con cláusula
     * where y operador and not en la consulta SQL.
     *
     * @param mixed $campo     campo
     * @param mixed $operador  operador
     * @param mixed $parametro parametro
     * 
     * @return $this
     */
    public function dondeNo($campo, $operador = '=', $parametro = null)
    {
        return $this->_baseDonde($campo, $operador, $parametro, 'DONDE_NO');
    }

    /**
     * Establece una condición con cláusula
     * where y operador or not en la consulta SQL.
     *
     * @param mixed $campo     campo
     * @param mixed $operador  operador
     * @param mixed $parametro parametro
     * 
     * @return $this
     */
    public function oDondeNo($campo, $operador = '=', $parametro = null)
    {
        return $this->_baseDonde($campo, $operador, $parametro, 'O_DONDE_NO');
    }

    /**
     * Establece una condición con cláusula
     * where y operador and in en la consulta SQL.
     *
     * @param string       $campo      campo
     * @param string|array $valores    valores
     * @param array        $parametros parametros
     * 
     * @return $this
     */
    public function dondeEn($campo, $valores, $parametros = [])
    {
        return $this->_baseDondeEn($campo, $valores, $parametros, 'DONDE');
    }

    /**
     * Establece una condición con cláusula
     * where y operador or in en la consulta SQL.
     *
     * @param string       $campo      campo
     * @param string|array $valores    valores
     * @param array        $parametros parametros
     * 
     * @return $this
     */
    public function oDondeEn($campo, $valores, $parametros = [])
    {
        return $this->_baseDondeEn($campo, $valores, $parametros, 'O_DONDE');
    }

    /**
     * Establece una condición con cláusula
     * where y operador and not in en la consulta SQL.
     *
     * @param string       $campo      campo
     * @param string|array $valores    valores
     * @param array        $parametros parametros
     * 
     * @return $this
     */
    public function dondeNoEn($campo, $valores, $parametros = [])
    {
        return $this->_baseDondeEn($campo, $valores, $parametros, 'DONDE_NO');
    }

    /**
     * Establece una condición con cláusula
     * where y operador or not in en la consulta SQL.
     *
     * @param string       $campo      campo
     * @param string|array $valores    valores
     * @param array        $parametros parametros
     * 
     * @return $this
     */
    public function oDondeNoEn($campo, $valores, $parametros = [])
    {
        return $this->_baseDondeEn($campo, $valores, $parametros, 'O_DONDE_NO');
    }

    /**
     * Establece una condición con cláusula
     * where y operador and between en la consulta SQL.
     *
     * @param string $campo   campo
     * @param array  $valores valores
     * 
     * @return $this
     */
    public function dondeEntre($campo, $valores)
    {
        return $this->_baseDondeEntre($campo, $valores, 'DONDE');
    }

    /**
     * Establece una condición con cláusula
     * where y operador or between en la consulta SQL.
     *
     * @param string $campo   campo
     * @param array  $valores valores
     * 
     * @return $this
     */
    public function oDondeEntre($campo, $valores)
    {
        return $this->_baseDondeEntre($campo, $valores, 'O_DONDE');
    }

    /**
     * Establece una condición con cláusula
     * where y operador and not between en la consulta SQL.
     *
     * @param string $campo   campo
     * @param array  $valores valores
     * 
     * @return $this
     */
    public function dondeNoEntre($campo, $valores)
    {
        return $this->_baseDondeEntre($campo, $valores, 'DONDE_NO');
    }

    /**
     * Establece una condición con cláusula
     * where y operador or not between en la consulta SQL.
     *
     * @param string $campo   campo
     * @param array  $valores valores
     * 
     * @return $this
     */
    public function oDondeNoEntre($campo, $valores)
    {
        return $this->_baseDondeEntre($campo, $valores, 'O_DONDE_NO');
    }

    /**
     * Establece una condición con cláusula
     * where y operador and null en la consulta SQL.
     *
     * @param string $campo campo
     * 
     * @return $this
     */
    public function dondeNulo($campo)
    {
        return $this->_baseDondeNulo($campo, 'DONDE');
    }

    /**
     * Establece una condición con cláusula
     * where y operador or null en la consulta SQL.
     *
     * @param string $campo campo
     * 
     * @return $this
     */
    public function oDondeNulo($campo)
    {
        return $this->_baseDondeNulo($campo, 'O_DONDE');
    }

    /**
     * Establece una condición con cláusula
     * where y operador and not null en la consulta SQL.
     *
     * @param string $campo campo
     * 
     * @return $this
     */
    public function dondeNoNulo($campo)
    {
        return $this->_baseDondeNulo($campo, 'DONDE_NO');
    }

    /**
     * Establece una condición con cláusula
     * where y operador or not null en la consulta SQL.
     *
     * @param string $campo campo
     * 
     * @return $this
     */
    public function oDondeNoNulo($campo)
    {
        return $this->_baseDondeNulo($campo, 'O_DONDE_NO');
    }

    /**
     * Establece una condición con cláusula
     * where y operador and en la consulta SQL.
     *
     * @param mixed $columna1 columna1
     * @param mixed $operador operador
     * @param mixed $columna2 columna2
     * 
     * @return $this
     */
    public function dondeColumna($columna1, $operador = '=', $columna2 = null)
    {
        return $this->_baseDondeColumna($columna1, $operador, $columna2, 'DONDE');
    }

    /**
     * Establece una condición con cláusula
     * where y operador or en la consulta SQL.
     *
     * @param mixed $columna1 columna1
     * @param mixed $operador operador
     * @param mixed $columna2 columna2
     * 
     * @return $this
     */
    public function oDondeColumna($columna1, $operador = '=', $columna2 = null)
    {
        return $this->_baseDondeColumna($columna1, $operador, $columna2, 'O_DONDE');
    }

    /**
     * Establece una condición personalizada con cláusula where en la consulta SQL.
     *
     * @param string $condicion  condicion
     * @param array  $parametros parametros
     * 
     * @return $this
     */
    public function dondeCrudo($condicion, $parametros = [])
    {
        $this->_condiciones = $this->_traducirConsultaSQL('where ' . $condicion);
        $this->_parametros = $parametros;

        return $this;
    }

    /**
     * Agrupa registros que tienen los mismos valores.
     *
     * @param string|array $grupos grupos
     * 
     * @return $this
     */
    public function agruparPor($grupos)
    {
        $agrupaciones = is_array($grupos) ? implode(',', $grupos) : $grupos;

        $grupo = $this->_delimitarIdentificador($agrupaciones);

        $this->_agrupar = 'group by ' . $grupo;

        return $this;
    }

    /**
     * Establece una condición a una función de agregación con la cláusula having.
     *
     * @param string $condicion condicion
     * 
     * @return $this
     */
    public function teniendo($condicion)
    {
        $this->_teniendo = $this->_traducirConsultaSQL('having ' . $condicion);

        return $this;
    }

    /**
     * Ordena el resultado de la consulta SQL.
     *
     * @param string|array $ordenes ordenes
     * @param string       $tipo    tipo
     * 
     * @return $this
     */
    public function ordenarPor($ordenes, $tipo = 'asc')
    {
        $ordenaciones = is_array($ordenes) ? implode(',', $ordenes) : $ordenes;

        $ordenaciones = $this->_delimitarIdentificador($ordenaciones);

        $orden = 'order by ' . $ordenaciones . ' ' . $tipo;

        $this->_ordenar = $orden;

        return $this;
    }

    /**
     * Limita el número de registros retornados en la consulta SQL.
     *
     * @param int      $cantidad cantidad
     * @param int|null $inicio   inicio
     * 
     * @return $this
     */
    public function limite($cantidad, $inicio = null)
    {
        $this->_limite = match (Configuracion::config('BD_CONTROLADOR')) {
            'mysql' => MySQL::obtenerCadenaLimite($cantidad, $inicio),
            'pgsql' => PostgreSQL::obtenerCadenaLimite($cantidad, $inicio),
            'sqlite' => SQLite::obtenerCadenaLimite($cantidad, $inicio),
            'sqlsrv' => SQLServer::obtenerCadenaLimite(
                $this->_ordenar,
                $this->_delimitarIdentificador($this->_tabla)
                . '.' . $this->_delimitarIdentificador(
                    $this->_propiedades['llavePrimaria']
                ),
                $cantidad, $inicio
            ),
            default => ''
        };

        return $this;
    }

    /**
     * Fin palabras reservadas representadas 
     * en métodos para construir una consulta SQL.
     */

    // Inicio consultas básicas por medio de métodos.

    /**
     * Obtiene los primeros registros retornados en la consulta SQL.
     *
     * @param int|string  $limite      limite
     * @param string|null $tipoRetorno tipoRetorno
     * 
     * @return object|array|string|null
     * 
     * @throws \PIPE\Excepciones\ORMExcepcion
     */
    public function primero($limite = 1, $tipoRetorno = null)
    {
        $tipoRetorno = $tipoRetorno ?? Configuracion::config(
            'TIPO_RETORNO', PIPE::CLASE
        );

        if ($limite == PIPE::CLASE 
            || $limite == PIPE::OBJETO 
            || $limite == PIPE::ARREGLO 
            || $limite == PIPE::JSON 
            || $limite == PIPE::SQL
        ) {
            $tipoRetorno = $limite;
            $limite = 1;
        }

        if ($tipoRetorno == PIPE::SQL) {
            Error::mostrar(Mensaje::$mensajes['RETORNO_SQL_NO_SOPORTADO']);
        }

        $registros = $this->limite($limite)->obtener($tipoRetorno);

        return $this->_obtenerRegistroArreglo($registros, $tipoRetorno);
    }

    /**
     * Obtiene los últimos registros retornados en la consulta SQL.
     *
     * @param string|int  $llavePrimaria llavePrimaria
     * @param int|string  $limite        limite
     * @param string|null $tipoRetorno   tipoRetorno
     * 
     * @return object|array|string|null
     * 
     * @throws \PIPE\Excepciones\ORMExcepcion
     */
    public function ultimo($llavePrimaria = 'id', $limite = 1, $tipoRetorno = null)
    {
        $tipoRetorno = $tipoRetorno ?? Configuracion::config(
            'TIPO_RETORNO', PIPE::CLASE
        );

        if ($llavePrimaria == PIPE::CLASE
            || $llavePrimaria == PIPE::OBJETO 
            || $llavePrimaria == PIPE::ARREGLO 
            || $llavePrimaria == PIPE::JSON
            || $llavePrimaria == PIPE::SQL
        ) {
            $tipoRetorno = $llavePrimaria;
            $llavePrimaria = $this->_propiedades['llavePrimaria'];
        } elseif (is_numeric($llavePrimaria)) {
            if ($limite == PIPE::CLASE
                || $limite == PIPE::OBJETO 
                || $limite == PIPE::ARREGLO 
                || $limite == PIPE::JSON
                || $limite == PIPE::SQL
            ) {
                $tipoRetorno = $limite;
            }

            $limite = $llavePrimaria;
            $llavePrimaria = $this->_propiedades['llavePrimaria'];
        } elseif ($limite == PIPE::CLASE 
            || $limite == PIPE::OBJETO 
            || $limite == PIPE::ARREGLO 
            || $limite == PIPE::JSON
            || $limite == PIPE::SQL
        ) {
            $tipoRetorno = $limite;
            $limite = 1;
        }

        if ($llavePrimaria != 'id') {
            $this->_propiedades['llavePrimaria'] = $llavePrimaria;
        }

        if ($this->_propiedades['llavePrimaria'] != 'id') {
            $llavePrimaria = $this->_propiedades['llavePrimaria'];
        }

        if ($tipoRetorno == PIPE::SQL) {
            Error::mostrar(Mensaje::$mensajes['RETORNO_SQL_NO_SOPORTADO']);
        }

        $registros = $this->ordenarPor($llavePrimaria, 'desc')
            ->limite($limite)->obtener($tipoRetorno);

        return $this->_obtenerRegistroArreglo($registros, $tipoRetorno);
    }

    /**
     * Obtiene la cantidad general o específica de registros retornados.
     *
     * @param string $campo campo
     * 
     * @return int
     */
    public function contar($campo = '*')
    {
        $campo = !str_contains($campo, '*')
            ? $this->_delimitarIdentificador($campo)
            : $campo;

        $tabla = $this->_delimitarIdentificador($this->_tabla);

        return intval(
            $this->_procesarConsultaSQL(
                'select count(' . $campo . ') as conteo
                from ' . $tabla . ' '
                . $this->_condiciones,
                $this->_parametros,
                PIPE::OBJETO
            )[0]->conteo
        );
    }

    /**
     * Obtiene el valor máximo del campo especificado.
     *
     * @param string $campo campo
     * 
     * @return mixed
     */
    public function maximo($campo)
    {
        $campo = !str_contains($campo, '*')
            ? $this->_delimitarIdentificador($campo)
            : $campo;

        $tabla = $this->_delimitarIdentificador($this->_tabla);

        return $this->_procesarConsultaSQL(
            'select max(' . $campo . ') as maximo
            from ' . $tabla . ' '
            . $this->_condiciones,
            $this->_parametros,
            PIPE::OBJETO
        )[0]->maximo;
    }

    /**
     * Obtiene el valor mímino del campo especificado.
     *
     * @param string $campo campo
     * 
     * @return mixed
     */
    public function minimo($campo)
    {
        $campo = !str_contains($campo, '*')
            ? $this->_delimitarIdentificador($campo)
            : $campo;

        $tabla = $this->_delimitarIdentificador($this->_tabla);

        return $this->_procesarConsultaSQL(
            'select min(' . $campo . ') as minimo
            from ' . $tabla . ' '
            . $this->_condiciones,
            $this->_parametros,
            PIPE::OBJETO
        )[0]->minimo;
    }

    /**
     * Obtiene el valor promedio del campo especificado.
     *
     * @param string $campo campo
     * 
     * @return mixed
     */
    public function promedio($campo)
    {
        $campo = !str_contains($campo, '*')
            ? $this->_delimitarIdentificador($campo)
            : $campo;

        $tabla = $this->_delimitarIdentificador($this->_tabla);

        return $this->_procesarConsultaSQL(
            'select avg(' . $campo . ') as promedio
            from ' . $tabla . ' '
            . $this->_condiciones,
            $this->_parametros,
            PIPE::OBJETO
        )[0]->promedio;
    }

    /**
     * Obtiene la suma del campo especificado.
     *
     * @param string $campo campo
     * 
     * @return mixed
     */
    public function suma($campo)
    {
        $campo = !str_contains($campo, '*')
            ? $this->_delimitarIdentificador($campo)
            : $campo;

        $tabla = $this->_delimitarIdentificador($this->_tabla);

        return $this->_procesarConsultaSQL(
            'select sum(' . $campo . ') as suma
            from ' . $tabla . ' '
            . $this->_condiciones,
            $this->_parametros,
            PIPE::OBJETO
        )[0]->suma;
    }

    /**
     * Verifica que la consulta SQL ha retornado un resultado.
     *
     * @return bool
     */
    public function existe()
    {
        return $this->primero(PIPE::OBJETO) ? true : false;
    }

    /**
     * Verifica que la consulta SQL no ha retornado un resultado.
     *
     * @return bool
     */
    public function noExiste()
    {
        return $this->primero(PIPE::OBJETO) ? false : true;
    }

    /**
     * Incrementa el valor del campo especificado.
     *
     * @param string $campo      campo
     * @param int    $incremento incremento
     * 
     * @return mixed
     */
    public function incrementar($campo, $incremento = 1)
    {
        $campo = !str_contains($campo, '*')
            ? $this->_delimitarIdentificador($campo)
            : $campo;

        $tabla = $this->_delimitarIdentificador($this->_tabla);

        $resultado = $this->_procesarConsultaSQL(
            'update ' . $tabla
            . ' set ' . $campo . ' = ' . $campo . ' + ' . $incremento . ' '
            . $this->_condiciones,
            $this->_parametros
        );

        if ($resultado > 0 && $this->_verificarCamposRegistroTiempo()) {
            $this->_procesarConsultaSQL(
                'update ' . $tabla
                . ' set ' . $this->_propiedades['actualizadoEn']
                . " = '" . $this->_obtenerFechaHoraActual()
                . "' " . $this->_condiciones,
                $this->_parametros
            );
        }

        return $resultado;
    }

    /**
     * Decrementa el valor del campo especificado.
     *
     * @param string $campo      campo
     * @param int    $decremento decremento
     * 
     * @return mixed
     */
    public function decrementar($campo, $decremento = 1)
    {
        $campo = !str_contains($campo, '*')
            ? $this->_delimitarIdentificador($campo)
            : $campo;

        $tabla = $this->_delimitarIdentificador($this->_tabla);

        $resultado = $this->_procesarConsultaSQL(
            'update ' . $tabla
            . ' set ' . $campo . ' = ' . $campo . ' - ' . $decremento . ' '
            . $this->_condiciones,
            $this->_parametros
        );

        if ($resultado > 0 && $this->_verificarCamposRegistroTiempo()) {
            $this->_procesarConsultaSQL(
                'update ' . $tabla
                . ' set ' . $this->_propiedades['actualizadoEn']
                . " = '" . $this->_obtenerFechaHoraActual()
                . "' " . $this->_condiciones,
                $this->_parametros
            );
        }

        return $resultado;
    }

    /**
     * Obtiene una instancia del Constructor de Consultas 
     * con los datos asociados a la llave primaria.
     *
     * @param array|int|string $valor         valor
     * @param string           $llavePrimaria llavePrimaria
     * 
     * @return $this|array|null
     */
    public function encontrar($valor, $llavePrimaria = 'id')
    {
        if ($llavePrimaria != 'id') {
            $this->_propiedades['llavePrimaria'] = $llavePrimaria;
        }

        if ($this->_propiedades['llavePrimaria'] != 'id') {
            $llavePrimaria = $this->_propiedades['llavePrimaria'];
        }

        $llavePrimaria = $this->_delimitarIdentificador($llavePrimaria);

        $llavePrimaria = str_replace('"', '__COMILLA_DOBLE__', $llavePrimaria);

        if (is_array($valor) && !empty($valor)) {
            $registros = [];

            foreach ($valor as $id) {
                $registros[] = $this->dondeCrudo(
                    $llavePrimaria . ' = ?', [$id]
                )->primero();
            }

            return $registros;
        } else {
            return $this->dondeCrudo(
                $llavePrimaria . ' = ?', [$valor]
            )->primero();
        }
    }

    // Fin consultas básicas por medio de métodos.

    // Inicio instrucciones insertar, actualizar, eliminar, vaciar y restaurar.

    /**
     * Inserta un nuevo registro en la base de datos.
     *
     * @param array $registros registros
     * 
     * @return int
     */
    public function insertar($registros = [])
    {
        $tabla = $this->_delimitarIdentificador($this->_tabla);

        if (is_array($registros) && !empty($registros)) {
            $registros = array_is_list($registros) ? $registros : [$registros];

            $camposTabla = $this->_obtenerCamposTabla(
                array_keys(
                    $this->_filtrarRegistro(
                        $registros[0], $this->_propiedades['insertables']
                    )
                )
            );

            $campos = $this->_delimitarIdentificador(
                $this->_obtenerCamposInsercionP($camposTabla)
            );

            $parametros = '';

            $valores = [];

            foreach ($registros as $registro) {
                if (self::class != $this->_propiedades['claseLlamada']) {
                    $registro = $this->_mutarPropiedades(
                        'asignar', $this->_propiedades['claseLlamada'], $registro
                    );
                }

                $parametros .= (
                    '(' . $this->_obtenerParametrosInsercionP(
                        $registro, $camposTabla
                    ) . '),'
                );

                $valores[] = $this->_obtenerValoresInsercionP(
                    $registro, $camposTabla
                );
            }

            $parametros = substr($parametros, 0, -1);

            $valores = array_merge(...$valores);

            return $this->_procesarConsultaSQL(
                'insert into ' . $tabla
                . ' (' . $campos . ') values ' . $parametros,
                $valores
            );
        } else {
            $this->_configurarRegistroTiempo();

            $campos = $this->_delimitarIdentificador(
                $this->_obtenerCamposInsercion()
            );

            $parametros = $this->_obtenerParametrosInsercion();

            $valores = $this->_obtenerValoresInsercion();

            return $this->_procesarConsultaSQL(
                'insert into ' . $tabla
                . ' (' . $campos . ') values (' . $parametros . ')',
                $valores
            );
        }
    }

    /**
     * Inserta un nuevo registro en la base de datos y obtiene el último id generado.
     *
     * @param array $registros registros
     * 
     * @return int
     */
    public function insertarObtenerId($registros = [])
    {
        $this->insertar($registros);

        return intval(Conexion::$conexion->lastInsertId());
    }

    /**
     * Actualiza un registro en la base de datos.
     *
     * @param array $registro registro
     * 
     * @return int
     */
    public function actualizar($registro = [])
    {
        $tabla = $this->_delimitarIdentificador($this->_tabla);

        if (is_array($registro) && !empty($registro)) {
            $parametros = $this->_obtenerParametrosActualizacionP($registro);
        } else {
            $parametros = $this->_obtenerParametrosActualizacion();
        }

        if ($parametros) {
            $resultado = $this->_procesarConsultaSQL(
                'update ' . $tabla
                . ' set ' . $parametros . ' '
                . $this->_condiciones,
                $this->_parametros
            );

            if ($resultado > 0 && $this->_verificarCamposRegistroTiempo()) {
                $this->_procesarConsultaSQL(
                    'update ' . $tabla
                    . ' set ' . $this->_propiedades['actualizadoEn']
                    . " = '" . $this->_obtenerFechaHoraActual()
                    . "' " . $this->_condiciones,
                    $this->_parametros
                );
            }

            return $resultado;
        }

        return 0;
    }

    /**
     * Actualiza o inserta un nuevo registro en la base de datos.
     *
     * @param array $propiedades propiedades
     * @param array $valores     valores
     * 
     * @return int
     */
    public function actualizarOInsertar($propiedades, $valores = [])
    {
        $condiciones = '';
        $parametros = [];

        foreach ($propiedades as $campo => $valor) {
            $condiciones .= $campo . ' = ? y ';
            $parametros[] = $valor;
        }

        $condiciones = substr($condiciones, 0, -2);

        $this->dondeCrudo($condiciones, $parametros);

        if ($this->existe()) {
            if ($this->_verificarCamposRegistroTiempo()) {
                $actualizadoEn = $this->_propiedades['actualizadoEn'];
                $valores[$actualizadoEn] = $this->_obtenerFechaHoraActual();
            }

            return $this->actualizar($valores);
        } else {
            $registro = array_merge($propiedades, $valores);

            return $this->insertar($registro);
        }
    }

    /**
     * Elimina un registro en la base de datos.
     * 
     * @param bool $forzado forzado
     *
     * @return int
     */
    public function eliminar($forzado = false)
    {
        if ($this->_verificarCampoEliminacionSuave() && $forzado === false) {
            return $this->_procesarConsultaSQL(
                'update ' . $this->_tabla
                . ' set ' . $this->_propiedades['eliminadoEn']
                . " = '" . $this->_obtenerFechaHoraActual()
                . "'" . $this->_condiciones
                . ($this->_condiciones ? 'and ' : ' where ')
                . $this->_propiedades['eliminadoEn'] . ' is null',
                $this->_parametros
            );
        } else {
            return $this->_procesarConsultaSQL(
                'delete from ' . $this->_tabla
                . ' ' . $this->_condiciones, $this->_parametros
            );
        }
    }

    /**
     * Elimina todos los registros en la tabla y reinicia 
     * el contador auto incrementable.
     *
     * @param bool $forzado forzado
     * 
     * @return bool
     */
    public function vaciar($forzado = false)
    {
        $sentencias = match (Configuracion::config('BD_CONTROLADOR')) {
            'mysql' => MySQL::obtenerSentenciasTruncar($this->_tabla, $forzado),
            'pgsql' => PostgreSQL::obtenerSentenciasTruncar($this->_tabla, $forzado),
            'sqlite' => SQLite::obtenerSentenciasTruncar($this->_tabla, $forzado),
            'sqlsrv' => SQLServer::obtenerSentenciasTruncar($this->_tabla, $forzado),
            default => []
        };

        foreach ($sentencias as $sentencia) {
            $this->_procesarConsultaSQL($sentencia);
        }

        return true;
    }

    /**
     * Restaura los registros que han sido eliminados de forma suave.
     * 
     * @return int
     */
    public function restaurar()
    {
        if ($this->_verificarCampoEliminacionSuave()) {
            return $this->_procesarConsultaSQL(
                'update ' . $this->_tabla
                . ' set ' . $this->_propiedades['eliminadoEn']
                . ' = null' . $this->_condiciones
                . ($this->_condiciones ? 'and ' : ' where ')
                . $this->_propiedades['eliminadoEn'] . ' is not null',
                $this->_parametros
            );
        }

        return 0;
    }

    // Fin instrucciones insertar, actualizar, eliminar, vaciar y restaurar.

    /**
     * Realiza una consulta SQL en español.
     *
     * @param string       $consulta    consulta
     * @param array|string $parametros  parametros
     * @param string       $tipoRetorno tipoRetorno
     * 
     * @return array|string|int
     */
    public function consulta($consulta, $parametros = [], $tipoRetorno = null)
    {
        $tipoRetorno = $tipoRetorno 
            ?? Configuracion::config('TIPO_RETORNO', PIPE::CLASE);

        return $this->_procesarConsultaSQL(
            $consulta, $parametros, $tipoRetorno, false
        );
    }

    /**
     * Realiza una consulta SQL nativa.
     *
     * @param string       $consulta    consulta
     * @param array|string $parametros  parametros
     * @param string       $tipoRetorno tipoRetorno
     * 
     * @return array|string|int
     */
    public function consultaNativa(
        $consulta, $parametros = [], $tipoRetorno = null
    ) {
        $tipoRetorno = $tipoRetorno 
            ?? Configuracion::config('TIPO_RETORNO', PIPE::CLASE);

        return $this->_procesarConsultaSQL(
            $consulta, $parametros, $tipoRetorno
        );
    }

    /**
     * Realiza una sentencia SQL en español.
     *
     * @param string $sentencia sentencia
     * 
     * @return int|bool
     */
    public function sentencia($sentencia)
    {
        return $this->_procesarConsultaSQL($sentencia, [], null, false);
    }

    /**
     * Realiza una sentencia SQL nativa.
     *
     * @param string $sentencia sentencia
     * 
     * @return int|bool
     */
    public function sentenciaNativa($sentencia)
    {
        return $this->_procesarConsultaSQL($sentencia);
    }

    /**
     * Obtiene el resultado de una consulta SQL.
     *
     * @param string|null $tipoRetorno tipoRetorno
     * 
     * @return array|string
     */
    public function obtener($tipoRetorno = null)
    {
        $tipoRetorno = $tipoRetorno ?? Configuracion::config(
            'TIPO_RETORNO', PIPE::CLASE
        );

        if ($tipoRetorno == PIPE::SQL) {
            return $this->_obtenerConsultaSQL($tipoRetorno, true);
        }

        return $this->_obtenerDatosConsultaSQL($tipoRetorno);
    }

    /**
     * Establece los datos relacionados a un modelo 
     * que se obtendrán junto a los resultados de la consulta SQL.
     *
     * @return $this
     */
    public function relaciones()
    {
        $this->_relaciones = func_get_args();

        return $this;
    }

    /**
     * Establece los datos relacionados a la instancia de un modelo.
     *
     * @return $this
     */
    public function relacionar()
    {
        $parametros = func_get_args();

        foreach ($parametros as $parametro) {
            $this->{$parametro} = $this->_obtenerRelacion(
                $this, $parametro, PIPE::CLASE
            );
        }

        return $this;
    }

    /**
     * Prepara y obtiene los registros a insertar.
     *
     * @param array $registros registros
     * 
     * @return array
     */
    public function obtenerRegistrosInsertar($registros)
    {
        foreach ($registros as $clave => $valor) {
            return is_string($clave) ? [$registros] : $registros;
        }
    }

    /**
     * Obtiene los datos asignando una o varias claves personalizadas.
     *
     * @param string|array $campo       campo
     * @param string       $tipoRetorno tipoRetorno
     * 
     * @return array|string
     * 
     * @throws \PIPE\Excepciones\ORMExcepcion
     */
    public function obtenerClave($campo, $tipoRetorno = PIPE::ARREGLO)
    {
        if (in_array($tipoRetorno, [PIPE::CLASE, PIPE::SQL])) {
            Error::mostrar(Mensaje::$mensajes['RETORNO_NO_SOPORTADO']);
        }

        if ($tipoRetorno == PIPE::JSON) {
            $datos = $this->obtenerDatosClavePersonalizada(
                $this->_obtenerDatosConsultaSQL(PIPE::ARREGLO), $campo
            );

            return json_encode($datos);
        }

        return $this->obtenerDatosClavePersonalizada(
            $this->_obtenerDatosConsultaSQL($tipoRetorno), $campo
        );
    }

    /**
     * Extrae el valor de la clave seleccionada.
     *
     * @param string $campo       campo
     * @param string $tipoRetorno tipoRetorno
     * 
     * @return array|string
     * 
     * @throws \PIPE\Excepciones\ORMExcepcion
     */
    public function extraer($campo, $tipoRetorno = PIPE::ARREGLO)
    {
        if (!in_array($tipoRetorno, [PIPE::ARREGLO, PIPE::JSON])) {
            Error::mostrar(Mensaje::$mensajes['RETORNO_NO_SOPORTADO']);
        }

        if ($tipoRetorno == PIPE::JSON) {
            $datos = $this->extraerClave(
                $this->_obtenerDatosConsultaSQL(PIPE::ARREGLO), $campo
            );

            return json_encode($datos);
        }

        return $this->extraerClave(
            $this->_obtenerDatosConsultaSQL($tipoRetorno), $campo
        );
    }

    /**
     * Obtiene el valor del campo seleccionado.
     *
     * @param string $campo campo
     *
     * @return mixed|null
     */
    public function valor($campo)
    {
        $datos = $this->extraer($campo);

        if (isset($datos[0]) && $datos[0]
            && (is_numeric($datos[0]) || is_string($datos[0]))
        ) {
            return $datos[0];
        }

        return null;
    }

    // Fin métodos públicos.

    // Inicio métodos privados.

    /**
     * Procesa y obtiene los datos de una consulta SQL.
     *
     * @param string       $tipoRetorno     tipoRetorno
     * @param string       $consultaUsuario consultaUsuario
     * @param array|string $parametros      parametros
     * 
     * @return array|string
     * 
     * @throws \PIPE\Excepciones\ORMExcepcion|\PIPE\Excepciones\SQLExcepcion
     */
    private function _obtenerDatosConsultaSQL(
        $tipoRetorno, 
        $consultaUsuario = '', 
        $parametros = []
    ) {
        if ($tipoRetorno != PIPE::CLASE 
            && $tipoRetorno != PIPE::OBJETO 
            && $tipoRetorno != PIPE::ARREGLO 
            && $tipoRetorno != PIPE::JSON
        ) {
            Error::mostrar(
                Mensaje::$mensajes['TIPO_DATO_DESCONOCIDO'] . ': ' . $tipoRetorno
            );
        }

        if ($parametros == PIPE::OBJETO 
            || $parametros == PIPE::ARREGLO 
            || $parametros == PIPE::JSON
        ) {
            $tipoRetorno = $parametros;
        }

        if (is_array($this->_parametros) && !empty($this->_parametros)) {
            $parametros = $this->_parametros;
        }

        if ($consultaUsuario == '') {
            $consultaUsuario = $this->_obtenerConsultaSQL($tipoRetorno);
        }

        try {
            if (is_array($parametros) && !empty($parametros)) {
                $consulta = Conexion::$conexion->prepare($consultaUsuario);

                $consulta->execute($parametros);
            } else {
                $consulta = Conexion::$conexion->query($consultaUsuario);
            }

            if ($tipoRetorno == PIPE::CLASE) {
                if (!$this->_agrupar) {
                    $this->_propiedades['RETORNO_CLASE'] = true;
                    $this->_propiedades['relaciones'] = $this->_relaciones;
                }

                $parametros = [
                    PDO::FETCH_CLASS,
                    self::class,
                    ['propiedades' => $this->_propiedades]
                ];
            } elseif ($tipoRetorno == PIPE::OBJETO) {
                $parametros = [PDO::FETCH_OBJ];
            } else {
                $parametros = [PDO::FETCH_ASSOC];
            }

            $registros = $consulta->fetchAll(...$parametros);

            return $this->_convertirRegistros($registros, $tipoRetorno);
        } catch (PDOException $e) {
            Error::mostrar(
                $e->errorInfo[0]
                    . ' - ' . $e->errorInfo[1]
                    . ' - ' . $e->errorInfo[2], true
            );
        }
    }

    /**
     * Convierte los registros al tipo de retorno especificado.
     *
     * @param array  $registros   registros
     * @param string $tipoRetorno tipoRetorno
     * 
     * @return array|string
     */
    private function _convertirRegistros($registros, $tipoRetorno)
    {
        if ($tipoRetorno != PIPE::CLASE && $this->_relaciones) {
            $pipe = new self($this->_propiedades);

            foreach ($registros as $clave => $registro) {
                foreach ($this->_relaciones as $relacion) {
                    $valorLlavePrimaria = $tipoRetorno == PIPE::OBJETO
                        ? $registro->{$this->_propiedades['llavePrimaria']}
                        : $registro[$this->_propiedades['llavePrimaria']];

                    $pipe = $pipe->encontrar($valorLlavePrimaria);

                    $registroRelacion = $this->_obtenerRelacion(
                        $pipe, $relacion, 
                        $tipoRetorno == PIPE::JSON ? PIPE::ARREGLO : $tipoRetorno
                    );

                    $tipoRetorno == PIPE::OBJETO 
                        ? $registro->{$relacion} = $registroRelacion
                        : $registro[$relacion] = $registroRelacion;
                }

                $registros[$clave] = $registro;
            }
        }

        if ($this->_propiedades['claseLlamada'] != self::class) {
            $registros = $this->_mutarRegistros('obtener', $registros);
        }

        if ($tipoRetorno == PIPE::JSON) {
            $registros = json_encode($registros);
        }

        return $registros;
    }

    /**
     * Realiza una asignación u obtención personalizada
     * de los valores de las propiedades.
     *
     * @param string       $accion   accion
     * @param string       $clase    clase
     * @param array|object $registro registro
     * 
     * @return array|object
     */
    private function _mutarPropiedades($accion, $clase, $registro)
    {
        $instancia = new $clase();
        $esArreglo = is_array($registro) ? true : false;

        foreach ($registro as $clave => $valor) {
            $metodo = strpos($clave, '_') === false
                ? 'mutar' . $clave . $accion
                : 'mutar' . (str_replace('_', '', $clave)) . $accion;

            if (method_exists($clase, $metodo)) {
                $valorMutado = $instancia->{$metodo}($valor);

                if ($esArreglo) {
                    $registro[$clave] = $valorMutado;
                } else {
                    $registro->{$clave} = $valorMutado;
                }
            }
        }

        return $registro;
    }

    /**
     * Realiza una asignación u obtención personalizada
     * de los valores de los registros.
     *
     * @param string $accion    accion
     * @param array  $registros registros
     * 
     * @return array
     */
    private function _mutarRegistros($accion, $registros)
    {
        foreach ($registros as $clave => $registro) {
            $registros[$clave] = $this->_mutarPropiedades(
                $accion, $this->_propiedades['claseLlamada'], $registro
            );
        }

        return $registros;
    }

    /**
     * Obtiene la consulta SQL generada.
     *
     * @param string $tipoRetorno        tipoRetorno
     * @param bool   $traducirParametros traducirParametros
     * 
     * @return string
     */
    private function _obtenerConsultaSQL($tipoRetorno, $traducirParametros = false)
    {
        $camposPivot = trim($this->_campos);

        if ($camposPivot == '*') {
            $camposPivot = implode(',', $this->_obtenerCamposTabla());
        }

        $camposPivot = explode(',', $camposPivot);
        $campos = [];

        foreach ($camposPivot as $campo) {
            $campo = trim($campo);

            $condicion = !empty($this->_propiedades['visibles'])
                ? in_array($campo, $this->_propiedades['visibles'])
                : !in_array($campo, $this->_propiedades['ocultos']);

            if ($condicion) {
                if (preg_match('/\s/', $campo)) {
                    $campos[] = $campo;
                } elseif (str_contains($campo, '.')) {
                    $campoPartes = explode('.', $campo);

                    $campos[] = (
                        $this->_delimitarIdentificador($campoPartes[0])
                        . '.' . $this->_delimitarIdentificador($campoPartes[1])
                    );
                } else {
                    $campos[] = $this->_delimitarIdentificador($campo);
                }
            }
        }

        if (($tipoRetorno == PIPE::CLASE
            && !in_array(
                $this->_delimitarIdentificador(
                    $this->_propiedades['llavePrimaria']
                ), $campos
            )
            && !$this->_agrupar)
            || $this->_relaciones
        ) {
            $tabla = $this->_alias ? $this->_alias : $this->_tabla;

            $campos[] = $this->_delimitarIdentificador($tabla)
                . '.' . $this->_delimitarIdentificador(
                    $this->_propiedades['llavePrimaria']
                );
        }

        $campos = implode(',', $campos);

        $alias = $this->_alias ? 'as ' . $this->_alias : '';

        $condicion = $this->_verificarCampoEliminacionSuave()
            ? (
                ($this->_condiciones ? 'and ' : ' where ')
                . $this->_delimitarIdentificador($this->_propiedades['eliminadoEn'])
                 . ' is null'
            ) : '';

        $sql = 'select ' . $this->_distinto
            . ' ' . $campos
            . ' from ' . $this->_delimitarIdentificador($this->_tabla)
            . ' ' . $alias
            . ' ' . $this->_unir
            . ' ' . $this->_unirDerecha
            . ' ' . $this->_unirIzquierda
            . ' ' . $this->_condiciones
            . ' ' . $condicion
            . ' ' . $this->_agrupar
            . ' ' . $this->_teniendo
            . ' ' . $this->_ordenar
            . ' ' . $this->_limite;

        $comandos = explode(' ', $sql);

        return $this->_obtenerSQL($comandos, $traducirParametros);
    }

    /**
     * Obtiene el SQL a través de un arreglo de comandos.
     *
     * @param array $comandos           comandos
     * @param bool  $traducirParametros traducirParametros
     * 
     * @return string
     */
    private function _obtenerSQL($comandos, $traducirParametros)
    {
        $sql = '';

        foreach ($comandos as $comando) {
            if ($comando == '0' || !empty($comando)) {
                $sql = $sql . $comando . ' ';
            }
        }

        if ($traducirParametros) {
            $contador = 0;

            while (strpos($sql, '?') > -1) {
                $nuevo = $this->_parametros[$contador] ?? '__PARAMETRO37812__';
                $nuevo = is_string($nuevo) && $nuevo != '__PARAMETRO37812__' 
                    ? "'" . $nuevo . "'" : $nuevo;

                $sql = $this->remplazarPrimeraCadena('?', $nuevo, $sql);
                $contador++;
            }

            $sql = str_replace('__PARAMETRO37812__', '?', $sql);
        }

        return trim($sql);
    }

    /**
     * Obtiene todos los campos de la tabla en la base de datos.
     *
     * @param array $camposHabilitados camposHabilitados
     * 
     * @return array
     */
    private function _obtenerCamposTabla($camposHabilitados = [])
    {
        if (is_array($camposHabilitados) && !empty($camposHabilitados)) {
            if ($this->_verificarCamposRegistroTiempo()) {
                array_push($camposHabilitados, $this->_propiedades['creadoEn']);
                array_push($camposHabilitados, $this->_propiedades['actualizadoEn']);
            }

            if ($this->_verificarCampoEliminacionSuave()) {
                array_push($camposHabilitados, $this->_propiedades['eliminadoEn']);
            }

            return $camposHabilitados;
        }

        $controlador = Configuracion::config('BD_CONTROLADOR');

        $baseDatos = Configuracion::config('BD_BASEDATOS');

        $columna = $controlador == 'sqlite' ? 1 : 0;

        $consultaColumna = match ($controlador) {
            'mysql' => MySQL::obtenerSentenciaObtencionCampos(
                $baseDatos, $this->_tabla
            ),
            'pgsql' => PostgreSQL::obtenerSentenciaObtencionCampos(
                $baseDatos, $this->_tabla
            ),
            'sqlite' => SQLite::obtenerSentenciaObtencionCampos(
                $this->_tabla
            ),
            'sqlsrv' => SQLServer::obtenerSentenciaObtencionCampos(
                $baseDatos, $this->_tabla
            ),
            default => ''
        };

        $consulta = Conexion::$conexion->query($consultaColumna);

        return $consulta->fetchAll(PDO::FETCH_COLUMN, $columna);
    }

    /**
     * Procesa una consulta SQL.
     *
     * @param string $consulta    consulta
     * @param array  $parametros  parametros
     * @param string $tipoRetorno tipoRetorno
     * @param bool   $nativa      nativa
     * 
     * @return array|int|string
     * 
     * @throws \PIPE\Excepciones\ORMExcepcion|\PIPE\Excepciones\SQLExcepcion
     */
    private function _procesarConsultaSQL(
        $consulta, $parametros = [], $tipoRetorno = null, $nativa = true
    ) {
        $tipoRetorno = $tipoRetorno ?? Configuracion::config(
            'TIPO_RETORNO', PIPE::CLASE
        );

        if ($tipoRetorno == PIPE::SQL || $parametros == PIPE::SQL) {
            Error::mostrar(Mensaje::$mensajes['RETORNO_SQL_NO_SOPORTADO']);
        }

        if ($nativa == false) {
            $consulta = $this->_traducirConsultaSQL($consulta);
        }

        $posicionSelect = stripos($consulta, 'select');
        $posicionFrom = stripos($consulta, 'from');

        if ($posicionSelect !== false
            && $posicionFrom !== false
            && $posicionSelect < $posicionFrom
        ) {
            return $this->_obtenerDatosConsultaSQL(
                $tipoRetorno, $consulta, $parametros
            );
        } else {
            try {
                if (is_array($parametros) && !empty($parametros)) {
                    $pdoConsulta = Conexion::$conexion->prepare($consulta);

                    $pdoConsulta->execute($parametros);

                    return $pdoConsulta->rowCount();
                } else {
                    return Conexion::$conexion->exec($consulta);
                }
            } catch (PDOException $e) {
                Error::mostrar(
                    $e->errorInfo[0]
                        . ' - ' . $e->errorInfo[1]
                        . ' - ' . $e->errorInfo[2], true
                );
            }
        }
    }

    /**
     * Traduce una consulta SQL en español a una consulta SQL nativa.
     *
     * @param string $consulta consulta
     * 
     * @return string
     */
    private function _traducirConsultaSQL($consulta)
    {
        // Palabras reservadas para la consulta en español.

        $consultaUsuario = $consulta;
        $consulta = ' ' . $consulta . ' ';
        $palabras = explode(' ', $consulta);
        $cantPalabras = count($palabras);

        $clausulas = [
            'select' => 'seleccionar', 'distinct' => 'distinto', '*' => 'todo',
            'as' => 'alias', 'from' => 'de', 'join' => 'unir', 'right' => 'derecha',
            'left' => 'izquierda', 'on' => 'en', 'where' => 'donde',
            'group' => 'agrupar', 'having' => 'teniendo', 'order' => 'ordenar',
            'limit' => 'limite', 'by' => 'por', 'exists' => 'existe', 'is' => 'es',
            'null' => 'nulo', 'or' => 'o', 'xor' => 'xo', 'and' => 'y',
            'not' => 'no', 'between' => 'entre', 'like' => 'como',
            'case' => 'caso', 'when' => 'cuando', 'then' => 'entonces',
            'else' => 'sino', 'end' => 'fin', 'insert' => 'insertar',
            'into' => 'dentro', 'values' => 'valores', 'update' => 'actualizar',
            'set' => 'asignar', 'delete' => 'eliminar'
        ];

        for ($i = 0; $i < $cantPalabras; $i++) {
            foreach ($clausulas as $clave => $valor) {
                $condicion = $this->validarCadenaIndependiente(
                    $valor, ' ' . $palabras[$i] . ' ', false
                ) && strlen($palabras[$i]) > 0;

                if ($condicion) {
                    $palabras[$i] = str_ireplace(
                        $valor, ' ' . $clave . ' ', $palabras[$i]
                    );
                }
            }
        }

        $consulta = implode(' ', $palabras);

        // Funciones.

        $consulta = str_ireplace('concatenar', 'concat', $consulta);
        $consulta = str_ireplace('promedio', 'avg', $consulta);
        $consulta = str_ireplace('contar', 'count', $consulta);
        $consulta = str_ireplace('maximo', 'max', $consulta);
        $consulta = str_ireplace('minimo', 'min', $consulta);
        $consulta = str_ireplace('suma', 'sum', $consulta);

        $consultaTraducida = $consulta;

        // Traducir solo lo que está fuera de comillas.

        $partesUsuario = [];
        $partesTraducido = [];

        // Buscamos todo lo que se encuentre dentro de comillas dobles o simples.

        $i = 0;

        while (strpos($consultaUsuario, "'") > -1
            || strpos($consultaUsuario, '"') > -1
        ) {
            $consultaUsuario = $this->remplazarPrimeraCadena(
                "'", "?$i", $consultaUsuario
            );

            $consultaUsuario = $this->remplazarPrimeraCadena(
                '"', "?$i", $consultaUsuario
            );

            $i++;
        }

        // Guardamos en un arreglo lo que el usuario ingreso dentro de comillas.

        $k = 0;

        for ($j = 0; $j < $i; $j++) {
            $in = $j;
            $fn = $j + 1;

            if ($j % 2 == 0) {
                $partesUsuario[$k] = "'" . substr(
                    $consultaUsuario,
                    strpos($consultaUsuario, "?$in") + 2,
                    (
                        strpos($consultaUsuario, "?$fn")
                        - strpos($consultaUsuario, "?$in") - 2
                    )
                ) . "'";

                $k++;
            }
        }

        /**
         * Buscamos todo lo que se encuentre dentro
         * de comillas dobles o simples en la consulta traducida.
         */

        $i = 0;

        while (strpos($consulta, "'") > -1 || strpos($consulta, '"') > -1) {
            $consulta = $this->remplazarPrimeraCadena("'", "?$i", $consulta);
            $consulta = $this->remplazarPrimeraCadena('"', "?$i", $consulta);
            $i++;
        }

        /**
         * Guardamos en un arreglo lo que se encuentre
         * dentro de comillas en la consulta traducida.
         */

        $k = 0;

        for ($j = 0; $j < $i; $j++) {
            $in = $j;
            $fn = $j + 1;

            if ($j % 2 == 0) {
                $partesTraducido[$k] = substr(
                    $consulta,
                    strpos($consulta, "?$in") + 2,
                    (strpos($consulta, "?$fn") - strpos($consulta, "?$in") - 2)
                );

                $k++;
            }
        }

        /**
         * Remplazamos lo que está dentro de comillas
         * traducido por lo que ingreso el usuario entre comillas.
         */

        $cantPartesTraducido = count($partesTraducido);

        for ($i = 0; $i < $cantPartesTraducido; $i++) {
            if (strpos($consultaTraducida, "'" . $partesTraducido[$i]) . "'" > -1) {
                $consultaTraducida = str_replace(
                    "'" . $partesTraducido[$i] . "'",
                    $partesUsuario[$i], $consultaTraducida
                );
            }

            if (strpos($consultaTraducida, '"' . $partesTraducido[$i]) . '"' > -1) {
                $consultaTraducida = str_replace(
                    '"' . $partesTraducido[$i] . '"',
                    $partesUsuario[$i], $consultaTraducida
                );
            }
        }

        return str_replace('__COMILLA_DOBLE__', '"', $consultaTraducida);
    }

    /**
     * Obtiene fecha y hora actual según la zona horaria.
     *
     * @return string
     */
    private function _obtenerFechaHoraActual()
    {
        $zonaHoraria = Configuracion::config('ZONA_HORARIA', 'UTC');
        $dateTime = new DateTime($zonaHoraria);

        return $dateTime->format('Y-m-d H:i:s');
    }

    /**
     * Asigna los datos relacionados a un modelo.
     *
     * @param self   $pipe        pipe
     * @param string $nombre      nombre
     * @param string $tipoRetorno tipoRetorno
     * 
     * @return array|null
     */
    private function _obtenerRelacion(self $pipe, $nombre, $tipoRetorno = null)
    {
        $relaciones = [];

        if (!empty($pipe->_propiedades['tieneUno'])) {
            if (is_string($pipe->_propiedades['tieneUno'])) {
                $pipe->_propiedades['tieneUno'] = [
                    $pipe->_propiedades['tieneUno'] => null
                ];
            }

            $relacion = $pipe->_obtenerRelacionTieneUno(
                $pipe, $nombre, $tipoRetorno
            );

            $relaciones[$relacion['nombre'] ?? ''] = $relacion['registro'];
        }

        if (!empty($pipe->_propiedades['tieneMuchos'])) {
            if (is_string($pipe->_propiedades['tieneMuchos'])) {
                $pipe->_propiedades['tieneMuchos'] = [
                    $pipe->_propiedades['tieneMuchos'] => null
                ];
            }

            $relacion = $pipe->_obtenerRelacionTieneMuchos(
                $pipe, $nombre, $tipoRetorno
            );

            $relaciones[$relacion['nombre'] ?? ''] = $relacion['registros'];
        }

        if (!empty($pipe->_propiedades['perteneceAUno'])) {
            if (is_string($pipe->_propiedades['perteneceAUno'])) {
                $pipe->_propiedades['perteneceAUno'] = [
                    $pipe->_propiedades['perteneceAUno'] => null
                ];
            }

            $relacion = $pipe->_obtenerRelacionPerteneceAUno(
                $pipe, $nombre, $tipoRetorno
            );

            $relaciones[$relacion['nombre'] ?? ''] = $relacion['registro'];
        }

        if (!empty($pipe->_propiedades['perteneceAMuchos'])) {
            if (is_string($pipe->_propiedades['perteneceAMuchos'])) {
                $pipe->_propiedades['perteneceAMuchos'] = [
                    $pipe->_propiedades['perteneceAMuchos'] => null
                ];
            }

            $relacion = $pipe->_obtenerRelacionPerteneceAMuchos(
                $pipe, $nombre, $tipoRetorno
            );

            $relaciones[$relacion['nombre'] ?? ''] = $relacion['registros'];
        }

        return $relaciones[$nombre] ?? null;
    }

    /**
     * Asigna los datos de la relación tieneUno en el modelo.
     *
     * @param self   $pipe        pipe
     * @param string $nombre      nombre
     * @param string $tipoRetorno tipoRetorno
     * 
     * @return array
     * 
     * @throws \PIPE\Excepciones\ORMExcepcion
     */
    private function _obtenerRelacionTieneUno(self $pipe, $nombre, $tipoRetorno)
    {
        $propiedades = $pipe->_propiedades;

        foreach ($propiedades['tieneUno'] as $clase => $valores) {
            if (!class_exists($clase)) {
                Error::mostrar(
                    Mensaje::$mensajes['CLASE_NO_ENCONTRADA'] . ': ' . $clase
                );
            }

            $propiedadesClaseUnion = Modelo::obtenerPropiedadesClase($clase);
            $nombreRelacion = $valores['nombre'] ?? $propiedadesClaseUnion['tabla'];

            if ($nombre == $nombreRelacion) {
                $llavePrincipal = (
                    $valores['llavePrincipal'] ?? $propiedades['llavePrimaria']
                );

                $llaveForanea = substr(
                    Modelo::convertirModeloTabla($propiedades['clase']), 0, -1
                );

                $llaveForanea = $valores['llaveForanea'] ?? $llaveForanea . '_id';

                $condiciones = substr($pipe->_condiciones, 7);

                $pipe = PIPE::tabla($pipe->_tabla)
                    ->seleccionar($llavePrincipal)
                    ->dondeCrudo($condiciones, $pipe->_parametros)
                    ->primero(PIPE::OBJETO);

                $valorllavePrincipal = $pipe->{$llavePrincipal};

                $registro = new self($propiedadesClaseUnion);

                $registro->dondeCrudo(
                    $llaveForanea . ' = ?', [$valorllavePrincipal]
                );

                $registro = $registro->primero($tipoRetorno);

                return [
                    'nombre' => $nombreRelacion,
                    'registro' => $registro
                ];
            }
        }

        return [
            'nombre' => null,
            'registro' => null
        ];
    }

    /**
     * Asigna los datos de la relación tieneMuchos en el modelo.
     *
     * @param self   $pipe        pipe
     * @param string $nombre      nombre
     * @param string $tipoRetorno tipoRetorno
     * 
     * @return array
     * 
     * @throws \PIPE\Excepciones\ORMExcepcion
     */
    private function _obtenerRelacionTieneMuchos(self $pipe, $nombre, $tipoRetorno)
    {
        $propiedades = $pipe->_propiedades;

        foreach ($propiedades['tieneMuchos'] as $clase => $valores) {
            if (!class_exists($clase)) {
                Error::mostrar(
                    Mensaje::$mensajes['CLASE_NO_ENCONTRADA'] . ': ' . $clase
                );
            }

            $propiedadesClaseUnion = Modelo::obtenerPropiedadesClase($clase);
            $nombreRelacion = $valores['nombre'] ?? $propiedadesClaseUnion['tabla'];

            if ($nombre == $nombreRelacion) {
                $llavePrincipal = (
                    $valores['llavePrincipal'] ?? $propiedades['llavePrimaria']
                );

                $llaveForanea = substr(
                    Modelo::convertirModeloTabla($propiedades['clase']), 0, -1
                );

                $llaveForanea = $valores['llaveForanea'] ?? $llaveForanea . '_id';

                $condiciones = substr($pipe->_condiciones, 7);

                $pipe = PIPE::tabla($pipe->_tabla)
                    ->seleccionar($llavePrincipal)
                    ->dondeCrudo($condiciones, $pipe->_parametros)
                    ->primero(PIPE::OBJETO);

                $valorllavePrincipal = $pipe->{$llavePrincipal};

                $registros = new self($propiedadesClaseUnion);

                $registros->dondeCrudo(
                    $llaveForanea . ' = ?', [$valorllavePrincipal]
                );

                $registros = $registros->obtener($tipoRetorno);

                return [
                    'nombre' => $nombreRelacion,
                    'registros' => $registros
                ];
            }
        }

        return [
            'nombre' => null,
            'registros' => null
        ];
    }

    /**
     * Asigna los datos de la relación perteneceAUno en el modelo.
     *
     * @param self   $pipe        pipe
     * @param string $nombre      nombre
     * @param string $tipoRetorno tipoRetorno
     * 
     * @return array
     * 
     * @throws \PIPE\Excepciones\ORMExcepcion
     */
    private function _obtenerRelacionPerteneceAUno(self $pipe, $nombre, $tipoRetorno)
    {
        $propiedades = $pipe->_propiedades;

        foreach ($propiedades['perteneceAUno'] as $clase => $valores) {
            if (!class_exists($clase)) {
                Error::mostrar(
                    Mensaje::$mensajes['CLASE_NO_ENCONTRADA'] . ': ' . $clase
                );
            }

            $propiedadesClaseUnion = Modelo::obtenerPropiedadesClase($clase);
            $nombreRelacion = $valores['nombre'] ?? $propiedadesClaseUnion['tabla'];

            if ($nombre == $nombreRelacion) {
                $llavePrincipal = (
                    $valores['llavePrincipal'] 
                        ?? $propiedadesClaseUnion['llavePrimaria']
                );

                $llaveForanea = substr(
                    Modelo::convertirModeloTabla(
                        $propiedadesClaseUnion['clase']
                    ), 0, -1
                );

                $llaveForanea = $valores['llaveForanea'] ?? $llaveForanea . '_id';

                $condiciones = substr($pipe->_condiciones, 7);

                $pipe = PIPE::tabla($pipe->_tabla)
                    ->seleccionar($llaveForanea)
                    ->dondeCrudo($condiciones, $pipe->_parametros)
                    ->primero(PIPE::OBJETO);

                $valorllavePrincipal = $pipe->{$llaveForanea};

                $registro = new self($propiedadesClaseUnion);

                $registro->dondeCrudo(
                    $llavePrincipal . ' = ?', [$valorllavePrincipal]
                );

                $registro = $registro->primero($tipoRetorno);

                return [
                    'nombre' => $nombreRelacion,
                    'registro' => $registro
                ];
            }
        }

        return [
            'nombre' => null,
            'registro' => null
        ];
    }

    /**
     * Asigna los datos de la relación perteneceAMuchos en el modelo.
     *
     * @param self   $pipe        pipe
     * @param string $nombre      nombre
     * @param string $tipoRetorno tipoRetorno
     * 
     * @return array
     * 
     * @throws \PIPE\Excepciones\ORMExcepcion
     */
    private function _obtenerRelacionPerteneceAMuchos(
        self $pipe, $nombre, $tipoRetorno
    ) {
        $propiedades = $pipe->_propiedades;

        foreach ($propiedades['perteneceAMuchos'] as $clase => $valores) {
            if (!class_exists($clase)) {
                Error::mostrar(
                    Mensaje::$mensajes['CLASE_NO_ENCONTRADA'] . ': ' . $clase
                );
            }

            $propiedadesClaseUnion = Modelo::obtenerPropiedadesClase($clase);

            $modeloLocal = substr(
                Modelo::convertirModeloTabla($propiedades['clase']), 0, -1
            );

            $modeloUnion = substr(
                Modelo::convertirModeloTabla(
                    Modelo::obtenerClaseLlamada($clase)
                ), 0, -1
            );

            $modelos = [$modeloLocal, $modeloUnion];

            sort($modelos);

            $tablaUnion = $valores['tablaUnion'] ?? implode('_', $modelos);
            $nombreRelacion = $valores['nombre'] ?? $tablaUnion;

            if ($nombre == $nombreRelacion) {
                $llaveForaneaLocal = (
                    $valores['llaveForaneaLocal'] ?? $modeloLocal . '_id'
                );

                $llaveForaneaUnion = (
                    $valores['llaveForaneaUnion'] ?? $modeloUnion . '_id'
                );

                $registros = new self($propiedadesClaseUnion);

                $registros->unir(
                    $tablaUnion,
                    $propiedadesClaseUnion['tabla'] . '.'
                    .$propiedadesClaseUnion['llavePrimaria'],
                    $tablaUnion . '.' . $llaveForaneaUnion
                );

                $registros->dondeCrudo(
                    $tablaUnion . '.' . $llaveForaneaLocal
                        . ' = ?', $pipe->_parametros
                );

                $registros = $registros->obtener($tipoRetorno);

                return [
                    'nombre' => $nombreRelacion,
                    'registros' => $registros
                ];
            }
        }

        return [
            'nombre' => null,
            'registros' => null
        ];
    }

    /**
     * Configura las variables del registro del tiempo.
     *
     * @return void
     */
    private function _configurarRegistroTiempo()
    {
        $tiempo = $this->_propiedades['registroTiempo'] === true 
            ? $this->_obtenerFechaHoraActual() : null;

        $this->{$this->_propiedades['creadoEn']} = $tiempo;
        $this->{$this->_propiedades['actualizadoEn']} = $tiempo;
        $this->{$this->_propiedades['eliminadoEn']} = null;
    }

    /**
     * Obtiene los campos personalizados de insersión.
     *
     * @param array $camposTabla camposTabla
     * 
     * @return string
     */
    private function _obtenerCamposInsercionP($camposTabla)
    {
        return implode(',', $camposTabla);
    }

    /**
     * Obtiene los parámetros personalizados de insersión.
     *
     * @param array $registroFiltrado registroFiltrado
     * @param array $camposTabla      camposTabla
     * 
     * @return string
     */
    private function _obtenerParametrosInsercionP($registroFiltrado, $camposTabla)
    {
        $parametros = '';

        foreach ($camposTabla as $campo) {
            if ($this->_propiedades['llavePrimaria'] == $campo 
                && $registroFiltrado[$campo] === 'default'
            ) {
                $parametros .= $registroFiltrado[$campo] . ',';
            } else {
                $parametros .= '?,';
            }
        }

        return substr($parametros, 0, -1);
    }

    /**
     * Obtiene los valores personalizados de insersión.
     *
     * @param array $registroFiltrado registroFiltrado
     * @param array $camposTabla      camposTabla
     * 
     * @return array
     */
    private function _obtenerValoresInsercionP($registroFiltrado, $camposTabla)
    {
        $valores = [];

        foreach ($camposTabla as $campo) {
            if (!($this->_propiedades['llavePrimaria'] == $campo) 
                || !($registroFiltrado[$campo] === 'default')
            ) {
                if ($this->_propiedades['creadoEn'] == $campo
                    || $this->_propiedades['actualizadoEn'] == $campo
                ) {
                    $valores[] = $this->_obtenerFechaHoraActual();
                } else {
                    $valores[] = $registroFiltrado[$campo] ?? null;
                }
            }
        }

        return $valores;
    }

    /**
     * Obtiene los campos de insersión.
     *
     * @return string
     * 
     * @throws \PIPE\Excepciones\ORMExcepcion
     */
    private function _obtenerCamposInsercion()
    {
        $camposTabla = $this->_obtenerCamposTabla(
            $this->_propiedades['insertables']
        );

        foreach ($camposTabla as $campo) {
            if (!property_exists($this, $campo)) {
                Error::mostrar(
                    Mensaje::$mensajes['PROPIEDAD_NO_DEFINIDA'] . ': ' . $campo
                );
            }
        }

        return implode(',', $camposTabla);
    }

    /**
     * Obtiene los parámetros de insersión.
     *
     * @return string
     */
    private function _obtenerParametrosInsercion()
    {
        $parametros = '';

        $camposTabla = $this->_obtenerCamposTabla(
            $this->_propiedades['insertables']
        );

        foreach ($camposTabla as $campo) {
            if ($this->_propiedades['llavePrimaria'] == $campo 
                && $this->{$campo} === 'default'
            ) {
                $parametros .= $this->{$campo} . ',';
            } else {
                $parametros .= '?,';
            }
        }

        return substr($parametros, 0, -1);
    }

    /**
     * Obtiene los valores de insersión.
     *
     * @return array
     */
    private function _obtenerValoresInsercion()
    {
        $valores = [];

        $camposTabla = $this->_obtenerCamposTabla(
            $this->_propiedades['insertables']
        );

        foreach ($camposTabla as $campo) {
            if (!($this->_propiedades['llavePrimaria'] == $campo) 
                || !($this->{$campo} === 'default')
            ) {
                $valores[$campo] = $this->{$campo};
            }
        }

        if ($this->_propiedades['claseLlamada'] != self::class && $valores) {
            $valores = $this->_mutarRegistros('asignar', [$valores]);
            $valores = array_values($valores[0]);
        } else {
            $valores = array_values($valores);
        }

        return $valores;
    }

    /**
     * Obtiene los parámetros personalizados de actualización.
     *
     * @param array $registro registro
     * 
     * @return string
     */
    private function _obtenerParametrosActualizacionP($registro)
    {
        $registroFiltrado = $this->_filtrarRegistro(
            $registro, $this->_propiedades['actualizables']
        );

        if ($this->_propiedades['claseLlamada'] != self::class
            && $registroFiltrado
        ) {
            $registroFiltrado = $this->_mutarRegistros(
                'asignar', [$registroFiltrado]
            );

            $registroFiltrado = $registroFiltrado[0];
        }

        $parametros = '';

        foreach ($registroFiltrado as $campo => $valor) {
            if (is_string($valor)) {
                $valor = "'" . $valor . "'";
            } elseif (is_null($valor)) {
                $valor = 'null';
            }

            $campo = $this->_delimitarIdentificador($campo);

            $parametros .= $campo . ' = ' . $valor . ',';
        }

        return substr($parametros, 0, -1);
    }

    /**
     * Obtiene los parámetros de actualización.
     *
     * @return string
     */
    private function _obtenerParametrosActualizacion()
    {
        if (Configuracion::config('BD_CONTROLADOR') == 'sqlsrv') {
            unset($this->{$this->_propiedades['llavePrimaria']});
        }

        $camposTabla = $this->_obtenerCamposTabla(
            $this->_propiedades['actualizables']
        );

        if ($this->_propiedades['claseLlamada'] != self::class) {
            $valores = $this->primero(PIPE::OBJETO);
        } else {
            $consultaSQL = $this->seleccionar(...$camposTabla)->obtener(PIPE::SQL);

            $consulta = Conexion::$conexion->query($consultaSQL);

            $valores = $consulta->fetchAll(PDO::FETCH_OBJ);
            $valores = $valores ? $valores[0] : [];
        }

        $valoresPivote = [];

        foreach ($valores as $clave => $valor) {
            if (property_exists($this, $clave)
                && $this->{$clave} != $valor
            ) {
                $valoresPivote[$clave] = $this->{$clave};
            }
        }

        if ($this->_propiedades['claseLlamada'] != self::class && $valoresPivote) {
            $valoresPivote = $this->_mutarRegistros('asignar', [$valoresPivote]);
            $valoresPivote = $valoresPivote[0];
        }

        $parametros = '';

        foreach ($valoresPivote as $clave => $valor) {
            $clave = $this->_delimitarIdentificador($clave);

            if (is_numeric($valor) || is_string($valor) || is_null($valor)) {
                $parametros = is_null($valor)
                    ? $parametros . $clave . ' = null,'
                    : $parametros . $clave . " = '" . $valor . "',";
            }
        }

        return substr($parametros, 0, -1);
    }

    /**
     * Filtra el registro según los campos habilitados.
     *
     * @param array $registro          registro
     * @param array $camposHabilitados camposHabilitados
     * 
     * @return array
     */
    private function _filtrarRegistro($registro, $camposHabilitados)
    {
        if ($camposHabilitados) {
            $registrosFiltrados = [];

            foreach ($registro as $campo => $valor) {
                foreach ($camposHabilitados as $campoPivote) {
                    if ($campo == $campoPivote) {
                        $registrosFiltrados[$campoPivote] = $valor;
                    }
                }
            }

            return $registrosFiltrados;
        }

        return $registro;
    }

    /**
     * Verifica si los campos del registro del tiempo 
     * están definidos en la tabla de la base de datos.
     *
     * @return bool
     */
    private function _verificarCamposRegistroTiempo()
    {
        $camposTabla = $this->_obtenerCamposTabla();

        if ($this->_propiedades['registroTiempo'] === true 
            && in_array($this->_propiedades['creadoEn'], $camposTabla) 
            && in_array($this->_propiedades['actualizadoEn'], $camposTabla)
        ) {
            return true;
        }

        return false;
    }

    /**
     * Verifica si el campo de eliminación suave 
     * está definido en la tabla de la base de datos.
     *
     * @return bool
     */
    private function _verificarCampoEliminacionSuave()
    {
        $camposTabla = $this->_obtenerCamposTabla();

        if ($this->_propiedades['eliminacionSuave'] === true 
            && in_array($this->_propiedades['eliminadoEn'], $camposTabla)
        ) {
            return true;
        }

        return false;
    }

    /**
     * Obtiene el registro de un arreglo el cual contiene un solo elemento.
     *
     * @param array|string $registros   registros
     * @param string       $tipoRetorno tipoRetorno
     * 
     * @return object|array|string|null
     */
    private function _obtenerRegistroArreglo($registros, $tipoRetorno)
    {
        $registrosPivote = $tipoRetorno == PIPE::JSON
            ? json_decode($registros)
            : $registros;

        $conteoRegistros = count($registrosPivote);

        if ($conteoRegistros == 1) {
            $registros = $tipoRetorno == PIPE::JSON
                ? json_encode($registrosPivote[0])
                : $registrosPivote[0];
        } elseif ($conteoRegistros == 0) {
            $registros = null;
        }

        return $registros;
    }

    /**
     * Establece una condición con cláusula where en la consulta SQL.
     *
     * @param mixed  $campo     campo
     * @param mixed  $operador  operador
     * @param mixed  $parametro parametro
     * @param string $tipo      tipo
     * 
     * @return $this
     */
    private function _baseDonde(
        $campo, $operador, $parametro, $tipo
    ) {
        $esquemaLogico = match ($tipo) {
            'DONDE' => ['', 'and'],
            'O_DONDE' => ['', 'or'],
            'DONDE_NO' => ['not', 'and not'],
            'O_DONDE_NO' => ['not', 'or not'],
            default => ''
        };

        if (is_string($campo) && str_contains($campo, '->')) {
            if ($parametro == null) {
                $parametro = $operador;
                $operador = '=';
            }

            $propiedades = explode('->', $campo);

            $campo = $this->_delimitarIdentificador(
                array_shift($propiedades)
            );

            $sentencia = match (Configuracion::config('BD_CONTROLADOR')) {
                'mysql' => MySQL::obtenerSentenciaExtraccionJSON(
                    $campo, $propiedades
                ),
                'pgsql' => PostgreSQL::obtenerSentenciaExtraccionJSON(
                    $campo, $propiedades
                ),
                'sqlite' => SQLite::obtenerSentenciaExtraccionJSON(
                    $campo, $propiedades
                ),
                'sqlsrv' => SQLServer::obtenerSentenciaExtraccionJSON(
                    $campo, $propiedades
                ),
                default => ''
            };

            if (isset($this->condicionesAgrupadas)) {
                $operadorLogico = empty($this->condicionesAgrupadas)
                    ? $esquemaLogico[0] : $esquemaLogico[1];

                $this->condicionesAgrupadas .= (
                    $operadorLogico . ' ' . $sentencia . ' ' . $operador . ' ? '
                );
            } else {
                $operadorLogico = empty($this->_condiciones)
                    ? $esquemaLogico[0] : $esquemaLogico[1];

                if (empty($this->_condiciones)) {
                    $this->_condiciones = 'where ';
                }

                $this->_condiciones .= (
                    $operadorLogico . ' ' . $sentencia . ' ' . $operador . ' ? '
                );
            }

            array_push($this->_parametros, $parametro);
        } elseif (is_string($campo) || is_numeric($campo)) {
            if ($parametro == null) {
                $parametro = $operador;
                $operador = '=';
            }

            $campo = $this->_delimitarIdentificador($campo);

            if (isset($this->condicionesAgrupadas)) {
                $operadorLogico = empty($this->condicionesAgrupadas)
                    ? $esquemaLogico[0] : $esquemaLogico[1];

                $this->condicionesAgrupadas .= (
                    $operadorLogico . ' ' . $campo . ' ' . $operador . ' ? '
                );
            } else {
                $operadorLogico = empty($this->_condiciones)
                    ? $esquemaLogico[0] : $esquemaLogico[1];

                if (empty($this->_condiciones)) {
                    $this->_condiciones = 'where ';
                }

                $this->_condiciones .= (
                    $operadorLogico . ' ' . $campo . ' ' . $operador . ' ? '
                );
            }

            array_push($this->_parametros, $parametro);
        } elseif (is_array($campo) && array_is_list($campo)) {
            foreach ($campo as $valor) {
                if (is_array($valor) && array_is_list($valor)) {
                    if (isset($valor[2])) {
                        $parametro = $valor[2];
                        $operador = $valor[1];
                    } else {
                        $parametro = $valor[1];
                        $operador = '=';
                    }

                    $valor[0] = $this->_delimitarIdentificador($valor[0]);

                    if (isset($this->condicionesAgrupadas)) {
                        $operadorLogico = empty($this->condicionesAgrupadas)
                            ? $esquemaLogico[0] : $esquemaLogico[1];

                        $this->condicionesAgrupadas .= (
                            $operadorLogico . ' '
                                . $valor[0] . ' ' . $operador . ' ? '
                        );
                    } else {
                        $operadorLogico = empty($this->_condiciones)
                            ? $esquemaLogico[0] : $esquemaLogico[1];

                        if (empty($this->_condiciones)) {
                            $this->_condiciones = 'where ';
                        }

                        $this->_condiciones .= (
                            $operadorLogico . ' '
                                . $valor[0] . ' ' . $operador . ' ? '
                        );
                    }

                    array_push($this->_parametros, $parametro);
                }
            }
        } elseif (is_array($campo) && !array_is_list($campo)) {
            foreach ($campo as $clave => $valor) {
                $clave = $this->_delimitarIdentificador($clave);

                if (isset($this->condicionesAgrupadas)) {
                    $operadorLogico = empty($this->condicionesAgrupadas)
                        ? $esquemaLogico[0] : $esquemaLogico[1];

                    $this->condicionesAgrupadas .= (
                        $operadorLogico . ' '
                            . $clave . ' = ? '
                    );
                } else {
                    $operadorLogico = empty($this->_condiciones)
                        ? $esquemaLogico[0] : $esquemaLogico[1];

                    if (empty($this->_condiciones)) {
                        $this->_condiciones = 'where ';
                    }

                    $this->_condiciones .= (
                        $operadorLogico . ' '
                            . $clave . ' = ? '
                    );
                }

                array_push($this->_parametros, $valor);
            }
        } elseif ($campo instanceof Closure) {
            $this->condicionesAgrupadas = '';

            $operadorLogico = empty($this->_condiciones)
                ? $esquemaLogico[0] : $esquemaLogico[1];

            if (empty($this->_condiciones)) {
                $this->_condiciones .= 'where ';
            }

            $campo($this);

            $this->_condiciones .=  (
                $operadorLogico . ' (' .trim($this->condicionesAgrupadas) . ') '
            );

            unset($this->condicionesAgrupadas);
        }

        return $this;
    }

    /**
     * Establece una condición con cláusula
     * where y operador in en la consulta SQL.
     *
     * @param string       $campo      campo
     * @param string|array $valores    valores
     * @param array        $parametros parametros
     * @param string       $tipo       tipo
     * 
     * @return $this
     */
    private function _baseDondeEn($campo, $valores, $parametros, $tipo)
    {
        $esquemaLogico = match ($tipo) {
            'DONDE' => ['', 'and'],
            'O_DONDE' => ['', 'or'],
            'DONDE_NO' => ['', 'and', 'not'],
            'O_DONDE_NO' => ['', 'or', 'not'],
            default => ''
        };

        $marcadores = '';

        if (is_string($valores)) {
            $marcadores = trim($this->_traducirConsultaSQL($valores));
        } elseif (is_array($valores)) {
            $marcadores = implode(',', array_fill(0, count($valores), '?'));
        }

        $operadorNegacion = in_array($tipo, ['DONDE_NO', 'O_DONDE_NO'])
            ? $esquemaLogico[2] : '';

        $campo = $this->_delimitarIdentificador($campo);

        if (isset($this->condicionesAgrupadas)) {
            $operadorLogico = empty($this->condicionesAgrupadas)
                ? $esquemaLogico[0] : $esquemaLogico[1];

            $this->condicionesAgrupadas .= (
                $operadorLogico . ' ' . $campo . ' '
                . $operadorNegacion . ' in (' . $marcadores . ') '
            );
        } else {
            $operadorLogico = empty($this->_condiciones)
                ? $esquemaLogico[0] : $esquemaLogico[1];

            if (empty($this->_condiciones)) {
                $this->_condiciones = 'where ';
            }

            $this->_condiciones .= (
                $operadorLogico . ' ' . $campo . ' '
                . $operadorNegacion . ' in (' . $marcadores . ') '
            );
        }

        if (is_string($valores)) {
            $this->_parametros = array_merge($this->_parametros, $parametros);
        } elseif (is_array($valores)) {
            $this->_parametros = array_merge($this->_parametros, $valores);
        }

        return $this;
    }

    /**
     * Establece una condición con cláusula
     * where y operador between en la consulta SQL.
     *
     * @param string $campo   campo
     * @param array  $valores valores
     * @param string $tipo    tipo
     * 
     * @return $this
     */
    private function _baseDondeEntre($campo, $valores, $tipo)
    {
        $esquemaLogico = match ($tipo) {
            'DONDE' => ['', 'and'],
            'O_DONDE' => ['', 'or'],
            'DONDE_NO' => ['', 'and', 'not'],
            'O_DONDE_NO' => ['', 'or', 'not'],
            default => ''
        };

        $operadorNegacion = in_array($tipo, ['DONDE_NO', 'O_DONDE_NO'])
            ? $esquemaLogico[2] : '';

        $campo = $this->_delimitarIdentificador($campo);

        if (isset($this->condicionesAgrupadas)) {
            $operadorLogico = empty($this->condicionesAgrupadas)
                ? $esquemaLogico[0] : $esquemaLogico[1];

            $this->condicionesAgrupadas .= (
                $operadorLogico . ' ' . $campo . ' '
                . $operadorNegacion . ' between ? and ? '
            );
        } else {
            $operadorLogico = empty($this->_condiciones)
                ? $esquemaLogico[0] : $esquemaLogico[1];

            if (empty($this->_condiciones)) {
                $this->_condiciones = 'where ';
            }

            $this->_condiciones .= (
                $operadorLogico . ' ' . $campo . ' '
                . $operadorNegacion . ' between ? and ? '
            );
        }

        $this->_parametros = array_merge($this->_parametros, $valores);

        return $this;
    }

    /**
     * Establece una condición con cláusula
     * where y operador null en la consulta SQL.
     *
     * @param string $campo campo
     * @param string $tipo  tipo
     * 
     * @return $this
     */
    private function _baseDondeNulo($campo, $tipo)
    {
        $esquemaLogico = match ($tipo) {
            'DONDE' => ['', 'and'],
            'O_DONDE' => ['', 'or'],
            'DONDE_NO' => ['', 'and', 'not'],
            'O_DONDE_NO' => ['', 'or', 'not'],
            default => ''
        };

        $operadorNegacion = in_array($tipo, ['DONDE_NO', 'O_DONDE_NO'])
            ? $esquemaLogico[2] : '';

        $campo = $this->_delimitarIdentificador($campo);

        if (isset($this->condicionesAgrupadas)) {
            $operadorLogico = empty($this->condicionesAgrupadas)
                ? $esquemaLogico[0] : $esquemaLogico[1];

            $this->condicionesAgrupadas .= (
                $operadorLogico . ' ' . $campo . ' is '
                . $operadorNegacion . ' null '
            );
        } else {
            $operadorLogico = empty($this->_condiciones)
                ? $esquemaLogico[0] : $esquemaLogico[1];

            if (empty($this->_condiciones)) {
                $this->_condiciones = 'where ';
            }

            $this->_condiciones .= (
                $operadorLogico . ' ' . $campo . ' is '
                . $operadorNegacion . ' null '
            );
        }

        return $this;
    }

    /**
     * Establece una condición con cláusula where en la consulta SQL.
     *
     * @param mixed  $columna1 columna1
     * @param mixed  $operador operador
     * @param mixed  $columna2 columna2
     * @param string $tipo     tipo
     * 
     * @return $this
     */
    private function _baseDondeColumna(
        $columna1, $operador, $columna2, $tipo
    ) {
        $esquemaLogico = match ($tipo) {
            'DONDE' => ['', 'and'],
            'O_DONDE' => ['', 'or'],
            default => ''
        };

        if (is_string($columna1)) {
            if ($columna2 == null) {
                $columna2 = $operador;
                $operador = '=';
            }

            $columna1 = $this->_delimitarIdentificador($columna1);
            $columna2 = $this->_delimitarIdentificador($columna2);

            if (isset($this->condicionesAgrupadas)) {
                $operadorLogico = empty($this->condicionesAgrupadas)
                    ? $esquemaLogico[0] : $esquemaLogico[1];

                $this->condicionesAgrupadas .= (
                    $operadorLogico . ' ' . $columna1 . ' '
                    . $operador . ' ' . $columna2 . ' '
                );
            } else {
                $operadorLogico = empty($this->_condiciones)
                    ? $esquemaLogico[0] : $esquemaLogico[1];

                if (empty($this->_condiciones)) {
                    $this->_condiciones = 'where ';
                }

                $this->_condiciones .= (
                    $operadorLogico . ' ' . $columna1
                    . ' ' . $operador . ' ' . $columna2 . ' '
                );
            }
        } elseif (is_array($columna1) && array_is_list($columna1)) {
            foreach ($columna1 as $valor) {
                if (is_array($valor) && array_is_list($valor)) {
                    if (isset($valor[2])) {
                        $columna2 = $valor[2];
                        $operador = $valor[1];
                    } else {
                        $columna2 = $valor[1];
                        $operador = '=';
                    }

                    $valor[0] = $this->_delimitarIdentificador($valor[0]);
                    $columna2 = $this->_delimitarIdentificador($columna2);

                    if (isset($this->condicionesAgrupadas)) {
                        $operadorLogico = empty($this->condicionesAgrupadas)
                            ? $esquemaLogico[0] : $esquemaLogico[1];

                        $this->condicionesAgrupadas .= (
                            $operadorLogico . ' '
                                . $valor[0] . ' ' . $operador . ' ' . $columna2 . ' '
                        );
                    } else {
                        $operadorLogico = empty($this->_condiciones)
                            ? $esquemaLogico[0] : $esquemaLogico[1];

                        if (empty($this->_condiciones)) {
                            $this->_condiciones = 'where ';
                        }

                        $this->_condiciones .= (
                            $operadorLogico . ' '
                                . $valor[0] . ' ' . $operador . ' ' . $columna2 . ' '
                        );
                    }
                }
            }
        } elseif (is_array($columna1) && !array_is_list($columna1)) {
            foreach ($columna1 as $clave => $valor) {
                $clave = $this->_delimitarIdentificador($clave);

                if (isset($this->condicionesAgrupadas)) {
                    $operadorLogico = empty($this->condicionesAgrupadas)
                        ? $esquemaLogico[0] : $esquemaLogico[1];

                    $this->condicionesAgrupadas .= (
                        $operadorLogico . ' '
                            . $clave . ' = ' . $valor . ' '
                    );
                } else {
                    $operadorLogico = empty($this->_condiciones)
                        ? $esquemaLogico[0] : $esquemaLogico[1];

                    if (empty($this->_condiciones)) {
                        $this->_condiciones = 'where ';
                    }

                    $this->_condiciones .= (
                        $operadorLogico . ' '
                            . $clave . ' = ' . $valor . ' '
                    );
                }
            }
        }

        return $this;
    }

    /**
     * Delimita nombres de campos o tablas
     * para ser escapados según el motor de base de datos.
     *
     * @param string $identificador identificador
     * 
     * @return string
     */
    private function _delimitarIdentificador($identificador)
    {
        $identificador = explode(',', $identificador);

        $identificadorPivote = [];

        $controlador = Configuracion::config('BD_CONTROLADOR');

        foreach ($identificador as $valor) {
            if ($controlador == 'mysql') {
                $identificadorPivote[] = '`' . $valor . '`';
            } elseif ($controlador == 'pgsql') {
                $identificadorPivote[] = '"' . $valor . '"';
            } elseif ($controlador == 'sqlite') {
                $identificadorPivote[] = '"' . $valor . '"';
            } elseif ($controlador == 'sqlsrv') {
                $identificadorPivote[] = '[' . $valor . ']';
            }
        }
        
        return implode(',', $identificadorPivote);
    }

    // Fin métodos privados.
}
