Running in GitHub Codespaces

If you open this project using GitHub Codespaces, please follow these steps:

Start the server

Run the project and open port 3000 in the browser using the forwarded port.

Set up the database

Open phpMyAdmin from the forwarded port.  
Create a new database named mydb.  
Import the included .sql file into this database.

Configure database connection

Go to:
/assets/config/db.php

Make sure the database credentials match the Codespaces setup:

define('DB_HOST', 'mysql');
define('DB_NAME', 'mydb');
define('DB_USER', 'user');
define('DB_PASS', 'password');

Important note

Each Codespace is a separate environment.  
This means the database is not shared, so the SQL file must be imported manually when opening a new Codespace.

The database configuration above is based on the current development environment. If the project is run in a different environment, the database settings may need to be adjusted accordingly.
