<?php

// Interfaz del personaje
// Define los métodos que todos los personajes deben implementar
interface Personaje
{
    public function atacar();
    public function getVelocidad(): int;
}

// Personajes concretos que implementan la interfaz
// Cada uno tiene su propia forma de atacar y velocidad
class Esqueleto implements Personaje
{
    public function atacar()
    {
        echo "El Esqueleto dispara una flecha.\n";
    }

    public function getVelocidad(): int
    {
        return 10;
    }
}

class Zombi implements Personaje
{
    public function atacar()
    {
        echo "El Zombi da una mordida lenta.\n";
    }

    public function getVelocidad(): int
    {
        return 3;
    }
}

// Fábrica de personajes
// Se encarga de crear el tipo correcto de personaje según el nivel del juego
class PersonajeFactory
{
    /**
     * Crea un personaje según el nivel recibido $nivel ('facil' o 'dificil') retorna Personaje 
     *  Exception si el nivel no es válido
     */
    public function crearPersonaje(string $nivel): Personaje
    {
        if ($nivel === 'facil') {
            return new Esqueleto();
        } elseif ($nivel === 'dificil') {
            return new Zombi();
        } else {
            throw new Exception("Nivel desconocido: $nivel");
        }
    }
}

// Ejemplo de uso de la fábrica
// El cliente no necesita conocer las clases concretas, solo usa la fábrica

$factory = new PersonajeFactory();

echo "Iniciando Nivel Fácil...\n";
$personajeFacil = $factory->crearPersonaje('facil');
$personajeFacil->atacar();
echo "Velocidad: " . $personajeFacil->getVelocidad() . "\n\n";

echo "Iniciando Nivel Difícil...\n";
$personajeDificil = $factory->crearPersonaje('dificil');
$personajeDificil->atacar();
echo "Velocidad: " . $personajeDificil->getVelocidad() . "\n";

?>
