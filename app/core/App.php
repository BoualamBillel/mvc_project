<?php
require_once(__DIR__ . "/../models/ProductModel.php");
require_once(__DIR__ . "/../controllers/ProductController.php");
class App
{
    public static function start()
    {
        $productModel = new ProductModel();
        // $products = $productModel->getAll();
        $product = $productModel->get(1);
        // $productModel->edit("55", "Mac Edit", 200, "");
        // $productModel->add("Mac Pro", 900, "");
        console($product);
        console($product->getName());
        // foreach ($products as $product) {
        //     console($product->getName());
        // }
        $controller = new ProductController();
        $controller->show([$product->getId()]);
        
    }
}