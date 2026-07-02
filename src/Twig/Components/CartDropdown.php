<?php

namespace App\Twig\Components;

use App\Service\CartService;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent('cart_dropdown')]
class CartDropdown
{
    public function __construct(
        private CartService $cartService
    ) {}

    public function getItems(): array
    {
        return $this->cartService->getItems();
    }

    public function getTotal(): float|int
    {
        return $this->cartService->getTotal();
    }

    public function getCount(): int
    {
        return $this->cartService->count();
    }
}