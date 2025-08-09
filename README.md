## 🚀 Quick Start Guide

## ✨ The work has been done

-   Secure authentication using Passport (API tokens)
-   Register with mobile, email, username, and password
-   Login with mobile number and password
-   Get posts data via API
-   Admin panel (AdminLTE) for full control (users, posts, authorizations)
-   Create posts (title, description up to 2KB, phone)
-   See a paginated, recent-first list of posts (description preview up to 512 chars)
-   Database migrations, seeders, and factories included
-   Real-time notifications for admins when new posts are added
-   Daily midnight email report for new posts and users
-   Clean code: SOLID principles and design patterns

## Additional Notes
Folder(db-dump)->Sql
Folder(postman)->Api

### 1. Requirements

Before you begin, make sure you have:

-   PHP >= 8.1
-   Composer
-   MySQL (or any compatible database)
-   Node.js & npm (for frontend magic)
-   Laravel 10+
-   Auth UI (for authentication scaffolding)



### 2. Installation Steps

Just follow these steps and you'll be up and running in no time:

1. **Clone the repository**

    ```bash
    git clone <repository-url>
    cd Task-Posts
    ```

2. **Install PHP dependencies**

    ```bash
    composer install
    ```

3. **Install Node dependencies**

    ```bash
    npm install
    ```

4. **Copy and configure your environment**

    ```bash
    cp .env.example .env
    ```

    Open `.env` and fill in your database and other settings.

5. **Generate your app key**

    ```bash
    php artisan key:generate
    ```

6. **Run migrations**

    ```bash
    php artisan migrate
    ```

7. **(Optional) Seed the database with sample data**

    ```bash
    php artisan db:seed
    ```

8. **Build frontend assets**

    ```bash
    npm run dev
    ```

    For production:

    ```bash
    npm run build
    ```

9. **Start the development server**
    ```bash
    php artisan serve
    ```
    Visit your app at [http://task-posts.test/](http://task-posts.test/) (or the URL shown in your terminal).

---

## 🚦 Deployment

When you're ready to go live:

-   Set up your server (web, PHP, database, etc.)
-   Make sure `storage` and `bootstrap/cache` are writable
-   Update your `.env` for production
-   Run:

    ```bash
    php artisan migrate:fresh --seed
    composer dumpautoload
    php artisan clear-compiled
    php artisan view:clear
    php artisan cache:clear
    php artisan config:cache
    php artisan route:clear
    php artisan route:cache



    redis-cli
    FLUSHALL
    exit
    composer dumpautload
    ```

---
