<?php
class OrderService
{
	private $repo;

	public function __construct(OrderRepository $repo) { $this->repo = $repo; }

	public function listStatuses(): array { return $this->repo->findStatuses(); }

	public function searchOrderPage(ListParams $params, int $nbParPage = 10): array {
		$totalNb = $this->repo->countSearch($params);
		$totalPage = max(1, (int) ceil($totalNb / $nbParPage));

		$page = $params->clampPage($totalPage);
		$offset = ($page - 1) * $nbParPage;

		return [
			'orders' => $this->repo->search($params, $nbParPage, $offset),
			'totalNb' => $totalNb,
			'page' => $page,
			'totalPages' => $totalPage,
		];
	}
}
