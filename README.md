# Translation Management API

This is a RESTful API built with Laravel for managing translation keys and their content. It supports CRUD operations for translations and includes an endpoint to export a large dataset of translations for a specific language.

## Technologies Used

* **Laravel**: The PHP framework for building the API.
* **Laravel Sanctum**: Used for API token-based authentication.
* **PHPUnit**: For running automated tests to ensure API functionality.
* **MySQL**: The database used for storing translations.

## Prerequisites

Before running the project, ensure you have the following installed on your system:

* PHP >= 8.1
* Composer
* A database (e.g., SQLite, MySQL)

## Installation

Follow these steps to set up the project locally:

1.  **Clone the repository:**
    ```bash
    git clone [your-repository-url]
    cd [your-project-name]
    ```

2.  **Install PHP dependencies:**
    ```bash
    composer install
    ```

3.  **Set up the environment file:**
    ```bash
    cp .env.example .env
    ```
    Configure your `.env` file with your database credentials. For SQLite, you can simply uncomment the SQLite options.

4.  **Generate a key and run migrations:**
    ```bash
    php artisan key:generate
    php artisan migrate
    ```

## API Endpoints

The API is secured using Sanctum. You will need a valid authentication token to access these endpoints.

| Endpoint                               | HTTP Method | Description                                                                         |
| -------------------------------------- | ----------- | ----------------------------------------------------------------------------------- |
| `/api/translations/{id}`               | `DELETE`    | Deletes a specific translation.                                                     |
| `/api/translations/export/{locale}`    | `GET`       | Exports all translations for a given language code (`{locale}`) as a JSON object.     |

**Note:** The export endpoint is optimized for performance and uses a cursor to handle large datasets efficiently.

## Running Tests

To run the automated tests for the API, execute the following command in your terminal:

```bash
./vendor/bin/phpunit
