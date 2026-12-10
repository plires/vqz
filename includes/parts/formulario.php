<?php
// Generar token de tiempo al cargar el formulario
$formToken = bin2hex(random_bytes(16));
$formTime = time();

// Page the inquiry comes from, so the client knows which project it is about
$formOriginPages = [
	'index.php'             => 'Home',
	'contacto.php'          => 'Contacto',
	'empresa.php'           => 'Empresa',
	'obras-realizadas.php'  => 'Obras realizadas',
	'alberdi-1271.php'      => 'Juan Bautista Alberdi 1271',
	'aranguren-1061.php'    => 'Aranguren 1061',
	'donato-221.php'        => 'Donato Alvarez 221',
	'hortiguera-627.php'    => 'Hortiguera 627',
	'muniz-1060.php'        => 'Muñiz 1060',
	'nicasio-480.php'       => 'Nicasio 480',
	'placa-casernas-12.php' => 'Plaça de les Casernas 12',
	'puan-888.php'          => 'Puan 888',
	'pueyrredon-434.php'    => 'Pueyrredon 434',
	'san-honorat-24.php'    => 'San Honorat 24',
	'san-honorat-26.php'    => 'Sant Honorat 26',
	'terry-320.php'         => 'Terry 320',
];
$formOriginFile = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if ($formOriginFile === '' || substr($formOriginFile, -4) !== '.php') {
	$formOriginFile = 'index.php';
}
// Property pages use the same name as the property dropdown (includes/form-properties.php)
$formOrigin = formPropertyLabel(substr($formOriginFile, 0, -4))
	?? $formOriginPages[$formOriginFile]
	?? ucwords(str_replace('-', ' ', substr($formOriginFile, 0, -4)));
$formOriginUrl = (!empty($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST']
	. parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Property preselected in the dropdown: the one sent back after a validation error,
// otherwise the property of the page the form is on (none on Home, Contacto, etc.).
$formPropertySelected = formFieldFromQuery('property', 50);
if (formPropertyLabel($formPropertySelected) === null) {
	$formPropertySelected = substr($formOriginFile, 0, -4);
}
if (formPropertyLabel($formPropertySelected) === null) {
	$formPropertySelected = '';
}
?>

<form id="form-contacto" action="./php/validate-form.php" method="post" class="needs-validation" novalidate>

	<!-- Token de seguridad y tiempo -->
	<input name="form_token" type="hidden" value="<?= $formToken ?>">
	<input name="form_time" type="hidden" value="<?= $formTime ?>">

	<!-- HONEYPOT: Campos invisibles trampa para bots -->
	<input name="website" type="text" value="" style="display:none !important; position:absolute; left:-9999px;" tabindex="-1" autocomplete="off">
	<input name="url_check" type="text" value="" style="display:none !important; position:absolute; left:-9999px;" tabindex="-1" autocomplete="off">

	<input name="origin" type="hidden" value="<?= htmlspecialchars($formOrigin, ENT_QUOTES, 'UTF-8') ?>">
	<input name="origin_url" type="hidden" value="<?= htmlspecialchars($formOriginUrl, ENT_QUOTES, 'UTF-8') ?>">

	<div class="inputBox">
		<input
			required="required"
			type="text"
			name="name"
			value="<?= formEscape($name) ?>">
		<span>Nombre *</span>
		<i></i>
		<div class="invalid-feedback">
			Ingresá tu nombre
		</div>
	</div>

	<div class="inputBox">
		<input
			required="required"
			type="email"
			name="email"
			value="<?= formEscape($email) ?>">
		<span>Email *</span>
		<i></i>
		<div class="invalid-feedback">
			Ingresá tu email
		</div>
	</div>

	<div class="inputBox">
		<input
			required="required"
			type="text"
			name="phone"
			value="<?= formEscape($phone) ?>">
		<span>Teléfono *</span>
		<i></i>
		<div class="invalid-feedback">
			Ingresá tu teléfono
		</div>
	</div>

	<div class="inputBox inputBox_select">
		<select required="required" name="property" id="form_property">
			<option value="" <?= $formPropertySelected === '' ? 'selected' : '' ?> disabled>Seleccioná una opción</option>
			<?php foreach (FORM_PROPERTY_GROUPS as $country => $properties): ?>
				<optgroup label="<?= formEscape($country) ?>">
					<?php foreach ($properties as $key => $label): ?>
						<option value="<?= formEscape($key) ?>" <?= $formPropertySelected === $key ? 'selected' : '' ?>><?= formEscape($label) ?></option>
					<?php endforeach ?>
				</optgroup>
			<?php endforeach ?>
			<option value="<?= formEscape(FORM_GENERAL_INQUIRY) ?>" <?= $formPropertySelected === FORM_GENERAL_INQUIRY ? 'selected' : '' ?>><?= formEscape(FORM_GENERAL_INQUIRY_LABEL) ?></option>
		</select>
		<span>Propiedad *</span>
		<i></i>
		<div class="invalid-feedback">
			Seleccioná una propiedad o consulta general
		</div>
	</div>

	<div class="inputBox">
		<textarea required="required" name="comments"><?= formEscape($comments) ?></textarea>
		<span>Comentarios *</span>
		<i></i>
		<div class="invalid-feedback">
			Ingresá tu consulta
		</div>
	</div>

	<div class="content_consent form-check">
		<p class="consent_info">
			Los datos que ingreses en este formulario se usan exclusivamente para responder tu consulta y, si corresponde, contactarte por el medio que elijas (teléfono o email). No se ceden a terceros. Podés ejercer tus derechos de acceso, rectificación o eliminación cuando quieras.
		</p>
		<input
			required="required"
			type="checkbox"
			class="form-check-input"
			id="consent_privacy"
			name="consent_privacy"
			value="1">
		<label class="form-check-label" for="consent_privacy">
			He leído y acepto la <a href="politica-privacidad.php" target="_blank" rel="noopener">Política de Privacidad</a> *
		</label>
		<div class="invalid-feedback">
			Tenés que aceptar la Política de Privacidad para continuar
		</div>
	</div>

	<div class="content_button">
		<button type="button" id="send" class="btn btn-primary">
			Enviar
			<div id="spinner" class="spinner-border spinner-border-sm" role="status">
				<span class="visually-hidden"></span>
			</div>
		</button>
	</div>

</form>