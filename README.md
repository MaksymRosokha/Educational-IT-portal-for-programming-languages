# Educational IT Portal for Programming Languages

A full-stack, web-based educational platform built with Laravel. This portal provides a structured environment for users to learn programming languages through organized lessons, interactive testing, and a community knowledge base.

## ✨ Key Features
The platform is structured around three core user types:

### 📚 Student Learning Experience
This is the core learning journey:
*   **Language Catalog:** Browse supported programming languages.
*   **Lessons & Programs:** Read detailed, rich-text content for specific languages.
*   **Assessment:** Take integrated lessons tests with automatic grading. Results track user proficiency (percentage and relative score).

### 🧑‍💻 Community & Profiles
Facilitating peer-to-peer support:
*   **Q&A Forum:** Users can post, edit, and answer questions.
*   **User Profiles:** Manage personal details, activity history, and account settings.
*   **Security:** Includes standard registration, login, and account management (including blocked user status).

### ⚙️ Administration Panel (Admin Only)
Tools for site administrators to manage content and users:
*   **Content Management:** Full CRUD operations for Languages, Programs, Lessons, and Tests.
*   **User Governance:** Manage user accounts, including role assignment (admin/user) and suspension/unblocking.
*   **Analytics:** View and search system data and user activity logs.

## 🛠️ Tech Stack
The project uses a modern, robust stack for separation of concerns:

*   **Backend:** PHP 8.1+, Laravel 10
*   **Frontend:** Vue 3, Bootstrap 5, Vite (Client-side logic)
*   **Styling:** Sass
*   **Database:** MySQL
*   **Tools:** TinyMCE (Rich Text), Laravel Sanctum (API Authentication), Axios (HTTP Client), PHPUnit (Testing), Docker (Deployment).

## Quick Start (Docker)

This is the recommended way to run the project locally.

### Prerequisites

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (Docker Compose included)

### Run

1. **Clone the repository**
   ```bash
   git clone <your-repository-url>
   cd "Educational IT portal for programming languages"
   ```

2. **Start the project**
   ```bash
   docker compose up --build
   ```

   On the first run, the container will automatically:
   - create `.env` (if missing)
   - install Composer and npm dependencies
   - build frontend assets
   - generate the app key (if needed)
   - wait for MySQL
   - import `educational_it_portal.sql` (if present and the database is empty)
   - run database migrations
   - start the Laravel server

   > To load the original project data, keep `educational_it_portal.sql` in the project root before the first run. The import happens only when the `users` table does not exist yet, so it will not overwrite existing data. To reset the database and re-import the dump, use `docker compose down -v` first.

3. **Open the app**

   http://localhost:8000

### Useful Docker commands

```bash
# Stop containers
docker compose down

# Stop containers and remove the database volume
docker compose down -v

# Run artisan commands
docker compose exec app php artisan tinker
```

## Manual Setup (without Docker)

### Prerequisites

- PHP 8.1 or newer
- Composer
- Node.js and npm
- MySQL (or another database supported by Laravel)

### Installation

1. **Install PHP dependencies**
   ```bash
   composer install
   ```

2. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

3. **Create environment file**
   ```bash
   cp .env.example .env
   ```
   On Windows PowerShell:
   ```powershell
   Copy-Item .env.example .env
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Configure the database**

   Update the database settings in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=educational_it_portal
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Create the database in MySQL before running migrations.

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Create the storage symlink (recommended)**
   ```bash
   php artisan storage:link
   ```

8. **Build frontend assets**

   For development:
   ```bash
   npm run dev
   ```

   For production build:
   ```bash
   npm run build
   ```

9. **Start the application**
   ```bash
   php artisan serve
   ```

   The app will be available at `http://localhost:8000` by default.

## Usage

- Visit the home page to browse available programming languages and portal statistics.
- Register an account to access profile features, take tests, and participate in Q&A.
- Open a programming language to view its programs and lessons.
- Open a lesson to read content and complete its test (if available).
- Use the **Questions** section to ask questions and view/share answers.

### Admin access

Administrative routes are protected by authentication and admin middleware (`/admin`).  
To grant admin access, set the user's `admin` field to `1` in the `users` table.

Example (with Docker):
```bash
docker compose exec app php artisan tinker
```

```php
App\Models\User::where('email', 'your@email.com')->update(['admin' => 1]);
```

The provided `educational_it_portal.sql` dump already contains an admin account (`login: maks`, `email: maksimrosoha6@gmail.com`). If you don't know its password, you can reset it via tinker:

```php
App\Models\User::where('login', 'maks')->update(['password' => bcrypt('newpassword')]);
```

## Project Structure (high level)

```text
app/
  Http/Controllers/      # Application controllers (auth, admin, lessons, tests, Q&A, etc.)
  Http/Requests/         # Form request validation classes
  Models/                # Eloquent models
  config/                  # Laravel configuration
  database/
    migrations/            # Database schema migrations
    seeders/               # Database seeders
docker/                  # Docker entrypoint script
public/                  # Public entry point and assets
resources/
  js/                    # Frontend JS / Vue entry
  sass/                  # Styles
  views/                 # Blade templates
  routes/
  web.php                # Web routes
Dockerfile               # PHP/Node app container
docker-compose.yml       # App + MySQL services
```

## Running Tests

```bash
php artisan test
```

or

```bash
./vendor/bin/phpunit
```

With Docker:

```bash
docker compose exec app php artisan test
```

## Notes

- The interface and seeded/dumped content are in English (`locale` is set to `en` in `config/app.php`).
- The footer contains only the copyright notice; personal contact details and social links are not included.
- The Docker setup is intended for local development and uses `php artisan serve` inside the container.
- Uploaded images (avatars/content) are stored under `public/storage/images/...` in the current implementation.
- Review and adapt security, validation, and deployment settings before production use.

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

You are free to use, modify, and distribute this project. Please keep the copyright notice and include attribution to the original author: **Maksym Rosokha**.