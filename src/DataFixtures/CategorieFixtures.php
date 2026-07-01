<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategorieFixtures extends Fixture
{
    public const CATEGORIES = [
        'Smartphones',
        'Ordinateurs',
        'Accessoires',
        'Montres connectées',
        'Audio',
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::CATEGORIES as $index => $name) {
            $categorie = new Categorie();
            $categorie->setNom($name);
            $categorie->setDescription('Produits de la catégorie ' . $name);

            $manager->persist($categorie);

            // référence pour ProduitFixtures
            $this->addReference('cat_' . $index, $categorie);
        }

        $manager->flush();
    }
}