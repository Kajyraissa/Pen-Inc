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

	public function findProductById(int $id): ?array
	{
		$stmt = $this->pdo->prepare("
			SELECT
				p.id, p.nom, p.description, p.prix, p.stock,
				p.id_category, c.libelle AS categorie
			FROM product p
			JOIN category c ON p.id_category = c.id
			WHERE p.id = :id
		");
		$stmt->bindValue(':id', $id, PDO::PARAM_INT);
		$stmt->execute();
		$product = $stmt->fetch(PDO::FETCH_ASSOC);

		return $product === false ? null : $product;
	}

	public function createProduct(array $values): int
	{
		$stmt = $this->pdo->prepare("
			INSERT INTO product (nom, description, id_category, prix, stock)
			VALUES (:nom, :description, :id_category, :prix, :stock)
		");
		$stmt->execute([
			':nom' => $values['nom'],
			':description' => $values['description'] !== '' ? $values['description'] : null,
			':id_category' => $values['id_category'],
			':prix' => $values['prix'],
			':stock' => $values['stock'],
		]);

		return (int) $this->pdo->lastInsertId();
	}

	public function updateProduct(int $id, array $values): void
	{
		$stmt = $this->pdo->prepare("
			UPDATE product
			SET nom = :nom,
				description = :description,
				id_category = :id_category,
				prix = :prix,
				stock = :stock
			WHERE id = :id
		");
		$stmt->execute([
			':nom' => $values['nom'],
			':description' => $values['description'] !== '' ? $values['description'] : null,
			':id_category' => $values['id_category'],
			':prix' => $values['prix'],
			':stock' => $values['stock'],
			':id' => $id,
		]);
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

	/** Colonnes triables (clé d'adresse => expression SQL de la liste blanche). */
	public static function sortableColumns(): array
	{
		return [
			'id' => 'p.id',
			'nom' => 'p.nom COLLATE NOCASE',
			'categorie' => 'c.libelle COLLATE NOCASE',
			'prix' => 'p.prix',
			'stock' => 'p.stock',
		];
	}

	private function buildCriteria(ListParams $params): array
	{
		$where = [];
		$binds = [];

		if ($params->hasSearch()) {
			$where[] = "(p.nom LIKE :q1 ESCAPE '\\' OR p.description LIKE :q2 ESCAPE '\\' OR c.libelle LIKE :q3 ESCAPE '\\')";
			$like = $params->likePattern();
			$binds[':q1'] = $like;
			$binds[':q2'] = $like;
			$binds[':q3'] = $like;
		}

		if ($params->filter('category') !== null) {
			$where[] = 'p.id_category = :category';
			$binds[':category'] = $params->filter('category');
		}

		return [$where === [] ? '' : 'WHERE ' . implode(' AND ', $where), $binds];
	}

	/** Une page de produits filtrés et triés côté serveur sur l'ensemble des données. */
	public function search(ListParams $params, int $limit, int $offset): array
	{
		[$where, $binds] = $this->buildCriteria($params);

		$sql = "
			SELECT
				p.id, p.nom, p.description, p.prix, p.stock, c.libelle AS categorie
			FROM product p
			JOIN category c ON p.id_category = c.id
			$where
			ORDER BY " . $params->orderBySql('p.id ASC') . "
			LIMIT :limit OFFSET :offset
		";

		$stmt = $this->pdo->prepare($sql);
		foreach ($binds as $name => $value) {
			$stmt->bindValue($name, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
		}
		$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
		$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
		$stmt->execute();

		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function countSearch(ListParams $params): int
	{
		[$where, $binds] = $this->buildCriteria($params);

		$stmt = $this->pdo->prepare("
			SELECT COUNT(*)
			FROM product p
			JOIN category c ON p.id_category = c.id
			$where
		");
		foreach ($binds as $name => $value) {
			$stmt->bindValue($name, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
		}
		$stmt->execute();

		return (int) $stmt->fetchColumn();
	}
}