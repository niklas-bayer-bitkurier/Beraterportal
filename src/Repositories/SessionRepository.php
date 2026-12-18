<?php

namespace Beraterportal\Repositories;

use Framework\Models\Sessions\Session;
use Framework\Models\Sessions\SessionTokenHashProvider;
use Framework\Models\Users\User;
use PDO;
use PDOException;

readonly class SessionRepository extends \Framework\Repositories\SessionRepository
{
    public function findByTokenHash(SessionTokenHashProvider|string $tokenHash): ?Session
    {
        if ($tokenHash instanceof SessionTokenHashProvider)
            $tokenHash = $tokenHash->tokenHash;

        try {
            $stmt = $this->pdo->prepare('
                SELECT
                    beraterportal_auth_token.user_id,
                    user.name AS user_name,
                    user.role AS user_role,
                    beraterportal_auth_token.token_hash,
                    beraterportal_auth_token.expires_at,
                    beraterportal_auth_token.created_at
                FROM beraterportal_auth_token
                JOIN beraterportal_user user
                    ON user.id = beraterportal_auth_token.user_id
                WHERE beraterportal_auth_token.token_hash = :token_hash
            ');
            $stmt->execute(['token_hash' => $tokenHash]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$result)
                return null;

            $user = new User(
                $result['user_id'],
                $result['user_name'],
                $result['user_role']
            );
            return new Session(
                $result['token_hash'],
                $result['expires_at'],
                $result['created_at'],
                $user
            );
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function save(Session $session): bool
    {
        try {
            $stmt = $this->pdo->prepare('
                INSERT INTO beraterportal_auth_token (
                    user_id, token_hash, expires_at, created_at
                ) VALUES (
                    :user_id, :token_hash, :expires_at, :created_at
                )
            ');
            $stmt->execute([
                'user_id' => $session->owner->id,
                'token_hash' => $session->tokenHash,
                'expires_at' => $session->expiresAt,
                'created_at' => $session->createdAt
            ]);
            return true;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public function delete(SessionTokenHashProvider|string $tokenHash): bool
    {
        if ($tokenHash instanceof SessionTokenHashProvider)
            $tokenHash = $tokenHash->tokenHash;

        try {
            $stmt = $this->pdo->prepare('
                DELETE FROM beraterportal_auth_token
                WHERE token_hash = :token_hash
            ');
            $stmt->execute([
                'token_hash' => $tokenHash
            ]);

            if ($stmt->rowCount() !== 1)
                return false;

            return true;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }
}