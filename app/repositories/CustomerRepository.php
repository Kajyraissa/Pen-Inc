<?php
class CustomerRepository
{
	private $pdo;

	public function __construct(PDO $pdo)
	{
		$this->pdo = $pdo;
	}

	public function findAll(): array
	{
		$sql = "
			SELECT
				c.id, u.nom, u.prenom, u.email, u.telephone, c.addresse
			FROM customers c
			JOIN users u ON c.id_user = u.id
			ORDER BY u.nom ASC
		";

		$stmt = $this->pdo->prepare($sql);
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function findPage(int $limit, int $offset): array
	{
		$sql = "
			SELECT
				c.id, u.nom, u.prenom, u.email, u.telephone, c.addresse
			FROM customers c
			JOIN users u ON c.id_user = u.id
			ORDER BY u.nom ASC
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
		$sql = "
        SELECT COUNT(*)
        FROM customers c
        JOIN users u ON c.id_user = u.id
    ";

		return (int) $this->pdo->query($sql)->fetchColumn();
	}
}
