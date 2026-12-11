<?php
class CategoryService {
    private $repo;

	public function __construct(CategoryRepository $repo) { $this->repo = $repo; }

    public function listCategories(): array { return $this->repo->findAll(); }
}