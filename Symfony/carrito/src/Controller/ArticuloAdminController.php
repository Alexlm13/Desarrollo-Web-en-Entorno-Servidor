<?php

namespace App\Controller;

use App\Entity\Articulo;
use App\Form\ArticuloType;
use App\Repository\ArticuloRepository;
use App\Repository\LineaPedidoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/articulos/admin')]
#[IsGranted('ROLE_ADMIN')]
final class ArticuloAdminController extends AbstractController
{
    #[Route(name: 'app_articulo_admin_index', methods: ['GET'])]
    public function index(ArticuloRepository $articuloRepository): Response
    {
        return $this->render('articulo_admin/index.html.twig', [
            'articulos' => $articuloRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_articulo_admin_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $articulo = new Articulo();
        $form = $this->createForm(ArticuloType::class, $articulo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($articulo);
            $entityManager->flush();

            return $this->redirectToRoute('app_articulo_admin_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('articulo_admin/new.html.twig', [
            'articulo' => $articulo,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_articulo_admin_show', methods: ['GET'])]
    public function show(Articulo $articulo): Response
    {
        return $this->render('articulo_admin/show.html.twig', [
            'articulo' => $articulo,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_articulo_admin_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Articulo $articulo, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ArticuloType::class, $articulo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_articulo_admin_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('articulo_admin/edit.html.twig', [
            'articulo' => $articulo,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_articulo_admin_delete', methods: ['POST'])]
    public function delete(Request $request, Articulo $articulo, EntityManagerInterface $entityManager, LineaPedidoRepository $lineaPedidoRepository): Response
    {
        if ($this->isCsrfTokenValid('delete' . $articulo->getId(), $request->getPayload()->getString('_token'))) {

            if ($lineaPedidoRepository->findOneBy(['articulo' => $articulo])) {
                $this->addFlash('error', 'No se puede eliminar: el artículo está en algún pedido.');
            } else {
                $entityManager->remove($articulo);
                $entityManager->flush();
                $this->addFlash('success', 'Artículo eliminado.');
            }
        }

        return $this->redirectToRoute('app_articulo_admin_index', [], Response::HTTP_SEE_OTHER);
    }
}
