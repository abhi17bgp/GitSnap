# Database Viewer Instructions

## Overview
The Database Viewer is a simple tool that allows you to view the structure and contents of your GitHub Visualizer database. It provides an easy way to inspect your database tables, their schemas, and the data they contain.

## How to Use

### Starting the Database Viewer

There are two ways to access the Database Viewer:

#### Method 1: Using PHP's Built-in Server
1. Open a terminal or command prompt
2. Navigate to your project directory
3. Run the following command:
   ```
   php -S localhost:8000 view_db.php
   ```
4. Open your web browser and go to: http://localhost:8000

#### Method 2: Using XAMPP/WAMP/MAMP
1. Make sure your web server (Apache) is running
2. Place the project in your web server's document root (e.g., htdocs for XAMPP)
3. Open your web browser and navigate to:
   ```
   http://localhost/nielit_ka_project/view_db.php
   ```

### Using the Database Viewer

1. **Connection Information**: At the top of the page, you'll see information about your database connection, including the database name and host.

2. **Table List**: Below the connection information, you'll see a list of all tables in your database. Click on any table name to view its details.

3. **Table Structure**: For each table, you can view its structure, including column names, data types, and other attributes.

4. **Table Data**: Below the table structure, you'll see the actual data stored in the table (limited to 100 rows for performance reasons).

## Database Configuration

The Database Viewer uses the same configuration as your main application, which is defined in `api/config.php`. The current configuration is:

- **Host**: 127.0.0.1
- **Port**: 3307
- **User**: root
- **Password**: (empty)
- **Database**: github_visualizer

If you need to change these settings, edit the `api/config.php` file.

## Troubleshooting

If you encounter any issues with the Database Viewer:

1. **Connection Errors**: Make sure your MySQL server is running and accessible with the credentials specified in `api/config.php`.

2. **No Tables Shown**: Ensure that the database has been properly initialized. You can run `setup.php` to initialize the database.

3. **PHP Errors**: Check your web server's error logs for any PHP-related errors.

## Security Note

The Database Viewer provides direct access to your database contents. For security reasons:

- Do not deploy this tool in a production environment
- Use it only for development and debugging purposes
- Remove or restrict access to `view_db.php` when not needed