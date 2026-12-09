<?php
class CustomerController {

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

		try {
			$pdo = Flight::db();
			$userRepository = new UserRepository($pdo);
			$result = Validator::validateCustomer($input, $userRepository);

			if (!$result['ok']) {
				Flight::render('users/create', [
					'values' => $result['values'],
					'errors' => $result['errors'],
				]);
				return;
			}

			$service = new CustomerService(new CustomerRepository($pdo));
			$service->createCustomer($result['values'], (string) $input['password']);
			Flight::redirect('/customers');
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la création du client.');
		}
	}

	public static function index() {
		try {
			$page = filter_var(
				Flight::request()->query->page ?? 1,
				FILTER_VALIDATE_INT
			);

			$page = ($page !== false && $page > 0) ? $page : 1;

			$repository = new CustomerRepository(Flight::db());
			$service = new CustomerService($repository);
			$pagination = $service->getCustomerPage($page);

			Flight::render('users/list', $pagination);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la récupération des clients.');
		}
	}

	public static function customerDetail($id) {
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
}