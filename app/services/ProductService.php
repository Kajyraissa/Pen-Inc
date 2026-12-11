<?php
class ProductService {
    private $repo;

	public function __construct(ProductRepository $repo) { $this->repo = $repo; }

    public function listProducts(): array { return $this->repo->findAll(); }
}