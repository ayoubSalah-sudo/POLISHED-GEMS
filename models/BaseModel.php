<?php

// Classe de base Model
class Model
{
    protected static $db;

    public function __construct()
    {
        if (!self::$db) {
            // Configuration de la base de données
            $host = 'localhost';
            $dbname = 'university_portal';
            $user = 'root';
            $password = '';
            
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=utf8mb4',
                $host,
                $dbname
            );

            self::$db = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
    }

    protected function db(): PDO
    {
        return self::$db;
    }
}

