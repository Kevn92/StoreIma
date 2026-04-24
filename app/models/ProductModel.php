<?php

class ProductModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM products ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getPaginated(int $limit, int $offset): array
    {
        $stmt = $this->db->prepare("SELECT * FROM products ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM products");
        return (int) $stmt->fetchColumn();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(string $nama, string $deskripsi, float $harga, int $stok, ?string $gambar): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO products (nama, deskripsi, harga, stok, gambar)
             VALUES (:nama, :deskripsi, :harga, :stok, :gambar)"
        );
        return $stmt->execute([
            ':nama'      => $nama,
            ':deskripsi' => $deskripsi,
            ':harga'     => $harga,
            ':stok'      => $stok,
            ':gambar'    => $gambar,
        ]);
    }

    public function update(int $id, string $nama, string $deskripsi, float $harga, int $stok, ?string $gambar): bool
    {
        if ($gambar) {
            $stmt = $this->db->prepare(
                "UPDATE products SET nama=:nama, deskripsi=:deskripsi, harga=:harga, stok=:stok, gambar=:gambar
                 WHERE id=:id"
            );
            return $stmt->execute([
                ':nama'      => $nama,
                ':deskripsi' => $deskripsi,
                ':harga'     => $harga,
                ':stok'      => $stok,
                ':gambar'    => $gambar,
                ':id'        => $id,
            ]);
        } else {
            $stmt = $this->db->prepare(
                "UPDATE products SET nama=:nama, deskripsi=:deskripsi, harga=:harga, stok=:stok
                 WHERE id=:id"
            );
            return $stmt->execute([
                ':nama'      => $nama,
                ':deskripsi' => $deskripsi,
                ':harga'     => $harga,
                ':stok'      => $stok,
                ':id'        => $id,
            ]);
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function decreaseStock(int $id, int $qty): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE products SET stok = stok - :qty WHERE id = :id AND stok >= :qty"
        );
        return $stmt->execute([':qty' => $qty, ':id' => $id]);
    }
}
