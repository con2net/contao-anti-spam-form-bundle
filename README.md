# Contao Anti-SPAM Form Bundle

Ein umfassendes Anti-SPAM Bundle für Contao Formulare mit Multi-Layer-Schutz.

---

## Wichtiger Hinweis / Disclaimer

Dieses Bundle bietet umfangreiche SPAM-Schutz-Mechanismen, kann aber **keine 100%ige SPAM-Erkennung garantieren**.

**Bitte beachte:**

- **False-Positives sind möglich:** Legitime Anfragen können fälschlicherweise als SPAM erkannt werden
- **SPAM-Bots entwickeln sich weiter:** Die Wirksamkeit einzelner Checks kann mit der Zeit abnehmen
- **Regelmäßige Anpassung nötig:** Schwellwerte und Filter sollten überwacht und ggf. nachjustiert werden
- **Kein Anspruch auf Fehlerfreiheit:** Das Bundle wird ohne Gewährleistung bereitgestellt
- **Keine Haftung:** Für entgangene Anfragen oder Datenverluste wird keine Haftung übernommen

**Empfehlung:** Teste das Bundle ausführlich in einer Staging-Umgebung, bevor du es produktiv einsetzt. Überwache die Logs regelmäßig und passe die Einstellungen an deine Bedürfnisse an.

---

## Features

### Multi-Layer SPAM-Schutz

Das Bundle kombiniert **7 verschiedene Schutzebenen**, die einzeln aktiviert und konfiguriert werden können:

1. **ALTCHA Captcha** - Modernes, barrierefreies Captcha ohne Tracking
2. **IP-Blacklist** - Prüfung gegen StopForumSpam.com Datenbank
3. **E-Mail-Blacklist** - Erkennung bekannter SPAM-E-Mail-Adressen
4. **Content-Analyse** - 7 intelligente Pattern-Checks (URLs, Sonderzeichen, etc.)
5. **Honeypot-Felder** - Unsichtbare Fallen für Bots (3 Varianten)
6. **Zeit-basierte Validierung** - Erkennung zu schneller/langsamer Submits
7. **JavaScript-Token** - Überprüfung ob JavaScript aktiv ist

### Highlights

- **Mitglieder-Registrierung** - Derselbe Schutz auch für das Contao-Registrierungsmodul (ab 1.3.0)
- **Feldbasierte Content-Analyse** - Wähle für jeden Test die zu prüfenden Felder aus
- **Score-basiertes System** - Konfigurierbare Schwellwerte für flexible SPAM-Erkennung
- **DSGVO-konform** - Keine externen Tracking-Skripte, Daten bleiben auf dem Server
- **Fehler-tolerant** - API-Ausfälle brechen Formular-Submits nicht ab
- **Debug-Modus** - Ausführliche Logs für Entwickler
- **Kompatibel** - Funktioniert mit Notification Center, Standard-Mails, mehrstufigen Formularen (mp_forms) u.v.m.

---

## Installation

### Via Contao Manager

1. Contao Manager öffnen
2. Nach "con2net/contao-anti-spam-form-bundle" suchen
3. Bundle installieren
4. Datenbank aktualisieren

### Alternativ auch via Composer
```bash
composer require con2net/contao-anti-spam-form-bundle
```
Datenbank aktualisieren:
```bash
php vendor/bin/contao-console contao:migrate
```

Das war's. Das Bundle funktioniert direkt nach der Installation **ohne weitere Konfiguration**.

---

## Konfiguration

### Zero-Config (empfohlen für die meisten Installationen)

Nach der Installation und Datenbankaktualisierung ist das Bundle sofort einsatzbereit:

- **HMAC-Key wird automatisch generiert** und in der Datenbank gespeichert (Tabelle `tl_c2n_settings`). Kein manuelles Setzen erforderlich.
- **PBKDF2/SHA-256** wird als Standard-Algorithmus verwendet – sicher und ohne zusätzliche Abhängigkeiten.
- Alle anderen Einstellungen haben sinnvolle Standardwerte.

