<?php

// Interfaz de estrategia
// Define el método que todas las estrategias de salida deben implementar
interface FormatoSalida
{
    public function mostrar(string $mensaje);
}

// Estrategias concretas que implementan la interfaz
// Cada una define cómo se mostrará el mensaje

class SalidaConsola implements FormatoSalida
{
    public function mostrar(string $mensaje)
    {
        echo "--- SALIDA CONSOLA ---\n";
        echo $mensaje . "\n";
        echo "------------------------\n\n";
    }
}

class SalidaJson implements FormatoSalida
{
    public function mostrar(string $mensaje)
    {
        echo "--- SALIDA JSON ---\n";
        echo json_encode(['timestamp' => time(), 'message' => $mensaje]) . "\n";
        echo "-------------------\n\n";
    }
}

class SalidaTxt implements FormatoSalida
{
    public function mostrar(string $mensaje)
    {
        $archivo = "log.txt";
        $contenido = date('Y-m-d H:i:s') . " - " . $mensaje . "\n";
        file_put_contents($archivo, $contenido, FILE_APPEND);
        
        echo "--- SALIDA TXT ---\n";
        echo "Mensaje guardado en '$archivo'\n";
        echo "------------------\n\n";
    }
}

// Contexto que usa la estrategia
// Mantiene una referencia a la estrategia actual y delega la acción
class SistemaMensajes
{
    private $formato;

    // Permite cambiar la estrategia en cualquier momento
    public function setFormato(FormatoSalida $formato)
    {
        $this->formato = $formato;
    }

    public function publicarMensaje(string $mensaje)
    {
        if (empty($this->formato)) {
            echo "Error: No se ha seleccionado un formato de salida.\n";
            return;
        }
        // Delegamos la acción a la estrategia seleccionada
        $this->formato->mostrar($mensaje);
    }
}

// Ejemplo de uso

$sistema = new SistemaMensajes();
$mensaje = "¡Patrones de diseño en KODIGO!";

// Usamos la estrategia de salida por consola
$sistema->setFormato(new SalidaConsola());
$sistema->publicarMensaje($mensaje);

// Cambiamos la estrategia a JSON
$sistema->setFormato(new SalidaJson());
$sistema->publicarMensaje($mensaje);

// Cambiamos la estrategia a archivo TXT
$sistema->setFormato(new SalidaTxt());
$sistema->publicarMensaje($mensaje);

// Se puede verificar que se creó un archivo "log.txt" en la carpeta actual

?>
