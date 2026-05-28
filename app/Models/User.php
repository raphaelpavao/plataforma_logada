<?php
class User extends Model
{
    public function __construct()
    {
        parent::__construct();
        $this->migrate();
    }

    private function migrate()
    {
        $this->db->exec("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            role VARCHAR(50) NOT NULL DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            deleted_at TIMESTAMP NULL DEFAULT NULL,
            KEY idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $companyColumn = $this->db->query("SHOW COLUMNS FROM users LIKE 'company_id'")->fetch(PDO::FETCH_ASSOC);
        if ($companyColumn) {
            $fkExists = $this->db->query("SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND CONSTRAINT_TYPE = 'FOREIGN KEY' AND CONSTRAINT_NAME = 'fk_users_company'")->fetch(PDO::FETCH_ASSOC);
            if ($fkExists) {
                $this->db->exec('ALTER TABLE users DROP FOREIGN KEY fk_users_company');
            }

            $indexExists = $this->db->query("SHOW INDEX FROM users WHERE Key_name = 'idx_company_id'")->fetch(PDO::FETCH_ASSOC);
            if ($indexExists) {
                $this->db->exec('ALTER TABLE users DROP INDEX idx_company_id');
            }

            $this->db->exec('ALTER TABLE users DROP COLUMN company_id');
        }

        $roleColumn = $this->db->query("SHOW COLUMNS FROM users LIKE 'role'")->fetch(PDO::FETCH_ASSOC);
        if (!$roleColumn) {
            $this->db->exec("ALTER TABLE users ADD role VARCHAR(50) NOT NULL DEFAULT 'user' AFTER password");
        }

        $deletedAtColumn = $this->db->query("SHOW COLUMNS FROM users LIKE 'deleted_at'")->fetch(PDO::FETCH_ASSOC);
        if (!$deletedAtColumn) {
            $this->db->exec('ALTER TABLE users ADD deleted_at TIMESTAMP NULL DEFAULT NULL AFTER updated_at');
        }
    }

    public function findByEmail(string $email)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email AND deleted_at IS NULL LIMIT 1');
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findById(int $id)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id AND deleted_at IS NULL LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM users WHERE deleted_at IS NULL ORDER BY name ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(string $name, string $email, string $password, string $role = 'user')
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('INSERT INTO users (name, email, password, role, created_at) VALUES (:name, :email, :password, :role, :created_at)');
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => $hash,
            ':role' => $role,
            ':created_at' => date('c')
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function updatePassword(int $id, string $password): bool
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id AND deleted_at IS NULL');
        $stmt->execute([
            ':id' => $id,
            ':password' => $hash,
        ]);
        return $stmt->rowCount() > 0;
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function softDelete(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET deleted_at = :deleted_at WHERE id = :id AND deleted_at IS NULL');
        $stmt->execute([
            ':id' => $id,
            ':deleted_at' => date('Y-m-d H:i:s'),
        ]);
        return $stmt->rowCount() > 0;
    }
}
