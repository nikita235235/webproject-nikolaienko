<?php
declare(strict_types=1);
require_once __DIR__.'/Database.php';

class UserRepository {
    private PDO $pdo;
    public function __construct() { $this->pdo = Database::connection(); }

    private function normalize(array $user): array {
        $user['id'] = (string)$user['id'];
        return $user;
    }
    public function all(): array {
        $stmt = $this->pdo->prepare('SELECT * FROM users ORDER BY id');
        $stmt->execute();
        return array_map([$this, 'normalize'], $stmt->fetchAll());
    }
    public function findByEmail(string $email): ?array {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email'=>strtolower($email)]);
        $user = $stmt->fetch();
        return $user ? $this->normalize($user) : null;
    }
    public function findById(string $id): ?array {
        if (!ctype_digit($id)) return null;
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id'=>$id]);
        $user = $stmt->fetch();
        return $user ? $this->normalize($user) : null;
    }
    public function add(string $name, string $email, string $password): void {
        $stmt = $this->pdo->prepare('INSERT INTO users (name,email,password_hash) VALUES (:name,:email,:hash)');
        try {
            $stmt->execute(['name'=>$name,'email'=>strtolower($email),'hash'=>password_hash($password,PASSWORD_DEFAULT)]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) throw new DomainException('Ця пошта вже зареєстрована');
            throw $e;
        }
    }
    public function update(string $id, array $fields): void {
        if (!$this->findById($id)) throw new DomainException('Користувача не знайдено');
        $allowed = ['name','email','password_hash','role','image'];
        foreach ($fields as $field=>$value) {
            if (!in_array($field,$allowed,true)) throw new DomainException('Невідоме поле');
        }
        if (!$fields) return;
        $sets=[]; $params=['id'=>$id];
        foreach ($fields as $field=>$value) { $sets[] = "$field = :$field"; $params[$field]=$value; }
        $stmt=$this->pdo->prepare('UPDATE users SET '.implode(', ',$sets).' WHERE id = :id');
        $stmt->execute($params);
    }
}
