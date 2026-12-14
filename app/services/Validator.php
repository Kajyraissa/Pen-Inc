<?php
class Validator {

  public static function normalizeTelephone($tel) {
    return preg_replace('/\s+/', '', trim((string)$tel));
  }

  // Longueurs maximales (alignées sur les attributs maxlength des formulaires).
  public const NAME_MAX = 100;
  public const EMAIL_MAX = 254;
  public const PASSWORD_MIN = 8;
  public const PASSWORD_MAX = 72; // limite de bcrypt (password_hash par défaut)

  public static function validateRegister(
    array $input,
    ?UserRepository $repo = null,
    ?int $excludeUserId = null,
    bool $requirePassword = true
  ) {
    $errors = [
      'nom' => '', 'prenom' => '', 'email' => '',
      'password' => '', 'confirm_password' => '', 'telephone' => ''
    ];

    $values = [
      'nom' => trim((string)($input['nom'] ?? '')),
      'prenom' => trim((string)($input['prenom'] ?? '')),
      'email' => mb_strtolower(trim((string)($input['email'] ?? ''))),
      'telephone' => self::normalizeTelephone($input['telephone'] ?? ''),
    ];

    $password = (string)($input['password'] ?? '');
    $confirm  = (string)($input['confirm_password'] ?? '');

    if (mb_strlen($values['nom']) < 2) $errors['nom'] = "Le nom doit contenir au moins 2 caractères.";
    elseif (mb_strlen($values['nom']) > self::NAME_MAX) $errors['nom'] = "Le nom ne doit pas dépasser " . self::NAME_MAX . " caractères.";
    if (mb_strlen($values['prenom']) < 2) $errors['prenom'] = "Le prénom doit contenir au moins 2 caractères.";
    elseif (mb_strlen($values['prenom']) > self::NAME_MAX) $errors['prenom'] = "Le prénom ne doit pas dépasser " . self::NAME_MAX . " caractères.";

    if ($values['email'] === '') $errors['email'] = "L'email est obligatoire.";
    elseif (mb_strlen($values['email']) > self::EMAIL_MAX)
      $errors['email'] = "L'email ne doit pas dépasser " . self::EMAIL_MAX . " caractères.";
    elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL))
      $errors['email'] = "L'email n'est pas valide (ex: nom@domaine.com).";

    if ($requirePassword && strlen($password) < self::PASSWORD_MIN) $errors['password'] = "Le mot de passe doit contenir au moins " . self::PASSWORD_MIN . " caractères.";
    elseif ($requirePassword && strlen($password) > self::PASSWORD_MAX) $errors['password'] = "Le mot de passe ne doit pas dépasser " . self::PASSWORD_MAX . " caractères.";

    if ($requirePassword && $errors['password'] === '' && $confirm === '') $errors['confirm_password'] = "Veuillez confirmer le mot de passe.";
    elseif ($requirePassword && $password !== $confirm) {
      $errors['confirm_password'] = "Les mots de passe ne correspondent pas.";
      if ($errors['password'] === '') $errors['password'] = "Vérifiez le mot de passe et sa confirmation.";
    }

    $tel = $values['telephone'];
    if (strlen($tel) < 8 || strlen($tel) > 15) $errors['telephone'] = "Le téléphone doit contenir entre 8 et 15 chiffres.";
    elseif (!preg_match('/^[0-9]+$/', $tel)) $errors['telephone'] = "Le téléphone ne doit contenir que des chiffres.";

    if ($repo && $errors['email'] === '' && $repo->emailExists($values['email'], $excludeUserId)) {
      $errors['email'] = "Cet email est déjà utilisé.";
    }

    $ok = true;
    foreach ($errors as $m) { if ($m !== '') { $ok = false; break; } }

    return ['ok' => $ok, 'errors' => $errors, 'values' => $values];
  }

  public static function validateCustomer(
    array $input,
    UserRepository $repo = null,
    ?int $excludeUserId = null,
    bool $requirePassword = true
  ) {
    $result = self::validateRegister($input, $repo, $excludeUserId, $requirePassword);
    $address = trim((string)($input['addresse'] ?? ''));
    $result['values']['addresse'] = $address;
    $result['errors']['addresse'] = '';

    if (mb_strlen($address) > 255) {
      $result['errors']['addresse'] = "L'adresse ne doit pas dépasser 255 caractères.";
      $result['ok'] = false;
    }

    return $result;
  }

  public static function validateProduct(array $input, array $categories): array {
    $asString = static fn($value): string => is_scalar($value) ? trim((string) $value) : '';
    $values = [
      'nom' => $asString($input['nom'] ?? ''),
      'description' => $asString($input['description'] ?? ''),
      'prix' => $asString($input['prix'] ?? ''),
      'stock' => $asString($input['stock'] ?? ''),
      'id_category' => $asString($input['id_category'] ?? ''),
    ];
    $errors = [
      'nom' => '',
      'description' => '',
      'prix' => '',
      'stock' => '',
      'id_category' => '',
    ];

    if ($values['nom'] === '') {
      $errors['nom'] = 'Le nom du produit est obligatoire.';
    } elseif (mb_strlen($values['nom']) > 150) {
      $errors['nom'] = 'Le nom du produit ne doit pas dépasser 150 caractères.';
    }

    if (mb_strlen($values['description']) > 2000) {
      $errors['description'] = 'La description ne doit pas dépasser 2 000 caractères.';
    }

    if (
      $values['prix'] === ''
      || !preg_match('/^\d{1,8}(?:\.\d{1,2})?$/', $values['prix'])
      || (float) $values['prix'] <= 0
    ) {
      $errors['prix'] = 'Le prix doit être un nombre positif avec au plus deux décimales.';
    }

    $stock = filter_var($values['stock'], FILTER_VALIDATE_INT, [
      'options' => ['min_range' => 1],
    ]);
    if ($stock === false) {
      $errors['stock'] = 'Le stock doit être un nombre entier supérieur à zéro.';
    } else {
      $values['stock'] = $stock;
    }

    $categoryId = filter_var($values['id_category'], FILTER_VALIDATE_INT, [
      'options' => ['min_range' => 1],
    ]);
    $categoryIds = array_map(static fn($category) => (int) $category['id'], $categories);
    if ($categoryId === false || !in_array($categoryId, $categoryIds, true)) {
      $errors['id_category'] = 'Veuillez choisir une catégorie valide.';
    } else {
      $values['id_category'] = $categoryId;
    }

    $ok = true;
    foreach ($errors as $message) {
      if ($message !== '') {
        $ok = false;
        break;
      }
    }

    return ['ok' => $ok, 'errors' => $errors, 'values' => $values];
  }
}
