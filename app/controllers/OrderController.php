<?php
class OrderController
{
	public static function index()
	{
		Auth::requireRole([2, 3]);

		try {
			$params = new ListParams(
				Flight::request()->query->getData(),
				OrderRepository::sortableColumns(),
				'date',
				'desc',
				['status' => 'int', 'date_from' => 'date', 'date_to' => 'date']
			);

			$service = new OrderService(new OrderRepository(Flight::db()));
			$data = $service->searchOrderPage($params);
			$data['params'] = $params;
			$data['statuses'] = $service->listStatuses();

			Flight::render('orders/list', $data);
		} catch (Throwable $exception) {
			error_log($exception);
			Flight::halt(500, 'Erreur lors de la récupération des commandes.');
		}
	}
}
