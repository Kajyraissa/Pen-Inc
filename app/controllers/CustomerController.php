<?php
class CustomerController {

	public static function index(): void {
		try {
			$pdo = Flight::db();
			$repository = new CustomerRepository($pdo);
			$service = new CustomerService($repository);
			
			$customers = $service->listCustomers();

			Flight::render('users/list', [
				'customers' => $customers
			]);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la récupération des clients.');
		}
	}
}