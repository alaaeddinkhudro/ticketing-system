<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for database operations. This is
    | the connection which will be utilized unless another connection
    | is explicitly specified when you execute a query / statement.
    |
    */

    'default' => env('DB_CONNECTION', 'master'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Below are all of the database connections defined for your application.
    | An example configuration is provided for each database system which
    | is supported by Laravel. You're free to add / remove connections.
    |
    */

    'connections' => [

        'master' => [
            'driver' => 'mysql',
            'host' => env('MASTER_DB_HOST', '127.0.0.1'),
            'port' => env('MASTER_DB_PORT', '3306'),
            'database' => env('MASTER_DB_DATABASE', 'laravel'),
            'username' => env('MASTER_DB_USERNAME', 'root'),
            'password' => env('MASTER_DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => env('MASTER_DB_PREFIX', ''),
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
        ],

        // Department-specific database connections
        'technical_db' => [
            'driver' => 'mysql',
            'host' => env('TECHNICAL_DB_HOST', '127.0.0.1'),
            'port' => env('TECHNICAL_DB_PORT', '3306'),
            'database' => env('TECHNICAL_DB_DATABASE', 'technical_db'),
            'username' => env('TECHNICAL_DB_USERNAME', 'root'),
            'password' => env('TECHNICAL_DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => env('TECHNICAL_DB_PREFIX', 'ticketing_system_'),
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
        ],

        'account_db' => [
            'driver' => 'mysql',
            'host' => env('ACCOUNT_DB_HOST', '127.0.0.1'),
            'port' => env('ACCOUNT_DB_PORT', '3306'),
            'database' => env('ACCOUNT_DB_DATABASE', 'account_db'),
            'username' => env('ACCOUNT_DB_USERNAME', 'root'),
            'password' => env('ACCOUNT_DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => env('ACCOUNT_DB_PREFIX', 'ticketing_system_'),
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
        ],

        'product_db' => [
            'driver' => 'mysql',
            'host' => env('PRODUCT_DB_HOST', '127.0.0.1'),
            'port' => env('PRODUCT_DB_PORT', '3306'),
            'database' => env('PRODUCT_DB_DATABASE', 'product_db'),
            'username' => env('PRODUCT_DB_USERNAME', 'root'),
            'password' => env('PRODUCT_DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => env('PRODUCT_DB_PREFIX', 'ticketing_system_'),
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
        ],

        'general_db' => [
            'driver' => 'mysql',
            'host' => env('GENERAL_DB_HOST', '127.0.0.1'),
            'port' => env('GENERAL_DB_PORT', '3306'),
            'database' => env('GENERAL_DB_DATABASE', 'general_db'),
            'username' => env('GENERAL_DB_USERNAME', 'root'),
            'password' => env('GENERAL_DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => env('GENERAL_DB_PREFIX', 'ticketing_system_'),
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
        ],

        'feedback_db' => [
            'driver' => 'mysql',
            'host' => env('FEEDBACK_DB_HOST', '127.0.0.1'),
            'port' => env('FEEDBACK_DB_PORT', '3306'),
            'database' => env('FEEDBACK_DB_DATABASE', 'feedback_db'),
            'username' => env('FEEDBACK_DB_USERNAME', 'root'),
            'password' => env('FEEDBACK_DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => env('FEEDBACK_DB_PREFIX', 'ticketing_system_'),
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run on the database.
    |
    */

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer body of commands than a typical key-value system
    | such as Memcached. You may define your connection settings here.
    |
    */

    'redis' => [

        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug((string) env('APP_NAME', 'laravel')).'-database-'),
            'persistent' => env('REDIS_PERSISTENT', false),
        ],

        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
            'max_retries' => env('REDIS_MAX_RETRIES', 3),
            'backoff_algorithm' => env('REDIS_BACKOFF_ALGORITHM', 'decorrelated_jitter'),
            'backoff_base' => env('REDIS_BACKOFF_BASE', 100),
            'backoff_cap' => env('REDIS_BACKOFF_CAP', 1000),
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
            'max_retries' => env('REDIS_MAX_RETRIES', 3),
            'backoff_algorithm' => env('REDIS_BACKOFF_ALGORITHM', 'decorrelated_jitter'),
            'backoff_base' => env('REDIS_BACKOFF_BASE', 100),
            'backoff_cap' => env('REDIS_BACKOFF_CAP', 1000),
        ],

    ],

];
