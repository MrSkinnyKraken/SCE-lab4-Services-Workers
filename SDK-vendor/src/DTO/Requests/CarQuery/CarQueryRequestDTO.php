<?php

namespace Sce\SdkVendorLab4\DTO\Requests\CarQuery;
/**
 * Una entitat que conté tots els paràmetres que
 * volem enviar al body de la request, en aquest cas el id i el nom, seran
 * nullables, ja que podem tenir un o l’altre.
 */
class CarQueryRequestDTO
{
    private ?int $id = null;
    private ?string $name = null;

    public function __construct()
    {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }


}