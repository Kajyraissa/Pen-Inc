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

	public function findTop(): array {
		$sql = "
			SELECT
				p.id, p.nom, p.description, p.prix, p.stock, c.libelle AS categorie
			FROM product p
			JOIN category c ON p.id_category = c.id
			LIMIT 8
		";

		$stmt = $this->pdo->prepare($sql);
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function findPage(int $limit, int $offset): array
	{
		$sql = "
			SELECT
				p.id, p.nom, p.description, p.prix, p.stock, c.libelle AS categorie
			FROM product p
			JOIN category c ON p.id_category = c.id
			LIMIT :limit OFFSET :offset
		";

		$stmt = $this->pdo->prepare($sql);
		$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
		$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function countAll(): int
	{
		$sql = "SELECT COUNT(*) FROM product";
		return (int) $this->pdo->query($sql)->fetchColumn();
	}
}