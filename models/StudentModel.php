<?php

class StudentModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        return $this->pdo
            ->query("SELECT * FROM students ORDER BY id DESC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name,$birth_date,$class_id)
    {
        $stmt = $this->pdo->prepare("INSERT INTO students (name,birth_date,class_id)
        VALUES (:name, :birth_date, :class_id)");
        $stmt->execute([
            'name'  => $name,
            'birth_date' => $birth_date,
            'class_id'   => $class_id
        ]);
    }

    public function update($id,$name, $birth_date, $class_id)
    {
        $stmt = $this->pdo->prepare("UPDATE students SET name = :name,birth_date = :birth_date,class_id = :class_id WHERE id = :id");
        $stmt->execute([
            'name'  => $name,
            'birth_date' => $birth_date,
            'class_id'   => $class_id,
            'id'     => $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM students WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
