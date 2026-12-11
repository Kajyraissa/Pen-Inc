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
				c.id, c.id_user AS user_id, u.nom, u.prenom, u.email, u.telephone, c.addresse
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

	public function updateCustomer(int $customerId, array $values): void
	{
		$this->pdo->beginTransaction();

		try {
			$user = $this->pdo->prepare("
				UPDATE users
				SET nom = :nom, prenom = :prenom, email = :email, telephone = :telephone
				WHERE id = (
					SELECT id_user FROM customers WHERE id = :customer_id
				)
			");
			$user->execute([
				':nom' => $values['nom'],
				':prenom' => $values['prenom'],
				':email' => $values['email'],
				':telephone' => $values['telephone'],
				':customer_id' => $customerId,
			]);

			$customer = $this->pdo->prepare("
				UPDATE customers
				SET addresse = :addresse
				WHERE id = :customer_id
			");
			$customer->execute([
				':addresse' => $values['addresse'] !== '' ? $values['addresse'] : null,
				':customer_id' => $customerId,
			]);

			$this->pdo->commit();
		} catch (Throwable $exception) {
			if ($this->pdo->inTransaction()) {
				$this->pdo->rollBack();
			}

			throw $exception;
		}
	}

	public function deleteCustomer(int $customerId): bool
	{
		$this->pdo->beginTransaction();

		try {
			$lookup = $this->pdo->prepare("
				SELECT c.id_user, COUNT(o.id) AS order_count
				FROM customers c
				LEFT JOIN orders o ON o.id_customer = c.id
				WHERE c.id = :customer_id
				GROUP BY c.id, c.id_user
			");
			$lookup->execute([':customer_id' => $customerId]);
			$customer = $lookup->fetch(PDO::FETCH_ASSOC);

			if ($customer === false || (int) $customer['order_count'] > 0) {
				$this->pdo->rollBack();
				return false;
			}

			$deleteCustomer = $this->pdo->prepare("DELETE FROM customers WHERE id = :customer_id");
			$deleteCustomer->execute([':customer_id' => $customerId]);

			$deleteUser = $this->pdo->prepare("DELETE FROM users WHERE id = :user_id");
			$deleteUser->execute([':user_id' => $customer['id_user']]);

			$this->pdo->commit();
			return true;
		} catch (Throwable $exception) {
			if ($this->pdo->inTransaction()) {
				$this->pdo->rollBack();
			}

			throw $exception;
		}
	}

	public static function sortableColumns(): array
	{
		return [
			'nom' => 'u.nom COLLATE NOCASE',
			'prenom' => 'u.prenom COLLATE NOCASE',
			'email' => 'u.email COLLATE NOCASE',
			'telephone' => 'u.telephone',
			'addresse' => 'c.addresse COLLATE NOCASE',
		];
	}

	private function buildCriteria(ListParams $params): array
	{
		if (!$params->hasSearch()) {
			return ['', []];
		}

		$where = "WHERE (u.nom LIKE :q1 ESCAPE '\\' OR u.prenom LIKE :q2 ESCAPE '\\' OR u.email LIKE :q3 ESCAPE '\\'
			OR u.telephone LIKE :q4 ESCAPE '\\' OR c.addresse LIKE :q5 ESCAPE '\\')";
		$like = $params->likePattern();

		return [$where, [':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like, ':q5' => $like]];
	}

	/** Une page de clients recherchés et triés côté serveur sur l'ensemble des données. */
	public function search(ListParams $params, int $limit, int $offset): array
	{
		[$where, $binds] = $this->buildCriteria($params);

		$stmt = $this->pdo->prepare("
			SELECT
				c.id, u.nom, u.prenom, u.email, u.telephone, c.addresse
			FROM customers c
			JOIN users u ON c.id_user = u.id
			$where
			ORDER BY " . $params->orderBySql('c.id ASC') . "
			LIMIT :limit OFFSET :offset
		");
		foreach ($binds as $name => $value) {
			$stmt->bindValue($name, $value, PDO::PARAM_STR);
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
			FROM customers c
			JOIN users u ON c.id_user = u.id
			$where
		");
		foreach ($binds as $name => $value) {
			$stmt->bindValue($name, $value, PDO::PARAM_STR);
		}
		$stmt->execute();

		return (int) $stmt->fetchColumn();
	}
}
