<?php

namespace App\Controller;
use Symfony\Component\HttpFoundation\Request;
use Sce\SdkVendorLab4\DTO\Requests\CarQuery\CarQueryRequestDTO;
use Sce\SdkVendorLab4\DTO\Requests\CreateCar\CreateCarResponseDTO;
use Sce\SdkVendorLab4\DTO\Requests\CreateCar\CreateCarRequestDTO;
use Sce\SdkVendorLab4\Repository\CarRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DefaultController extends AbstractController
{
    public function __construct(
        private readonly CarRepository $carRepository
    )
    {
    }

    #[Route('/', name: 'app_default')]
    public function index(): Response
    {
        $carQueryRequestDTO = new CarQueryRequestDTO();
        $carQueryRequestDTO->setId(1); // ID de prueba

        $responseDTO = $this->carRepository->query($carQueryRequestDTO);
        $car = $responseDTO->getData(); // Obtener CarDTO

        return $this->render('default/index.html.twig', [
            'car' => $car,
            'responseCode' => $responseDTO->getCode(),
            'message' => $responseDTO->getMessage()
        ]);
    }
    #[Route('/car/new', name: 'car_new_form', methods: ['GET'])]
    public function showCreateForm(): Response {
        return $this->render('default/form_create.html.twig');
    }
    #[Route('/car/create-process', name: 'car_create_process', methods: ['POST'])]
    public function processCreateForm(Request $request): Response
    {
        $name = $request->request->get('car_name');

        $createDTO = new CreateCarRequestDTO();
        $createDTO->setName($name);

        // La librería ahora nos devolverá el error del Back en el objeto ResponseDTO
        $responseDTO = $this->carRepository->create($createDTO);

        if ($responseDTO->getCode() === 200) {
            $this->addFlash('success', '¡Coche creado! ID: ' . $responseDTO->getData()->getId());
            return $this->redirectToRoute('app_default');
        } else {
            // Aquí verás el error real que está ocurriendo en el Back-End [cite: 128]
            $this->addFlash('danger', 'Error en el Back-End: ' . $responseDTO->getMessage());
            return $this->redirectToRoute('car_new_form');
        }
    }

}
