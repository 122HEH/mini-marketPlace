<?php

namespace App\Tests\Service;

use App\Entity\Product;
use App\Service\CommissionCalculator;
use PHPUnit\Framework\TestCase;

class CommissionCalculatorTest extends TestCase
{
    private CommissionCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new CommissionCalculator();
    }

    public function testElectronicsCommission(): void
    {
        $product = (new Product())
            ->setType('electronics')
            ->setPrice(100);// type electronics avec un prix de 100

        $this->assertEquals(10.0, $this->calculator->calculate($product));
        //resultat attendu 10.0 car 10%
    }

    public function testClothingCommission(): void
    {
        $product = (new Product())
            ->setType('clothing')
            ->setPrice(100);

        $this->assertEquals(8.0, $this->calculator->calculate($product));
    }

    public function testFurnitureCommission(): void
    {
        $product = (new Product())
            ->setType('furniture')
            ->setPrice(100);

        $this->assertEquals(12.0, $this->calculator->calculate($product));
    }

    public function testUnknownTypeCommission(): void
    {
        $product = (new Product())
            ->setType('unknown')
            ->setPrice(100);

        $this->assertEquals(10.0, $this->calculator->calculate($product));
    }
}

