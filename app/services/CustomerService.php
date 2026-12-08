<?php
class CustomerService
{
	private $repo;

	public function __construct(CustomerRepository $repo) { $this->repo = $repo; }

	public function listCustomers(): array
	{
		return $this->repo->findAll();
	}
}
