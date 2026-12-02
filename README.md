# Scanstock

Scanstock logs a barcode, the item it matched, and the count you confirmed.

![List of Barcode Scanner records in Scanstock](docs/screenshots/list.svg)

![New Scans form in Scanstock](docs/screenshots/form.svg)

![Pocket view of Scanstock](docs/screenshots/pocket.svg)

Scanstock is the Barcode Scanner for a person in Chattogram. The only working list in the admin is **Scans**. Records live in `barcode_scans`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Scanstock when they need code written down before the day moves on. Scanstock logs a barcode, the item it matched, and the count you confirmed. The city on the home page is Chattogram because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Scans, and add a row. Each row is one barcode scanner entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Scanstock screens, not a shared mock. The list shows saved rows. The form shows a new scans entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Code, Item, Count, Confirmed.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Code | `code` | string | free value |
| Item | `item` | string | free value |
| Count | `count` | int | free value |
| Confirmed | `confirmed` | bool | free value |

- **Code** (`code`) is the string a person fills when they are working in Scanstock. On the Scans screen it is not optional decoration. Example: Code 1.
- **Item** (`item`) is the string a person fills when they are working in Scanstock. On the Scans screen it is not optional decoration. Example: Item 1.
- **Count** (`count`) is the int a person fills when they are working in Scanstock. On the Scans screen it is not optional decoration. Example: 3.
- **Confirmed** (`confirmed`) is the bool a person fills when they are working in Scanstock. On the Scans screen it is not optional decoration. Example: yes.

## Sample entries

| Code | Item | Count | Confirmed |
| --- | --- | --- | --- |
| Code 1 | Item 1 | 3 | yes |
| Code 2 | Item 2 | 7 | no |
| Code 3 | Item 3 | 11 | yes |

Read the first row as a real entry a person in Chattogram would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many scans rows exist.
3. Open **Scans**.
4. Create a row. Start with **Code**.
5. Fill Item, Count, Confirmed.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Scanstock does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on barcode scanner.

## Later

- Export the `barcode_scans` table when a person asks for their own copy.
- Remind Chattogram users the day before a dated **Item** falls due.
- Let two people share one Scanstock login without overwriting each other's last edit.
- Add a quiet weekly email that lists open scans rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

