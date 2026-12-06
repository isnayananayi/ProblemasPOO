<?php

class Circulo
{
    private $radio;

    public function __construct($radio)
    {
        $this->radio = $radio;
    }

    public function getRadio()
    {
        return $this->radio;
    }

    public function calcularArea()
    {
        return M_PI * ($this->radio * $this->radio);
    }

    public function calcularPerimetro()
    {
        return 2 * M_PI * $this->radio;
    }
}

$circulo = new Circulo(4);

echo "Radio: " . $circulo->getRadio() . "<br>";
echo "Área: " . number_format($circulo->calcularArea(), 2) . "<br>";
echo "Perímetro: " . number_format($circulo->calcularPerimetro(), 2);

?>