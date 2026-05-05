<?php
/**
 * FitManager — Connexion base de données (Singleton PDO)
 * Fichier : Core/Database.php
 * Rôle    : Fournir une instance PDO unique et sécurisée à toute l'application
 */

class Database
{
    /** @var Database|null Instance unique (pattern Singleton) */
    private static ?Database $instance = null;

    /** @var PDO Objet PDO partagé */
    private PDO $pdo;

    /**
     * Constructeur privé — connexion PDO avec options de sécurité
     * @throws RuntimeException Si la connexion échoue
     */
    private function __construct()
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // Lève des exceptions PDOException
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // Retour en tableau associatif
            PDO::ATTR_EMULATE_PREPARES   => false,                     // Requêtes préparées natives MySQL
            PDO::MYSQL_ATTR_FOUND_ROWS   => true,                     // Compte les lignes trouvées (utile pour UPDATE)
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Journalise l'erreur sans exposer les credentials
            error_log('[' . date('Y-m-d H:i:s') . '] FATAL DB : ' . $e->getMessage() . PHP_EOL, 3, LOG_PATH);
            // Message générique pour l'utilisateur
            throw new RuntimeException('Impossible de se connecter à la base de données. Contactez l\'administrateur.');
        }
    }

    /**
     * Retourne l'instance unique de Database (crée si inexistante)
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Expose l'objet PDO pour les Models
     */
    public function getPdo(): PDO
    {
        return $this->pdo;
    }

    /**
     * Exécute une requête préparée avec ses paramètres
     * Centralise les try/catch pour éviter la répétition dans les Models
     *
     * @param string $sql    Requête SQL avec marqueurs :param
     * @param array  $params Tableau associatif des paramètres
     * @return PDOStatement
     * @throws RuntimeException En cas d'erreur SQL
     */
    public function query(string $sql, array $params = []): PDOStatement
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log('[' . date('Y-m-d H:i:s') . '] SQL ERROR : ' . $e->getMessage()
                . ' | SQL : ' . $sql . PHP_EOL, 3, LOG_PATH);
            throw new RuntimeException('Erreur lors de l\'exécution de la requête.');
        }
    }

    /** Interdit la copie de l'instance Singleton */
    private function __clone() {}
}
