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

	public static function productDetail($id): void
	{
		$productId = filter_var($id, FILTER_VALIDATE_INT, [
			'options' => ['min_range' => 1],
		]);
		if ($productId === false) {
			self::productNotFound();
			return;
		}

		try {
			$service = new ProductService(new ProductRepository(Flight::db()));
			$product = $service->getProduct($productId);
			if ($product === null) {
				self::productNotFound();
				return;
			}

			Flight::render('product/detail', ['product' => $product]);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la récupération des détails du produit.');
		}
	}

	private static function productNotFound(): void
	{
		Flight::response()->status(404);
		Flight::render('errors/404', [
			'title' => 'Produit introuvable',
			'message' => 'Le produit demandé n’existe pas ou a été supprimé.',
			'backUrl' => '/products/list',
			'backLabel' => 'Retour aux produits',
		]);
	}

	private static function emptyProductForm(): array
	{
		return [
			'values' => [
				'nom' => '',
				'description' => '',
				'prix' => '',
				'stock' => '',
				'id_category' => '',
			],
			'errors' => [
				'nom' => '',
				'description' => '',
				'prix' => '',
				'stock' => '',
				'id_category' => '',
			],
		];
	}

	public static function showCreate(): void
	{
		Auth::requireRole([2, 3]);

		try {
			$data = self::emptyProductForm();
			$data['categories'] = (new CategoryRepository(Flight::db()))->findAll();
			Flight::render('product/create', $data);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors du chargement du formulaire produit.');
		}
	}

	public static function create(): void
	{
		Auth::requireRole([2, 3]);
		$request = Flight::request();
		$tokenOk = FormToken::consume('product_create', $request->data->form_token ?? '');

		try {
			$categories = (new CategoryRepository(Flight::db()))->findAll();
			$result = Validator::validateProduct([
				'nom' => $request->data->nom ?? '',
				'description' => $request->data->description ?? '',
				'prix' => $request->data->prix ?? '',
				'stock' => $request->data->stock ?? '',
				'id_category' => $request->data->id_category ?? '',
			], $categories);

			if (!$tokenOk || !$result['ok']) {
				Flight::render('product/create', [
					'values' => $result['values'],
					'errors' => $result['errors'],
					'categories' => $categories,
					'formError' => $tokenOk ? '' : FormToken::ERROR_MESSAGE,
				]);
				return;
			}

			$service = new ProductService(new ProductRepository(Flight::db()));
			$productId = $service->createProduct($result['values']);
			Flight::redirect('/products/' . $productId);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la création du produit.');
		}
	}

	public static function showEdit($id): void
	{
		Auth::requireRole([2, 3]);
		$productId = filter_var($id, FILTER_VALIDATE_INT, [
			'options' => ['min_range' => 1],
		]);
		if ($productId === false) {
			self::productNotFound();
			return;
		}

		try {
			$service = new ProductService(new ProductRepository(Flight::db()));
			$product = $service->getProduct($productId);
			if ($product === null) {
				self::productNotFound();
				return;
			}

			Flight::render('product/edit', [
				'productId' => $productId,
				'values' => [
					'nom' => $product['nom'],
					'description' => $product['description'] ?? '',
					'prix' => $product['prix'],
					'stock' => $product['stock'],
					'id_category' => $product['id_category'],
				],
				'errors' => self::emptyProductForm()['errors'],
				'categories' => (new CategoryRepository(Flight::db()))->findAll(),
			]);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors du chargement du produit à modifier.');
		}
	}

	public static function update($id): void
	{
		Auth::requireRole([2, 3]);
		$productId = filter_var($id, FILTER_VALIDATE_INT, [
			'options' => ['min_range' => 1],
		]);
		if ($productId === false) {
			self::productNotFound();
			return;
		}

		$request = Flight::request();
		$tokenOk = FormToken::consume('product_edit_' . $productId, $request->data->form_token ?? '');

		try {
			$repository = new ProductRepository(Flight::db());
			$service = new ProductService($repository);
			$product = $service->getProduct($productId);
			if ($product === null) {
				self::productNotFound();
				return;
			}

			$categories = (new CategoryRepository(Flight::db()))->findAll();
			$result = Validator::validateProduct([
				'nom' => $request->data->nom ?? '',
				'description' => $request->data->description ?? '',
				'prix' => $request->data->prix ?? '',
				'stock' => $request->data->stock ?? '',
				'id_category' => $request->data->id_category ?? '',
			], $categories);

			if (!$tokenOk || !$result['ok']) {
				Flight::render('product/edit', [
					'productId' => $productId,
					'values' => $result['values'],
					'errors' => $result['errors'],
					'categories' => $categories,
					'formError' => $tokenOk ? '' : FormToken::ERROR_MESSAGE,
				]);
				return;
			}

			$service->updateProduct($productId, $result['values']);
			Flight::redirect('/products/' . $productId);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la modification du produit.');
		}
	}
}