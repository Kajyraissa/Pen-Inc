<?php
class UserRepository {
  private $pdo;
  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  public function emailExists($email, ?int $excludeUserId = null) {
    $sql = "SELECT 1 FROM users WHERE LOWER(email) = LOWER(?)";
    $params = [(string) $email];

    if ($excludeUserId !== null) {
      $sql .= " AND id != ?";
      $params[] = $excludeUserId;
    }

    $sql .= " LIMIT 1";
    $st = $this->pdo->prepare($sql);
    $st->execute($params);
    return (bool)$st->fetchColumn();
  }

  public function findByEmail($email) {
    $st = $this->pdo->prepare("
      SELECT u.id, u.nom, u.prenom, u.email, u.password_hash,
             u.id_role, r.libelle AS role_name
      FROM users u
      LEFT JOIN roles r ON r.id = u.id_role
      WHERE LOWER(u.email) = LOWER(?)
      LIMIT 1
    ");
    $st->execute([(string)$email]);
    $user = $st->fetch(PDO::FETCH_ASSOC);
    return $user ?: null;
  }

  public function create($nom, $prenom, $email, $hash, $telephone) {
    $st = $this->pdo->prepare("
      INSERT INTO users(nom, prenom, email, password_hash, telephone, id_role)
      VALUES(?,?,?,?,?,1)
    ");
    $st->execute([(string)$nom, (string)$prenom, (string)$email, (string)$hash, (string)$telephone]);
    return $this->pdo->lastInsertId();
  }
}
