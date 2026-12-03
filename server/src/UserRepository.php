<?php
declare(strict_types=1);

class UserRepository {
    private string $path;
    public function __construct() {
        $this->path = __DIR__ . '/../data/users.json';
        if (!is_dir(dirname($this->path))) mkdir(dirname($this->path), 0700, true);
        if (!file_exists($this->path)) {
            $f = fopen($this->path, 'c+');
            flock($f, LOCK_EX);
            if (fstat($f)['size'] === 0) fwrite($f, "[]");
            flock($f, LOCK_UN);
            fclose($f);
        }
    }
    private function read($f): array {
        rewind($f);
        return json_decode(stream_get_contents($f), true, 512, JSON_THROW_ON_ERROR);
    }
    public function all(): array {
        $f = fopen($this->path, 'r');
        try { flock($f, LOCK_SH); return $this->read($f); }
        finally { flock($f, LOCK_UN); fclose($f); }
    }
    public function findByEmail(string $email): ?array {
        foreach ($this->all() as $user) if ($user['email'] === strtolower($email)) return $user;
        return null;
    }
    public function findById(string $id): ?array {
        foreach ($this->all() as $user) if ($user['id'] === $id) return $user;
        return null;
    }
    private function change(callable $callback): void {
        $f = fopen($this->path, 'c+');
        try {
            flock($f, LOCK_EX);
            $users = $this->read($f);
            $callback($users);
            $json = json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            rewind($f); ftruncate($f, 0); fwrite($f, $json); fflush($f);
        } finally { flock($f, LOCK_UN); fclose($f); }
    }
    public function add(string $name, string $email, string $password): void {
        $email = strtolower($email);
        $this->change(function (&$users) use ($name, $email, $password) {
            foreach ($users as $user) if ($user['email'] === $email) throw new DomainException('Ця пошта вже зареєстрована');
            $users[] = ['id'=>bin2hex(random_bytes(16)), 'email'=>$email, 'password_hash'=>password_hash($password, PASSWORD_DEFAULT), 'name'=>$name, 'role'=>'user', 'image'=>null];
        });
    }
    public function update(string $id, array $fields): void {
        $this->change(function (&$users) use ($id, $fields) {
            foreach ($users as &$user) {
                if ($user['id'] === $id) { $user = array_replace($user, $fields); return; }
            }
            throw new DomainException('Користувача не знайдено');
        });
    }
}
