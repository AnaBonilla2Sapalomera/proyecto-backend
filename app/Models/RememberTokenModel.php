<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Models;

class RememberTokenModel
{
    /**
     * @param \PDO $connection connexió amb la base de dades
     */
    public function __construct(private \PDO $connection) {}

    /**
     * Crea un remember token per a un usuari.
     *
     * @param int    $userId    id de l'usuari
     * @param string $tokenHash hash del token
     * @param string $expiresAt data d'expiració del token
     *
     * @return bool si s'ha creat correctament
     */
    public function create(int $userId, string $tokenHash, string $expiresAt): bool
    {
        $sql = '
            INSERT INTO remember_tokens (user_id, token_hash, expires_at)
            VALUES (:user_id, :token_hash, :expires_at)
        ';

        $stmt = $this->connection->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId,
            ':token_hash' => $tokenHash,
            ':expires_at' => $expiresAt,
        ]);
    }

    /**
     * Cerca un remember token pel seu hash.
     *
     * @param string $tokenHash hash del token a cercar
     *
     * @return object|null dades del token o null si no existeix
     */
    public function findByHash(string $tokenHash): ?object
    {
        $sql = '
            SELECT user_id, token_hash, expires_at
            FROM remember_tokens
            WHERE token_hash = :token_hash
            AND expires_at > NOW()
            LIMIT 1
        ';

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':token_hash' => $tokenHash,
        ]);

        return $stmt->fetch() ?: null;
    }

    /**
     * Elimina un remember token pel seu hash.
     *
     * @param string $tokenHash hash del token a eliminar
     *
     * @return bool si s'ha executat correctament
     */
    public function deleteByHash(string $tokenHash): bool
    {
        $sql = '
            DELETE FROM remember_tokens
            WHERE token_hash = :token_hash
        ';

        $stmt = $this->connection->prepare($sql);

        return $stmt->execute([
            ':token_hash' => $tokenHash,
        ]);
    }
}
