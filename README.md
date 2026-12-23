# Waste

**Dominio normativo dei rifiuti per l'ecosistema Laraxot.**

Il modulo Waste tiene le entità regolatorie del settore rifiuti: codici
EWC/EER, operatori e siti, autorizzazioni degli impianti, formulari di
identificazione del rifiuto (FIR) e registro cronologico di carico e
scarico.

È un modulo di dominio riusabile: le applicazioni ospiti (per esempio
Roosko, gestionale per impianti di trattamento e cernita) lo compongono con
gli altri moduli Laraxot senza duplicare le regole normative.

## Struttura

Modulo nwidart/laravel-modules standard: `app/`, `config/`, `database/`,
`lang/`, `routes/`, `tests/`. Dipendenza dichiarata in `composer.json`:
`spatie/laravel-medialibrary`.

## Documentazione

- [Indice della documentazione](docs/README.md)

## Sviluppo

- Branch di lavoro: `dev`
- Stack: Laravel 13, Filament 5, PHP

## Contribuire

Apri una issue su [GitHub](https://github.com/laraxot/module_waste_fila5/issues)
per proporre modifiche.

## Licenza

MIT, come dichiarato in `composer.json`.

## Confini
Dominio normativo rifiuti: codici EER, autorizzazioni, FIR e registro. Magazzino fisico in Warehouse, documenti/firme in Media, notifiche in Notify, preventivi/fatturazione in Billing.

## Documentazione
Manuali per tipo di utente in [`docs/manuals/`](docs/manuals/).
