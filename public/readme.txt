how to open git file ->

1 -> git clone -> paste the HTTPS of Git
2 -> composer install -> install the composer for that folder 
3-> add this in your .env file ->
DB_CONNECTION=mongodb
DB_HOST=127.0.0.1
DB_PORT=27017
DB_DATABASE=crud_mongodb
DB_USERNAME=
DB_PASSWORD=
4-> add this in your config/database.php ->
'mongodb' => [
    'driver'   => 'mongodb',
    'host'     => env('DB_HOST', '127.0.0.1'),
    'port'     => env('DB_PORT', 27017),
    'database' => env('DB_DATABASE'),
    'username' => env('DB_USERNAME'),
    'password' => env('DB_PASSWORD'),
    'options'  => [
        'database' => env('DB_AUTHENTICATION_DATABASE', 'admin'), // optional
    ],
],
5 -> php artisan serve


install MongoDB ->
version ->  8.2.1 / msi
 
 
mongodb shell -> 
version ->  2.5.9 / msi


create database -> 
use test_db