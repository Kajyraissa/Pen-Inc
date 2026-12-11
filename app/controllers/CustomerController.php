<?php
class CustomerController {
	public static function index() {
		Auth::requireLogin();

		try {
			$params = new ListParams(
				Flight::request()->query->getData(),
				CustomerRepository::sortableColumns(),
				'nom',
				'asc'
			);

			$repository = new CustomerRepository(Flight::db());
			$service = new CustomerService($repository);
			$pagination = $service->searchCustomerPage($params);
			$pagination['params'] = $params;

			Flight::render('users/list', $pagination);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la récupération des clients.');
		}
	}

	public static function customerDetail($id) {
		Auth::requireLogin();

		$customerId = filter_var($id, FILTER_VALIDATE_INT, [
			'options' => ['min_range' => 1],
		]);

		if ($customerId === false) {
			self::erreurPage();
			return;
		}

		try {
			$repository = new CustomerRepository(Flight::db());
			$service = new CustomerService($repository);
			$customer = $service->getCustomer($customerId);

			if ($customer === null) {
				self::erreurPage();
				return;
			}

			Flight::render('users/detail', ['customer' => $customer]);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la récupération des détails du client.');
		}
	}

	private static function erreurPage()
	{
		http_response_code(404);
		Flight::render('errors/404', [
			'title' => 'Client introuvable',
			'message' => 'Le client demandé n’existe pas ou a été supprimé.',
			'backUrl' => '/customers',
			'backLabel' => 'Retour à la liste des clients',
		]);
	}

	public static function showCreate() {
		Auth::requireRole([2, 3]);
		Flight::render('users/create', self::createFormData());
	}

	public static function create() {
		Auth::requireRole([2, 3]);

		$req = Flight::request();
		$input = [
			'nom' => $req->data->nom ?? '',
			'prenom' => $req->data->prenom ?? '',
			'email' => $req->data->email ?? '',
			'password' => $req->data->password ?? '',
			'confirm_password' => $req->data->confirm_password ?? '',
			'telephone' => $req->data->telephone ?? '',
			'addresse' => $req->data->addresse ?? '',
		];

		// Jeton à usage unique : un second envoi du même formulaire est refusé.
		$tokenOk = FormToken::consume('customer_create', $req->data->form_token ?? '');

		try {
			$pdo = Flight::db();
			$userRepository = new UserRepository($pdo);
			$result = Validator::validateCustomer($input, $userRepository);

			if (!$tokenOk || !$result['ok']) {
				Flight::render('users/create', [
					'values' => $result['values'],
					'errors' => $result['errors'],
					'formError' => $tokenOk ? '' : FormToken::ERROR_MESSAGE,
				]);
				return;
			}

			$service = new CustomerService(new CustomerRepository($pdo));
			try {
				$service->createCustomer($result['values'], (string) $input['password']);
			} catch (PDOException $exception) {
				// Deux créations simultanées avec le même e-mail : la contrainte UNIQUE tranche.
				if ($exception->getCode() !== '23000') {
					throw $exception;
				}
				$result['errors']['email'] = 'Cet email est déjà utilisé.';
				Flight::render('users/create', [
					'values' => $result['values'],
					'errors' => $result['errors'],
				]);
				return;
			}
			Flight::redirect('/customers');
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la création du client.');
		}
	}

	public static function showEdit($id) {
		Auth::requireRole([2, 3]);
		$customerId = filter_var($id, FILTER_VALIDATE_INT, [
			'options' => ['min_range' => 1],
		]);

		if ($customerId === false) {
			self::erreurPage();
			return;
		}

		try {
			$repository = new CustomerRepository(Flight::db());
			$service = new CustomerService($repository);
			$customer = $service->getCustomer($customerId);

			if ($customer === null) {
				self::erreurPage();
				return;
			}

			Flight::render('users/edit', [
            'customerId' => $customerId,
            'values' => [
                'nom' => $customer['nom'] ?? '',
                'prenom' => $customer['prenom'] ?? '',
                'email' => $customer['email'] ?? '',
                'telephone' => $customer['telephone'] ?? '',
                'addresse' => $customer['addresse'] ?? '',
            ],
            'errors' => [
                'nom' => '',
                'prenom' => '',
                'email' => '',
                'telephone' => '',
                'addresse' => '',
            ],
        ]);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la récupération des détails du client.');
		}
	}

