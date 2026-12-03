<?php
declare(strict_types=1);

final class Tienda
{
    public function __construct(private PDO $db)
    {
    }

    public function getAll(): array
    {
        $statement = $this->db->prepare(
            'SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
             FROM tiendas ORDER BY nombre_tienda'
        );
        $statement->execute();

        return $statement->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
             FROM tiendas WHERE id_tienda = :id'
        );
        $statement->execute(['id' => $id]);
        $store = $statement->fetch();

        return $store ?: null;
    }

    public function create(array $data): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO tiendas
             (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
             VALUES (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)'
        );
        $statement->execute($data);
    }

    public function update(string $id, array $data): void
    {
        unset($data['id_tienda']);
        $data['id'] = $id;
        $statement = $this->db->prepare(
            'UPDATE tiendas SET nombre_tienda = :nombre_tienda, direcc_tienda = :direcc_tienda,
             ciudad = :ciudad, estado = :estado, pais = :pais, cod_postal = :cod_postal,
             terminos = :terminos WHERE id_tienda = :id'
        );
        $statement->execute($data);
    }

    public function delete(string $id): void
    {
        $statement = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        $statement->execute(['id' => $id]);
    }
}
