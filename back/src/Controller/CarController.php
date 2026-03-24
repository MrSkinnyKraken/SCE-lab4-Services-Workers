<?php

namespace App\Controller;

use App\Entity\Car;
use App\Repository\CarRepository;
use App\Service\RedisCacheManager;
use Doctrine\ORM\EntityManagerInterface;
use Sce\SdkVendorLab4\DTO\Requests\CreateCar\CreateCarRequestDTO;
use Sce\SdkVendorLab4\DTO\Requests\CarQuery\CarQueryRequestDTO;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class CarController extends AbstractController
{
    public function __construct(
        private readonly CarRepository $carRepository,
        private readonly SerializerInterface $serializer,
        private readonly RedisCacheManager $redisCacheManager
    ) {}

    #[Route('/cars/query', name: 'car_query', methods: ['POST'])]
    public function query(Request $request): JsonResponse
    {
        // Usamos el Serializer inyectado para mayor consistencia
        $requestDTO = $this->serializer->deserialize(
            $request->getContent(),
            CarQueryRequestDTO::class,
            'json'
        );

        $jsonMessage = [];
        $jsonMessage['event'] = 'new_user';

        $jsonEncodedMessage = json_encode($jsonMessage);

        $this->redisCacheManager->queue('new_users_notifications', $jsonEncodedMessage);

        $id = $requestDTO->getId();

        if (!$id) {
            return new JsonResponse([
                'code' => -1,
                'message' => 'El campo "id" es obligatorio.',
                'data' => null
            ], 400);
        }

        $car = $this->carRepository->find($id);

        if (!$car) {
            return new JsonResponse([
                'code' => -2,
                'message' => 'Coche no encontrado.',
                'data' => null
            ], 404);
        }

        // Estructura de respuesta que espera la librería
        return new JsonResponse([
            'code' => 200,
            'message' => null,
            'data' => [
                'id' => $car->getId(),
                'name' => $car->getName(),
            ]
        ]);
    }

    #[Route('/cars/create', name: 'car_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        try {
            $requestDTO = $this->serializer->deserialize(
                $request->getContent(),
                CreateCarRequestDTO::class,
                'json'
            );

            $car = new Car();
            $car->setName($requestDTO->getName());

            $this->carRepository->save($car, true);

            $jsonMessage = json_encode([
                'event' => 'new_car_created',
                'car_name' => $car->getName(),
                'car_id' => $car->getId(),
            ]);
            $this->redisCacheManager->queue('new_users_notifications', $jsonMessage);

            return new JsonResponse([
                'code' => 200,
                'message' => 'Coche guardado mediante Repositorio',
                'data' => [
                    'id' => $car->getId(),
                    'name' => $car->getName()
                ]
            ]);

        } catch (\Exception $e) {
            return new JsonResponse([
                'code' => 500,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}
