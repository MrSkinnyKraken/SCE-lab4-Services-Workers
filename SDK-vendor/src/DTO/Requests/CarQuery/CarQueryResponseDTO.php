<?php

namespace Sce\SdkVendorLab4\DTO\Requests\CarQuery;
use Sce\SdkVendorLab4\DTO\Entity\CarDTO;
/**
 * Una entitat que contindrà la resposta que ens
 * donarà la API. Es recomana que tingui:
 * o Code -> Un codi de resposta enter, normalment <0 => Error
 * o Message -> Per posar un missatge d’error quan falli.
 * o Car -> Una entitat CarDTO amb la informació
 */
class CarQueryResponseDTO
{
    private int $code;
    private ?string $message = null;
    private ?CarDTO $data = null;

    public function __construct()
    {
    }

    public function getData(): ?CarDTO
    {
        return $this->data;
    }

    public function setData(CarDTO $data): void
    {
        $this->data = $data;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    public function getCode(): int
    {
        return $this->code;
    }

    public function setCode(int $code): void
    {
        $this->code = $code;
    }

}