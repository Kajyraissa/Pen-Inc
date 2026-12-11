<?php
class ProductService {
    private $repo;

	public function __construct(ProductRepository $repo) { $this->repo = $repo; }

    public function listProducts(): array { return $this->repo->findTop(); }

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
}