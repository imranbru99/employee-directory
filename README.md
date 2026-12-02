# Staffbook

Staffbook is a person, a role, a desk, and the day they joined.

![List of Employee Directory records in Staffbook](docs/screenshots/list.svg)

![New Directory form in Staffbook](docs/screenshots/form.svg)

![Pocket view of Staffbook](docs/screenshots/pocket.svg)

Staffbook is the Employee Directory for a person in Nairobi. The only working list in the admin is **Directory**. Records live in `staff_cards`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Staffbook when they need name written down before the day moves on. Staffbook is a person, a role, a desk, and the day they joined. The city on the home page is Nairobi because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Directory, and add a row. Each row is one employee directory entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Staffbook screens, not a shared mock. The list shows saved rows. The form shows a new directory entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Name, Role, Desk, Joined.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Name | `name` | string | free value |
| Role | `role` | string | free value |
| Desk | `desk` | string | free value |
| Joined | `joined_on` | date | free value |

- **Name** (`name`) is the string a person fills when they are working in Staffbook. On the Directory screen it is not optional decoration. Example: Name 1.
- **Role** (`role`) is the string a person fills when they are working in Staffbook. On the Directory screen it is not optional decoration. Example: Role 1.
- **Desk** (`desk`) is the string a person fills when they are working in Staffbook. On the Directory screen it is not optional decoration. Example: Desk 1.
- **Joined** (`joined_on`) is the date a person fills when they are working in Staffbook. On the Directory screen it is not optional decoration. Example: 2026-12-02.

## Three saved records

| Name | Role | Desk | Joined |
| --- | --- | --- | --- |
| Name 1 | Role 1 | Desk 1 | 2026-12-02 |
| Name 2 | Role 2 | Desk 2 | 2026-12-03 |
| Name 3 | Role 3 | Desk 3 | 2026-12-04 |

Read the first row as a real entry a person in Nairobi would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many directory rows exist.
3. Open **Directory**.
4. Create a row. Start with **Name**.
5. Fill Role, Desk, Joined.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Staffbook does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on employee directory.

## What ships next

- Export the `staff_cards` table when a person asks for their own copy.
- Remind Nairobi users the day before a dated **Role** falls due.
- Let two people share one Staffbook login without overwriting each other's last edit.
- Add a quiet weekly email that lists open directory rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

