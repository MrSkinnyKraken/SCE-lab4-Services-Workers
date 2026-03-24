<?php

namespace Sce\SdkVendorLab4\DTO\Requests\CreateCar;
use Sce\SdkVendorLab4\DTO\Entity\CarDTO;

class CreateCarResponseDTO {
    private int $code;
    private ?string $message = null;
    private ?CarDTO $data = null;

    public function getCode(): int { return $this->code; }
    public function setCode(int $code): void { $this->code = $code; }
    public function getMessage(): ?string { return $this->message; }
    public function setMessage(?string $message): void { $this->message = $message; }
    public function getData(): ?CarDTO { return $this->data; }
    public function setData(?CarDTO $data): void { $this->data = $data; }
}