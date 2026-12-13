<?php

namespace App\Controller;

use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ClienteController extends AbstractController
{
    #[Route('/cliente/articulos', name: 'app_cliente_articulos')]
    public function articulos(HttpClientInterface $httpClient): Response
    {
        $respuesta=$httpClient->request('GET', 'http://localhost:8001/public/articulos');

        return new Response($respuesta->getContent());
    }

    #[Route('/cliente/api-articulos', name: 'app_cliente_api_articulos')]
    #[IsGranted('ROLE_USER')]
    public function apiArticulos(HttpClientInterface $httpClient, JWTTokenManagerInterface $jwtManager): Response
    {
        $token = $jwtManager->create($this->getUser());

        $respuesta=$httpClient->request('GET', 'http://localhost:8001/api/articulos',[
            'auth_bearer'=>$token,
        ]);

        return new Response($respuesta->getContent());
    }
}
