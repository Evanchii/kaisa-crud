# Game Review CRUD

A CRUD System for Game Reviews. Featuring Reviews, Comments, User Profiles, and Game Libraries.

## System Requirements

Ensure you have the following installed on your local machine:

*   [PHP](https://www.php.net)
*   [Composer](https://getcomposer.org/)
*   [Node.js](https://nodejs.org) and [npm](https://www.npmjs.com)
*   MySQL

## Features

*   User Profiles
*   Game Libraries
*   Reviews
*   Comments

## Installation

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/evanchii/kaisa-crud
    cd kaisa-crud
    ```

2.  **Install PHP dependencies:**
    ```bash
    composer install
    ```

3.  **Install Node dependencies:**
    ```bash
    npm install
    ```

4.  **Copy the example environment file:**
    ```bash
    cp .env.example .env
    ```

5.  **Configure your `.env` file:**
    *   Set your database credentials and other environment-specific variables.

6.  **Generate an application key:**
    ```bash
    php artisan key:generate
    ```

7.  **Run database migrations:**
    ```bash
    php artisan migrate
    ```

8.  **Link storage directory (if necessary):**
    ```bash
    php artisan storage:link
    ```

## Usage

*   **Start the local development server:**
    ```bash
    php artisan serve
    ```
    Your application will be accessible at [http://127.0.0.1:8000](http://127.0.0.1:8000) (or the address shown in your terminal).

*   **Compile front-end assets:**
    ```bash
    npm run dev
    # or for production
    npm run build
    ```