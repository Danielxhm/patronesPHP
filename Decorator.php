<?php

// Interfaz base para los personajes del juego
// Define los métodos que tanto los personajes como los decoradores deben implementar
interface PersonajeJuego
{
    public function atacar(): string;
    public function getDano(): int;
}

// Personajes base antes de ser decorados
// Cada clase tiene su propia forma de atacar y un daño base
class Guerrero implements PersonajeJuego
{
    public function atacar(): string
    {
        return "Guerrero ataca con sus puños.";
    }

    public function getDano(): int
    {
        return 5;
    }
}

class Mago implements PersonajeJuego
{
    public function atacar(): string
    {
        return "Mago lanza un chispazo.";
    }

    public function getDano(): int
    {
        return 3;
    }
}

// Decorador base
// Implementa la misma interfaz y mantiene una referencia al personaje que envuelve
// Permite añadir funcionalidades extra sin modificar la clase original
abstract class ArmaDecorator implements PersonajeJuego
{
    protected $personaje;

    public function __construct(PersonajeJuego $personaje)
    {
        $this->personaje = $personaje;
    }

    // Delegamos los métodos al objeto envuelto por defecto
    public function atacar(): string
    {
        return $this->personaje->atacar();
    }

    public function getDano(): int
    {
        return $this->personaje->getDano();
    }
}

// Decoradores concretos que agregan nueva funcionalidad a los personajes
// Cada uno sobrescribe los métodos para sumar su efecto especial
class ConEspada extends ArmaDecorator
{
    public function atacar(): string
    {
        return $this->personaje->atacar() . " ¡Corte con Espada (+10 daño)!";
    }

    public function getDano(): int
    {
        return $this->personaje->getDano() + 10;
    }
}

class ConBaculo extends ArmaDecorator
{
    public function atacar(): string
    {
        return $this->personaje->atacar() . " ¡Lanza Bola de Fuego con Báculo (+15 daño)!";
    }

    public function getDano(): int
    {
        return $this->personaje->getDano() + 15;
    }
}

// Ejemplo de uso

// Creamos los personajes base
$guerreroBase = new Guerrero();
echo "Personaje: " . $guerreroBase->atacar() . "\n";
echo "Daño total: " . $guerreroBase->getDano() . "\n\n";

$magoBase = new Mago();
echo "Personaje: " . $magoBase->atacar() . "\n";
echo "Daño total: " . $magoBase->getDano() . "\n\n";

// Equipamos a los personajes con armas usando decoradores
echo "Equipando Armas\n";
$guerreroEquipado = new ConEspada($guerreroBase);
echo "Personaje: " . $guerreroEquipado->atacar() . "\n";
echo "Daño total: " . $guerreroEquipado->getDano() . "\n\n";

$magoEquipado = new ConBaculo($magoBase);
echo "Personaje: " . $magoEquipado->atacar() . "\n";
echo "Daño total: " . $magoEquipado->getDano() . "\n\n";

// Podemos añadir más decoradores a un personaje ya decorado
echo "Doble Decoración\n";
$magoSuperEquipado = new ConEspada($magoEquipado);
echo "Personaje: " . $magoSuperEquipado->atacar() . "\n";
echo "Daño total: " . $magoSuperEquipado->getDano() . "\n";

?>
