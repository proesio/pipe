# Registro de cambios

Todos los cambios notables en este proyecto se documentarán en este archivo.

## [v8.2.0](https://github.com/proesio/pipe/compare/v8.1.0...v8.2.0) - 2026-12-16

- Implementación de método `mapear` en la clase `PIPE\ConstructorConsulta`.
- Implementación de delimitadores para escapar los identificadores de los motores de bases de datos en la clase `PIPE\Migracion\Migracion`.
- Solución de error al momento de asignar valor nulo en el método `conexion` de la clase `PIPE\PIPE`.

## [v8.1.0](https://github.com/proesio/pipe/compare/v8.0.0...v8.1.0) - 2026-12-10

- Implementación de delimitadores para escapar los identificadores de los motores de bases de datos.
- Implementación de ordenamiento por posición ordinal en el método `_obtenerCamposTabla` de la clase `PIPE\ConstructorConsulta`.
- Implementación que permite omitir la configuración `RUTA_MODELOS` en la clase `PIPE\Configuracion`.
- Refactorización de método `insertar` de la clase `PIPE\ConstructorConsulta` para mejora de rendimiento.

## [v8.0.0](https://github.com/proesio/pipe/compare/v7.2.0...v8.0.0) - 2026-10-11

- Implementación de soporte para `PHP` 8.3 o superior.
- Implementación de método `transaccion` en la clase `PIPE\PIPE`.
- Implementación de método `iniciarTransaccion` en la clase `PIPE\PIPE`.
- Implementación de método `confirmar` en la clase `PIPE\PIPE`.
- Implementación de método `revertir` en la clase `PIPE\PIPE`.
- Implementación de método `oDonde`.
- Implementación de método `dondeNo`.
- Implementación de método `oDondeNo`.
- Implementación de método `dondeEn`.
- Implementación de método `oDondeEn`.
- Implementación de método `dondeNoEn`.
- Implementación de método `oDondeNoEn`.
- Implementación de método `dondeEntre`.
- Implementación de método `oDondeEntre`.
- Implementación de método `dondeNoEntre`.
- Implementación de método `oDondeNoEntre`.
- Implementación de método `dondeNulo`.
- Implementación de método `oDondeNulo`.
- Implementación de método `dondeNoNulo`.
- Implementación de método `oDondeNoNulo`.
- Implementación de método `dondeColumna`.
- Implementación de método `oDondeColumna`.
- Implementación de método `dondeCrudo`.
- Implementación de método `conexion` en la clase `PIPE\Modelo` y `PIPE\Migracion`.
- Implementación de estandarización de formato de errores `SQL`.
- Implementación de soporte para múltiples conexiones a bases de datos de forma simultánea y dinámica.
- Implementación de obtención de modelos establecidos al iniciar la configuración de todas las conexiones de forma simultánea.
- Actualización de excepción `SQL` por `SQLExcepcion` y `ORM` por `ORMExcepcion`.
- Refactorización de método `donde`, estructurando una nueva sintaxis condicional.

## [v7.2.0](https://github.com/proesio/pipe/compare/v7.1.0...v7.2.0) - 2026-04-21

- Implementación de método `valor` para obtener el valor de un campo seleccionado.
- Implementación de traducción de palabras reservadas, `case` por `caso`, `when` por `cuando`, `then` por `entonces`, `else` por `sino` y `end` por `fin`.

## [v7.1.0](https://github.com/proesio/pipe/compare/v7.0.0...v7.1.0) - 2026-03-30

- Implementación de registro de actualización para el método `incrementar` y `decrementar` de la clase `PIPE\ConstructorConsulta`.

## [v7.0.0](https://github.com/proesio/pipe/compare/v6.0.0...v7.0.0) - 2025-12-25

