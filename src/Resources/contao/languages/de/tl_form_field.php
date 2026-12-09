<?php
// File: vendor/con2net/contao-anti-spam-form-bundle/src/Resources/contao/languages/de/tl_form_field.php

declare(strict_types=1);

/**
 * Formularfeld-Typen
 */

// ===== HONEYPOT WIDGETS =====

$GLOBALS['TL_LANG']['FFL']['c2n_honeypot'] = [
    'Honeypot Text (Anti-SPAM c2n)',
    'Verstecktes Textfeld zum Erkennen von Bots. Empfohlene Labels: "Website", "Firma", "Telefon"'
];

$GLOBALS['TL_LANG']['FFL']['c2n_honeypot_textarea'] = [
    'Honeypot Textarea (Anti-SPAM c2n)',
    'Verstecktes Textarea-Feld zum Erkennen von Bots. Empfohlene Labels: "Weitere Informationen", "Kommentar", "Anmerkungen"'
];

$GLOBALS['TL_LANG']['FFL']['c2n_honeypot_checkbox'] = [
    'Honeypot Checkbox (Anti-SPAM c2n)',
    'Versteckte Checkbox zum Erkennen von Bots. Empfohlene Labels: "Newsletter abonnieren", "Updates erhalten"'
];

// ===== ALTCHA WIDGET =====

$GLOBALS['TL_LANG']['FFL']['c2n_altcha'] = [
    'ALTCHA (Anti-SPAM c2n)',
    'ALTCHA-Feld der Anti-SPAM-Erweiterung von con2net, nicht zu verwechseln mit dem Core-Feld "ALTCHA Antispam" neuerer Contao-Versionen. Modernes, barrierefreies Captcha-System ohne externe Tracking-Dienste. Das Feld prüft sich selbst, eine weitere Einstellung im Formular ist nicht nötig. Schwierigkeit und Algorithmus lassen sich optional in der Contao-Konfiguration anpassen (config/config.yaml, oder in einer bereits vorhandenen config/config.yml).'
];
