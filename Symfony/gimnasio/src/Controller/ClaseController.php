<?php

namespace App\Controller;

use App\Entity\Clase;
use App\Form\ClaseType;
use App\Repository\ClaseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/clase')]
final class ClaseController extends AbstractController
{
    #[Route(name: 'app_clase_index', methods: ['GET'])]
    public function index(ClaseRepository $claseRepository): Response
    {
        return $this->render('clase/index.html.twig', [
            'clases' => $claseRepository->findAll(),
        ]);
    }
}
