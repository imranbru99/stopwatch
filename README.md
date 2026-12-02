# Splitwatch

Splitwatch stores a timed effort with a label, the seconds, and the split note.

![List of Stopwatch records in Splitwatch](docs/screenshots/list.svg)

![New Splits form in Splitwatch](docs/screenshots/form.svg)

![Pocket view of Splitwatch](docs/screenshots/pocket.svg)

Splitwatch is the Stopwatch for a person in Osaka. The only working list in the admin is **Splits**. Records live in `stop_splits`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Splitwatch when they need label written down before the day moves on. Splitwatch stores a timed effort with a label, the seconds, and the split note. The city on the home page is Osaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Splits, and add a row. Each row is one stopwatch entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Splitwatch screens, not a shared mock. The list shows saved rows. The form shows a new splits entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Label, Seconds, Date, Split.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Label | `label` | string | free value |
| Seconds | `seconds` | int | free value |
| Date | `on_date` | date | free value |
| Split | `split_note` | text | free value |

- **Label** (`label`) is the string a person fills when they are working in Splitwatch. On the Splits screen it is not optional decoration. Example: Label 1.
- **Seconds** (`seconds`) is the int a person fills when they are working in Splitwatch. On the Splits screen it is not optional decoration. Example: 3.
- **Date** (`on_date`) is the date a person fills when they are working in Splitwatch. On the Splits screen it is not optional decoration. Example: 2026-12-02.
- **Split** (`split_note`) is the text a person fills when they are working in Splitwatch. On the Splits screen it is not optional decoration. Example: Notes for split on record 1..

## Sample entries

| Label | Seconds | Date | Split |
| --- | --- | --- | --- |
| Label 1 | 3 | 2026-12-02 | Notes for split on record 1. |
| Label 2 | 7 | 2026-12-03 | Notes for split on record 2. |
| Label 3 | 11 | 2026-12-04 | Notes for split on record 3. |

Read the first row as a real entry a person in Osaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many splits rows exist.
3. Open **Splits**.
4. Create a row. Start with **Label**.
5. Fill Seconds, Date, Split.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Splitwatch does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on stopwatch.

## Later

- Export the `stop_splits` table when a person asks for their own copy.
- Remind Osaka users the day before a dated **Seconds** falls due.
- Let two people share one Splitwatch login without overwriting each other's last edit.
- Add a quiet weekly email that lists open splits rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

