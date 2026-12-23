# Personal Portfolio with an Admin Dashboard

Final project by Russel Pilan for IT 110 Web Systems and Technologies, Caraga State University.

Visitors can see my profile, skills and latest projects. I can sign in to a private dashboard to add, edit and delete those projects.

Hosted app: https://russel-pilan-portfolio.onrender.com

The first visit can take about a minute to load. If you see a 502 error, wait a minute and refresh the page.

## Built with

- Laravel 13 Vue Starter Kit (Inertia 3, Vue 3, Tailwind CSS 4)
- FormKit for the project form
- Laravel Form Requests for server-side validation
- SQLite on a local computer, PostgreSQL on the hosted app

## Screenshots

### Public portfolio

![Public portfolio](docs/screenshots/public-portfolio.jpg)

### Dashboard

![Dashboard](docs/screenshots/dashboard.jpg)

### Manage Projects

![Manage Projects](docs/screenshots/manage-projects.jpg)

## Set up and run

You need PHP 8.4.1 or newer with the `pdo_sqlite` extension, Composer, Node.js 22 or newer, and Git.

1. Clone the repository and open its folder:

    ```
    git clone https://github.com/VectorMaxx/IT110-Portfolio.git
    cd IT110-Portfolio
    ```

2. Install everything, create the `.env` file and set up the database:

    ```
    composer setup
    ```

3. Create the demo accounts and add my projects:

    ```
    php artisan db:seed
    ```

4. Start the app:

    ```
    composer run dev
    ```

5. Open http://localhost:8000.

## Database

The app uses SQLite, so there is no database server to install. `composer setup` creates the file `database/database.sqlite` and its tables.

| Table      | What it stores                                                               |
| ---------- | ---------------------------------------------------------------------------- |
| `projects` | `title`, `description`, `category`, `project_url`, `technologies`            |
| `users`    | The starter kit's accounts, plus `is_owner`, which marks the portfolio owner |

To use MySQL or PostgreSQL instead, change the `DB_` values in `.env`, then run `php artisan migrate`.

## Demo owner account

`php artisan db:seed` creates the owner from these values in `.env`:

```
OWNER_NAME="Russel Pilan"
OWNER_EMAIL=owner@example.com
OWNER_PASSWORD=password
```

To use other values, change them before you run the command. It never changes an owner that already exists.

On a local computer it also creates `visitor@example.com`, with the password `password`. That account is not the owner, so use it to check that other users are denied.

There is no public registration page, because the portfolio has one owner.

## Browser checks

Checked on December 22, 2026 at 320 px and 375 px (phone), 768 px (tablet), and 1280 px and wider.

| Check                                   | Result                                                                     |
| --------------------------------------- | -------------------------------------------------------------------------- |
| Add, edit and delete a project          | Passed. Each change appeared on the public portfolio.                      |
| Submit a project without a title        | Passed. The form showed "Please enter a project title." and saved nothing. |
| Submit an invalid project link          | Passed. The form asked for a full link and saved nothing.                  |
| Open Manage Projects while signed out   | Passed. The app showed the sign-in page.                                   |
| Open Manage Projects as a non-owner     | Passed. The app showed an access denied page (403).                        |
| Use the app at phone and desktop widths | Passed. No sideways scrolling, and the menu and form fit the screen.       |

Run the automated tests with `php artisan test`. They need the built files, so run `npm run build` first if you skipped `composer setup`.

## Where things are

| Part                    | File                                               |
| ----------------------- | -------------------------------------------------- |
| Routes                  | `routes/web.php`                                   |
| Project controller      | `app/Http/Controllers/ProjectController.php`       |
| Validation rules        | `app/Http/Requests/ProjectRequest.php`             |
| Owner-only rule         | `app/Providers/AppServiceProvider.php`             |
| Public page             | `resources/js/pages/Portfolio.vue`                 |
| Public page sections    | `resources/js/components/portfolio`                |
| Profile photo           | `public/images/profile.jpg`                        |
| Profile and skills text | `resources/js/data/profile.ts`                     |
| Manage Projects page    | `resources/js/pages/projects/Index.vue`            |
| FormKit project form    | `resources/js/components/projects/ProjectForm.vue` |

## Host it on Render

`render.yaml` and `Dockerfile` set up the app and a PostgreSQL database on Render's free plan.

1. Push this repository to GitHub.
2. In the [Render dashboard](https://dashboard.render.com), choose **New**, then **Blueprint**, and select the repository.
3. Fill in `OWNER_EMAIL` and `OWNER_PASSWORD`, the details you will sign in with. The password needs at least 12 characters.
4. Deploy, then open the app's URL. Your projects are already there. Sign in with the person icon at the top right to change them.
5. After pushing new changes, open the web service on Render and choose **Manual Deploy**, then **Deploy latest commit**.

Limits of the free plan:

- The app sleeps after 15 minutes without visitors. The next visit takes about a minute to load.
- The free database expires 30 days after you create it, so deploy close to the date it will be graded.
- The app doesn't send email, so "Forgot your password?" won't deliver a reset link.
