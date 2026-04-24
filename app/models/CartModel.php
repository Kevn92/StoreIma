<?php

class CartModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // Ambil atau buat cart untuk user
    public function getOrCreateCart(int $userId): int
    {
        $stmt = $this->db->prepare("SELECT id FROM carts WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        $cart = $stmt->fetch();

        if ($cart) {
            return (int) $cart['id'];
        }

        $stmt = $this->db->prepare("INSERT INTO carts (user_id) VALUES (:user_id)");
        $stmt->execute([':user_id' => $userId]);
        return (int) $this->db->lastInsertId();
    }

    public function getCartByUserId(int $userId): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM carts WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch();
    }

    // Ambil item cart beserta detail produk
    public function getCartItems(int $cartId): array
    {
        $stmt = $this->db->prepare(
            "SELECT ci.id, ci.qty, ci.product_id,
                    p.nama, p.harga, p.gambar, p.stok,
                    (p.harga * ci.qty) AS subtotal
             FROM cart_items ci
             JOIN products p ON ci.product_id = p.id
             WHERE ci.cart_id = :cart_id"
        );
        $stmt->execute([':cart_id' => $cartId]);
        return $stmt->fetchAll();
    }

    // Cek apakah produk sudah ada di cart
    public function getCartItem(int $cartId, int $productId): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM cart_items WHERE cart_id = :cart_id AND product_id = :product_id LIMIT 1"
        );
        $stmt->execute([':cart_id' => $cartId, ':product_id' => $productId]);
        return $stmt->fetch();
    }

    public function addItem(int $cartId, int $productId, int $qty = 1): bool
    {
        $existing = $this->getCartItem($cartId, $productId);
        if ($existing) {
            $stmt = $this->db->prepare(
                "UPDATE cart_items SET qty = qty + :qty WHERE id = :id"
            );
            return $stmt->execute([':qty' => $qty, ':id' => $existing['id']]);
        }
        $stmt = $this->db->prepare(
            "INSERT INTO cart_items (cart_id, product_id, qty) VALUES (:cart_id, :product_id, :qty)"
        );
        return $stmt->execute([':cart_id' => $cartId, ':product_id' => $productId, ':qty' => $qty]);
    }

    public function updateItem(int $itemId, int $qty): bool
    {
        $stmt = $this->db->prepare("UPDATE cart_items SET qty = :qty WHERE id = :id");
        return $stmt->execute([':qty' => $qty, ':id' => $itemId]);
    }

    public function removeItem(int $itemId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM cart_items WHERE id = :id");
        return $stmt->execute([':id' => $itemId]);
    }

    public function clearCart(int $cartId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM cart_items WHERE cart_id = :cart_id");
        return $stmt->execute([':cart_id' => $cartId]);
    }

    public function countItems(int $cartId): int
    {
        $stmt = $this->db->prepare("SELECT SUM(qty) FROM cart_items WHERE cart_id = :cart_id");
        $stmt->execute([':cart_id' => $cartId]);
        return (int) ($stmt->fetchColumn() ?? 0);
    }

    public function getTotal(int $cartId): float
    {
        $stmt = $this->db->prepare(
            "SELECT SUM(p.harga * ci.qty) AS total
             FROM cart_items ci
             JOIN products p ON ci.product_id = p.id
             WHERE ci.cart_id = :cart_id"
        );
        $stmt->execute([':cart_id' => $cartId]);
        return (float) ($stmt->fetchColumn() ?? 0);
    }
}
