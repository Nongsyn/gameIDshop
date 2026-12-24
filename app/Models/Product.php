<?php

require_once __DIR__ . '/../Core/Model.php';

class Product extends Model
{
    public function available(): array
    {
        return $this->db->query(
            "SELECT p.id, p.title, p.description, p.price, c.name AS category
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'available'
             ORDER BY p.created_at DESC"
        )->fetchAll();
    }

    public function all(): array
    {
        $products = $this->db->query(
            'SELECT p.id, p.category_id, p.title, p.description, p.price,
                    p.delivery_details, p.status, c.name AS category
             FROM products p LEFT JOIN categories c ON c.id = p.category_id
             ORDER BY p.created_at DESC'
        )->fetchAll();

        foreach ($products as &$product) {
            $product['delivery_details'] = DeliveryCipher::decrypt($product['delivery_details']);
        }
        unset($product);

        return $products;
    }

    public function save(?int $id, ?int $categoryId, string $title, string $description, float $price, string $deliveryDetails): void
    {
        if ($id === null) {
            $statement = $this->db->prepare(
                "INSERT INTO products
                    (category_id, title, description, price, delivery_details, status)
                 VALUES (:category_id, :title, :description, :price, :delivery_details, 'available')"
            );
        } else {
            $statement = $this->db->prepare(
                "UPDATE products
                 SET category_id = :category_id, title = :title, description = :description,
                     price = :price, delivery_details = :delivery_details
                 WHERE id = :id AND status = 'available'"
            );
        }

        $data = [
            'category_id' => $categoryId,
            'title' => $title,
            'description' => $description,
            'price' => number_format($price, 2, '.', ''),
            'delivery_details' => DeliveryCipher::encrypt($deliveryDetails),
        ];
        if ($id !== null) {
            $data['id'] = $id;
        }

        $statement->execute($data);
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare(
            "UPDATE products SET status = 'archived' WHERE id = :id AND status = 'available'"
        );
        $statement->execute(['id' => $id]);
    }

    public function findAvailableForUpdate(int $id): ?array
    {
        $statement = $this->db->prepare(
            "SELECT id, price FROM products WHERE id = :id AND status = 'available' FOR UPDATE"
        );
        $statement->execute(['id' => $id]);
        $product = $statement->fetch();

        return $product ?: null;
    }

    public function setStatus(int $id, string $status): void
    {
        $statement = $this->db->prepare(
            'UPDATE products SET status = :status WHERE id = :id'
        );
        $statement->execute(['id' => $id, 'status' => $status]);
    }
}
