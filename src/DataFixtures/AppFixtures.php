<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Produkt;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $produkt = new Produkt;
        $produkt ->setImie("Produkt 1");
        $produkt ->setOpis("Oto pierwszy produkt");
        $produkt ->setRozmiar(100);
        $manager->persist($produkt);

        $produkt = new Produkt;
        $produkt ->setImie("Produkt 2");
        $produkt ->setOpis("Oto drugi produkt");
        $produkt ->setRozmiar(200);
        $manager->persist($produkt);
        

        $manager->flush();
    }
}
