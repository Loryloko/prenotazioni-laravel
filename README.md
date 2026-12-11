# Prenotazioni

Gestionale di prenotazioni per attività con appuntamenti (barbiere, studio, palestra). I clienti scelgono servizio, operatore e orario libero; il titolare gestisce servizi, operatori, turni, ferie e agenda.

## Anteprima

![Home](docs/screenshots/home.png)

![Scelta dell'orario](docs/screenshots/prenotazione.png)

![Agenda admin](docs/screenshots/agenda-admin.png)

<img src="docs/screenshots/mobile.png" alt="Versione mobile" width="300">

## Funzionalità

**Cliente**
- Registrazione e accesso
- Scelta di servizio, operatore e giorno con calcolo degli orari realmente liberi
- Prenotazione e annullamento, con elenco delle proprie prenotazioni
- Email di conferma e promemoria il giorno prima

**Amministratore**
- Gestione di servizi e operatori (con i servizi che ciascuno offre)
- Orari di lavoro settimanali e periodi di ferie per operatore
- Agenda giornaliera divisa per operatore, con annullamento

## Tecnologie

Laravel 13 (PHP 8.4), Blade, Tailwind CSS, Laravel Fortify per l'autenticazione, Pest per i test, SQLite (o MySQL).

## Scelte tecniche

- **Rotte divise per area**: `routes/web.php` per il sito pubblico e `routes/admin.php` per l'area admin, con controller dedicati, per non concentrare tutto in un unico file.
- **Ruoli** con middleware dedicato e **Policy** per l'annullamento delle prenotazioni (solo il proprietario o un admin).
- **Calcolo della disponibilità** in una classe a sé (`AvailabilityService`): turni, durata del servizio, ferie, sovrapposizioni e orari passati.
- **Prenotazione in transazione**: la disponibilità viene ricontrollata sul server con un blocco sull'operatore, per evitare doppie prenotazioni.
- **Form Request** per la validazione, anche con controlli sul database (orari di lavoro sovrapposti).
- **Email in coda** e **comando pianificato** per i promemoria, senza ripetere l'invio.
- **Test automatici** su prenotazioni, annullamenti, disponibilità, agenda, email e comandi.

## Installazione

Requisiti: PHP 8.3 o superiore, Composer, Node.js e npm.

```bash
git clone https://github.com/Loryloko/prenotazioni-laravel
cd prenotazioni-laravel
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
composer run dev
```

L'app è raggiungibile su http://127.0.0.1:8000.

Per usare MySQL al posto di SQLite, imposta nel `.env` `DB_CONNECTION=mysql` e i dati del tuo database, poi lancia `php artisan migrate --seed`.

## Account demo

| Ruolo | Email | Password |
|---|---|---|
| Amministratore | admin@example.com | password |
| Cliente | cliente@example.com | password |

Il seeder crea anche tre servizi e due operatori (Marco, lunedì-venerdì; Giulia, martedì-sabato) con i loro orari.

## Test

```bash
php artisan test
```

## Email e promemoria

In sviluppo le email vengono scritte in `storage/logs/laravel.log` (`MAIL_MAILER=log`). I promemoria sono un comando pianificato ogni giorno alle 18:00; in locale si avvia con:

```bash
php artisan schedule:work
```

In produzione basta una riga di cron che lancia `php artisan schedule:run` ogni minuto.