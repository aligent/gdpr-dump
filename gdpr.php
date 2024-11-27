<?php

require '/app/./vendor/autoload.php';
use Symfony\Component\Yaml\Yaml;

// Retrieve and decode MAGENTO_CLOUD_RELATIONSHIPS
$relationshipsEncoded = $_ENV['MAGENTO_CLOUD_RELATIONSHIPS'] ?? null;

if (!$relationshipsEncoded) {
    die("MAGENTO_CLOUD_RELATIONSHIPS environment variable is not set.\n");
}

$relationships = json_decode(base64_decode($relationshipsEncoded), true);

// Check for the 'database' service
switch (true) {
    case !isset($relationships['database']['0']):
        die("Database relationship not found in MAGENTO_CLOUD_RELATIONSHIPS.\n");
    case !isset($relationships['database']['0']['host']):
        die("Database host not found in MAGENTO_CLOUD_RELATIONSHIPS.\n");
    case !isset($relationships['database']['0']['username']):
        die("Database username not found in MAGENTO_CLOUD_RELATIONSHIPS.\n");
    case !isset($relationships['database']['0']['password']):
        die("Database password not found in MAGENTO_CLOUD_RELATIONSHIPS.\n");
    case !isset($relationships['database']['0']['path']):
        die("Database name not found in MAGENTO_CLOUD_RELATIONSHIPS.\n");
}

$dbConfig = $relationships['database']['0'];

// Extract credentials
$host = $dbConfig['host'];
$user = $dbConfig['username'];
$password = $dbConfig['password'];
$dbName = $dbConfig['path'];

$data = [
    'extends' => [
        // 'custom_tables.yml', /// uncomment if configuration for custom_tables.yml is filled 
        'magento2'
    ],
    'version' => '<replace-with-magento2-version>',
    'database' => [
        'host' => $host,
        'user' => $user,
        'password' => $password,
        'name' => $dbName,
    ],
];

$yamlFile = '/app/app/etc/gdpr_config.yml';

file_put_contents($yamlFile, Yaml::dump($data, 4, 4));