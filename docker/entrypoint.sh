#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ]; then
  cp .env.example .env
fi

# Ensure required env vars have sensible defaults for Docker
export DB_CONNECTION=${DB_CONNECTION:-mysql}
export DB_HOST=${DB_HOST:-db}
export DB_PORT=${DB_PORT:-3306}
export DB_DATABASE=${DB_DATABASE:-educational_it_portal}
export DB_USERNAME=${DB_USERNAME:-laravel}
export DB_PASSWORD=${DB_PASSWORD:-secret}
export APP_URL=${APP_URL:-http://localhost:8000}

# Update .env with Docker DB settings
sed -i "s|^APP_TIMEZONE=.*|APP_TIMEZONE=Europe/Kyiv|g" .env || true
if ! grep -q "^APP_TIMEZONE=" .env; then
  printf '\nAPP_TIMEZONE=Europe/Kyiv\n' >> .env
fi
sed -i "s|^DB_CONNECTION=.*|DB_CONNECTION=${DB_CONNECTION}|g" .env || true
sed -i "s|^DB_HOST=.*|DB_HOST=${DB_HOST}|g" .env || true
sed -i "s|^DB_PORT=.*|DB_PORT=${DB_PORT}|g" .env || true
sed -i "s|^DB_DATABASE=.*|DB_DATABASE=${DB_DATABASE}|g" .env || true
sed -i "s|^DB_USERNAME=.*|DB_USERNAME=${DB_USERNAME}|g" .env || true
sed -i "s|^DB_PASSWORD=.*|DB_PASSWORD=${DB_PASSWORD}|g" .env || true
sed -i "s|^APP_URL=.*|APP_URL=${APP_URL}|g" .env || true

if [ ! -f vendor/autoload.php ]; then
  composer install --no-interaction --prefer-dist --optimize-autoloader
fi

if [ ! -f public/mix-manifest.json ] && [ ! -f public/js/app.js ]; then
  if [ ! -d node_modules ]; then
    npm install
  fi
  npx mix --production
fi

if ! grep -q "^APP_KEY=base64:" .env; then
  php artisan key:generate --force
fi

echo "Waiting for database..."
until php -r "try { new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE'), getenv('DB_USERNAME'), getenv('DB_PASSWORD')); echo 'ok'; } catch (Exception \$e) { exit(1); }" >/dev/null 2>&1; do
  sleep 2
done

# Recreate storage symlink (important for Docker bind mounts / existing empty public/storage dir)
if [ ! -L public/storage ]; then
  if [ -d public/storage ] && [ -z "$(ls -A public/storage 2>/dev/null)" ]; then
    rmdir public/storage 2>/dev/null || rm -rf public/storage
  elif [ -d public/storage ]; then
    rm -rf public/storage
  fi
  php artisan storage:link || true
fi

# Optional: import existing SQL dump (when DB is empty)
if [ "${DB_IMPORT_SQL:-false}" = "true" ]; then
  SQL_FILE="${DB_IMPORT_SQL_FILE:-educational_it_portal.sql}"
  if [ -f "$SQL_FILE" ]; then
    export MYSQL_PWD="$DB_PASSWORD"
    USERS_TABLE_EXISTS=$(mysql -h "$DB_HOST" -P "$DB_PORT" -u"$DB_USERNAME" -Nse "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='${DB_DATABASE}' AND table_name='users';" 2>/dev/null || echo 0)
    if [ "${USERS_TABLE_EXISTS:-0}" = "0" ]; then
      echo "Importing SQL dump: $SQL_FILE"
      mysql -h "$DB_HOST" -P "$DB_PORT" -u"$DB_USERNAME" "$DB_DATABASE" < "$SQL_FILE"
    else
      echo "Database already initialized; skipping SQL import"
    fi
  else
    echo "SQL dump not found: $SQL_FILE (skipping import)"
  fi
fi

php artisan migrate --force

# Optional: seed demo data only when DB is empty (safe by default for local Docker setup)
if [ "${DB_SEED:-false}" = "true" ]; then
  USER_COUNT=$(php artisan tinker --execute='echo \\App\\Models\\User::count();' 2>/dev/null | tr -dc '0-9' || echo 0)
  if [ "${USER_COUNT:-0}" = "0" ]; then
    echo "Seeding demo data..."
    php artisan db:seed --class=Database\\Seeders\\DatabaseSeeder --force || true
    php artisan db:seed --class=Database\\Seeders\\ProgrammingLanguageSeeder --force || true
    php artisan db:seed --class=Database\\Seeders\\ProgramInProgrammingLanguageSeeder --force || true
    php artisan db:seed --class=Database\\Seeders\\LessonSeeder --force || true
    php artisan db:seed --class=Database\\Seeders\\QuestionSeeder --force || true
    php artisan db:seed --class=Database\\Seeders\\AnswerSeeder --force || true

    # Seeders create random records but no image files; assign existing demo images when available.
    php artisan tinker --execute='
      $langImages = collect(\Illuminate\Support\Facades\File::files(storage_path("app/public/images/programmingLanguages/logos")))->map(fn($f)=>$f->getFilename())->values();
      if ($langImages->isNotEmpty()) { foreach (\App\Models\ProgrammingLanguage::all() as $i=>$lang) { $lang->logo = $langImages[$i % $langImages->count()]; $lang->save(); } }
      $progImages = collect(\Illuminate\Support\Facades\File::files(storage_path("app/public/images/programsInProgrammingLanguages/images")))->map(fn($f)=>$f->getFilename())->values();
      if ($progImages->isNotEmpty()) { foreach (\App\Models\ProgramInProgrammingLanguage::all() as $i=>$p) { $p->image = $progImages[$i % $progImages->count()]; $p->save(); } }
      echo "seed-images-ok";
    ' >/dev/null 2>&1 || true
  fi
fi

exec php artisan serve --host=0.0.0.0 --port=8000
