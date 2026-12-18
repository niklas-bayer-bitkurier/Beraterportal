<?php

namespace Beraterportal\Repositories;

use Framework\Models\Users\User;
use Framework\Models\Users\UserCreateData;
use Framework\Models\Users\UserIdProvider;
use Framework\Models\Users\UserNameProvider;
use Framework\Models\Users\UserUpdateData;
use Framework\Models\Users\UserWithCredentials;

readonly class UserRepository extends \Framework\Repositories\UserRepository
{
    public function findAll(): array
    {
        $stmt = $this->pdo->prepare('
            SELECT id, name, role
            FROM beraterportal_user
        ');
        $stmt->execute();
        return self::fetchUsers($stmt);
    }

    public function findById(int|UserIdProvider $id): ?User
    {
        if ($id instanceof UserIdProvider)
            $id = $id->id;
        $stmt = $this->pdo->prepare('
            SELECT id, name, role
            FROM beraterportal_user
            WHERE id = :id
        ');
        $stmt->execute(['id' => $id]);
        return self::fetchUser($stmt);
    }

    public function findByUsername(UserNameProvider|string $username): ?User
    {
        if ($username instanceof UserNameProvider)
            $username = $username->name;

        $stmt = $this->pdo->prepare('
            SELECT id, name, role
            FROM beraterportal_user
            WHERE name = :name
        ');
        $stmt->execute(['name' => $username]);
        return self::fetchUser($stmt);
    }

    public function findByUsernameIncludingHash(UserNameProvider|string $username): ?UserWithCredentials
    {
        if ($username instanceof UserNameProvider)
            $username = $username->name;

        $stmt = $this->pdo->prepare('
            SELECT id, name, role, hash
            FROM beraterportal_user
            WHERE name = :name
        ');
        $stmt->execute(['name' => $username]);
        return self::fetchUser(
            $stmt,
            fn (...$args): UserWithCredentials => new UserWithCredentials(...$args)
        );
    }

    public function save(UserCreateData $user): ?User
    {
        try {
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare('
                INSERT INTO beraterportal_user (
                    name, role, hash
                ) VALUES (
                    :name, "u", :hash
                )
            ');
            $stmt->execute([
                'name' => $user->name,
                'hash' => $user->hash,
            ]);

            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return null;
            }

            $userId = (int)$this->pdo->lastInsertId();
            $this->pdo->commit();
            return new User($userId, $user->name, 'u');
        } catch (\Exception $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();
            if ($e instanceof \PDOException)
                throw $e;
            return null;
        }
    }

    public function update(UserUpdateData $user): bool
    {
        try {
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare('
                UPDATE beraterportal_user
                SET name = :name
                WHERE id = :id
            ');
            $stmt->execute([
                'id' => $user->id,
                'name' => $user->name
            ]);

            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return false;
            }

            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();
            if ($e instanceof \PDOException)
                throw $e;
            return false;
        }
    }

    public function delete(int|UserIdProvider $id): bool
    {
        if ($id instanceof UserIdProvider)
            $id = $id->id;

        try {
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare('
                DELETE FROM beraterportal_user
                WHERE id = :id
            ');
            $stmt->execute([
                'id' => $id
            ]);

            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return false;
            }

            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();
            if ($e instanceof \PDOException)
                throw $e;
            return false;
        }
    }

    public function existsById(int|UserIdProvider $id): bool
    {
        if ($id instanceof UserIdProvider)
            $id = $id->id;

        $stmt = $this->pdo->prepare('
            SELECT COUNT(id)
            FROM beraterportal_user
            WHERE id = :id
        ');
        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetchColumn() > 0;
    }

    public function existsByUsername(UserNameProvider|string $username): bool
    {
        if ($username instanceof UserNameProvider)
            $username = $username->name;

        $stmt = $this->pdo->prepare('
            SELECT COUNT(id)
            FROM beraterportal_user
            WHERE name = :name
        ');
        $stmt->execute([
            'name' => $username
        ]);

        return $stmt->fetchColumn() > 0;
    }
}