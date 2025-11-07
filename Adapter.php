<?php

class ArchivoWindows7
{
    protected $tipoArchivo;

    public function __construct(string $tipo)
    {
        // Guardamos el tipo de archivo: Word, Excel o PowerPoint
        $this->tipoArchivo = $tipo;
    }

    // Método antiguo que solo entiende Windows 7
    public function abrirFormatoAntiguo()
    {
        echo "Abriendo archivo [{$this->tipoArchivo}] en Windows 7 con motor antiguo.\n";
    }
}

/* Interfaz que espera Windows 10*/
interface ArchivoWindows10
{
    public function abrir();
}

/*  Adaptador para que Windows 10 pueda usar archivos de W7 */
class AdaptadorWindows7a10 implements ArchivoWindows10
{
    private $archivoAntiguo;

    // Recibimos el archivo antiguo que necesitamos adaptar
    public function __construct(ArchivoWindows7 $archivo)
    {
        $this->archivoAntiguo = $archivo;
    }

    // Implementamos el método que Windows 10 espera
    public function abrir()
    {
        // Traducimos la llamada a la forma que entiende W7
        echo "(Adapter): Adaptando la apertura de archivo de W10 a W7...\n";
        $this->archivoAntiguo->abrirFormatoAntiguo();
    }
}

/*  Sistema cliente: Windows 10 */
class Windows10
{
    // Windows 10 solo trabaja con su propia interfaz
    public function abrirArchivo(ArchivoWindows10 $archivo)
    {
        echo "Windows 10 intenta abrir el archivo...\n";
        $archivo->abrir();
    }
}

/*  Ejemplo de uso */

$sistemaOperativo = new Windows10();

// Creamos un archivo antiguo de Word (incompatible directamente con W10)
$wordAntiguo = new ArchivoWindows7("Word");

// No podemos abrirlo directamente con Windows 10, daría error
// $sistemaOperativo->abrirArchivo($wordAntiguo);

// Lo envolvemos en un adaptador para que sea compatible
$adaptador = new AdaptadorWindows7a10($wordAntiguo);

// Ahora sí, Windows 10 puede abrirlo sin problemas
$sistemaOperativo->abrirArchivo($adaptador);

echo "\n";

// Podemos hacer lo mismo con cualquier otro archivo antiguo
$excelAntiguo = new ArchivoWindows7("Excel");
$adaptadorExcel = new AdaptadorWindows7a10($excelAntiguo);
$sistemaOperativo->abrirArchivo($adaptadorExcel);

?>
