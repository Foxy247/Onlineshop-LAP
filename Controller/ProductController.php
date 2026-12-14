<?php
namespace Controller;

use Model\Product;

class ProductController
{
    public static function userIndex(): array
    {
        $apple = new Product();
        $apple->name = "apple";
        $apple->description = "An apple a day keeps the fox away";
        $apple->priceInCents = 299;

        $pear = new Product();
        $pear->name = "pear";
        $pear->description = "A joose pear";
        $pear->priceInCents = 350;

        $laptop = new Product();
        $laptop->name = "laptop";
        $laptop->description = "a Laptop";
        $laptop->priceInCents = 5550;

        return [$apple, $pear, $laptop];
    }
}
