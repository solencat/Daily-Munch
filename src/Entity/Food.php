<?php

namespace App\Entity;

class Food{

// Attributes
    private ?string $code;
    private string $name;
    private float $kcal_100g;

    public function __construct(
        string $code,
        string $name,
        float $kcal_100g
    ) {
        $this->code = $code;
        $this->name = $name;
        $this->kcal_100g = $kcal_100g;
    }

    public function getCode(): string{
        return $this->code;
    }

    public function setCode(string $code): void{
        $this->code = $code;
    }
    
    public function getName(): string{
        return $this->name;
    }

    public function setName(string $name): void{
        $this->name = $name;
    }

    public function getKcal(): float{
        return $this->kcal_100g;
    }

    public function setKcal(float $kcal): void{
        $this->kcal_100g = $kcal;
    }

}


?>