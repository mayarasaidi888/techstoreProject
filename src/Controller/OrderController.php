<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class OrderController extends AbstractController
{
    #[Route('/order', name: 'app_order')]
    public function index(): Response
    {
        return $this->render('order/checkout.html.twig', [
            'controller_name' => 'OrderController',
        ]);
    }
    
    #[Route('/success', name: 'app_order_success')]
    public function success(): Response
    {
        return $this->render('order/success.html.twig');
    }
}