### Optionaler eigener HMAC-Key (.env.local)

Für Produktionsumgebungen, in denen du den HMAC-Key selbst verwalten möchtest (z.B. für Secrets Management oder manuelle Key-Rotation), kannst du ihn in der `.env.local` setzen:

```bash
###> con2net/contao-anti-spam-form-bundle ###
ALTCHA_HMAC_KEY="DEIN-GENERIERTER-KEY-HIER"
###< con2net/contao-anti-spam-form-bundle ###
```

**Key generieren (Linux/Mac):**
```bash
openssl rand -base64 32
```

**Key generieren (PHP, plattformunabhängig):**
```bash
php -r "echo bin2hex(random_bytes(32));"
```

**Key generieren (Windows PowerShell):**
```powershell
$bytes = New-Object byte[] 32
[System.Security.Cryptography.RNGCryptoServiceProvider]::Create().GetBytes($bytes)
[Convert]::ToBase64String($bytes)
```

Ein manuell gesetzter Key hat immer Vorrang vor dem automatisch generierten.

> **Hinweis für Shared Hosting:** Die `.env.local` gehört ins Root-Verzeichnis deiner Contao-Installation – dort wo auch die `composer.json` liegt, **nicht** in den Webroot (`public/` oder `web/`). Beispiel: Webroot ist `./client_1234/public_html/public/`, dann gehört die `.env.local` nach `./client_1234/public_html/`. Falls noch keine .env vorhanden ist, lege zusätzlich eine leere .env Datei direkt daneben ins gleiche Verzeichnis.

> **Updater von v1.0.x:** Wenn du bisher `ALTCHA_HMAC_KEY` in der `.env.local` hattest und auf den automatisch generierten Key wechseln möchtest, kannst du die Zeile einfach auskommentieren oder entfernen. Das Bundle generiert dann beim nächsten Seitenaufruf automatisch einen neuen Key.

### Optionale ALTCHA-Konfiguration (config.yml)

Das Bundle funktioniert vollständig **ohne** Einträge in der `config.yml`. Contao liest nur eine Datei, `config/config.yaml` hat Vorrang vor `config/config.yml`: Gibt es schon eine `config/config.yml`, trag die Einstellungen dort ein. Falls du die Schwierigkeit oder den Algorithmus anpassen möchtest:

```yaml
# config/config.yml
contao_anti_spam_form:
  altcha:
    # Challenge-Schwierigkeit (höher = schwerer für Bots, langsamer für User)
    # Easy: 10000, Normal: 50000, Medium: 100000, Hard: 250000, Very Hard: 500000
    max_number: 100000

    # Salt-Länge (8-32 Zeichen)
    # Hinweis: Wird nur bei Legacy-Algorithmen (SHA-256/384/512) verwendet.
    # Bei PBKDF2, Argon2id und Scrypt wird dieser Wert ignoriert.
    salt_length: 16

    # Algorithmus (siehe Tabelle unten)
    algorithm: 'pbkdf2'
```

> **Updater von v1.0.x:** Wenn du bisher `algorithm: 'SHA-256'` in deiner `config.yml` hattest, funktioniert das weiterhin ohne Änderungen. Du kannst den Eintrag aber entfernen, um den neuen PBKDF2-Standard zu nutzen – oder auf `pbkdf2-sha384` / `pbkdf2-sha512` upgraden für mehr Sicherheit.

#### Verfügbare Algorithmen

