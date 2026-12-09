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

	public function findCustomerById(int $id): ?array {
		$sql = "
			SELECT
				c.id, u.nom, u.prenom, u.email, u.telephone, c.addresse
			FROM customers c
			JOIN users u ON c.id_user = u.id
			WHERE c.id = :id
		";

		$stmt = $this->pdo->prepare($sql);
		$stmt->bindValue(':id', $id, PDO::PARAM_INT);
		$stmt->execute();
		$customer = $stmt->fetch(PDO::FETCH_ASSOC);

		return $customer === false ? null : $customer;
	}

	public function createCustomer(array $values, string $passwordHash): int
	{
		$this->pdo->beginTransaction();

		try {
			$user = $this->pdo->prepare("
				INSERT INTO users (nom, prenom, email, password_hash, telephone, id_role)
				VALUES (:nom, :prenom, :email, :password_hash, :telephone, 1)
			");
			$user->execute([
				':nom' => $values['nom'],
				':prenom' => $values['prenom'],
				':email' => $values['email'],
				':password_hash' => $passwordHash,
				':telephone' => $values['telephone'],
			]);

			$userId = (int) $this->pdo->lastInsertId();
			$customer = $this->pdo->prepare("
				INSERT INTO customers (id_user, addresse)
				VALUES (:id_user, :addresse)
			");
			$customer->execute([
				':id_user' => $userId,
				':addresse' => $values['addresse'] !== '' ? $values['addresse'] : null,
			]);

			$customerId = (int) $this->pdo->lastInsertId();
			$this->pdo->commit();

			return $customerId;
		} catch (Throwable $exception) {
			if ($this->pdo->inTransaction()) {
				$this->pdo->rollBack();
			}

			throw $exception;
		}
	}
}
