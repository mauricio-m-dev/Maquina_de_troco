<?php

namespace Controller;

use Model\ProductModel;

class ProductController
{
    private $ProductModel;

    public function __construct()
    {
        $this->ProductModel = new ProductModel;
    }

    public function createProduct($name, $price)
    {
        if (empty($name) or empty($price)) {
            return false;
        }

        return $this->ProductModel->createProduct($name, $price);
    }

    public function checkProduct($name)
    {
        return $this->ProductModel->checkProduct($name);
    }

    public function getAllProducts()
    {
        return $this->ProductModel->getAllProducts();
    }
}
