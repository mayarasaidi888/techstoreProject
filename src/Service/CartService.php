<?php

namespace App\Service;

use App\Repository\ProduitRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class CartService
{
    private $session;
    private ProduitRepository $produitRepository;

    public function __construct(RequestStack $requestStack, ProduitRepository $produitRepository)
    {
        $this->session = $requestStack->getSession();
        $this->produitRepository = $produitRepository;
    }

    // 🔵 Ajouter un produit
    public function add(int $id): void
    {
        $cart = $this->session->get('cart', []);

        if (!isset($cart[$id])) {
            $cart[$id] = 1;
        } else {
            $cart[$id]++;
        }

        $this->session->set('cart', $cart);
    }

    // 🔴 Supprimer un produit
    public function remove(int $id): void
    {
        $cart = $this->session->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        $this->session->set('cart', $cart);
    }

    // 🟡 Diminuer quantité
    public function decrease(int $id): void
    {
        $cart = $this->session->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]--;

            if ($cart[$id] <= 0) {
                unset($cart[$id]);
            }
        }

        $this->session->set('cart', $cart);
    }

    // ⚫ Vider le panier
    public function clear(): void
    {
        $this->session->remove('cart');
    }

    // 🧠 Récupérer les produits complets
    public function getItems(): array
    {
        $cart = $this->session->get('cart', []);

        $cartData = [];

        foreach ($cart as $id => $quantity) {

            $product = $this->produitRepository->find($id);

            if (!$product) {
                continue;
            }

            $cartData[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $product->getPrix() * $quantity
            ];
        }

        return $cartData;
    }

    // 💰 Total du panier
    public function getTotal(): float|int
    {
        $total = 0;

        foreach ($this->getItems() as $item) {
            $total += $item['subtotal'];
        }

        return $total;
    }

    // 🔢 Nombre total d’articles
    public function count(): int
    {
        $cart = $this->session->get('cart', []);

        return array_sum($cart);
    }


    public function setQuantity(int $id, int $quantity): void
{
    $cart = $this->session->get('cart', []);

    if ($quantity <= 0) {
        unset($cart[$id]);
    } else {
        $cart[$id] = $quantity;
    }

    $this->session->set('cart', $cart);
}
}