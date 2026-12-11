<?php
class OrderRepository
{
	private $pdo;

	public function __construct(PDO $pdo)
	{
		$this->pdo = $pdo;
	}

	public static function sortableColumns(): array
	{
		return [
			'id' => 'o.id',
			'date' => 'o.created_at',
			'client' => "(u.nom || ' ' || u.prenom) COLLATE NOCASE",
			'statut' => 's.id',
			'total' => 'total',
		];
	}

	/** Statuts disponibles pour le filtre. */
	public function findStatuses(): array
	{
		return $this->pdo->query("SELECT id, Libelle AS libelle FROM status ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
	}

	/** Le statut courant d'une commande est son dernier changement de statut. */
	private const FROM_SQL = "
		FROM orders o
		JOIN customers c ON c.id = o.id_customer
		JOIN users u ON u.id = c.id_user
		LEFT JOIN order_status os ON os.id = (
			SELECT os2.id FROM order_status os2
			WHERE os2.id_order = o.id
			ORDER BY os2.date_change DESC, os2.id DESC
			LIMIT 1
		)
		LEFT JOIN status s ON s.id = os.id_status
	";

	private function buildCriteria(ListParams $params): array
	{
		$where = [];
		$binds = [];

		if ($params->hasSearch()) {
			$where[] = "(CAST(o.id AS TEXT) LIKE :q1 ESCAPE '\\' OR u.nom LIKE :q2 ESCAPE '\\' OR u.prenom LIKE :q3 ESCAPE '\\'
				OR u.email LIKE :q4 ESCAPE '\\' OR s.Libelle LIKE :q5 ESCAPE '\\')";
			$like = $params->likePattern();
			foreach ([':q1', ':q2', ':q3', ':q4', ':q5'] as $name) {
				$binds[$name] = $like;
			}
		}

		if ($params->filter('status') !== null) {
			$where[] = 's.id = :status';
			$binds[':status'] = $params->filter('status');
		}

		if ($params->filter('date_from') !== null) {
			$where[] = 'date(o.created_at) >= :date_from';
			$binds[':date_from'] = $params->filter('date_from');
		}

		if ($params->filter('date_to') !== null) {
			$where[] = 'date(o.created_at) <= :date_to';
			$binds[':date_to'] = $params->filter('date_to');
		}

		return [$where === [] ? '' : 'WHERE ' . implode(' AND ', $where), $binds];
	}

	private function bind(PDOStatement $stmt, array $binds): void
	{
		foreach ($binds as $name => $value) {
			$stmt->bindValue($name, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
		}
	}

	public function search(ListParams $params, int $limit, int $offset): array
	{
		[$where, $binds] = $this->buildCriteria($params);

		$stmt = $this->pdo->prepare("
			SELECT
				o.id, o.created_at, u.nom, u.prenom, u.email,
				s.Libelle AS statut,
				(
					SELECT COALESCE(SUM(ol.qtt * p.prix), 0)
					FROM order_line ol
					JOIN product p ON p.id = ol.id_product
					WHERE ol.id_order = o.id
				) AS total
			" . self::FROM_SQL . "
			$where
			ORDER BY " . $params->orderBySql('o.id DESC') . "
			LIMIT :limit OFFSET :offset
		");
		$this->bind($stmt, $binds);
		$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
		$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
		$stmt->execute();

		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function countSearch(ListParams $params): int
	{
		[$where, $binds] = $this->buildCriteria($params);

		$stmt = $this->pdo->prepare("SELECT COUNT(*) " . self::FROM_SQL . " $where");
		$this->bind($stmt, $binds);
		$stmt->execute();

		return (int) $stmt->fetchColumn();
	}
}
