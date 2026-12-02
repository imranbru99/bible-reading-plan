# Canonpath

Canonpath assigns one day of a reading plan, the chapters due, and a mark when that day was actually read.

![List in Canonpath](docs/screenshots/list.svg)

![Form in Canonpath](docs/screenshots/form.svg)

![Pocket view of Canonpath](docs/screenshots/pocket.svg)

Canonpath is a Christianity desk for **Bible Reading Plan**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Plan** and **Households**.

## Why it exists now

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Canonpath, that week is not a banner. You open **Plan** and write **Plan** while the date is still true. Canonpath assigns one day of a reading plan, the chapters due, and a mark when that day was actually read.

## Pictures

The three pictures are this product. The list shows saved plan rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Plan | `plan_name` | string | written by the steward |
| Due | `due_on` | date | written by the steward |
| Chapters | `chapters` | string | written by the steward |
| Day number | `day_no` | int | written by the steward |
| Read | `read_done` | bool | written by the steward |
| Reader | `reader` | string | written by the steward |
| Margin | `margin` | text | written by the steward |

**Plan.** On the Plan form this is the string a steward fills for Canonpath. A saved example from the seeder looks like: Plan 1.

**Due.** On the Plan form this is the date a steward fills for Canonpath. A saved example from the seeder looks like: 2026-12-02.

**Chapters.** On the Plan form this is the string a steward fills for Canonpath. A saved example from the seeder looks like: Chapters 1.

**Day number.** On the Plan form this is the int a steward fills for Canonpath. A saved example from the seeder looks like: 3.

**Read.** On the Plan form this is the bool a steward fills for Canonpath. A saved example from the seeder looks like: yes.

**Reader.** On the Plan form this is the string a steward fills for Canonpath. A saved example from the seeder looks like: Reader 1.

**Margin.** On the Plan form this is the text a steward fills for Canonpath. A saved example from the seeder looks like: Notes for margin on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Plan | Due | Chapters | Day number | Read | Reader | Margin |
| --- | --- | --- | --- | --- | --- | --- |
| Plan 1 | 2026-12-02 | Chapters 1 | 3 | yes | Reader 1 | Notes for margin on record 1. |
| Plan 2 | 2026-12-03 | Chapters 2 | 7 | no | Reader 2 | Notes for margin on record 2. |
| Plan 3 | 2026-12-04 | Chapters 3 | 11 | yes | Reader 3 | Notes for margin on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Plan can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts plan rows and households.
3. Open **Plan**. Edit a seeded row or create one.
4. Fill Plan, Due, Chapters, Day number, Read, Reader, Margin.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## What it will not decide

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Canonpath does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `plan_days` when a household asks for its own copy.
- Remind stewards the day before a dated **Due** falls due.
- Let two people edit the same Canonpath row without overwriting each other’s last note.
- Keep a weekly digest that lists open plan rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

