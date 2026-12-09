<?php
// File: vendor/con2net/contao-anti-spam-form-bundle/src/Service/RegistrationModuleTypes.php

declare(strict_types=1);

namespace Con2net\ContaoAntiSpamFormBundle\Service;

/**
 * Registration Module Types
 *
 * Welche Frontend-Modultypen als Mitglieder-Registrierung geschützt werden: die beiden
 * eingebauten (registration, registrationNotificationCenter) und eigene Typen aus der
 * Konfiguration contao_anti_spam_form.registration.additional_module_types (Typ => Basistyp).
 *
 * Der Basistyp sagt, wie sich das Modul verhält: registrationNotificationCenter erzwingt
 * reg_activate (wichtig für die erneute Aktivierungsmail, siehe RegistrationSpamListener).
 * Ein konfigurierter Typ, den es in der Installation nicht gibt, schadet nicht: Er wird nie
 * gerendert, und eine Palette dieses Namens gibt es nicht.
 */
class RegistrationModuleTypes
{
    public const BASE_TYPES = ['registration', 'registrationNotificationCenter'];

    /**
     * @param array<string, string> $types Typ => Basistyp
     */
    public function __construct(private readonly array $types = ['registration' => 'registration', 'registrationNotificationCenter' => 'registrationNotificationCenter'])
    {
    }

    /**
     * @return list<string>
     */
    public function all(): array
    {
        return array_keys($this->types);
    }

    public function isRegistration(?string $type): bool
    {
        return null !== $type && isset($this->types[$type]);
    }

    public function isNotificationCenter(?string $type): bool
    {
        return null !== $type && 'registrationNotificationCenter' === ($this->types[$type] ?? null);
    }
}
