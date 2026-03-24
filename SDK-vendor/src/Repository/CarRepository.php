<?php

namespace Sce\SdkVendorLab4\Repository;
use Sce\SdkVendorLab4\DTO\Requests\CarQuery\CarQueryRequestDTO;
use Sce\SdkVendorLab4\DTO\Requests\CarQuery\CarQueryResponseDTO;
use Sce\SdkVendorLab4\DTO\Requests\CreateCar\CreateCarRequestDTO;
use Sce\SdkVendorLab4\DTO\Requests\CreateCar\CreateCarResponseDTO;

class CarRepository extends AbstractRepository
{
    public function query(CarQueryRequestDTO $request): CarQueryResponseDTO
    {
        $url = $this->url . '/cars/query';

        //De moment no farem servir la API key, al proper laboratori
        //la utilitzarem per autenticar-nos a l'API

         $jsonRequest = $this->serializer->serialize($request, 'json');

         $response = (new \GuzzleHttp\Client())->post($url, [
         'headers' => [
         'Content-Type' => 'application/json',
         'Accept' => 'application/json',
         ],
         'body' => $jsonRequest,
         ]);

         $jsonResponse = $response->getBody()->getContents();

         return $this->serializer->deserialize($jsonResponse, CarQueryResponseDTO::class, 'json');
    }

    public function create(CreateCarRequestDTO $request): CreateCarResponseDTO
    {
        $url = $this->url . '/cars/create';
        $jsonRequest = $this->serializer->serialize($request, 'json');

        $response = (new \GuzzleHttp\Client())->post($url, [
            'headers' => ['Content-Type' => 'application/json'],
            'body' => $jsonRequest,
            'http_errors' => false // IMPORTANTE: evita que Guzzle lance excepción si el Back da 500
        ]);

        $content = $response->getBody()->getContents();

        // --- TRUCO DE DEBUG: Si no empieza por "{", no es un JSON ---
        if (!str_starts_with(trim($content), '{')) {
            // Creamos una respuesta de error manual para que el Front la vea
            $errorResponse = new CreateCarResponseDTO();
            $errorResponse->setCode(500);
            $errorResponse->setMessage("El Back-End envió HTML en vez de JSON. Probable fallo de PHP en el puerto 8083.");
            return $errorResponse;
        }

        return $this->serializer->deserialize($content, CreateCarResponseDTO::class, 'json');
    }
}
