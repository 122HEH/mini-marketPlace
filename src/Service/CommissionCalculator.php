<?php

namespace App\Service;

use App\Entity\Product;

class CommissionCalculator
{
    
  //on va calculer pour chaque article le M.commisiion selon le type de l'article et le prix de l'article
     
    public function calculate(Product $product): float
    {
        if (!$product) {
            throw new \InvalidArgumentException('Product cannot be null.');
        }

        $rate = match ($product->getType()) {
            'electronics' => 10.0,
            'clothing' => 8.0,
            'furniture' => 12.0,
            default => 10.0,
        };

        return $product->getPrice() * $rate / 100;
    }
}

