# My Portfolio

A professional portfolio website built with [Laravel](https://laravel.com).

## Local Development Setup

Follow these steps to set up the project locally on your machine.

### Prerequisites

Ensure you have the following installed on your system:
- [PHP](https://www.php.net/) (8.2 or higher)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) and NPM

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd My-Portfolio
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Environment Configuration**
   Copy the example environment file and configure it:
   ```bash
   cp .env.example .env
   ```
   Generate the application key:
   ```bash
   php artisan key:generate
   ```

5. **Database Setup**
   By default, the project uses SQLite. You can create the database file and run migrations:
   ```bash
   # Create SQLite database file (if it doesn't exist)
   touch database/database.sqlite
   
   # Run migrations
   php artisan migrate
   ```
   *Note: If you prefer MySQL or another database, update the `DB_CONNECTION` and related settings in your `.env` file.*

### Running the Application

1. **Start the development server**
   ```bash
   php artisan serve
   ```
   The application will be available at [http://localhost:8000](http://localhost:8000).

2. **Compile assets (in a separate terminal)**
   ```bash
   npm run dev
   ```

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
