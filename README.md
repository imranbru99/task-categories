# Tagtasks

Tagtasks files a task under a category you name, with a color word and a default flag.

![List of Task Categories records in Tagtasks](docs/screenshots/list.svg)

![New Tags form in Tagtasks](docs/screenshots/form.svg)

![Pocket view of Tagtasks](docs/screenshots/pocket.svg)

Tagtasks is the Task Categories for a person in Penang. The only working list in the admin is **Tags**. Records live in `tagged_tasks`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Tagtasks when they need task written down before the day moves on. Tagtasks files a task under a category you name, with a color word and a default flag. The city on the home page is Penang because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Tags, and add a row. Each row is one task categories entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Tagtasks screens, not a shared mock. The list shows saved rows. The form shows a new tags entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Task, Category, Color word, Default category.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Task | `task` | string | free value |
| Category | `category` | string | free value |
| Color word | `color_word` | string | free value |
| Default category | `default_cat` | bool | free value |
| Filing rule | `rule` | text | free value |

- **Task** (`task`) is the string a person fills when they are working in Tagtasks. On the Tags screen it is not optional decoration. Example: Task 1.
- **Category** (`category`) is the string a person fills when they are working in Tagtasks. On the Tags screen it is not optional decoration. Example: Category 1.
- **Color word** (`color_word`) is the string a person fills when they are working in Tagtasks. On the Tags screen it is not optional decoration. Example: Color word 1.
- **Default category** (`default_cat`) is the bool a person fills when they are working in Tagtasks. On the Tags screen it is not optional decoration. Example: yes.
- **Filing rule** (`rule`) is the text a person fills when they are working in Tagtasks. On the Tags screen it is not optional decoration. Example: Notes for filing rule on record 1..

## Three saved records

| Task | Category | Color word | Default category | Filing rule |
| --- | --- | --- | --- | --- |
| Task 1 | Category 1 | Color word 1 | yes | Notes for filing rule on record 1. |
| Task 2 | Category 2 | Color word 2 | no | Notes for filing rule on record 2. |
| Task 3 | Category 3 | Color word 3 | yes | Notes for filing rule on record 3. |

Read the first row as a real entry a person in Penang would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many tags rows exist.
3. Open **Tags**.
4. Create a row. Start with **Task**.
5. Fill Category, Color word, Default category, Filing rule.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Tagtasks does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on task categories.

## What ships next

- Export the `tagged_tasks` table when a person asks for their own copy.
- Remind Penang users the day before a dated **Category** falls due.
- Let two people share one Tagtasks login without overwriting each other's last edit.
- Add a quiet weekly email that lists open tags rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

