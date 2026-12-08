<?php
class CustomerController {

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
}