# gPositive (Laravel 11)

Institut za pozitivnu psihologiju — rebuilt on Laravel 11.54 with Fortify authentication.

## Setup

```bash
php composer.phar install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

Run locally:

```bash
php artisan serve
```

- Home: `/` (articles except category `text`)
- Tekstovi: `/texts` (category `text`)
- Programi: `/programs` (category `program`)
- O nama: `/aboutus`
- Login: `/login` (Fortify)
- Author articles: `/articles` (auth + author profile required)

Registration and OAuth are disabled. Users and content come from the imported production database.

## Import production data

1. Configure MySQL in `.env`
2. Run migrations: `php artisan migrate`
3. Import data (order matters):

```bash
mysqldump -u USER -p PROD_DB users --no-create-info > users_data.sql
mysqldump -u USER -p PROD_DB authors --no-create-info > authors_data.sql
mysqldump -u USER -p PROD_DB articles --no-create-info > articles_data.sql
mysql -u USER -p NEW_DB < users_data.sql
mysql -u USER -p NEW_DB < authors_data.sql
mysql -u USER -p NEW_DB < articles_data.sql
```

4. Copy uploads from production:

```bash
cp -r gpositive/public/uploads/* ipp-new/public/uploads/
```

## Article categories

| Category | Shown on |
|----------|----------|
| `text` | `/texts` |
| `program` | `/programs` |
| other / non-text | `/` (home) |

Article `body` is stored and rendered as HTML (`{!! $article->body !!}`).

## Authorization

- Only users with an `authors` row can manage articles
- `/articles` lists only the logged-in author's own articles
- Authors can edit/delete only their own articles (no admin overrides)

## Configuration

| Setting | Value |
|---------|-------|
| Locale | Serbian (`sr`) only |
| Auth | Fortify login + password reset |
| Uploads | Local `public/uploads/` |
