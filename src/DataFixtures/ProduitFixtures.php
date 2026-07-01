<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Produit;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ProduitFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $produits = [
            [
                'nom' => 'iPhone 14 Pro',
                'description' => 'Smartphone Apple haute performance',
                'prix' => 3500,
                'categorie' => 0,
            ],
            [
                'nom' => 'Samsung Galaxy S23',
                'description' => 'Smartphone Android puissant',
                'prix' => 2800,
                'categorie' => 0,
            ],
            [
                'nom' => 'MacBook Air M2',
                'description' => 'Ordinateur portable léger et rapide',
                'prix' => 5200,
                'categorie' => 1,
            ],
            [
                'nom' => 'Dell Inspiron 15',
                'description' => 'PC portable polyvalent',
                'prix' => 3200,
                'categorie' => 1,
            ],
            [
                'nom' => 'AirPods Pro',
                'description' => 'Écouteurs sans fil Apple',
                'prix' => 900,
                'categorie' => 2,
            ],
            [
                'nom' => 'Apple Watch Series 9',
                'description' => 'Montre connectée intelligente',
                'prix' => 1800,
                'categorie' => 3,
            ],
            [
                'nom' => 'Casque Sony WH-1000XM5',
                'description' => 'Casque audio haute qualité',
                'prix' => 1200,
                'categorie' => 4,
            ],
            [
                'nom' => 'Enceinte JBL Charge 5',
                'description' => 'Enceinte Bluetooth puissante',
                'prix' => 700,
                'categorie' => 4,
            ],
        ];

        $imageIndex = 58;

        foreach ($produits as $data) {
            $produit = new Produit();
            $produit->setNom($data['nom']);
            $produit->setDescription($data['description']);
            $produit->setPrix($data['prix']);
            $produit->setDisponible(true);
            $produit->setStock(rand(5, 50));

            // images 58.jpg → 65.jpg
            $produit->setImageName($imageIndex . '.jpg');
            $imageIndex++;

            // relation categorie

$categorie = $this->getReference(
    'cat_' . $data['categorie'],
    Categorie::class
);
            $produit->setCategorie($categorie);

            $manager->persist($produit);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            CategorieFixtures::class,
        ];
    }
}