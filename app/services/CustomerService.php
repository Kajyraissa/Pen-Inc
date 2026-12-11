<?php
class CustomerService
{
	private $repo;

	public function __construct(CustomerRepository $repo) { $this->repo = $repo; }

	public function listCustomers(): array { return $this->repo->findAll(); }

	public function getCustomerPage(int $pageNb, int $nbParPage = 10): array {
		$totalNb = $this->repo->countAll();
		$totalPage = max(1, (int) ceil($totalNb / $nbParPage));

		$page = min(max(1, $pageNb), $totalPage);
		$offset = ($page - 1) * $nbParPage;

		return [
			'customers' => $this->repo->findPage($nbParPage, $offset),
			'totalNb' => $totalNb,
			'page' => $page,
			'totalPages' => $totalPage,
		];
	}

	public function getCustomer(int $id) {	return $this->repo->findCustomerById($id); }

	public function createCustomer(array $values, string $plainPassword): int {
		$passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
		return $this->repo->createCustomer($values, $passwordHash);
	}

	public function updateCustomer(int $id, array $values): void {
		$this->repo->updateCustomer($id, $values);
	}

	public function deleteCustomer(int $id): bool {
		return $this->repo->deleteCustomer($id);
	}

	/** Page de clients avec recherche et tri (côté serveur). */
	public function searchCustomerPage(ListParams $params, int $nbParPage = 10): array {
		$totalNb = $this->repo->countSearch($params);
		$totalPage = max(1, (int) ceil($totalNb / $nbParPage));

		$page = $params->clampPage($totalPage);
		$offset = ($page - 1) * $nbParPage;

		return [
			'customers' => $this->repo->search($params, $nbParPage, $offset),
			'totalNb' => $totalNb,
			'page' => $page,
			'totalPages' => $totalPage,
		];
	}
}
