<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Models;

/**
 * Consulta i modifica els usuaris de la base de dades.
 */
class UserModel
{
    /**
     * @param \PDO $connection connexió amb la base de dades
     */
    public function __construct(private \PDO $connection) {}

    /**
     * Cerca tots els usuaris de la base de dades.
     *
     * @return array<int, array<string, mixed>> llista de tots els usuaris
     */
    public function findAll(): array
    {
        $sql = '
            SELECT id, username, email, is_admin, created_at
            FROM users
        ';

        $stmt = $this->connection->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Comprova si el nom o el correu ja estan registrats.
     *
     * @param string $username nom d'usuari que es vol comprovar
     * @param string $email    correu electrònic que es vol comprovar
     *
     * @return bool indica si algun dels dos valors ja existeix
     */
    public function exists(string $username, string $email): bool
    {
        $sql = '
            SELECT id
            FROM users
            WHERE username = :username OR email = :email
        ';

        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            'username' => $username,
            'email' => $email,
        ]);

        return $stmt->fetch() !== false;
    }

    /**
     * Crea un usuari amb la contrasenya xifrada.
     *
     * @param string $username nom del nou usuari
     * @param string $email    correu electrònic del nou usuari
     * @param string $password contrasenya xifrada que es desa al compte
     * @param bool   $isAdmin  si l'usuari es administrador
     *
     * @return bool indica si s'ha creat
     */
    public function create(
        string $username,
        string $email,
        string $password,
        bool $isAdmin,
    ): bool {
        $sql = '
            INSERT INTO users (username, email, password, is_admin)
            VALUES (:username, :email, :password, :is_admin)
        ';

        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(':username', $username, \PDO::PARAM_STR);
        $stmt->bindValue(':email', $email, \PDO::PARAM_STR);
        $stmt->bindValue(':password', $password, \PDO::PARAM_STR);
        $stmt->bindValue(':is_admin', $isAdmin, \PDO::PARAM_BOOL);

        return $stmt->execute();
    }

    /**
     * Cerca un usuari per adreça electrònica.
     *
     * @param string $email correu electrònic que es vol cercar
     *
     * @return array<string, mixed>|null dades de l'usuari
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->connection->prepare(
            'SELECT id, username, email, password, is_admin FROM users WHERE email = :email',
        );
        $stmt->execute(['email' => $email]);

        return $stmt->fetch() ?: null;
    }

    /**
     * Cerca les dades editables d'un usuari pel seu identificador.
     *
     * @return array<string, mixed>|null dades bàsiques de l'usuari
     */
    public function findById(int $userId): ?array
    {
        $stmt = $this->connection->prepare(
            'SELECT id, username, email, is_admin FROM users WHERE id = :id',
        );
        $stmt->execute(['id' => $userId]);

        return $stmt->fetch() ?: null;
    }

    /** Comprova si un altre usuari ja utilitza el nom o el correu indicats. */
    public function existsForAnotherUser(int $userId, string $username, string $email): bool
    {
        $stmt = $this->connection->prepare(
            'SELECT id FROM users WHERE (username = :username OR email = :email) AND id <> :id',
        );
        $stmt->execute([
            'username' => $username,
            'email' => $email,
            'id' => $userId,
        ]);

        return $stmt->fetch() !== false;
    }

    /** Desa el nom i el correu d'un usuari. */
    public function updateProfile(int $userId, string $username, string $email): bool
    {
        $stmt = $this->connection->prepare(
            'UPDATE users SET username = :username, email = :email WHERE id = :id',
        );

        return $stmt->execute([
            'username' => $username,
            'email' => $email,
            'id' => $userId,
        ]);
    }

    /**
     * Desa el token de recuperació i elimina els tokens anteriors.
     *
     * @param int    $userId    identificador de l'usuari
     * @param string $tokenHash hash del token de recuperació
     * @param string $expiresAt data i hora de caducitat del token
     */
    public function storePasswordResetToken(int $userId, string $tokenHash, string $expiresAt): void
    {
        $this->connection->beginTransaction();
        try {
            $delete = $this->connection->prepare(
                'DELETE FROM password_resets WHERE user_id = :user_id',
            );
            $delete->execute(['user_id' => $userId]);

            $insert = $this->connection->prepare(
                'INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (:user_id, :token_hash, :expires_at)',
            );
            $insert->execute([
                'user_id' => $userId,
                'token_hash' => $tokenHash,
                'expires_at' => $expiresAt,
            ]);
            $this->connection->commit();
        } catch (\PDOException $exception) {
            $this->connection->rollBack();
            throw $exception;
        }
    }

    /**
     * Canvia la contrasenya si el token encara és vàlid.
     *
     * @param string $tokenHash    hash del token rebut
     * @param string $passwordHash nova contrasenya xifrada
     *
     * @return bool indica si s'ha actualitzat la contrasenya
     */
    public function resetPassword(string $tokenHash, string $passwordHash): bool
    {
        $this->connection->beginTransaction();
        try {
            $find = $this->connection->prepare(
                'SELECT user_id FROM password_resets WHERE token_hash = :token_hash AND expires_at > UTC_TIMESTAMP() FOR UPDATE',
            );
            $find->execute(['token_hash' => $tokenHash]);
            $reset = $find->fetch();
            if (!$reset) {
                $this->connection->commit();

                return false;
            }

            $update = $this->connection->prepare(
                'UPDATE users SET password = :password WHERE id = :user_id',
            );
            $update->execute([
                'password' => $passwordHash,
                'user_id' => $reset['user_id'],
            ]);
            $delete = $this->connection->prepare(
                'DELETE FROM password_resets WHERE user_id = :user_id',
            );
            $delete->execute(['user_id' => $reset['user_id']]);
            $this->connection->commit();

            return true;
        } catch (\PDOException $exception) {
            $this->connection->rollBack();
            throw $exception;
        }
    }

    /**
     * Canvia la contrasenya si el token encara és vàlid.
     *
     * @param int $userId l'id de l'usuari a eliminar
     *
     * @return bool indica si s'ha eliminat l'usuari
     */
    public function deleteUser(int $userId): bool
    {
        $stmt = $this->connection->prepare(
            'DELETE FROM users WHERE id = :user_id',
        );

        return $stmt->execute([
            'user_id' => $userId,
        ]);
    }
}