| Algorithmus | Internes Format | Sicherheit | Empfehlung |
|-------------|-----------------|------------|------------|
| `pbkdf2` | PBKDF2/SHA-256 | ★★★★☆ | **Standard für neue Installationen** |
| `pbkdf2-sha384` | PBKDF2/SHA-384 | ★★★★★ | Erhöhte Sicherheit |
| `pbkdf2-sha512` | PBKDF2/SHA-512 | ★★★★★ | Maximale PBKDF2-Sicherheit |
| `SHA-256` | SHA-256 (Legacy) | ★★☆☆☆ | Bestehende Installationen (Backwards-Compat) |
| `SHA-384` | SHA-384 (Legacy) | ★★★☆☆ | Bestehende Installationen |
| `SHA-512` | SHA-512 (Legacy) | ★★★☆☆ | Bestehende Installationen |
| `argon2id` | Argon2id | ★★★★★ | Vorbereitet – kommt in einer der nächsten Versionen |
| `scrypt` | Scrypt | ★★★★★ | Vorbereitet – kommt in einer der nächsten Versionen |

> **Hinweis zu Legacy-Algorithmen (SHA-256/384/512):** Diese nutzen das ältere V1 ALTCHA-Format und sind ausschließlich für Backwards-Kompatibilität mit bestehenden Installationen vorgesehen. Für neue Installationen sind PBKDF2-Varianten empfohlen.

#### Schwierigkeitsgrade (so in etwa ;-))

| max_number | Schwierigkeit | Durchschnittliche Lösungszeit | Empfohlen für |
|------------|---------------|-------------------------------|---------------|
| 10.000     | Very Easy     | < 1 Sekunde                   | Testing |
| 50.000     | Easy          | 1-2 Sekunden                  | Hoher Traffic / Mobile |
| 100.000    | Medium        | 2-4 Sekunden                  | **Standard-Websites** |
| 250.000    | Hard          | 5-10 Sekunden                 | Hochsichere Formulare |
| 500.000    | Very Hard     | 10-20 Sekunden                | Maximale Sicherheit |

> **Hinweis zu PBKDF2-SHA-384/512:** Bei stärkeren Algorithmen kann die Lösungszeit etwas länger sein. Ggf. `max_number` entsprechend anpassen.

### Optionale IP-Blacklist Konfiguration

```yaml
contao_anti_spam_form:
  ip_blacklist:
    cache_lifetime: 86400   # 24h Cache für API-Anfragen
    api_timeout: 3          # 3s Timeout für StopForumSpam API
    whitelist:
      - '127.0.0.1'         # Localhost immer erlauben
      - '192.168.1.0/24'    # Lokales Netzwerk
      # - '10.0.0.0/8'      # Firmen-VPN (Beispiel)
```

#### Website hinter Proxy oder CDN (z.B. Cloudflare, Load Balancer)

Die IP des Besuchers wird über Contao/Symfony ermittelt. Header wie `X-Forwarded-For` werden nur von vertrauenswürdigen Proxys übernommen, sonst könnte ein Bot einfach eine "saubere" IP mitschicken. Läuft die Website hinter einem Proxy, trage dessen IP-Adressen bzw. IP-Bereiche in der `.env.local` ein (mehrere Werte durch Komma getrennt):

```bash
# Ein einzelner Proxy
TRUSTED_PROXIES=192.0.2.1

# Oder mehrere Adressen bzw. ganze Bereiche (z.B. die IP-Bereiche deines CDN-Anbieters)
TRUSTED_PROXIES=192.0.2.1,198.51.100.0/24
```

