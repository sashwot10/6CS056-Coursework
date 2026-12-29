# Trek Chhaldim Nepal

Trek discovery and planning site for Nepal. Individual coursework for 6CS056 (Laravel). I must be able to explain every line in a live demo, so prefer simple, standard Laravel over clever code.

## How to work with me
- One GitHub issue at a time. Show a short plan first and wait for my OK.
- Write the minimum code that solves the issue. No extra features, packages or abstractions.
- Change only what the issue needs. Do not refactor unrelated code.
- If something is unclear, ask. Do not guess.
- After each issue, explain what each new file does and how I can test it.
- Do not commit or push. I do that myself.
- Never run `migrate:fresh`, `migrate:refresh` or `db:wipe` without asking.

## Stack
- Laravel 13, Blade, Tailwind CSS 4, plain JavaScript with the Fetch API
- MySQL locally (XAMPP, database `trek_chaldim`), MariaDB on the server
- Local PHP 8.4, Node 20. The server has PHP 8.5 and no Node.

## Roles
- Visitor: browse, search and filter treks, see weather and reviews
- Trekker (default for new users): favourites, own reviews, own trip plans
- Guide: add treks, edit and delete only their own treks
- Admin: manage users and roles, regions, any trek, remove reviews

Use middleware for whole sections and policies for single records. Never take `role` from a form at registration.

## Database
- users: name, email, password, role (admin, guide, trekker)
- regions: name (unique), description
- treks: region_id, user_id (nullable), title, description, difficulty (easy, moderate, hard), duration_days, max_altitude, best_season, latitude, longitude, image_path (nullable)
- trek_days: trek_id, day_number, title, altitude. Used for the altitude chart. Unique on trek_id + day_number.
- reviews: trek_id, user_id, rating 1 to 5, comment, finished_on. Unique on trek_id + user_id.
- trip_plans: trek_id, user_id, start_date, group_size, notes (nullable)
- favourites: trek_id, user_id. Unique on both.

Deleting a region that has treks is blocked. Deleting a guide keeps their treks (user_id becomes null). Everything else cascades.

## Rules
- The site runs in a subfolder on the server. Never write paths like `/treks/1` in Blade or JavaScript. Use `route()`, `url()` or `asset()`.
- Load fonts with a Google Fonts `<link>`, not through Vite, and do not use `url()` for images in CSS. Vite writes `/build/...` paths, which break in a subfolder.
- Validate on the server with Form Requests. Escape output with `{{ }}`. Escape values before putting them in `innerHTML`.
- Every fetch request shows a loading state and an error message, and sends the CSRF token when it changes data.
- OpenWeather: call it from a service class with a timeout, read the key through `config/services.php`, cache results, and show a message if it fails.
- Browser APIs: treks near me uses Geolocation and recently viewed uses Local Storage. Ask for location only when the user presses the button. If it is refused or unsupported, let them choose a region.
- Secrets only in `.env`. Keep `.env.example` up to date with empty values.

## Design
Figma: https://www.figma.com/design/0PUhD0e1rSb13CTDGTSocp (mobile, 390 px wide)
- Headings: Khand SemiBold. Text: Mukta.
- Primary #0E5A66, primary tint #DCEBEC, accent #F0A202, text #12303A, muted #4A626A, background #F3F7F8, border #CBD8DB, input border #6F868D, error #B42318, success #1E7A4C
- Spacing 4, 8, 12, 16, 20, 24, 32. Radius 8 for controls, 12 for cards.
- Mobile first, then tablet and desktop. Bottom navigation on mobile, top navigation on desktop: Home, Explore, Saved, Trips, Account.
- Trek page order: title and rating, altitude chart with facts, "Plan this trek" as the main button, weather, photo, reviews.
