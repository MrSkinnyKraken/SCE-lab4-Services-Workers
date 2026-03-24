<?php

namespace Sce\SdkVendorLab4\DTO\Requests\CreateCar;

class CreateCarRequestDTO {
    private string $name;

    public function __construct()
    {
    }

    public function getName(): string { return $this->name; }
    public function setName(string $name): void { $this->name = $name; }
}