<?php

namespace App\DataFixtures;

use App\Entity\Product;
use App\Entity\Seller;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $seller1 = (new Seller())
            ->setName('Ahmed Ben Ali')
            ->setEmail('ahmed@email.com')
            ->setCity('Tunis');

        $seller2 = (new Seller())
            ->setName('Sonia Trabelsi')
            ->setEmail('sonia@email.com')
            ->setCity('Sousse');

        $seller3 = (new Seller())
            ->setName('Karim Mansour')
            ->setEmail('karim@email.com')
            ->setCity('Sfax');

        $manager->persist($seller1);
        $manager->persist($seller2);
        $manager->persist($seller3);

        $products = [
            (new Product())
                ->setName('iPhone 13')
                ->setDescription('Smartphone Apple iPhone 13 en bon état.')
                ->setType('electronics')
                ->setPrice(850)
                ->setStatus('available')
                ->setSeller($seller1),
            (new Product())
                ->setName('Canapé moderne')
                ->setDescription('Canapé moderne, très confortable, couleur grise.')
                ->setType('furniture')
                ->setPrice(1200)
                ->setStatus('available')
                ->setSeller($seller2),
            (new Product())
                ->setName('Veste en cuir')
                ->setDescription('Veste en cuir véritable, taille M, peu portée.')
                ->setType('clothing')
                ->setPrice(120)
                ->setStatus('available')
                ->setSeller($seller1),
            (new Product())
                ->setName('MacBook Pro')
                ->setDescription('MacBook Pro performant, idéal pour développement et création.')
                ->setType('electronics')
                ->setPrice(1500)
                ->setStatus('available')
                ->setSeller($seller3),
            (new Product())
                ->setName('Table basse')
                ->setDescription('Table basse en bois, quelques traces d\'usage.')
                ->setType('furniture')
                ->setPrice(300)
                ->setStatus('sold')
                ->setSeller($seller2),
            (new Product())
                ->setName('Robe d\'été')
                ->setDescription('Robe légère pour l\'été, taille S, très bon état.')
                ->setType('clothing')
                ->setPrice(45)
                ->setStatus('available')
                ->setSeller($seller3),
        ];

        foreach ($products as $product) {
            $manager->persist($product);
        }

        $manager->flush();
    }
}

