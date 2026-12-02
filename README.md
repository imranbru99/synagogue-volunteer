# Chesedrota

Chesedrota assigns a volunteer to kiddush, greeting, or a shiva meal, with the date and the shul.

![List in Chesedrota](docs/screenshots/list.svg)

![Form in Chesedrota](docs/screenshots/form.svg)

![Pocket view of Chesedrota](docs/screenshots/pocket.svg)

Chesedrota is a Judaism desk for **Synagogue Volunteer**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Rota** and **Households**.

## The practice

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Chesedrota, that week is not a banner. You open **Rota** and write **Volunteer** while the date is still true. Chesedrota assigns a volunteer to kiddush, greeting, or a shiva meal, with the date and the shul.

## Visuals

The three pictures are this product. The list shows saved rota rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Volunteer | `volunteer` | string | written by the steward |
| Date | `shift_on` | date | written by the steward |
| Duty | `duty` | select | kiddush, greeting, torah_lift, shiva, school |
| Shul | `shul_name` | string | written by the steward |
| Confirmed | `confirmed` | bool | written by the steward |
| Hours | `hours` | int | written by the steward |
| Note | `note` | text | written by the steward |

**Volunteer.** On the Rota form this is the string a steward fills for Chesedrota. A saved example from the seeder looks like: Volunteer 1.

**Date.** On the Rota form this is the date a steward fills for Chesedrota. A saved example from the seeder looks like: 2026-12-02.

**Duty.** On the Rota form this is the select a steward fills for Chesedrota. A saved example from the seeder looks like: kiddush.

**Shul.** On the Rota form this is the string a steward fills for Chesedrota. A saved example from the seeder looks like: Shul 1.

**Confirmed.** On the Rota form this is the bool a steward fills for Chesedrota. A saved example from the seeder looks like: yes.

**Hours.** On the Rota form this is the int a steward fills for Chesedrota. A saved example from the seeder looks like: 3.

**Note.** On the Rota form this is the text a steward fills for Chesedrota. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Volunteer | Date | Duty | Shul | Confirmed | Hours | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Volunteer 1 | 2026-12-02 | kiddush | Shul 1 | yes | 3 | Notes for note on record 1. |
| Volunteer 2 | 2026-12-03 | greeting | Shul 2 | no | 7 | Notes for note on record 2. |
| Volunteer 3 | 2026-12-04 | torah lift | Shul 3 | yes | 11 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Rota can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts rota rows and households.
3. Open **Rota**. Edit a seeded row or create one.
4. Fill Volunteer, Date, Duty, Shul, Confirmed, Hours, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Chesedrota does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `chesed_shifts` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Chesedrota row without overwriting each other’s last note.
- Keep a weekly digest that lists open rota rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