- Implementación de soporte para `PHP` 8.2 o superior.
- Implementación de migraciones.
- Implementación de método `obtenerClave` para obtener los datos asignando una o varias claves personalizadas.
- Implementación de método `extraer` para obtener el valor de una clave seleccionada.
- Implementación de método `obtenerConexion` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerTabla` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerLlavePrimaria` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerRegistroTiempo` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerCreadoEn` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerActualizadoEn` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerEliminadoEn` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerEliminacionSuave` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerTieneUno` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerTieneMuchos` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerPerteneceAUno` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerPerteneceAMuchos` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerInsertables` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerActualizables` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerVisibles` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerOcultos` en la clase `PIPE\Modelo`.
- Implementación de método `obtenerPropiedadesModelo` en la clase `PIPE\Modelo`.
- Implementación de archivo CHANGELOG.md.
- Actualización de espacio de nombre `PIPE\Clases` por `PIPE`.
- Actualización de excepción `Exception` por `PIPE\Excepciones\ORM` en el método `inicializar` de la clase `PIPE\Configuracion`.
- Actualización de palabra reservada `boolean` por `bool`.
- Eliminación de método `_incluirArchivos` de la clase `PIPE\Configuracion`.
- Solución de error al momento de asignar un valor nulo en el método `_obtenerParametrosActualizacion` de la clase `PIPE\ConstructorConsulta`.

## [v6.0.0](https://github.com/proesio/pipe/compare/v5.1.6...v6.0.0) - 2025-07-17

- Implementación de soporte para `PHP` 8.1 o superior.
- Implementación de eliminación de registros de forma suave.
- Implementación de método `restaurar` para habilitar los registros eliminados de forma suave.
- Implementación de propiedad `BD_DATOS_DSN` en el método `inicializar` de la clase `PIPE\Clases\Configuracion`.
- Implementación de importación de modelos por medio de la propiedad `RUTA_MODELOS` de la clase `PIPE\Clases\Configuracion` desde una carpeta en forma recursiva.
- Envío de la clase `Encadenable` desde la carpeta `PIPE\Rasgos` hacia la carpeta `PIPE\Clases\Rasgos`.
- Formateo de código para la clase `PIPE\Clases\Rasgos\Encadenable`.
- Actualización de migraciones `SQL` para el entorno de pruebas.

## [v5.1.6](https://github.com/proesio/pipe/compare/v5.1.4...v5.1.6) - 2024-02-28

- Actualización de función `get_class_vars` por método `ReflectionClass::getProperties` en el método `obtenerPropiedadesClase` de la clase `PIPE\Clases\Modelo`.
- Actualización de variables con nombre atributo por nombre propiedad.

## [v5.1.4](https://github.com/proesio/pipe/compare/v5.1.1...v5.1.4) - 2024-02-20

- Implementación de atributo `AllowDynamicProperties` en la clase `PIPE\Clases\ConstructorConsulta`, `Modelos\Documento` y `Modelos\Telefono`.
- Actualización de método deprecado `assertObjectHasAttribute` y `assertObjectNotHasAttribute` por `assertObjectHasProperty` y `assertObjectNotHasProperty` respectivamente en la nueva versión de PHPUnit. 
- Actualización de propiedad `minimum-stability` con valor de dev a stable en el archivo `composer.json`.

## [v5.1.1](https://github.com/proesio/pipe/compare/v5.1.0...v5.1.1) - 2023-07-03

- Implementación de archivo `.gitattributes`.

## [v5.1.0](https://github.com/proesio/pipe/compare/v5.0.5...v5.1.0) - 2023-02-08

- Implementación de mutadores de datos en la creación, edición y consulta general por medio del modelo.
- Actualización de método `insertar`, mejorando algoritmo para la velocidad en la inserción de múltiples registros simultáneamente.
- Actualización de método `existe`, mejorando algoritmo para la velocidad.
- Actualización de método `noExiste`, mejorando algoritmo para la velocidad.

## [v5.0.5](https://github.com/proesio/pipe/compare/v5.0.2...v5.0.5) - 2022-02-09

- Implementación de archivo `config.prod.php` para base de configuración en el directorio de pruebas.
- Actualización de nombre de parámetros en el método `limite` de la clase `ConstructorConsulta`.
- Eliminación de instancia redundante del constructor de consultas en el método `destruir` de la clase `Modelo`.

## [v5.0.2](https://github.com/proesio/pipe/compare/v5.0.0...v5.0.2) - 2021-11-22

- Solución de error al momento de definir un alias con el método `alias` de la clase `ConstructorConsulta`.
- Solución de error al momento de definir una llave primaria en el método `encontrar` y `ultimo` de la clase `ConstructorConsulta`.

## [v5.0.0](https://github.com/proesio/pipe/compare/v4.3.2...v5.0.0) - 2021-11-21

- Implementación de `COMANDO_INICIAL`, `TIPO_RETORNO`, y `OPCIONES` en el método `inicializar` de la clase `Configuracion`.
- Implementación de múltiples conexiones de bases de datos en el método `inicializar` de la clase `Configuracion`.
- Implementación de definición de conexión predeterminada cuando se ha inicializado la configuración con múltiples conexiones en el método `inicializar` de la clase `Configuracion`.
- Implementación de obtención del registro único cuando el arreglo contiene un solo elemento en los métodos `primero` y `ultimo` de la clase `ConstructorConsulta`.
- Implementación de tipo de retorno `CLASE`.
- Implementación de soporte de método límite para el controlador `sqlsrv`.
- Implementación de definición de nombre de relación en las propiedades `tieneUno`, `tieneMuchos`, `perteneceAUno` y `perteneceAMuchos` en el modelo.
- Implementación de método `relacionar` para cargar los datos relacionados a una instancia de un modelo.
- Implementación de método `sentenciaNativa`.
- Implementación de excepciones por medio de la clase `ORM`, `SQL` y `Exception`.
- Implementación de mejora de rendimiendo al obtener una consulta SQL.
- Implementación de pruebas con PHPUnit.
- Implementación de estándares de codificación basados en PHP PEAR2.
- Actualización de método `relaciones` para definición de datos relacionados antes de cargar el resultado de la consulta SQL.
- Eliminación de `BD_CODIFICACION` en el método `inicializar` de la clase `Configuracion`.
- Eliminación de validación `AMBIGUEDAD_DE_CAMPOS` en el método `obtenerDatosConsultaSQL` de la clase `ConstructorConsulta`.
- Eliminación de método `convertirValorNumerico`, `convertirRegistrosTipo` y `tomar` de la clase `ConstructorConsulta`.
- Eliminación de método `decodificarCadenaUTF8` del rasgo `Encadenable`.
- Eliminación de mensaje `METODO_LIMITE_NO_SOPORTADO`.
- Implementación de parámetro booleano para forzar el vaciado de tabla en el método `vaciar` de la clase `ConstructorConsulta`.

## [v4.3.2](https://github.com/proesio/pipe/compare/v4.2.6...v4.3.2) - 2020-08-27

- Implementación de múltiples inserciones por medio de una matriz de arreglos en el método `insertar()` y `crear()`.
- Validación de la existencia de la tabla especificada en la base de datos.
- Solución de error al momento de convertir los datos a formato `JSON` cuando la consulta obtiene caracteres mal formados.

## [v4.2.6](https://github.com/proesio/pipe/compare/v4.2.3...v4.2.6) - 2020-08-24

- Actualización de `require` a `require_once` en el archivo `pipe.php` y las clases `Archivo` y `Configuracion` para permitir múltiples instancias del ORM PIPE.
- Actualización de métodos `agruparPor()`, `ordenarPor()`, `actualizar()`, `configurarRegistroTiempo()` y `validarCadenaIndependiente()` en la clase `ConstructorConsulta` y el rasgo (trait) `Encadenable` para mejora del rendimiento.
- Implementación de indentación de tabulado a 4 espacios en el código fuente.

## [v4.2.3](https://github.com/proesio/pipe/compare/v4.2.0...v4.2.3) - 2020-07-05

- Implementación de rasgo (trait) `Encadenable` para reutilizar los métodos de encadenación.
- Implementación de clase `Error` para manejar errores del ORM y SQL.
- Traducción de errores SQL.

## [v4.2.0](https://github.com/proesio/pipe/compare/v4.1.2...v4.2.0) - 2020-05-13

- Implementación del método `obtenerPDO()` en la clase `PIPE`.

## [v4.1.2](https://github.com/proesio/pipe/compare/v4.0.0...v4.1.2) - 2020-05-05

- Implementación de propiedadad `$visibles` en la clase `ConstructorConsulta` para definir los campos que se mostrarán en la consulta SQL.
- Eliminación de propiedades `_llavePrimaria37812_` y `_valor37812_` que se generaban en el método `encontrar()`.
- Solución de error al momento de obtener parámetros de actualización no definidos en el método `obtenerParametrosActualizacion()` de la clase `ConstructorConsulta`.

## [v4.0.0](https://github.com/proesio/pipe/compare/v3.1.3...v4.0.0) - 2020-04-28

- Implementación del método `sentencia()` en la clase `PIPE.`
- Implementación del método `tomar()` en la clase `ConstructorConsulta` como alternativa del método `limite()` para el controlador `sqlsrv`.
- Implementación de propiedades `$insertables`, `$actualizables` y `$ocultos` en la clase `ConstructorConsulta` para la gestión en la manipulación de los datos.
- Implementación de constante `SQL` en la clase `ConstructorConsulta` y `PIPE` para obtener la consulta generada.
- Eliminación del método `instanciar()` debido a que se actualizó la forma de insertar, actualizar y eliminar.
- Eliminación de soporte para oracle debido a que `PDO` no es compatible con algunas funciones respecto a los otros gestores de bases de datos.
- Refactorización para optimización general.
- Traducción de errores SQL.

## [v3.1.3](https://github.com/proesio/pipe/compare/v3.0.0...v3.1.3) - 2020-03-29

- Implementación de propiedades `$creadoEn` y `$actualizadoEn` en la clase `ConstructorConsulta` para definir los campos del registro del tiempo.
- Refactorización de la forma de retornar el nuevo objeto `PIPE` en los métodos para construir una consulta SQL.
- Solución de error al concatenar `right join` y `left join` en los métodos `unirDerecha()` y `unirIzquierda()` de la clase `ConstructorConsulta`.
- Solución de error al definir la tabla en el método `autenticar()` de la clase `ConstructorConsulta`.

## [v3.0.0](https://github.com/proesio/pipe/compare/8275beb7cfbfc557186d943305728e491cffc548...v3.0.0) - 2020-03-23

- Implementación de configuración global en el método estático `inicializar()` de la clase `Configuracion`.
- Implementación de ubicación de modelos en directorio personalizado por medio de la constante `RUTA_MODELOS`.
- Implementación de zona horaria global por medio de la constante `ZONA_HORARIA` quitando la configuración en el modelo.
- Implementación de métodos `crear()`, `editar()` y `destruir()` en la clase `Modelo`.
- Solución de error cuando la relación con el modelo no tiene datos en el método `asignarDatosModeloRelacion()` de la clase `ConstructorConsulta`.
- Implementación de mensaje `RUTA_MODELOS_NO_ENCONTRADA`.
- Optimización de métodos `remplazarPrimeraCadena()`, `remplazarCadenaIndependiente()` y `obtenerCamposConsultaSQL()`.
- Implementación de archivo README.md.
- Implementación de archivo composer.json para permitir la descarga por medio de composer.

## [v2.8.0](https://github.com/proesio/pipe/compare/670e368e7b4d1ebaf89a8af3dcc98bb65a97cac6...8275beb7cfbfc557186d943305728e491cffc548) - 2020-03-16

- Implementación de constante BD_CODIFICACION para permitir definir el juego de caracteres.

## [v2.7.15](https://github.com/proesio/pipe/compare/51ea8b24d084f344b52c92edaf8d99326e0032a0...670e368e7b4d1ebaf89a8af3dcc98bb65a97cac6) - 2019-09-12

- Implementacion del metodo maximo().
- Implementacion del metodo minimo().
- Implementacion del metodo promedio().
- Implementacion del metodo suma().
- Implementacion del conteo por campo en el metodo contar().
- Implementacion del metodo existe().
- Implementacion del metodo noExiste().
- Implementacion de ingreso de varios registros en el metodo insertar().
- Implementacion del metodo insertarObtenerId().
- Implementacion del metodo actualizarOinsertar().
- Implementacion del metodo incrementar().
- Implementacion del metodo decrementar().
- Implementacion de validacion de autenticado soportando condiciones con or.
- Implementacion de envio de varias llaves primarias por medio de arreglo en el metodo encontrar().
- Implementacion de los idiomas español e ingles en los mensajes.
- Implementacion relaciones Uno a Uno, Uno a Muchos, Pertenece a Uno y Pertenece a Muchos en los modelos.
- Implementacion de varias agrupaciones por medio de array en el metodo agruparPor().
- Implementacion de varias ordenaciones por medio de array en el metodo ordenarPor().
- Implementacion de consulta preparada en los metodos insertar(), encontrar(), actualizar() y eliminar().
- Traduccion de errores SQL.
- Modificacion del retorno de datos tipo JSON.
- Retorno de null en lugar de texto informativo en caso de que el valor de la llave primaria no existenta en el metodo encontrar().
- Asignacion de tipo de dato esperado en los parametros de los metodos.
- Verificacion de las asignaciones a variables nulas.
- Implementacion del metodo privado obtenerClaseLlamada() para optimizar la obtencion del nombre de la clase instanciadora.
- Implementacion del metodo privado obtenerMetodoLlamado() para la validacion de definicion de la tabla en el constructor de consultas PIPE.
- Muestra de errores en español o ingles dependiendo el idioma seleccionado.
- Validacion de los metodos consulta() y consultaNativa() permitiendo su uso solo en el constructor de consultas PIPE.
- Implementacion del metodo privado obtenerAtributosClase() para obtimizar la obtencion de los atribudos de la clase (Modelo).
- Validacion de tipo de dato de retorno válido en el metodo obtenerDatosConsultaSQL().
- Implementacion del metodo convertirValorNumerico() para convertir el tipo de dato string a int o float en el metodo obtenerDatosConsultaSQL() y encontrar().
- Documentacion de atributos y metodos.
- Traduccion de la funcion avg alias promedio, max alias maximo, min alias minimo y sum alias suma para el metodo consulta().

## [v1.1.0](https://github.com/proesio/pipe/compare/680e8d391dfdd4a8bcb094ee545129f9f3abcfad...51ea8b24d084f344b52c92edaf8d99326e0032a0) - 2019-05-16

- Implementacion del soporte para bases de datos sqlsrv.
- Modificacion del proceso de registro del tiempo en los metodos insertar() y actualizar().
- Implementacion de mensaje al no existir registro con un valor de llave primaria dato en el metodo encontrar().
- Traduccion de errores SQL.
- Solucion de error al llamar el metodo indefinido mostrarErrorSQL() desde el metodo conexion() en la clase Conexion.
- Solucion de error en el metodo alias().

## [v1.0.1](https://github.com/proesio/pipe/compare/e080b98c02b9d662931aec82e71ae121d73834a6...680e8d391dfdd4a8bcb094ee545129f9f3abcfad) - 2019-04-28

- Modificacion del metodo para obtener la conexion de la base de datos implementando la clase Conexion.php.
- Modificacion del metodo obtenerCamposConsultaSQL() implementando la funcion de php array_keys().
- Asignacion de variables al conteo de los elementos utilizados para las iteraciones en los bucles for.
- Remplazo de comillas dobles por comillas simples.
- Remplazo del alias die() por el metodo exit().

## [v1.0.0](https://github.com/proesio/pipe/compare/a1cc2d99b03d7c41e4629a4bed1501e403bfc287...e080b98c02b9d662931aec82e71ae121d73834a6) - 2019-04-14

- Version estable con soporte para mysql, pgsql, sqlite, oci.
- Migracion al metodo de conexion PDO para permitir la conexion a diferentes bases de datos.
- Modificacion del metodo todo() permitiendo enviar por parametros en un arreglo los campos que se desea listar.
- Implementacion del metodo contar().
- Implementacion del metodo ultimo().
- Implementacion de tipo de retorno de datos json en el metodo obtenerDatosConsultaSQL().
- Optimizacion del metodo primero().
- Modificacion del metodo conexion() incluyendo try catch, anexando la configuracion del controlador, host, puerto, usuario, contrasena y basedatos e implementando mensajes en - caso de error.
- Modificacion del metodo insertar() implementando null, default y nextval (Caso Oracle) en la llave primaria con autoincrement.
- Modificacion del metodo vaciar() implementacion de  para la restriccion de la llave foranea y la inclusion del truncate para sqlite.
- Implementacion del metodo obtenerCamposConsultaSQL() en remplazo del metodo PDO getColumnMeta() para obtener los campos listados en la consulta SQL del usuario.
- Implementacion del metodo obtenerCamposTabla() en remplazo del metodo PDO getColumnMeta() debido a que este ultimo no esta disponible para todas las BD.
- Modificacion de los metodos insertar() y actualizar(), implementando las variables  y  en mayuscula para oracle, obtencion de los campos por medio del metodo obtenerCamposTabla().
- Implementacion de condicional en el metodo obtenerDatosConsultaSQL() comparando count() con columnCount() para verificar la ambiguedad de los campos en la consulta SQL.
- Modificacion del metodo eliminar() incluyendo la eliminacion sin condicional.
- Modificacion de nombre del metodo prepararInsercion() a instanciar() debido a que es utilizado por los metodos insertar(), actualizar() y eliminar().
- Modificacion del metodo registroTiempo() incluyendo el formato de fecha para timestamp en oracle.
- Traduccion de errores SQL para sqlite y oracle.

## [beta](https://github.com/proesio/pipe/commit/a1cc2d99b03d7c41e4629a4bed1501e403bfc287) - 2019-04-14

- Version estable con soporte para mysql.