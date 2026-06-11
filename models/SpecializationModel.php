<?php

require_once 'BaseModel.php';

class SpecializationModel extends BaseModel
{
    public function getAll()
    {
        $result = $this->execute(
            "SELECT * FROM specializations ORDER BY name ASC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create($name)
    {
        return $this->execute(
            "INSERT INTO specializations (name) VALUES (?)",
            "s",
            [$name]
        );
    }

    public function delete($id)
    {
        return $this->execute(
            "DELETE FROM specializations WHERE id=?",
            "i",
            [$id]
        );
    }

    public function isSafeToDelete($id)
    {
        $result = $this->execute(
            "SELECT COUNT(*) as total
             FROM doctors
             WHERE specialization_id=?",
            "i",
            [$id]
        );

        return $result->fetch_assoc()['total'] == 0;
    }
}