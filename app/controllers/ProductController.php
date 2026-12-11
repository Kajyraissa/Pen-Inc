<?php
class ProductController {
    public static function index() {
        // Les liens du menu « Catégories » (/products?category=ID) mènent à la liste filtrée.
        $category = filter_var(Flight::request()->query->category ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($category !== false) {
            Flight::redirect('/products/list?category=' . $category);
            return;
        }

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
			$params = new ListParams(
				Flight::request()->query->getData(),
				ProductRepository::sortableColumns(),
				'id',
				'asc',
				['category' => 'int']
			);

			$repository = new ProductRepository(Flight::db());
			$service = new ProductService($repository);
			$pagination = $service->searchProductPage($params);
			$pagination['params'] = $params;

			Flight::render('product/list', $pagination);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la récupération des produits.');
		}
    }
}