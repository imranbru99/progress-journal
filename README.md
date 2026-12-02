# Progresspage

Progresspage is a dated note about what moved, what stuck, and the number you care about.

![List of Progress Journal records in Progresspage](docs/screenshots/list.svg)

![New Journal form in Progresspage](docs/screenshots/form.svg)

![Pocket view of Progresspage](docs/screenshots/pocket.svg)

Progresspage is the Progress Journal for a person in Lagos. The only working list in the admin is **Journal**. Records live in `progress_pages`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Progresspage when they need date written down before the day moves on. Progresspage is a dated note about what moved, what stuck, and the number you care about. The city on the home page is Lagos because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Journal, and add a row. Each row is one progress journal entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Progresspage screens, not a shared mock. The list shows saved rows. The form shows a new journal entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Moved, Stuck, Number.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| Moved | `moved` | text | free value |
| Stuck | `stuck` | text | free value |
| Number | `number` | string | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Progresspage. On the Journal screen it is not optional decoration. Example: 2026-12-02.
- **Moved** (`moved`) is the text a person fills when they are working in Progresspage. On the Journal screen it is not optional decoration. Example: Notes for moved on record 1..
- **Stuck** (`stuck`) is the text a person fills when they are working in Progresspage. On the Journal screen it is not optional decoration. Example: Notes for stuck on record 1..
- **Number** (`number`) is the string a person fills when they are working in Progresspage. On the Journal screen it is not optional decoration. Example: Number 1.

## A worked week

| Date | Moved | Stuck | Number |
| --- | --- | --- | --- |
| 2026-12-02 | Notes for moved on record 1. | Notes for stuck on record 1. | Number 1 |
| 2026-12-03 | Notes for moved on record 2. | Notes for stuck on record 2. | Number 2 |
| 2026-12-04 | Notes for moved on record 3. | Notes for stuck on record 3. | Number 3 |

Read the first row as a real entry a person in Lagos would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many journal rows exist.
3. Open **Journal**.
4. Create a row. Start with **Date**.
5. Fill Moved, Stuck, Number.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Progresspage does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on progress journal.

## Road ahead

- Export the `progress_pages` table when a person asks for their own copy.
- Remind Lagos users the day before a dated **Moved** falls due.
- Let two people share one Progresspage login without overwriting each other's last edit.
- Add a quiet weekly email that lists open journal rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

