<?php
class ProductService {
    private $repo;

	public function __construct(ProductRepository $repo) { $this->repo = $repo; }

    public function listProducts(): array { return $this->repo->findTop(); }

	public function getProduct(int $id): ?array
	{
		return $this->repo->findProductById($id);
	}

	public function createProduct(array $values): int
	{
		return $this->repo->createProduct($values);
	}

	public function updateProduct(int $id, array $values): void
	{
		$this->repo->updateProduct($id, $values);
	}

    public function getProductPage(int $pageNb, int $nbParPage = 12): array {
		$totalNb = $this->repo->countAll();
		$totalPage = max(1, (int) ceil($totalNb / $nbParPage));

		$page = min(max(1, $pageNb), $totalPage);
		$offset = ($page - 1) * $nbParPage;

		return [
			'products' => $this->repo->findPage($nbParPage, $offset),
			'totalNb' => $totalNb,
			'page' => $page,
			'totalPages' => $totalPage,
		];
	}

	/** Page de produits avec recherche, filtre catégorie et tri (côté serveur). */
	public function searchProductPage(ListParams $params, int $nbParPage = 12): array {
		$totalNb = $this->repo->countSearch($params);
		$totalPage = max(1, (int) ceil($totalNb / $nbParPage));

		$page = $params->clampPage($totalPage);
		$offset = ($page - 1) * $nbParPage;

		return [
			'products' => $this->repo->search($params, $nbParPage, $offset),
			'totalNb' => $totalNb,
			'page' => $page,
			'totalPages' => $totalPage,
		];
	}
}