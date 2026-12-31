<?php

class Database
{
    private PDO $connection;

    public function __construct()
    {
        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            getenv('DB_HOST'),
            getenv('DB_PORT'),
            getenv('DB_NAME')
        );

        try {
            $this->connection = new PDO(
                $dsn,
                getenv('DB_USER'),
                getenv('DB_PASSWORD'),
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

        } catch (PDOException $e) {
            error_log($e->getMessage());
            throw new RuntimeException(
                'Database connection failed.',
                0,
                $e
            );
        }
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }

    public function isConnected() : bool {
        return $this -> connection !== null;
    }
}