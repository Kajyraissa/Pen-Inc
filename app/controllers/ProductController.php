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

    public static function liste() {
        try {
			$page = filter_var(
				Flight::request()->query->page ?? 1,
				FILTER_VALIDATE_INT
			);

			$page = ($page !== false && $page > 0) ? $page : 1;

			$repository = new ProductRepository(Flight::db());
			$service = new ProductService($repository);
			$pagination = $service->getProductPage($page);

			Flight::render('product/list', $pagination);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la récupération des clients.');
		}
    }
}