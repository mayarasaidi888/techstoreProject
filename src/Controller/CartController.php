<?php

namespace App\Controller;

use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

#[Route('/cart')]
class CartController extends AbstractController
{
    // 🔵 Afficher le panier
    #[Route('/', name: 'app_cart_index', methods: ['GET'])]
    public function index(CartService $cartService): Response
    {
        return $this->render('cart/index.html.twig', [
            'cartItems' => $cartService->getItems(),
            'total' => $cartService->getTotal(),
        ]);
    }

    // 🟢 Ajouter un produit
    #[Route('/add/{id}', name: 'app_cart_add', methods: ['POST'])]
    public function add(int $id, CartService $cartService): Response
    {
        $cartService->add($id);

        return $this->redirectToRoute('app_cart_index');
    }

    // 🔴 Supprimer un produit
    #[Route('/remove/{id}', name: 'app_cart_remove', methods: ['POST'])]
    public function remove(int $id, CartService $cartService): Response
    {
        $cartService->remove($id);

        return $this->redirectToRoute('app_cart_index');
    }

    // 🟡 Diminuer la quantité
    #[Route('/decrease/{id}', name: 'app_cart_decrease', methods: ['POST'])]
    public function decrease(int $id, CartService $cartService): Response
    {
        $cartService->decrease($id);

        return $this->redirectToRoute('app_cart_index');
    }

    // ⚫ Vider le panier
    #[Route('/clear', name: 'app_cart_clear', methods: ['POST'])]
    public function clear(CartService $cartService): Response
    {
        $cartService->clear();

        return $this->redirectToRoute('app_cart_index');
    }

#[Route('/update', name: 'app_cart_update', methods: ['POST'])]
public function update(Request $request, CartService $cartService): Response
{
    $quantities = $request->request->all('quantities');

    foreach ($quantities as $id => $quantity) {
        $cartService->setQuantity((int)$id, (int)$quantity);
    }

    return $this->redirectToRoute('app_cart_index');
}

    }