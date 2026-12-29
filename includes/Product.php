<?php
// Ch 5: OOP - Product class
class Product
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all(): array
    {
        return $this->pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function save(array $data, int $id = 0): void
    {
        if ($id > 0) {
            $sql = 'UPDATE products SET name=?, category=?, price=?, price_type=?, price_max=?, stock=?, availability=?, description=?, image=?, tags=? WHERE id=?';
            $this->pdo->prepare($sql)->execute([
                $data['name'], $data['category'], $data['price'], $data['price_type'], $data['price_max'], $data['stock'],
                $data['availability'], $data['description'], $data['image'], $data['tags'], $id
            ]);
        } else {
            $sql = 'INSERT INTO products (name, category, price, price_type, price_max, stock, availability, description, image, tags) VALUES (?,?,?,?,?,?,?,?,?,?)';
            $this->pdo->prepare($sql)->execute([
                $data['name'], $data['category'], $data['price'], $data['price_type'], $data['price_max'], $data['stock'],
                $data['availability'], $data['description'], $data['image'], $data['tags']
            ]);
        }
    }

    public function delete(int $id): void
    {
        $this->pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
    }
}