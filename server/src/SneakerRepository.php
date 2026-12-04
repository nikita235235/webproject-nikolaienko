<?php
declare(strict_types=1);
require_once __DIR__.'/Database.php';

final class SneakerRepository {
    public function __construct(private PDO $pdo) {}
    private const SELECT = 'SELECT s.*, b.name AS brand_name FROM sneakers s JOIN brands b ON b.id=s.brand_id';

    public function findAll(int $limit=5, int $offset=0): array {
        $stmt=$this->pdo->prepare(self::SELECT.' ORDER BY s.created_at DESC,s.id DESC LIMIT :limit OFFSET :offset');
        $stmt->bindValue(':limit',$limit,PDO::PARAM_INT);
        $stmt->bindValue(':offset',$offset,PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    // Спільна фільтрація для API; сортування — тільки з білого списку.
    public function findPage(?int $brand, string $query, string $sort, int $limit, int $offset): array {
        $conditions = [];
        $params = [];
        if ($brand !== null) { $conditions[] = 's.brand_id = :brand'; $params[':brand'] = $brand; }
        if ($query !== '') { $conditions[] = 's.name LIKE :query'; $params[':query'] = '%'.$query.'%'; }
        $where = $conditions ? ' WHERE '.implode(' AND ', $conditions) : '';
        $order = [
            'title' => 's.name ASC, s.id ASC',
            'price-asc' => 's.price ASC, s.id ASC',
            'price-desc' => 's.price DESC, s.id ASC',
            'newest' => 's.created_at DESC, s.id DESC',
        ][$sort] ?? 's.name ASC, s.id ASC';
        $count = $this->pdo->prepare('SELECT COUNT(*) FROM sneakers s'.$where);
        $count->execute($params);
        $total = (int)$count->fetchColumn();
        $stmt = $this->pdo->prepare(self::SELECT.$where.' ORDER BY '.$order.' LIMIT :limit OFFSET :offset');
        foreach ($params as $key => $value) $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return ['data' => $stmt->fetchAll(), 'total' => $total];
    }
    public function findById(int $id): ?array {
        $stmt=$this->pdo->prepare(self::SELECT.' WHERE s.id = :id');
        $stmt->execute(['id'=>$id]);
        return $stmt->fetch() ?: null;
    }
    public function search(string $query): array {
        $stmt=$this->pdo->prepare(self::SELECT.' WHERE s.name LIKE :query ORDER BY s.name,s.id');
        $stmt->execute(['query'=>'%'.$query.'%']);
        return $stmt->fetchAll();
    }
    public function countByBrand(): array {
        $stmt=$this->pdo->prepare('SELECT b.id,b.name,COUNT(s.id) AS total FROM brands b LEFT JOIN sneakers s ON s.brand_id=b.id GROUP BY b.id,b.name ORDER BY b.id');
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function count(): int {
        $stmt=$this->pdo->prepare('SELECT COUNT(*) FROM sneakers');
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
    public function create(array $data): int {
        $stmt=$this->pdo->prepare('INSERT INTO sneakers (brand_id,author_id,name,price,image_url) VALUES (:brand_id,:author_id,:name,:price,:image_url)');
        $stmt->execute(['brand_id'=>$data['brand_id'],'author_id'=>$data['author_id'],'name'=>$data['name'],'price'=>$data['price'],'image_url'=>$data['image_url']??null]);
        return (int)$this->pdo->lastInsertId();
    }
    public function update(int $id,array $data): bool {
        $stmt=$this->pdo->prepare('UPDATE sneakers SET brand_id=:brand_id,name=:name,price=:price,image_url=:image_url WHERE id=:id');
        return $stmt->execute(['id'=>$id,'brand_id'=>$data['brand_id'],'name'=>$data['name'],'price'=>$data['price'],'image_url'=>$data['image_url']??null]);
    }
    public function delete(int $id): bool {
        $stmt=$this->pdo->prepare('DELETE FROM sneakers WHERE id=:id');
        $stmt->execute(['id'=>$id]);
        return $stmt->rowCount()===1;
    }
    // Для нашої схеми замість тегів — зв'язувальна таблиця favorites.
    public function createWithFavorite(array $data,int $userId): int {
        $this->pdo->beginTransaction();
        try {
            $id=$this->create($data);
            $stmt=$this->pdo->prepare('INSERT INTO favorites (user_id,sneaker_id) VALUES (:user,:sneaker)');
            $stmt->execute(['user'=>$userId,'sneaker'=>$id]);
            $this->pdo->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }
}
