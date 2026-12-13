<?php

namespace App\Controller\Api;

use App\Repository\ArticuloRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
class ApiArticuloController extends AbstractController
{
    #[Route('/articulos', name: 'api_articulos', methods: ['GET'])]
    public function listar(ArticuloRepository $articuloRepository): JsonResponse
    {
       $articulos=[];

       foreach ($articuloRepository->findAll() as $articulo) {
            $articulos[]=[
                'id'=>$articulo->getId(),
                'nombre'=>$articulo->getNombre(),
                'precio'=>$articulo->getPrecio(),
            ];
       }

        // Falta por desarrollar la consulta y la creación del array productos
        return $this->json([
            'usuario' => $this->getUser()->getUserIdentifier(),
            'articulos' => $articulos,
        ]);
    }

    #[Route('/api/producto/nombre/{nombre}', methods: ['GET'])]
    public function productoPorNombre(string $nombre, ArticuloRepository $repository): JsonResponse 
    {

        $articulo = $repository->findOneBy([
            'nombre' => $nombre
        ]);

        if (!$articulo) {
            return $this->json([
                'error' => 'Producto no encontrado'
            ], 404);
        }

        return $this->json([
            'id' => $articulo->getId(),
            'nombre' => $articulo->getNombre(),
            'precio' => $articulo->getPrecio(),
        ]);
    }
}