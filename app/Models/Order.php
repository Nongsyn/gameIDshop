<?php

require_once __DIR__ . '/../Core/Model.php';

class Order extends Model
{
    public function create(int $userId, int $productId): int
    {
        $this->db->beginTransaction();
        try {
            $productModel = new Product();
            $product = $productModel->findAvailableForUpdate($productId);
            if ($product === null) {
                $this->db->rollBack();
                return 0;
            }

            $productModel->setStatus($productId, 'reserved');
            $statement = $this->db->prepare(
                "INSERT INTO orders (user_id, product_id, amount, status)
                 VALUES (:user_id, :product_id, :amount, 'pending_payment')"
            );
            $statement->execute([
                'user_id' => $userId,
                'product_id' => $productId,
                'amount' => $product['price'],
            ]);
            $orderId = (int) $this->db->lastInsertId();
            $this->db->commit();

            return $orderId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function forUser(int $userId): array
    {
        $statement = $this->db->prepare(
            "SELECT o.id, o.amount, o.status, o.created_at, p.title,
                    CASE WHEN o.status = 'completed' THEN p.delivery_details ELSE NULL END AS delivery_details
             FROM orders o
             JOIN products p ON p.id = o.product_id
             WHERE o.user_id = :user_id
             ORDER BY o.created_at DESC"
        );
        $statement->execute(['user_id' => $userId]);

        $orders = $statement->fetchAll();
        foreach ($orders as &$order) {
            if ($order['delivery_details'] !== null) {
                $order['delivery_details'] = DeliveryCipher::decrypt($order['delivery_details']);
            }
        }
        unset($order);

        return $orders;
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT o.id, o.amount, o.status, o.created_at, u.username, p.title
             FROM orders o
             JOIN users u ON u.id = o.user_id
             JOIN products p ON p.id = o.product_id
             ORDER BY o.created_at DESC'
        )->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $this->db->beginTransaction();
        try {
            $statement = $this->db->prepare(
                'SELECT product_id, status FROM orders WHERE id = :id FOR UPDATE'
            );
            $statement->execute(['id' => $id]);
            $order = $statement->fetch();
            if (!$order) {
                $this->db->rollBack();
                return false;
            }

            $validTransition = ($order['status'] === 'pending_payment'
                    && in_array($status, ['paid', 'cancelled'], true))
                || ($order['status'] === 'paid' && $status === 'completed');
            if (!$validTransition) {
                $this->db->rollBack();
                return false;
            }

            if ($status === 'cancelled') {
                $productStatus = 'available';
            } else {
                $productStatus = 'sold';
            }

            $update = $this->db->prepare(
                'UPDATE orders SET status = :status WHERE id = :id'
            );
            $update->execute(['status' => $status, 'id' => $id]);
            $productModel = new Product();
            $productModel->setStatus((int) $order['product_id'], $productStatus);
            $this->db->commit();

            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
