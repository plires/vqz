<?php

/**
 * Contact form feedback passed between php/validate-form.php and the page it redirects to.
 *
 * Only short codes travel in the URL. The page maps them to the fixed texts below, so nothing
 * from the query string is ever unserialized or printed as-is.
 */

const FORM_ERROR_MESSAGES = [
	'spam_rejected'    => 'Solicitud rechazada. Verificá los datos ingresados.',
	'spam_timing'      => 'Por favor, tómate tu tiempo para llenar el formulario.',
	'rate_limit'       => 'Has excedido el límite de envíos. Por favor, intenta más tarde.',
	'name_empty'       => 'Ingresa tu nombre',
	'name_invalid'     => 'Por favor ingresa un nombre válido',
	'name_spam'        => 'El nombre contiene contenido no permitido',
	'email_invalid'    => 'Por favor ingresa un email válido',
	'phone_invalid'    => 'Por favor ingresa un teléfono válido',
	'comments_empty'   => 'Ingresa tu consulta',
	'comments_invalid' => 'Por favor ingresa un mensaje válido',
	'comments_spam'    => 'El mensaje contiene contenido no permitido',
	'property_required' => 'Seleccioná la propiedad sobre la que querés consultar',
	'consent_required' => 'Tenés que aceptar la Política de Privacidad para continuar',
	'mail_failed'      => 'Error al enviar la consulta, por favor intente nuevamente',
	'recaptcha_failed' => 'Verificación de seguridad fallida. Por favor intenta nuevamente.',
	'db_failed'        => 'Error al grabar datos intente nuevamente por favor',
];

// Success notice shown after a form submission: bold title + detail line below
const FORM_SUCCESS_TITLE = 'Mensaje recibido.';
const FORM_SUCCESS_DETAIL = 'Le contestaremos a la brevedad.';

/**
 * Build the URL (relative to BASE) to send the visitor back with error codes.
 * $fields lets the form keep what the visitor typed (name, email, phone).
 */
function formErrorRedirectUrl(array $errorCodes, array $fields = [])
{
	$query = $fields;
	$query['errors'] = implode(',', array_values(array_unique($errorCodes)));

	return 'index.php?' . http_build_query($query) . '#error';
}

function formSuccessRedirectUrl()
{
	return 'index.php?msg_contacto=1#msg_contacto';
}

/**
 * Turn the "errors" query value into display texts. Unknown codes are dropped.
 */
function formErrorsFromQuery($raw)
{
	if (!is_string($raw) || $raw === '' || strlen($raw) > 500) {
		return [];
	}

	$messages = [];
	foreach (explode(',', $raw) as $code) {
		$code = trim($code);
		if (isset(FORM_ERROR_MESSAGES[$code])) {
			$messages[$code] = FORM_ERROR_MESSAGES[$code];
		}
	}

	return array_values($messages);
}

/**
 * Read a visitor-typed value echoed back through the query string (plain text, length-capped).
 */
function formFieldFromQuery($key, $maxLength = 255)
{
	$value = $_GET[$key] ?? '';
	if (!is_string($value)) {
		return '';
	}

	return mb_substr(trim($value), 0, $maxLength);
}

function formEscape($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
