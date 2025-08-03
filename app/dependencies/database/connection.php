<?php

declare(strict_types=1);

namespace App\Dependencies\Database;

use PDO;
use PDOException;
use Psr\Log\LoggerInterface;

class Connection
{
    private array $dbSettings;
    private ?LoggerInterface $logger;

    public function __construct(array $dbSettings, ?LoggerInterface $logger = null)
    {
        $this->dbSettings = $dbSettings;
        $this->logger = $logger;
    }

    public function createPdoConnection(): PDO
    {
        $settings = $this->dbSettings;

        $dsn = "{$settings['driver']}:host={$settings['host']};dbname={$settings['database']};charset={$settings['charset']}";

        $options = $settings['flags'] ?? [];

        try {
            $pdo = new PDO($dsn, $settings['username'], $settings['password'], $options);

            $pdo->query('SELECT 1');

            $this->logger?->info('Conexão PDO estabelecida com sucesso.');

            return $pdo;

        } catch (PDOException $e) {

            $errorMessage = "Erro ao conectar ao banco de dados: " . $e->getMessage();
            $this->logger?->critical($errorMessage, ['exception' => $e]);

            // Lance uma exceção de Runtime para indicar uma falha crítica na conexão
            throw new \RuntimeException("Falha na conexão com o banco de dados. " . $e->getMessage(), 0, $e);
        }
    }
};