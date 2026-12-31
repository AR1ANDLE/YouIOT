<?php
abstract class Base
{
    protected PDO $pdo;
    protected string $table;

    public function __construct(PDO $pdo, string $table)
    {
        $this->pdo = $pdo;
        $this->table = $table;
    }

    public function fetchAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchByID(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([":id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }
    public function add(Entity $entity): int
    {
        $data = $entity->toArray();

        $columns = array_keys($data);

        $values = array_map(
            fn($column) => ":$column",
            $columns
        );

        $sql = "INSERT INTO {$this->table}
            (" . implode(', ', $columns) . ")
            VALUES (" . implode(', ', $values) . ")
            RETURNING id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);

        $id = (int) $stmt->fetchColumn();

        $entity->setId($id);

        return $id;
    }

    public function update(Entity $entity): bool
    {
        $data = $entity->toArray();

        $columns = array_keys($data);

        $values = array_map(
            fn($column) => "$column = :$column",
            $columns
        );

        $sql = "UPDATE {$this->table} SET "
            . implode(', ', $values)
            . " WHERE id = :id";

        $data['id'] = $entity->getId();

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);

        return $stmt->rowCount() > 0;
    }

    public function delete(Entity $entity): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $entity->getId()
        ]);

        return $stmt->rowCount() > 0;
    }
}
?>