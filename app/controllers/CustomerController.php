<?php
class CustomerController {

	public static function index(): void {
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
}