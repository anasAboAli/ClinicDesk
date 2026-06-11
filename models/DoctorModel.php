<?php

require_once 'BaseModel.php';

class DoctorModel extends BaseModel
{
    public function findByUserId($userId)
    {
        $result = $this->execute(
            "SELECT d.*, u.name, u.email, s.name as specialization_name
             FROM doctors d
             JOIN users u ON d.user_id = u.id
             JOIN specializations s ON d.specialization_id = s.id
             WHERE d.user_id = ?
             LIMIT 1",
            "i",
            [$userId]
        );

        return $result->fetch_assoc() ?: null;
    }

    public function getAll()
    {
        $result = $this->execute(
            "SELECT d.*, u.name, s.name as specialization_name
             FROM doctors d
             JOIN users u ON d.user_id = u.id
             JOIN specializations s ON d.specialization_id = s.id"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create($data)
    {
        $this->execute(
            "INSERT INTO doctors
             (user_id, specialization_id, bio, consultation_fee, available_days)
             VALUES (?,?,?,?,?)",
            "iisds",
            [
                $data['user_id'],
                $data['specialization_id'],
                $data['bio'],
                $data['consultation_fee'],
                $data['available_days']
            ]
        );

        return $this->db->lastInsertId();
    }

    public function update($doctorId, $data)
    {
        return $this->execute(
            "UPDATE doctors
             SET specialization_id=?, bio=?, consultation_fee=?, available_days=?
             WHERE id=?",
            "isdsi",
            [
                $data['specialization_id'],
                $data['bio'],
                $data['consultation_fee'],
                $data['available_days'],
                $doctorId
            ]
        );
    }

    public function getAvailableDays($doctorId)
    {
        $result = $this->execute(
            "SELECT available_days FROM doctors WHERE id=?",
            "i",
            [$doctorId]
        );

        $doctor = $result->fetch_assoc();

        return explode(',', $doctor['available_days']);
    }

    public function findById($id)
    {
        $result = $this->execute(
            "SELECT * FROM doctors WHERE id = ? LIMIT 1",
            "i",
            [$id]
        );

        return $result->fetch_assoc() ?: null;
    }
}