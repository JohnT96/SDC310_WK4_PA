<?php
require_once __DIR__ . "/../models/Product.php";

class ProductsController
{
    public function index(): void
    {
        $products = Product::all();
        require __DIR__ . "/../views/products/index.php";
    }
}