	private static function createFormData(): array {
		return [
			'values' => [
				'nom' => '',
				'prenom' => '',
				'email' => '',
				'telephone' => '',
				'addresse' => '',
			],
			'errors' => [
				'nom' => '',
				'prenom' => '',
				'email' => '',
				'password' => '',
				'confirm_password' => '',
				'telephone' => '',
				'addresse' => '',
			],
		];
	}

	public static function update($id) {
		Auth::requireRole([2, 3]);

		$customerId = filter_var($id, FILTER_VALIDATE_INT, [
			'options' => ['min_range' => 1],
		]);

		if ($customerId === false) {
			self::erreurPage();
			return;
		}

		$req = Flight::request();
		$input = [
			'nom' => $req->data->nom ?? '',
			'prenom' => $req->data->prenom ?? '',
			'email' => $req->data->email ?? '',
			'telephone' => $req->data->telephone ?? '',
			'addresse' => $req->data->addresse ?? '',
		];

		$tokenOk = FormToken::consume('customer_edit_' . $customerId, $req->data->form_token ?? '');

		try {
			$pdo = Flight::db();
			$customerRepository = new CustomerRepository($pdo);
			$service = new CustomerService($customerRepository);
			$customer = $service->getCustomer($customerId);

			if ($customer === null) {
				self::erreurPage();
				return;
			}

			$userRepository = new UserRepository($pdo);
			$result = Validator::validateCustomer(
				$input,
				$userRepository,
				(int) $customer['user_id'],
				false
			);

			if (!$tokenOk || !$result['ok']) {
				Flight::render('users/edit', [
					'customerId' => $customerId,
					'values' => $result['values'],
					'errors' => $result['errors'],
					'formError' => $tokenOk ? '' : FormToken::ERROR_MESSAGE,
				]);
				return;
			}

			$service->updateCustomer($customerId, $result['values']);
			Flight::redirect('/customers/' . $customerId);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la modification du client.');
		}
	}

	public static function showConfirmation($id) {
		Auth::requireRole([2, 3]);
		$customerId = filter_var($id, FILTER_VALIDATE_INT, [
			'options' => ['min_range' => 1],
		]);

		if ($customerId === false) {
			self::erreurPage();
			return;
		}

		try {
			$service = new CustomerService(new CustomerRepository(Flight::db()));
			$customer = $service->getCustomer($customerId);

			if ($customer === null) {
				self::erreurPage();
				return;
			}

			Auth::startSession();
			$_SESSION['customer_delete_token'] = bin2hex(random_bytes(32));
			Flight::render('users/delete-confirmation', [
				'customer' => $customer,
				'token' => $_SESSION['customer_delete_token'],
				'error' => '',
			]);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la récupération des détails du client.');
		}
	}

	public static function delete($id) {
		Auth::requireRole([2, 3]);
		$customerId = filter_var($id, FILTER_VALIDATE_INT, [
			'options' => ['min_range' => 1],
		]);

		if ($customerId === false) {
			self::erreurPage();
			return;
		}

		Auth::startSession();
		$submittedToken = (string) (Flight::request()->data->token ?? '');
		$sessionToken = (string) ($_SESSION['customer_delete_token'] ?? '');
		if ($sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
			Flight::halt(403, 'Confirmation invalide. Rechargez la page et réessayez.');
			return;
		}
		unset($_SESSION['customer_delete_token']);

		try {
			$service = new CustomerService(new CustomerRepository(Flight::db()));
			$customer = $service->getCustomer($customerId);

			if ($customer === null) {
				self::erreurPage();
				return;
			}

			if (!$service->deleteCustomer($customerId)) {
				Flight::render('users/delete-confirmation', [
					'customer' => $customer,
					'token' => '',
					'error' => 'Ce client a des commandes et ne peut pas être supprimé.',
				]);
				return;
			}

			Flight::redirect('/customers');
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la suppression du client.');
		}
	}
}