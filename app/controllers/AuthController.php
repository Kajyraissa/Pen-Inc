<?php
class AuthController {

  public static function showRegister() {
    if (Auth::check()) {
      Flight::redirect(Auth::landingPath());
      return;
    }

    Flight::render('auth/register', [
      'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>''],
      'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>''],
      'success' => false
    ]);
  }

  public static function showLogin() {
    if (Auth::check()) {
      Flight::redirect(Auth::landingPath());
      return;
    }

    Flight::render('auth/login', [
      'email' => '',
      'error' => ''
    ]);
  }

  public static function login() {
    if (Auth::check()) {
      Flight::redirect(Auth::landingPath());
      return;
    }

    $req = Flight::request();
    $email = mb_strtolower(trim((string)($req->data->email ?? '')));
    $password = (string)($req->data->password ?? '');

    $tokenOk = FormToken::consume('login', $req->data->form_token);

    // Validation de forme : messages près des champs concernés.
    $errors = ['email' => '', 'password' => ''];
    if ($email === '') $errors['email'] = "L'email est obligatoire.";
    elseif (mb_strlen($email) > Validator::EMAIL_MAX || !filter_var($email, FILTER_VALIDATE_EMAIL))
      $errors['email'] = "L'email n'est pas valide (ex: nom@domaine.com).";
    if ($password === '') $errors['password'] = "Le mot de passe est obligatoire.";

    $hasFieldErrors = $errors['email'] !== '' || $errors['password'] !== '';
    $error = '';

    if ($tokenOk && !$hasFieldErrors) {
      $repo = new UserRepository(Flight::db());
      $user = $repo->findByEmail($email);

      if ($user && password_verify($password, $user['password_hash'])) {
        Auth::login($user);
        Flight::redirect(Auth::landingPath());
        return;
      }

      // Message volontairement générique : on ne révèle pas si l'e-mail existe.
      $error = 'Email ou mot de passe incorrect.';
    } elseif (!$tokenOk) {
      $error = FormToken::ERROR_MESSAGE;
    }

    Flight::render('auth/login', [
      'email' => $email,
      'errors' => $errors,
      'error' => $error
    ]);
  }

  public static function logout() {
    Auth::logout();
    Flight::redirect('/login');
  }

  public static function validateRegisterAjax() {
    header('Content-Type: application/json; charset=utf-8');

    try {
      $pdo  = Flight::db();
      $repo = new UserRepository($pdo);

      $req = Flight::request();

      $input = [
        'nom' => $req->data->nom,
        'prenom' => $req->data->prenom,
        'email' => $req->data->email,
        'password' => $req->data->password,
        'confirm_password' => $req->data->confirm_password,
        'telephone' => $req->data->telephone,
      ];

      $res = Validator::validateRegister($input, $repo);

      Flight::json([
        'ok' => $res['ok'],
        'errors' => $res['errors'],
        'values' => $res['values'],
      ]);
    } catch (Throwable $e) {
      http_response_code(500);
      Flight::json([
        'ok' => false,
        'errors' => ['_global' => 'Erreur serveur lors de la validation.'],
        'values' => []
      ]);
    }
  }

  public static function postRegister() {
    $pdo  = Flight::db();
    $repo = new UserRepository($pdo);
    $svc  = new UserService($repo);

    $req = Flight::request();

    $input = [
      'nom' => $req->data->nom,
      'prenom' => $req->data->prenom,
      'email' => $req->data->email,
      'password' => $req->data->password,
      'confirm_password' => $req->data->confirm_password,
      'telephone' => $req->data->telephone,
    ];

    // Le jeton est consommé à chaque envoi : un second envoi du même formulaire est refusé.
    $tokenOk = FormToken::consume('register', $req->data->form_token);
    $res = Validator::validateRegister($input, $repo);

    if ($res['ok'] && $tokenOk) {
      try {
        $svc->register($res['values'], (string)$input['password']);
        Flight::render('auth/register', [
          'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>''],
          'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>''],
          'success' => true
        ]);
        return;
      } catch (PDOException $e) {
        // Deux inscriptions simultanées avec le même e-mail : la contrainte UNIQUE tranche.
        if ($e->getCode() !== '23000') throw $e;
        $res['ok'] = false;
        $res['errors']['email'] = "Cet email est déjà utilisé.";
      }
    }

    Flight::render('auth/register', [
      'values' => $res['values'],
      'errors' => $res['errors'],
      'formError' => $tokenOk ? '' : FormToken::ERROR_MESSAGE,
      'success' => false
    ]);
  }
}
