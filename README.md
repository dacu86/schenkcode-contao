# Schenkcode – Gutschein-Shop für Contao

Contao-Erweiterung (Contao 5.7 und 6.0), mit der Betriebe ihren Gutschein-Shop von
[schenkcode.de](https://schenkcode.de) in die eigene Website einbauen. Gegenstück zum WordPress-Plugin
von Schenkcode; beide nutzen denselben Einbau-Code (`https://schenkcode.de/einbau.js`).

## Was die Erweiterung kann

- Ein Inhaltselement **Schenkcode-Gutscheine** (Gruppe „Einschlüsse“).
- Zwei Darstellungen:
  - **Kompletter Shop** auf der Seite – passt seine Höhe selbst an.
  - **Knopf „Gutschein kaufen“** – öffnet den Shop; Text und Farbe frei wählbar.
- Beim Speichern prüft die Erweiterung, ob es den Shop-Namen bei Schenkcode gibt. Eine ganze Adresse
  wie `https://schenkcode.de/mein-betrieb` wird automatisch auf `mein-betrieb` gekürzt.
- Ohne JavaScript erscheint ein normaler Link zum Shop.
- Kein eigenes Datenbank-Schema außer vier Feldern in `tl_content`; es werden keine Daten an Schenkcode
  übertragen, bis Besucher den Shop laden.

## Screenshots

| | |
|---|---|
| ![Shop auf der Website](docs/screenshots/website.png) Shop auf der Website | ![Element bearbeiten](docs/screenshots/element.png) Element bearbeiten |
| ![Elementliste](docs/screenshots/liste.png) Vorschau im Backend | |

## Installation

Voraussetzungen: Contao 5.7 oder 6.0, PHP ab 8.3, ein Konto bei schenkcode.de.

**Mit Composer:**

    composer require schenkcode/contao-gutscheine
    php vendor/bin/contao-console contao:migrate

**Mit dem Contao Manager:** Paket `schenkcode/contao-gutscheine` suchen (sobald veröffentlicht) oder die
ZIP-Datei unter „Pakete → Paket hochladen“ einspielen, Änderungen anwenden und die Datenbank aktualisieren.

## Einrichtung

1. Im Artikel der gewünschten Seite ein neues Inhaltselement anlegen, Typ **Schenkcode-Gutscheine**.
2. **Shop-Name** eintragen – der Teil nach `schenkcode.de/`, er steht im Schenkcode-Konto unter „Website“.
3. **Darstellung** wählen: kompletter Shop oder Knopf. Beim Knopf auf Wunsch Text und Farbe angeben.
4. Speichern – fertig.

## Andere Schenkcode-Adresse (nur für Tests)

Die Umgebungsvariable `SCHENKCODE_URL` ersetzt `https://schenkcode.de`.

## Testumgebung

`dev/` enthält eine Docker-Umgebung mit Contao 5.7 (Port 8092). Die Contao-Dateien liegen außerhalb
des Repos:

    cd dev
    CONTAO_ORT=/pfad/zum/ordner docker compose up -d

Backend unter `http://localhost:8092/contao`, Zugang `admin` / `test-passwort-1` (Testdaten aus `testdaten.sql`).

## Lizenz

LGPL-3.0-or-later, siehe `LICENSE`. Anbieter: VersaMedia UG (haftungsbeschränkt).
