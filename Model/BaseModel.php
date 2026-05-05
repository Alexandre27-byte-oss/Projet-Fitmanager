<?php
/**
 * FitManager — Modèle de base (classe abstraite)
 * Fichier : Model/BaseModel.php
 * Rôle    : Fournir l'accès PDO et des méthodes utilitaires communes à tous les modèles
 */

abstract class BaseModel
{
    /** @var PDO Instance PDO partagée via le Singleton Database */
    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getPdo();
    }

    /**
     * Calcule le nombre total de pages pour une pagination
     * @param int $totalRows Nombre total de lignes
     * @param int $perPage   Nombre d'éléments par page
     * @return int Nombre de pages
     */
    protected function totalPages(int $totalRows, int $perPage = PER_PAGE): int
    {
        return (int) ceil($totalRows / $perPage);
    }

    /**
     * Calcule l'offset SQL pour une page donnée
     * @param int $page    Page courante (commence à 1)
     * @param int $perPage Nombre d'éléments par page
     * @return int Offset
     */
    protected function offset(int $page, int $perPage = PER_PAGE): int
    {
        return ($page - 1) * $perPage;
    }

    /**
     * Retourne le dernier ID inséré
     */
    protected function lastInsertId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }
}
