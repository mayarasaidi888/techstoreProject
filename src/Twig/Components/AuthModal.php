<?php

namespace App\Twig\Components;

use App\Form\RegistrationFormType;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormView;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
class AuthModal
{
    public FormView $registrationForm;

    public function __construct(
        private FormFactoryInterface $formFactory,
    ) {
    }

    public function mount(): void
    {
        $this->registrationForm = $this
            ->formFactory
            ->create(RegistrationFormType::class)
            ->createView();
    }
}