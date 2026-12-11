<?php
class CategoryRepository {
    private $pdo;

	public function __construct(PDO $pdo)
	{
		$this->pdo = $pdo;
	}

    public function findAll(): array {
		$sql = "SELECT id, libelle FROM category";

		$stmt = $this->pdo->prepare($sql);
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
}