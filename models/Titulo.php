<?php
declare(strict_types=1);

final class Titulo
{
    public function __construct(private PDO $db)
    {
    }

    public function getAll(): array
    {
        $statement = $this->db->prepare(
            'SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, p.nombre_pub, t.precio,
                    t.avance, t.total_ventas, t.notas, t.fecha_pub, t.contrato
             FROM titulos t LEFT JOIN publicadores p ON p.id_pub = t.id_pub
             ORDER BY t.titulo'
        );
        $statement->execute();

        return $statement->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas,
                    notas, fecha_pub, contrato
             FROM titulos WHERE id_titulo = :id'
        );
        $statement->execute(['id' => $id]);
        $title = $statement->fetch();

        return $title ?: null;
    }

    public function getPublicadores(): array
    {
        $statement = $this->db->prepare(
            'SELECT id_pub, nombre_pub, ciudad, estado FROM publicadores ORDER BY nombre_pub'
        );
        $statement->execute();

        return $statement->fetchAll();
    }

    public function create(array $data): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO titulos
             (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
             VALUES
             (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)'
        );
        $statement->execute($this->normalize($data));
    }

    public function update(string $id, array $data): void
    {
        $data = $this->normalize($data);
        unset($data['id_titulo']);
        $data['id'] = $id;
        $statement = $this->db->prepare(
            'UPDATE titulos SET titulo = :titulo, tipo = :tipo, id_pub = :id_pub,
             precio = :precio, avance = :avance, total_ventas = :total_ventas,
             notas = :notas, fecha_pub = :fecha_pub, contrato = :contrato
             WHERE id_titulo = :id'
        );
        $statement->execute($data);
    }

    public function delete(string $id): void
    {
        $statement = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        $statement->execute(['id' => $id]);
    }

    private function normalize(array $data): array
    {
        return [
            'id_titulo' => $data['id_titulo'],
            'titulo' => $data['titulo'],
            'tipo' => $data['tipo'],
            'id_pub' => $data['id_pub'],
            'precio' => $data['precio'] === '' ? null : $data['precio'],
            'avance' => $data['avance'] === '' ? null : $data['avance'],
            'total_ventas' => $data['total_ventas'] === '' ? null : $data['total_ventas'],
            'notas' => $data['notas'],
            'fecha_pub' => $data['fecha_pub'] . ' 12:00:00',
            'contrato' => $data['contrato'],
        ];
    }
}
