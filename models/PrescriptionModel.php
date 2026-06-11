<?php

require_once 'BaseModel.php';

class PrescriptionModel extends BaseModel
{
    public function findByAppointmentId($apptId)
    {
        $result = $this->execute(
            "SELECT * FROM prescriptions WHERE appointment_id=? LIMIT 1",
            "i",
            [$apptId]
        );

        return $result->fetch_assoc() ?: null;
    }

    public function create($data)
    {
        $this->execute(
            "INSERT INTO prescriptions
             (appointment_id, diagnosis, medications, notes, file_path)
             VALUES (?,?,?,?,?)",
            "issss",
            [
                $data['appointment_id'],
                $data['diagnosis'],
                $data['medications'],
                $data['notes'],
                $data['file_path']
            ]
        );

        return $this->db->lastInsertId();
    }

    public function getByPatient($patientId)
    {
        $result = $this->execute(
            "SELECT
                p.*,
                a.patient_id,
                a.appt_date,
                u.name as doctor_name
            FROM prescriptions p
            JOIN appointments a ON p.appointment_id = a.id
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users u ON d.user_id = u.id
            WHERE a.patient_id = ?
            ORDER BY p.created_at DESC",
            "i",
            [$patientId]
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function findById($id)
    {
        $result = $this->execute(
            "SELECT
                p.*,
                a.patient_id,
                a.doctor_id
            FROM prescriptions p
            JOIN appointments a ON p.appointment_id = a.id
            WHERE p.id = ?
            LIMIT 1",
            "i",
            [$id]
        );

        return $result->fetch_assoc() ?: null;
    }

    public function countByPatient($patientId)
    {
        $result = $this->execute(
            "SELECT COUNT(*) as total
            FROM prescriptions p
            JOIN appointments a ON p.appointment_id = a.id
            WHERE a.patient_id = ?",
            "i",
            [$patientId]
        );

        return $result->fetch_assoc()['total'];
    }
}