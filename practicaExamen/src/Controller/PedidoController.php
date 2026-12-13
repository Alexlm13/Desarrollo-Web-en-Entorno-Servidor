<?php

namespace App\Controller;

use App\Entity\Pedido;
use App\Repository\LineaPedidoRepository;
use App\Repository\PedidoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class PedidoController extends AbstractController
{
    #[Route('/pedido', name: 'app_pedido_index')]
    public function index(PedidoRepository $pedidoRepository): Response
    {
        $pedidos=$pedidoRepository->findBy(
            ['user'=>$this->getUser()],
            ['id'=>'DESC']
        );
        
        return $this->render('pedido/index.html.twig',[
            'pedidos'=>$pedidos,
        ]);
    }

    #[Route('/pedidos/{id}', name: 'app_pedido_show', requirements: ['id' => '\d+'])]
    public function show(Pedido $pedido, LineaPedidoRepository $lineaPedidoRepository): Response
    {
        if ($pedido->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $lineas = [];
        $total = 0;

        foreach ($lineaPedidoRepository->findBy(['pedido' => $pedido]) as $linea) {
            $subtotal = $linea->getArticulo()->getPrecio() * $linea->getCantidad();
            $total += $subtotal;

            $lineas[] = [
                'articulo' => $linea->getArticulo(),
                'cantidad' => $linea->getCantidad(),
                'subtotal' => $subtotal,
            ];
        }

        return $this->render('pedido/show.html.twig', [
            'pedido' => $pedido,
            'lineas' => $lineas,
            'total' => $total,
        ]);
    }

    #[Route('/pedidos/eliminar/{id}', name: 'app_pedido_eliminar', requirements: ['id'=>'\d+'])]
    public function eliminar(Pedido $pedido, LineaPedidoRepository $lineaPedidoRepository, EntityManagerInterface $em): Response
    {
        foreach ($lineaPedidoRepository->findBy(['pedido'=>$pedido]) as $linea) {
            $em->remove($linea);
        }

        $em->remove($pedido);
        $em->flush();

        return $this->redirectToRoute('app_pedido_index');
    }
}
