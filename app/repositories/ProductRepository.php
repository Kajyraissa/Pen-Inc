<?php
class ProductRepository {
    private $pdo;

	public function __construct(PDO $pdo)
	{
		$this->pdo = $pdo;
	}

    public function findAll(): array {
		$sql = "
			SELECT
				p.id, p.nom, p.description, p.prix, p.stock, c.libelle AS categorie
			FROM product p
			JOIN category c ON p.id_category = c.id
		";

		$stmt = $this->pdo->prepare($sql);
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
}