Details siehe [Contao-Handbuch: TRUSTED_PROXIES](https://docs.contao.org/5.x/manual/de/system/einstellungen/#trusted-proxies) und [Symfony-Dokumentation: Proxies](https://symfony.com/doc/current/deployment/proxies.html).

Ohne diese Einstellung sieht das Bundle hinter einem Proxy nur die IP des Proxys:
- Die **IP-Blacklist** prüft dann die IP des Proxys statt die des Besuchers.
- Die **IP-Whitelist** (`whitelist` oben) greift dann nicht mehr für eigene IPs, weil nie die eigene IP ankommt, sondern immer die des Proxys.

> **Achtung:** `TRUSTED_PROXIES=REMOTE_ADDR` (vertraut jedem direkten Gegenüber) ist nur sicher, wenn der Server **ausschließlich** über den Proxy erreichbar ist. Ist er auch direkt aus dem Internet erreichbar, kann ein Bot damit wieder eine beliebige IP vortäuschen. Trage im Zweifel lieber die konkreten IP-Bereiche des Proxys ein.

---

## Verwendung

### Formular erstellen

1. **Backend → Formulare → Neues Formular**
2. Füge deine Formularfelder hinzu (E-Mail, Name, Nachricht, etc.)
3. Aktiviere den Anti-SPAM Schutz

### Anti-SPAM aktivieren

**Backend → Formulare → [Dein Formular]**

Scrolle zur Sektion **"Anti-SPAM Schutz"** und aktiviere die gewünschten Features.

#### Basis-Einstellungen

- **Anti-SPAM Schutz aktivieren** - Hauptschalter für alle Schutzfunktionen
- **Minimale Absende-Zeit** - Formulare schneller als X Sek. = SPAM (z.B. 10 Sek.)
- **Maximale Absende-Zeit** - Formulare langsamer als X Sek. = SPAM (z.B. 300 Sek. oder 0 für unbegrenzt)
- **SPAM-Markierung** - Text für `##form_spam_marker##` Variable (z.B. `*** SPAM *** `)
- **SPAM-Nachrichten nicht senden** - SPAM-E-Mails komplett blockieren (statt nur markieren)
- **Abuse-E-Mail-Adresse** - Nur wirksam wenn "SPAM-Nachrichten nicht senden" NICHT aktiviert ist: leitet SPAM-markierte Mails an diese Adresse um, statt an die konfigurierten Empfänger. Gilt für die Contao-Formularmail ("Per E-Mail versenden") und für das Notification Center (siehe [Empfehlungen / Best Practices](#empfehlungen--best-practices))

#### Erweiterte Features

- **IP-Blacklist Check aktivieren** - Prüfung gegen StopForumSpam.com
- **Debug-Modus aktivieren** - Ausführliche Logs (für Troubleshooting/Analyse)

### Content-Analyse konfigurieren

**Backend → Formulare → [Dein Formular] → Content-Analyse**

Die Content-Analyse bietet **7 intelligente Tests**, die für jedes Formular-Feld einzeln aktiviert werden können:

#### 1. URLs im Text prüfen
Erkennt Links in Nachrichtenfeldern (sehr viel SPAM enthält URLs).

- **Score:** 50 Punkte (Standard)
- **Felder wählen:** Empfiehlt sich für Nachrichtenfelder o.ä.

#### 2. Nur Sonderzeichen prüfen
Erkennt Nachrichten wie `!!!###$$$`.

- **Score:** 40 Punkte
- **Felder wählen:** Name, Nachricht, Betreff

#### 3. Tempmail-Adressen prüfen
Erkennt Wegwerf-E-Mail-Adressen (10minutemail.com, etc.).

- **Score:** 30 Punkte
- **Domains:** Vordefinierte Liste (erweiterbar)

#### 4. Nachricht zu kurz prüfen
Erkennt zu kurze Nachrichten wie "test", "hi".

- **Score:** 25 Punkte
- **Mindestlänge:** 10 Zeichen (Standard)
- **Felder wählen:** NUR große Textfelder (Textarea), Eher NICHT Vorname o.ä.!

#### 5. Repetitive Zeichen prüfen
Erkennt Wiederholungen wie `aaaaaaa`, `!!!!!!`.

- **Score:** 20 Punkte
- **Felder wählen:** Alle Textfelder

#### 6. Großbuchstaben prüfen
Erkennt übermäßig viele Großbuchstaben (`HELLO THIS IS IMPORTANT!!!`).

- **Score:** 15 Punkte
- **Max. Anteil:** 60% (Standard)
- **Felder wählen:** NICHT Länder-/Code-Felder (DE, ES, etc.)!

#### 7. SPAM-Keywords prüfen
Sucht nach typischen SPAM-Wörtern.

- **Score:** 10 Punkte pro Keyword (max. 30)
- **Keywords:** Anpassbar (Standard: viagra, casino, crypto, etc.)
- **ACHTUNG:** Kann zu False-Positives führen! Nur aktivieren wenn sorgfältig konfiguriert.

#### Score-System

- **SPAM-Schwellwert:** 50 Punkte (Standard)
- Jeder Test addiert Punkte
- Ab Schwellwert = SPAM erkannt
- **Empfehlung:** Beginne mit 50, passe nach Bedarf an (höher = weniger streng)

### Honeypot-Felder hinzufügen

**Backend → Formulare → [Dein Formular] → Neues Formularfeld**

Wähle einen der 3 Honeypot-Typen:

1. **Honeypot Text (Anti-SPAM c2n)** - Getarntes Textfeld
2. **Honeypot Textarea (Anti-SPAM c2n)** - Getarntes Nachrichtenfeld
3. **Honeypot Checkbox (Anti-SPAM c2n)** - Getarnte Checkbox

**Feldname:** Beliebig (z.B. `local_office_address`, `business_role`)

Empfehlenswert sind Feldnamen, die eine gewisse Verlockung auf Bots ausüben. Nicht zu "üblich" – AutoComplete-Mechanismen in Browsern könnten das Feld sonst bei echten Nutzern vorausfüllen.

**Empfohlene Labels (unauffällig):**
- "Position" / "Business Role"
- "Zusätzliche Informationen"
- "Newsletter abonnieren"

### ALTCHA-Feld hinzufügen

**Backend → Formulare → [Dein Formular] → Neues Formularfeld**

1. Feldtyp: **ALTCHA (Anti-SPAM c2n)**
2. Feldname: `captcha` (empfohlen)
3. Fertig! Das Widget konfiguriert sich automatisch, eine weitere Einstellung im Formular ist nicht nötig.

> **Ab Contao 5.4:** Das Core-Feld "ALTCHA Antispam" ist ein eigenes Feld von Contao und gehört nicht zu dieser Erweiterung.

### E-Mail-Benachrichtigung

In deiner E-Mail-Benachrichtigung (Notification Center oder Contao Standard) steht das Token `##form_spam_marker##` zur Verfügung.

**Beispielhafte Verwendung im Betreff:**
```
##form_spam_marker##Neue Anfrage über Kontaktformular
```

**Ergebnis:**
- Normal: `Neue Anfrage über Kontaktformular`
- SPAM: `*** SPAM *** Neue Anfrage über Kontaktformular` 
 
So kannst du SPAM-Nachrichten im Posteingang sofort erkennen und z.B. automatisch in einen Spam-Ordner verschieben lassen.

Alternativ kannst du SPAM-markierte Benachrichtigungen auch komplett von den normalen Empfängern
fernhalten, indem du eine **Abuse-E-Mail-Adresse** hinterlegst (siehe oben) — dann gehen sie nur
noch dorthin. Details und Anwendungsfälle dazu im nächsten Abschnitt.

---

## Mitglieder-Registrierung schützen

Ab Version 1.3.0 schützt das Bundle auch das Contao-Frontend-Modul **Registrierung** (sowie das Modul **Registrierung (Notification Center)** des Notification Center 2.x).

**Backend → Themes → Frontend-Module → [Dein Registrierungsmodul] → Anti-SPAM Schutz**

Der Schutz ist standardmäßig **deaktiviert**, bestehende Registrierungsmodule verhalten sich nach dem Update also unverändert.

### Einstellungen

- **Anti-SPAM Schutz aktivieren** - Hauptschalter. JavaScript-Token, Honeypot und Zeitprüfung sind damit automatisch aktiv, es müssen keine zusätzlichen Felder angelegt werden.
- **Minimale / Maximale Absende-Zeit** - wie bei Formularen
- **Reaktion bei SPAM**
  - **Still verwerfen** - der Besucher wird wie nach einer erfolgreichen Registrierung weitergeleitet
  - **Fehlermeldung am Formular anzeigen** (Standard) - das Formular erscheint erneut mit einer Fehlermeldung, ein echter Besucher merkt so sofort, dass etwas nicht geklappt hat
  - **Bericht per E-Mail senden, dann still verwerfen** - ein Bericht (ohne Passwort) geht als Nur-Text-Mail an die angegebene(n) Adresse(n), höchstens 10 pro Stunde und Modul. Absender ist die E-Mail-Adresse des Systemadministrators, der Text lässt sich über das Template `c2n_registration_abuse` anpassen.
- **ALTCHA aus Anti-SPAM Erweiterung verwenden** (Standard: an) - ersetzt die Contao-Sicherheitsfrage durch das ALTCHA-Widget
- **IP-Blacklist Check aktivieren** - prüft IP-Adresse **und** E-Mail-Adresse gegen StopForumSpam.com (beide werden an diesen Dienst übermittelt, Datenschutzerklärung beachten)
- **Debug-Modus** - ausführliche Logs
- **Content-Analyse** - dieselben Tests wie bei Formularen, die Feldauswahl bietet die im Modul ausgewählten Felder an. Passwörter werden nie analysiert.

In allen Fällen wird bei SPAM **kein Mitglied angelegt** und keine E-Mail an den Besucher verschickt.

### Hinweise

- **"Spam-Schutz deaktivieren" (Contao)** im Abschnitt "Modul-Konfiguration" schaltet nur die Contao-Sicherheitsfrage ab, **nicht** den Schutz dieser Erweiterung. Der wird ausschließlich über "Anti-SPAM Schutz aktivieren" gesteuert.
- **Contao 4.13:** Ist das Registrierungsmodul über ein Inhaltselement vom Typ "Modul" in einen Artikel eingebunden, kann die Contao-Sicherheitsfrage nicht automatisch ausgeblendet werden, dann erscheinen beide Captchas. Setze in diesem Fall im Modul zusätzlich den Haken "Spam-Schutz deaktivieren". Unter Contao 5 ist das nicht nötig.
- **Bereits registrierte, noch nicht aktivierte E-Mail-Adresse:** Im Modus "Fehlermeldung" wird in diesem Fall still verworfen, weil Contao sonst die Aktivierungsmail erneut verschicken würde.

### Eigene Registrierungsmodule

Geschützt werden automatisch die Modultypen `registration` und `registrationNotificationCenter`. Hat deine Installation ein eigenes Frontend-Modul, das von einem dieser Module erbt (eigene Klasse, eigener Modultyp), trage es in der Contao-Konfiguration ein, zusammen mit dem Typ, von dem es abgeleitet ist:

```yaml
contao_anti_spam_form:
  registration:
    additional_module_types:
      my_registration: registrationNotificationCenter   # oder: registration
```

Danach den Cache leeren. Das Modul bekommt die Anti-SPAM-Einstellungen im Backend und wird wie die eingebauten Registrierungsmodule geprüft. Erlaubt sind nur Buchstaben, Ziffern und Unterstriche, ein ungültiger Eintrag bricht `cache:clear` mit einer Fehlermeldung ab. Ohne Eintrag ändert sich nichts.

---

## Empfehlungen / Best Practices

### Verhalten bei SPAM "Eingaben"

In bestimmten Situationen kann es passieren, dass die Formulareingaben eines echten Nutzers fälschlicherweise 
zu einer SPAM-Reaktion führen (z.B. durch eine zu streng eingestellte Content-Analyse oder
ungewöhnliches Zeitverhalten). Ob und wie sichtbar eine als SPAM erkannte Einsendung für den Absender ist, hängt von der Kombination
aus "SPAM-Nachrichten nicht senden" und "Abuse-E-Mail-Adresse" ab. Standardmäßig
zeigt das Bundle bei einer Blockierung direkt im Formular eine Fehlermeldung (Contao 4.13 und
5.3+ verhalten sich hier identisch) — das hilft echten Nutzern diese Situation zu erkennen,
ist aber für einen Bot theoretisch als Signal erkennbar, dass hier ein Filter aktiv ist.

Je nach Anwendungsfall kann ein anderes Verhalten sinnvoller sein:

| SPAM-Nachrichten nicht senden | Abuse-E-Mail-Adresse | Verhalten                                                                                           | Wann sinnvoll                                                                                                                                        |
|--|----------------------|-----------------------------------------------------------------------------------------------------|------------------------------------------------------------------------------------------------------------------------------------------------------|
| aktiviert | irrelevant           | Einsendung wird komplett blockiert, sichtbare Fehlermeldung für den Absender, nichts wird versendet | Maximale "Ruhe", eine beim Nutzer sichtbare "Blockierungsmeldung" wird akzeptiert                                                                    |
| deaktiviert | leer                 | SPAM wird markiert (`##form_spam_marker##`) und geht wie gewohnt an die konfigurierten Empfänger    | Standard, wenn du vermeintliche SPAM-Mails als solche kennzeichnen möchtest, und selbst überprüfen/filtern/aussortieren willst                       |
| deaktiviert | echte, überwachte E-Mail-Adresse | SPAM-markierte Mails (Contao-Formularmail und Notification Center) gehen nur an diese Adresse statt an die normalen Empfänger | Manuelle Prüfung von Grenzfällen, ohne die regulären Empfänger zu belasten                                                                           |
| deaktiviert | bewusst unbeobachtete E-Mail-Adresse ("Silent Drop") | Absender sieht eine normale Erfolgsmeldung, die eigentliche Benachrichtigung verpufft faktisch      | Weder ein sichtbares Block-Signal noch der Verlust echter Anfragen (False Positives) ist gewünscht, aber auch niemand soll mit SPAM behelligt werden |

Bei der Umleitung steht der ursprüngliche Empfänger im Betreff (`[urspr. Empfänger: ...]`), und die Kopie an den Absender entfällt. Ist "Eingaben speichern" aktiv, wird der Betreff mit diesem Präfix gespeichert (Formular-Format "E-Mail").

**Hinweis zum "Silent Drop":** Verwende dafür eine echte, aber bewusst nicht gelesene Mailbox
statt einer nicht existierenden Adresse — Es besteht sonst die Gefahr dass dadurch unnötige Bounce-Mails, die im schlimmsten Fall auch 
Reputationsprobleme verursachen könnne, erzeugt werden. Bitte ggf. prüfen, ob Nachrichten an diese Adresse sicher gedroppt werden können.

---

## Logs & Debugging

### System-Log

**Backend → System → System-Log**

Hier findest du alle Anti-SPAM Ereignisse:

- **Rot:** SPAM erkannt, Formular blockiert. Der Grund (z.B. "Submitted too fast", Content-Analyse-Score) steht auch ohne Debug-Modus im Log, ohne IP, E-Mail oder Inhalt.
- **Normal:** Prüfung erfolgreich, kein SPAM / Informationen

**Debug-Modus aktivieren** für detaillierte Logs:
- Zeit-Berechnungen
- Feldmappings
- Content-Analyse Scores
- API-Requests

---

## Troubleshooting

### .env.local wird nicht erkannt

Die `.env.local` muss im Contao-Root-Verzeichnis liegen – dort wo die `composer.json` ist. Bei typischen Shared-Hosting-Setups liegt der Webroot in einem Unterordner (`public/` oder `web/`). Die `.env.local` gehört eine Ebene darüber, nicht in den Webroot. Nach dem Anlegen der Datei unbedingt den Cache leeren:
```bash
php vendor/bin/contao-console cache:clear
```

### ALTCHA wird nicht angezeigt

1. ALTCHA-Formularfeld hinzugefügt?
2. Cache geleert? (`php vendor/bin/contao-console cache:clear`)
3. Browser-Console: JavaScript-Fehler?
4. Contao-Manager: Datenbank aktualisiert? (bzw.`contao:migrate`)

### Content-Analyse funktioniert nicht

1. Content-Analyse aktiviert?
2. Mindestens ein Test aktiviert?
3. Felder ausgewählt?
4. Debug-Modus: Logs prüfen

### Legitime Anfragen werden als SPAM erkannt

1. **Schwellwert erhöhen** (z.B. von 50 auf 70)
2. **Tests deaktivieren** die zu streng sind
3. **Felder anpassen** (z.B. "Website"-Feld vom URL-Check ausschließen)
4. **Debug-Modus** aktivieren und Scores analysieren

### SPAM kommt trotzdem durch

1. **Schwellwert senken** (z.B. von 50 auf 30)
2. **Mehr Tests aktivieren**
3. **IP-Blacklist aktivieren**
4. **ALTCHA aktivieren**
5. **Honeypot-Felder hinzufügen**

---

## Technische Details

### Systemanforderungen

- PHP 8.2 oder höher
- Contao 4.13 LTS, Contao 5.3 LTS oder Contao 5.7
- Symfony 5.4 / 6.x / 7.x

### Architektur

```
Services:
  - AltchaService         (Challenge-Erstellung + Validierung, V1/V2)
  - IpBlacklistService    (StopForumSpam.com API)
  - ContentAnalysisService(Pattern-Matching)
  - LoggingHelper         (Unified Logging)
  - AssetLoader           (CSS/JS Assets, nur wenn ein geschütztes Formular oder Registrierungs-Modul gerendert wird)
  - RegistrationSpamChecker  (SPAM-Checks der Mitglieder-Registrierung)
  - RegistrationReportMailer (Bericht per E-Mail, gedrosselt)

Listener:
  - FormLoadListener        (Session-Timestamp, CSS/JS Assets)
  - AntiSpamFormListener    (Multi-Layer SPAM-Checks)
  - CleanupFormDataListener (Entfernt technische Felder aus raw_data)
  - Notification/AbuseEmailNcV1Listener (NotificationCenter 1.x: Empfänger-Umleitung)
  - Notification/AbuseEmailNcV2Listener (NotificationCenter 2.x: Empfänger-Umleitung)
  - RegistrationPaletteListener (Einstellungen in tl_module)
  - RegistrationMarkupListener  (Honeypot, ALTCHA und Session-Timestamp im Registrierungsformular)
  - RegistrationCaptchaListener (blendet die Contao-Sicherheitsfrage aus, wenn ALTCHA aktiv ist)
  - RegistrationSpamListener    (Prüfung vor dem Anlegen des Mitglieds)

Widgets:
  - AltchaFormField       (ALTCHA Captcha)
  - HoneypotField         (Text)
  - HoneypotTextareaField (Textarea)
  - HoneypotCheckboxField (Checkbox)

Datenbank:
  - tl_c2n_settings       (Gemeinsame Settings-Tabelle für con2net Bundles,
                            speichert den automatisch generierten HMAC-Key)
```

---

## Changelog

Siehe [CHANGELOG.md](CHANGELOG.md) für eine vollständige Versionshistorie.

---

## Lizenz

MIT License – siehe [LICENSE](LICENSE)

---

## Credits

- **ALTCHA:** https://altcha.org / https://github.com/altcha-org/altcha-lib-php
- **StopForumSpam:** https://www.stopforumspam.com/
- **Contao CMS:** https://contao.org/

---

## Support

**Projekt:** https://github.com/con2net/contao-anti-spam-form-bundle  
**Website:** https://www.connect2net.de

---

Entwickelt mit ❤️ in Norddeutschland von **connect2Net webServices** / Stefan Meise