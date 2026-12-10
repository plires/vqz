<?php

/**
 * Properties offered in the contact form dropdown (required field).
 *
 * Key = page file name without ".php" (used to preselect the property on its own page),
 * value = label shown in the dropdown, the emails and the contacts table.
 * Keep it in sync with the properties listed in includes/header.php.
 */

const FORM_GENERAL_INQUIRY = 'consulta-general';

const FORM_PROPERTY_GROUPS = [
	'Argentina' => [
		'donato-221'     => 'Donato Álvarez 221',
		'aranguren-1061' => 'Aranguren 1061',
		'muniz-1060'     => 'Muñiz 1060',
		'puan-888'       => 'Puan 888',
		'alberdi-1271'   => 'J.B. Alberdi 1271',
		'hortiguera-627' => 'Hortiguera 627',
		'terry-320'      => 'Terry 320',
	],
	'España' => [
		'placa-casernas-12' => 'Plaça de les Casernes 12',
		'san-honorat-26'    => 'Sant Honorat 26',
	],
];

const FORM_GENERAL_INQUIRY_LABEL = 'Consulta general';

/**
 * All valid dropdown values => labels (properties plus "Consulta general").
 */
function formPropertyOptions()
{
	$options = [];
	foreach (FORM_PROPERTY_GROUPS as $properties) {
		$options += $properties;
	}
	$options[FORM_GENERAL_INQUIRY] = FORM_GENERAL_INQUIRY_LABEL;

	return $options;
}

/**
 * Label for a submitted dropdown value, or null when the value is not a valid option.
 */
function formPropertyLabel($key)
{
	if (!is_string($key)) {
		return null;
	}

	return formPropertyOptions()[$key] ?? null;
}
