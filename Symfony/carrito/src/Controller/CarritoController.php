<?php

namespace App\Controller;

use App\Entity\LineaPedido;
use App\Entity\Articulo;
use App\Entity\Pedido;
use App\Repository\ArticuloRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;


#[IsGranted('ROLE_USER')]
final class CarritoController extends AbstractController
{
    #[Route('/carrito', name: 'app_carrito')]
    public function index(Request $request, ArticuloRepository $articuloRepository): Response
    {
        $carrito=$request->getSession()->get('carrito', []);

        $lineas=[];
        $total=0;

        foreach ($carrito as $id => $cantidad) {
            $articulo=$articuloRepository->find($id);

            if ($articulo) {
                $subtotal=$articulo->getPrecio() * $cantidad;
                $total+=$subtotal;

                $lineas[]=[
                    'articulo' => $articulo,
                    'cantidad' => $cantidad,
                    'subtotal' => $subtotal,
                ];
            }
        }


        return $this->render('carrito/index.html.twig', [
            'lineas' => $lineas,
            'total' => $total,
        ]);
    }

    #[Route('/carrito/add/{id}', name: 'app_carrito_add', requirements: ['id'=>'\d+'])]
    public function add(Articulo $articulo, Request $request): Response
    {
        $session=$request->getSession();
        $carrito=$session->get('carrito', []);

        $id=$articulo->getId();
        $carrito[$id]=($carrito[$id]??0)+1;

        $session->set('carrito', $carrito);

        return $this->redirectToRoute('app_articulo_index');
    }

    #[Route('/carrito/eliminar/{id}', name: 'app_carrito_eliminar', requirements: ['id'=>'\d+'])]
    public function eliminar(int $id, Request $request): Response
    {
        $session=$request->getSession();
        $carrito=$session->get('carrito', []);

        if (isset($carrito[$id])) {
            $carrito[$id]--;
            if ($carrito[$id]<=0) {
                unset($carrito[$id]);
            }
        }
        

        $session->set('carrito', $carrito);

        return $this->redirectToRoute('app_carrito');
    }

    #[Route('/carrito/confirmar', name: 'app_carrito_confirmar')]
public function confirmar(Request $request, ArticuloRepository $aR, EntityManagerInterface $em): Response
{
    $session = $request->getSession();
    $carrito = $session->get('carrito', []);

    if (count($carrito) === 0) {
        return $this->redirectToRoute('app_carrito');
    }

    $pedido = new Pedido();
    $pedido->setFecha(new \DateTime());
    $pedido->setUser($this->getUser());
    $em->persist($pedido);

    foreach ($carrito as $id => $cantidad) {
        $articulo = $aR->find($id);

        if ($articulo) {
            $linea = new LineaPedido();
            $linea->setPedido($pedido);
            $linea->setArticulo($articulo);
            $linea->setCantidad($cantidad);
            $em->persist($linea);
        }
    }

    $em->flush();

    $session->remove('carrito');

    return $this->redirectToRoute('app_articulo_index');
}
}
