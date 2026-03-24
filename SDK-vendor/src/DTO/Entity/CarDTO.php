<?php

namespace Sce\SdkVendorLab4\DTO\Entity;
/**
 * Una entitat que conté tots els camps del nostre Car de BD que
 * volem retornar al Front
 */
class CarDTO
{
    private int $id;
    private string $name;

    public function __construct()
    {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

}