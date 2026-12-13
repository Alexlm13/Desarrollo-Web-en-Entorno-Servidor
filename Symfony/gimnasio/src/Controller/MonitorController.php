<?php

namespace App\Controller;

use App\Repository\MonitorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MonitorController extends AbstractController
{
    #[Route('/monitor', name: 'app_monitor')]
    public function index(MonitorRepository $monitorRepository): Response
    {
        return $this->render('monitor/index.html.twig', [
            'monitores'=>$monitorRepository->findAll(),
        ]);
    }

    #[Route('/monitor/new', name: 'app_monitor_add')]
    public function add(MonitorRepository $monitorRepository): Response
    {
        return $this->render('monitor/index.html.twig', [
            'monitores'=>$monitorRepository->findAll(),
        ]);
    }
}
