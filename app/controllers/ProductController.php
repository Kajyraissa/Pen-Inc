<?php
class ProductController {
    public static function index() {
        try {
            $repository = new ProductRepository(Flight::db());
            $service =  new ProductService($repository);
            $products = $service->listProducts();

            Flight::render('product/index', ['products' => $products]);
        } catch (Throwable $exception) {
            error_log($exception);
			Flight::halt(500, 'Erreur lors de la récupération de la liste des produits.');
        }
    }
}