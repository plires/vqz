<?php

include('../includes/config.inc.php');
include('../clases/app.php');
include('../clases/AntiSpam.php');

require_once("../clases/repositorioSQL.php");

$db = new RepositorioSQL();
$app = new App;
$antiSpam = new AntiSpam($db->getRepoContacts()->getConexion());

// Obtener IP del usuario
$userIP = $_SERVER['REMOTE_ADDR'];

// === VERIFICACIONES ANTI-SPAM ===

// 1. Verificar Honeypot
if (!$antiSpam->checkHoneypot($_POST)) {
	$errors['spam'] = 'spam_rejected';
	header("Location: " . BASE . formErrorRedirectUrl($errors));
	exit;
}

// 2. Verificar timing del formulario
if (!$antiSpam->checkFormTiming($_POST)) {
	$errors['spam'] = 'spam_timing';
	header("Location: " . BASE . formErrorRedirectUrl($errors));
	exit;
}

// 3. Verificar rate limiting
if (!$antiSpam->checkRateLimit($userIP)) {
	$errors['spam'] = 'rate_limit';
	header("Location: " . BASE . formErrorRedirectUrl($errors));
	exit;
}

// 4. Verificar referer
if (!$antiSpam->checkReferer()) {
	$errors['spam'] = 'spam_rejected';
	header("Location: " . BASE . formErrorRedirectUrl($errors));
	exit;
}

// === VERIFICACIÓN RECAPTCHA ===
$data = $app->verifyRecaptcha($_POST);

if ($data['success'] == 1 && $data['score'] >= 0.5) {

	// === VERIFICACIONES DE CAMPOS ===

	if ($app->emptyInput($_POST['name'])) {
		$errors['error_name'] = 'name_empty';
	} else {
		$name = $_POST['name'];

		// Detectar gibberish
		if (!$antiSpam->isValidHumanText($name)) {
			$errors['error_name'] = 'name_invalid';
		}

		// Verificar contenido spam en nombre
		if (!$antiSpam->checkSpamContent($name)) {
			$errors['error_name'] = 'name_spam';
		}
	}

	// Validación mejorada de email
	if (!$antiSpam->validateEmail($_POST['email'])) {
		$errors['error_email'] = 'email_invalid';
	} else {
		$email = $_POST['email'];
	}

	// Validación mejorada de teléfono
	if (!$antiSpam->validatePhone($_POST['phone'])) {
		$errors['error_phone'] = 'phone_invalid';
	} else {
		$phone = $_POST['phone'];
	}

	if ($app->emptyInput($_POST['comments'])) {
		$errors['error_comments'] = 'comments_empty';
	} else {
		$comments = $_POST['comments'];

		// Detectar gibberish
		if (!$antiSpam->isValidHumanText($comments)) {
			$errors['error_comments'] = 'comments_invalid';
		}

		// Verificar contenido spam en comentarios
		if (!$antiSpam->checkSpamContent($comments)) {
			$errors['error_comments'] = 'comments_spam';
		}
	}

	// Property the inquiry is about (required dropdown, only known options are accepted)
	$propertyLabel = formPropertyLabel($_POST['property'] ?? null);
	if ($propertyLabel === null) {
		$errors['error_property'] = 'property_required';
	}

	// Validación de aceptación de la Política de Privacidad (GDPR)
	if (empty($_POST['consent_privacy'])) {
		$errors['error_consent'] = 'consent_required';
	}

	if (!isset($errors)) {

		// Sanitizar datos antes de guardar
		$_POST['name'] = htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8');
		$_POST['email'] = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
		$_POST['phone'] = htmlspecialchars(trim($_POST['phone']), ENT_QUOTES, 'UTF-8');
		$_POST['comments'] = htmlspecialchars(trim($_POST['comments']), ENT_QUOTES, 'UTF-8');

		// Origin of the inquiry (page/project). Both come from hidden fields, so never trust them as-is
		$origin = trim((string) ($_POST['origin'] ?? ''));
		$origin = mb_substr($origin !== '' ? $origin : 'Formulario de Contacto', 0, 100);
		$_POST['origin'] = htmlspecialchars($origin, ENT_QUOTES, 'UTF-8');

		$originUrl = trim((string) ($_POST['origin_url'] ?? ''));
		$originHost = parse_url($originUrl, PHP_URL_HOST);
		$originScheme = parse_url($originUrl, PHP_URL_SCHEME);
		$serverHost = parse_url('http://' . $_SERVER['HTTP_HOST'], PHP_URL_HOST);
		if (!filter_var($originUrl, FILTER_VALIDATE_URL) || !in_array($originScheme, ['http', 'https'], true) || $originHost !== $serverHost) {
			$originUrl = '';
		}
		$_POST['origin_url'] = htmlspecialchars($originUrl, ENT_QUOTES, 'UTF-8');

		// Selected property label (from the fixed list, escaped for the HTML emails)
		$_POST['property'] = htmlspecialchars($propertyLabel, ENT_QUOTES, 'UTF-8');

		//grabamos en la base de datos
		$save = $db->getRepoContacts()->saveContactFormContactInBDD($_POST);

		//Enviamos los mails al cliente y usuario
		$sendClient = $app->sendEmail('Cliente', 'Contacto Cliente', $_POST);
		$sendUser = $app->sendEmail('Usuario', 'Contacto Usuario', $_POST);

		if ($sendClient) {
			header("Location: " . BASE . formSuccessRedirectUrl());
			exit;
		} else {
			$errors['mail'] = 'mail_failed';
			header("Location: " . BASE . formErrorRedirectUrl($errors));
			exit;
		}
	} else {
		$phone = $_POST['phone'];
		header("Location: " . BASE . formErrorRedirectUrl($errors, [
			'name' => is_string($_POST['name'] ?? null) ? $_POST['name'] : '',
			'email' => is_string($_POST['email'] ?? null) ? $_POST['email'] : '',
			'phone' => is_string($_POST['phone'] ?? null) ? $_POST['phone'] : '',
			'property' => $propertyLabel !== null ? $_POST['property'] : '',
		]));
		exit;
	}
} else {
	// Robot detectado por reCAPTCHA
	$errors['robot'] = 'recaptcha_failed';
	header("Location: " . BASE . formErrorRedirectUrl($errors));
	exit;
}
