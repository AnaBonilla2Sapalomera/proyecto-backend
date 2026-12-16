<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Models;

/**
 * Consulta i modifica els articles de la base de dades.
 */
class ArticleModel
{
    /**
     * @param \PDO $connection connexió amb la base de dades
     */
    public function __construct(private \PDO $connection) {}

    /**
     * Obtenir els articles paginats.
     *
     * @param int $page     número de pàgina que es vol consultar
     * @param int $pageSize articles per pàgina
     *
     * @return array<object> articles de la pàgina actual
     */
    public function getPaginated(
        int $page,
        int $pageSize,
        string $sortColumn,
        string $sortDirection,
        string $search = '',
    ): array {
        $allowedColumns = ['created_at', 'title'];
        $allowedDirections = ['ASC', 'DESC'];

        if (!in_array($sortColumn, $allowedColumns, true)) {
            throw new \InvalidArgumentException('Invalid sort column.');
        }

        $sortDirection = strtoupper($sortDirection);

        if (!in_array($sortDirection, $allowedDirections, true)) {
            throw new \InvalidArgumentException('Invalid sort direction.');
        }

        if ($page < 1 || $pageSize < 1 || $pageSize > 100) {
            throw new \InvalidArgumentException('Invalid pagination parameters.');
        }

        $offset = ($page - 1) * $pageSize;

        $sql = "
            SELECT id, user_id, title, content, image
            FROM articles
            WHERE (:search_raw = '' OR title LIKE :search OR content LIKE :search)
            ORDER BY $sortColumn $sortDirection, id $sortDirection
            LIMIT :limit OFFSET :offset
        ";

        $statement = $this->connection->prepare($sql);
        $statement->bindValue(':limit', $pageSize, \PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $statement->bindValue(':search_raw', $search);
        $statement->bindValue(':search', '%' . $search . '%');
        $statement->execute();

        return $statement->fetchAll();
    }

    /**
     * Comprovar si hi ha articles en una pàgina.
     *
     * @param int $page     número de pàgina que es vol consultar
     * @param int $pageSize articles per pàgina
     *
     * @return bool si hi ha aquesta pàgina
     */
    public function pageHasItems(int $page, int $pageSize, string $search = ''): bool
    {
        $offset = ($page - 1) * $pageSize;

        $sql = "
            SELECT id
            FROM articles
            WHERE (:search_raw = '' OR title LIKE :search OR content LIKE :search)
            ORDER BY id DESC
            LIMIT 1 OFFSET :offset
        ";

        $statement = $this->connection->prepare($sql);
        $statement->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $statement->bindValue(':search_raw', $search);
        $statement->bindValue(':search', '%' . $search . '%');
        $statement->execute();

        return $statement->fetch() !== false;
    }

    /**
     * Obtenir un article.
     *
     * @param int $id identificador de l'article
     *
     * @return object|null L'article o false
     */
    public function getById(int $id): ?object
    {
        $sql = '
            SELECT id, user_id, title, content, image
            FROM articles
            WHERE id = :id
        ';

        $statement = $this->connection->prepare($sql);
        $statement->execute([':id' => $id]);

        return $statement->fetch() ?: null;
    }

    /**
     * Crear un article.
     *
     * @param int    $userId  identificador de l'autor
     * @param string $title   títol del article
     * @param string $content contingut del article
     *
     * @return bool si s'ha creat
     */
    public function create(int $userId, string $title, string $content, string $image): bool
    {
        $sql = '
            INSERT INTO articles (user_id, title, content, image)
            VALUES (:user_id, :title, :content, :image)
        ';

        $statement = $this->connection->prepare($sql);

        return $statement->execute([
            ':user_id' => $userId,
            ':title' => $title,
            ':content' => $content,
            ':image' => $image,
        ]);
    }

    /**
     * Actualitzar un article.
     *
     * @param int    $id      id del article
     * @param int    $userId  identificador de l'autor de l'article
     * @param string $title   títol del article
     * @param string $content contingut del article
     *
     * @return bool si s'ha actualitzat
     */
    public function update(
        int $id,
        int $userId,
        string $title,
        string $content,
    ): bool {
        $sql = '
            UPDATE articles
            SET title = :title,
                content = :content
            WHERE id = :id AND user_id = :user_id
        ';

        $statement = $this->connection->prepare($sql);

        return $statement->execute([
            ':id' => $id,
            ':user_id' => $userId,
            ':title' => $title,
            ':content' => $content,
        ]);
    }

    /**
     * Eliminar un article.
     *
     * @param int $id     id del article
     * @param int $userId id de l'usuari
     *
     * @return bool si s'ha eliminat
     */
    public function delete(int $id, int $userId): bool
    {
        $sql = '
            DELETE FROM articles
            WHERE id = :id AND user_id = :user_id
        ';

        $statement = $this->connection->prepare($sql);

        return $statement->execute([':id' => $id, ':user_id' => $userId]);
    }
}
