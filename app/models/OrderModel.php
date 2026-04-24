<?php

class OrderModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function createOrder(int $userId, string $alamat, string $metodePembayaran, float $total): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO orders (user_id, alamat, metode_pembayaran, total)
             VALUES (:user_id, :alamat, :metode, :total)"
        );
        $stmt->execute([
            ':user_id' => $userId,
            ':alamat'  => $alamat,
            ':metode'  => $metodePembayaran,
            ':total'   => $total,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function addOrderItem(int $orderId, int $productId, int $qty, float $subtotal): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO order_items (order_id, product_id, qty, subtotal)
             VALUES (:order_id, :product_id, :qty, :subtotal)"
        );
        return $stmt->execute([
            ':order_id'   => $orderId,
            ':product_id' => $productId,
            ':qty'        => $qty,
            ':subtotal'   => $subtotal,
        ]);
    }

    public function getOrdersByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM orders WHERE user_id = :user_id ORDER BY tanggal DESC"
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function getOrderById(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getOrderItems(int $orderId): array
    {
        $stmt = $this->db->prepare(
            "SELECT oi.*, p.nama, p.gambar
             FROM order_items oi
             JOIN products p ON oi.product_id = p.id
             WHERE oi.order_id = :order_id"
        );
        $stmt->execute([':order_id' => $orderId]);
        return $stmt->fetchAll();
    }

    public function getAllOrders(): array
    {
        $stmt = $this->db->query(
            "SELECT o.*, u.username
             FROM orders o
             JOIN users u ON o.user_id = u.id
             ORDER BY o.tanggal DESC"
        );
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE orders SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function countAll(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    }

    public function totalRevenue(): float
    {
        return (float) $this->db->query("SELECT SUM(total) FROM orders WHERE status != 'dibatalkan'")->fetchColumn();
    }
}
