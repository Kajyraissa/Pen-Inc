<?php

/**
 * Paramètres d'une liste (recherche, tri, filtres, page) lus depuis l'adresse.
 *
 * Tout est validé ici : le tri n'accepte que des colonnes d'une liste blanche,
 * les filtres sont typés ('int' ou 'date'), la recherche est nettoyée.
 * Les valeurs par défaut ne sont pas écrites dans l'adresse pour la garder courte.
 */
class ListParams
{
	public const SEARCH_MAX_LENGTH = 100;

	public string $q = '';
	public string $sort;
	public string $dir;
	public int $page = 1;
	/** @var array<string, string|int> filtres valides et non vides uniquement */
	public array $filters = [];

	private string $defaultSort;
	private string $defaultDir;

	/**
	 * @param array<string, string> $sortable  clé d'adresse => expression SQL (liste blanche)
	 * @param array<string, string> $filterTypes nom du filtre => 'int' | 'date'
	 */
	public function __construct(
		array $query,
		private array $sortable,
		string $defaultSort,
		string $defaultDir = 'asc',
		private array $filterTypes = []
	) {
		$this->defaultSort = $defaultSort;
		$this->defaultDir = $defaultDir === 'desc' ? 'desc' : 'asc';

		$q = $query['q'] ?? '';
		if (is_string($q)) {
			$q = trim(preg_replace('/\s+/u', ' ', $q) ?? '');
			$this->q = mb_substr($q, 0, self::SEARCH_MAX_LENGTH);
		}

		$sort = $query['sort'] ?? '';
		$this->sort = (is_string($sort) && isset($sortable[$sort])) ? $sort : $defaultSort;

		$dir = is_string($query['dir'] ?? null) ? strtolower($query['dir']) : '';
		$this->dir = in_array($dir, ['asc', 'desc'], true) ? $dir : $this->defaultDir;

		$page = filter_var($query['page'] ?? 1, FILTER_VALIDATE_INT);
		$this->page = ($page !== false && $page > 0) ? $page : 1;

		foreach ($filterTypes as $name => $type) {
			$value = $query[$name] ?? '';
			if (!is_string($value) || $value === '') {
				continue;
			}
			if ($type === 'int') {
				$int = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
				if ($int !== false) {
					$this->filters[$name] = $int;
				}
			} elseif ($type === 'date' && self::isValidDate($value)) {
				$this->filters[$name] = $value;
			}
		}
	}

	public static function isValidDate(string $value): bool
	{
		if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m)) {
			return false;
		}
		return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
	}

	/** Fragment SQL « ORDER BY » sûr : provient uniquement de la liste blanche. */
	public function orderBySql(string $tieBreaker): string
	{
		return $this->sortable[$this->sort] . ' ' . strtoupper($this->dir) . ', ' . $tieBreaker;
	}

	/** Motif LIKE avec %, _ et \ échappés (à utiliser avec ESCAPE '\'). */
	public function likePattern(): string
	{
		return '%' . addcslashes($this->q, '%_\\') . '%';
	}

	public function hasSearch(): bool
	{
		return $this->q !== '';
	}

	public function hasCriteria(): bool
	{
		return $this->q !== '' || $this->filters !== [];
	}

	public function filter(string $name)
	{
		return $this->filters[$name] ?? null;
	}

	/** Adresse (chemin + paramètres) en changeant quelques valeurs. */
	public function url(string $path, array $override = []): string
	{
		$data = array_merge([
			'q' => $this->q,
			'sort' => $this->sort,
			'dir' => $this->dir,
			'page' => $this->page,
		], $this->filters, $override);

		$defaults = ['sort' => $this->defaultSort, 'dir' => $this->defaultDir, 'page' => 1];
		$params = [];
		foreach ($data as $key => $value) {
			if ($value === null || $value === '' || (isset($defaults[$key]) && $value === $defaults[$key])) {
				continue;
			}
			$params[$key] = $value;
		}

		// Le sens n'a de sens qu'avec un tri explicite ; on le garde s'il diffère du défaut.
		$query = http_build_query($params, '', '&', PHP_QUERY_RFC3986);
		return $path . ($query === '' ? '' : '?' . $query);
	}

	public function pageUrl(string $path, int $page): string
	{
		return $this->url($path, ['page' => $page]);
	}

	/** Lien de réinitialisation : même page, sans recherche ni filtre (le tri est conservé). */
	public function resetUrl(string $path): string
	{
		$override = ['q' => '', 'page' => 1];
		foreach (array_keys($this->filters) as $name) {
			$override[$name] = '';
		}
		return $this->url($path, $override);
	}

	/** En-tête de colonne triable : lien, flèche et aria-sort. Retourne du HTML déjà échappé. */
	public function sortHeader(string $path, string $column, string $label): string
	{
		$active = $this->sort === $column;
		$nextDir = ($active && $this->dir === 'asc') ? 'desc' : 'asc';
		$href = $this->url($path, ['sort' => $column, 'dir' => $nextDir, 'page' => 1]);
		$aria = $active ? ($this->dir === 'asc' ? 'ascending' : 'descending') : 'none';
		$arrow = $active ? ($this->dir === 'asc' ? '▲' : '▼') : '↕';
		$e = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

		return '<th scope="col" aria-sort="' . $aria . '">'
			. '<a class="sort-link' . ($active ? ' is-active' : '') . '" href="' . $e($href) . '">'
			. $e($label) . ' <span class="sort-arrow" aria-hidden="true">' . $arrow . '</span></a></th>';
	}

	/** Pages à passer à la pagination, bornée à la dernière page. */
	public function clampPage(int $totalPages): int
	{
		return min(max(1, $this->page), max(1, $totalPages));
	}
}
