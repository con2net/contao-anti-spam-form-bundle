<?php
// File: vendor/con2net/contao-anti-spam-form-bundle/src/Resources/contao/languages/en/tl_form_field.php

declare(strict_types=1);

/**
 * Form field types
 */

// ===== HONEYPOT WIDGETS =====

$GLOBALS['TL_LANG']['FFL']['c2n_honeypot'] = [
    'Honeypot Text (Anti-SPAM c2n)',
    'Hidden text field to detect bots. Recommended labels: "Website", "Company", "Phone"'
];

$GLOBALS['TL_LANG']['FFL']['c2n_honeypot_textarea'] = [
    'Honeypot Textarea (Anti-SPAM c2n)',
    'Hidden textarea to detect bots. Recommended labels: "Further information", "Comment", "Notes"'
];

$GLOBALS['TL_LANG']['FFL']['c2n_honeypot_checkbox'] = [
    'Honeypot Checkbox (Anti-SPAM c2n)',
    'Hidden checkbox to detect bots. Recommended labels: "Subscribe to newsletter", "Receive updates"'
];

// ===== ALTCHA WIDGET =====

$GLOBALS['TL_LANG']['FFL']['c2n_altcha'] = [
    'ALTCHA (Anti-SPAM c2n)',
    'ALTCHA field of the con2net Anti-SPAM extension, not to be confused with the core field "ALTCHA antispam" of newer Contao versions. Modern, accessible captcha without external tracking services. The field validates itself, no further setting in the form is needed. Difficulty and algorithm can optionally be adjusted in the Contao configuration (config/config.yaml, or an existing config/config.yml).'
];
