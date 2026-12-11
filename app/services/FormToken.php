<?php

/**
 * Jeton à usage unique pour les formulaires POST (protection contre le double envoi,
 * et au passage contre les requêtes forgées depuis un autre site).
 *
 * - issue()   : appelé à l'affichage du formulaire, renvoie la valeur du champ caché.
 * - consume() : appelé au début du traitement du POST ; un jeton ne sert qu'une fois,
 *               donc un second envoi du même formulaire est refusé.
 * Plusieurs onglets ouverts restent possibles (quelques jetons valides par formulaire).
 */
class FormToken
{
	public const FIELD = 'form_token';
	private const MAX_PER_FORM = 5;

	public const ERROR_MESSAGE = "Ce formulaire a déjà été envoyé ou a expiré. Vérifiez si votre demande a bien été prise en compte, sinon renvoyez le formulaire.";

	public static function issue(string $form): string
	{
		Auth::startSession();
		$token = bin2hex(random_bytes(32));
		$tokens = $_SESSION['form_tokens'][$form] ?? [];
		$tokens[] = $token;
		$_SESSION['form_tokens'][$form] = array_slice($tokens, -self::MAX_PER_FORM);

		return $token;
	}

	public static function consume(string $form, $submitted): bool
	{
		Auth::startSession();
		$submitted = is_string($submitted) ? $submitted : '';
		if ($submitted === '') {
			return false;
		}

		foreach ($_SESSION['form_tokens'][$form] ?? [] as $index => $token) {
			if (hash_equals($token, $submitted)) {
				unset($_SESSION['form_tokens'][$form][$index]);
				$_SESSION['form_tokens'][$form] = array_values($_SESSION['form_tokens'][$form]);
				return true;
			}
		}

		return false;
	}

	/** Champ caché à placer dans le formulaire. */
	public static function field(string $form): string
	{
		return '<input type="hidden" name="' . self::FIELD . '" value="' . htmlspecialchars(self::issue($form), ENT_QUOTES, 'UTF-8') . '">';
	}
}
