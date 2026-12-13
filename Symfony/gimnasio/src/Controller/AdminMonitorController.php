<?php

namespace App\Controller;

use App\Entity\Monitor;
use App\Form\MonitorType;
use App\Repository\MonitorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/monitor')]
final class AdminMonitorController extends AbstractController
{
    #[Route(name: 'app_admin_monitor_index', methods: ['GET'])]
    public function index(MonitorRepository $monitorRepository): Response
    {
        return $this->render('admin_monitor/index.html.twig', [
            'monitors' => $monitorRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_monitor_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $monitor = new Monitor();
        $form = $this->createForm(MonitorType::class, $monitor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($monitor);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_monitor_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin_monitor/new.html.twig', [
            'monitor' => $monitor,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_monitor_show', methods: ['GET'])]
    public function show(Monitor $monitor): Response
    {
        return $this->render('admin_monitor/show.html.twig', [
            'monitor' => $monitor,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_monitor_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Monitor $monitor, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MonitorType::class, $monitor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_monitor_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin_monitor/edit.html.twig', [
            'monitor' => $monitor,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_monitor_delete', methods: ['POST'])]
    public function delete(Request $request, Monitor $monitor, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$monitor->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($monitor);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_admin_monitor_index', [], Response::HTTP_SEE_OTHER);
    }
}
