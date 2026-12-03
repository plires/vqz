<?php

// Values sent back by php/validate-form.php after a form submission.
// Raw text: escape with formEscape() when printing.
$name = formFieldFromQuery('name');
$email = formFieldFromQuery('email');
$phone = formFieldFromQuery('phone');
$comments = formFieldFromQuery('comments', 5000);

// Only known error codes are accepted; they are mapped to fixed messages.
$errors = formErrorsFromQuery($_GET['errors'] ?? null);

if (isset($_GET['msg_contacto'])) {
	$msg_contacto = FORM_SUCCESS_MESSAGE;
}

?>
