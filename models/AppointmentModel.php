<?php

require_once 'BaseModel.php';

class AppointmentModel extends BaseModel
{
    public function hasConflict($doctorId, $date, $time)
    {
        $result = $this->execute(
            "SELECT id
             FROM appointments
             WHERE doctor_id=? AND appt_date=? AND appt_time=?",
            "iss",
            [$doctorId, $date, $time]
        );

        return $result->num_rows > 0;
    }

    public function book($data)
    {
        return $this->execute(
            "INSERT INTO appointments
            (patient_id, doctor_id, appt_date, appt_time, reason)
            VALUES (?, ?, ?, ?, ?)",
            "iisss",
            [
                (int)$data['patient_id'],
                (int)$data['doctor_id'],
                $data['appt_date'],
                $data['appt_time'],
                $data['reason']
            ]
        );
    }

    public function getByPatient($patientId, $filters = [])
    {
        $sql = "
            SELECT
                a.*,
                u.name as doctor_name
            FROM appointments a
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users u ON d.user_id = u.id
            WHERE a.patient_id = ?
        ";

        $types = "i";
        $params = [$patientId];

        if (!empty($filters['status'])) {
            $sql .= " AND a.status = ?";
            $types .= "s";
            $params[] = $filters['status'];
        }

        if (!empty($filters['start_date'])) {
            $sql .= " AND a.appt_date >= ?";
            $types .= "s";
            $params[] = $filters['start_date'];
        }

        if (!empty($filters['end_date'])) {
            $sql .= " AND a.appt_date <= ?";
            $types .= "s";
            $params[] = $filters['end_date'];
        }

        $sql .= " ORDER BY a.appt_date DESC LIMIT ? OFFSET ?";
        $types .= "ii";
        $params[] = ITEMS_PER_PAGE;
        $params[] = $filters['offset'];

        $result = $this->execute($sql, $types, $params);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function updateStatus($id, $status, $doctorNotes = null)
    {
        if ($doctorNotes !== null && $doctorNotes !== '') {
            return $this->execute(
                "UPDATE appointments
                SET status = ?, doctor_notes = ?
                WHERE id = ?",
                "ssi",
                [$status, $doctorNotes, $id]
            );
        }

        return $this->execute(
            "UPDATE appointments
            SET status = ?
            WHERE id = ?",
            "si",
            [$status, $id]
        );
    }

    public function findById($id)
    {
        $result = $this->execute(
            "SELECT *
             FROM appointments
             WHERE id=?
             LIMIT 1",
            "i",
            [$id]
        );

        return $result->fetch_assoc() ?: null;
    }

    public function getByDoctor($doctorId, $filters = [])
    {
        $sql = "
            SELECT
                a.*,
                u.name as patient_name
            FROM appointments a
            JOIN users u ON a.patient_id = u.id
            WHERE a.doctor_id = ?
        ";

        $types = "i";
        $params = [$doctorId];

        if (!empty($filters['status'])) {
            $sql .= " AND a.status = ?";
            $types .= "s";
            $params[] = $filters['status'];
        }

        if (!empty($filters['start_date'])) {
            $sql .= " AND a.appt_date >= ?";
            $types .= "s";
            $params[] = $filters['start_date'];
        }

        if (!empty($filters['end_date'])) {
            $sql .= " AND a.appt_date <= ?";
            $types .= "s";
            $params[] = $filters['end_date'];
        }

        $sql .= " ORDER BY a.appt_date ASC, a.appt_time ASC";

        $result = $this->execute($sql, $types, $params);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function countToday()
    {
        $result = $this->execute(
            "SELECT COUNT(*) as total
            FROM appointments
            WHERE appt_date = CURDATE()"
        );

        return $result->fetch_assoc()['total'];
    }

    public function recentAppointments()
    {
        $result = $this->execute(
            "SELECT
                a.*,
                p.name as patient_name,
                duser.name as doctor_name
            FROM appointments a
            JOIN users p ON a.patient_id = p.id
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users duser ON d.user_id = duser.id
            ORDER BY a.created_at DESC
            LIMIT 5"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getReportData($startDate, $endDate, $doctorId = null)
    {
        $sql = "
            SELECT
                a.*,
                p.name as patient_name,
                duser.name as doctor_name,
                s.name as specialization_name
            FROM appointments a
            JOIN users p ON a.patient_id = p.id
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users duser ON d.user_id = duser.id
            JOIN specializations s ON d.specialization_id = s.id
            WHERE a.appt_date BETWEEN ? AND ?
        ";

        $types = "ss";
        $params = [$startDate, $endDate];

        if (!empty($doctorId)) {
            $sql .= " AND a.doctor_id = ?";
            $types .= "i";
            $params[] = $doctorId;
        }

        $sql .= " ORDER BY a.appt_date DESC";

        $result = $this->execute($sql, $types, $params);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function countByDoctorStatus($doctorId, $status = null)
    {
        $sql = "SELECT COUNT(*) as total FROM appointments WHERE doctor_id = ?";
        $types = "i";
        $params = [$doctorId];

        if ($status) {
            $sql .= " AND status = ?";
            $types .= "s";
            $params[] = $status;
        }

        $result = $this->execute($sql, $types, $params);

        return $result->fetch_assoc()['total'];
    }

    public function upcomingByDoctor($doctorId)
    {
        $result = $this->execute(
            "SELECT
                a.*,
                u.name as patient_name
            FROM appointments a
            JOIN users u ON a.patient_id = u.id
            WHERE a.doctor_id = ?
            AND a.appt_date >= CURDATE()
            ORDER BY a.appt_date ASC, a.appt_time ASC
            LIMIT 5",
            "i",
            [$doctorId]
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function countByPatientStatus($patientId, $statuses)
    {
        if (!is_array($statuses)) {
            $statuses = [$statuses];
        }

        $placeholders = implode(',', array_fill(0, count($statuses), '?'));

        $sql = "
            SELECT COUNT(*) as total
            FROM appointments
            WHERE patient_id = ?
            AND status IN ($placeholders)
        ";

        $types = "i" . str_repeat("s", count($statuses));
        $params = array_merge([$patientId], $statuses);

        $result = $this->execute($sql, $types, $params);

        return $result->fetch_assoc()['total'];
    }

    public function nextAppointment($patientId)
    {
        $result = $this->execute(
            "SELECT
                a.*,
                u.name as doctor_name
            FROM appointments a
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users u ON d.user_id = u.id
            WHERE a.patient_id = ?
            AND a.status IN ('pending','confirmed')
            AND a.appt_date >= CURDATE()
            ORDER BY a.appt_date ASC, a.appt_time ASC
            LIMIT 1",
            "i",
            [$patientId]
        );

        return $result->fetch_assoc() ?: null;
    }

    public function countPatientAppointments($patientId, $filters = [])
    {
        $sql = "SELECT COUNT(*) as total
                FROM appointments
                WHERE patient_id = ?";

        $types = "i";
        $params = [$patientId];

        if (!empty($filters['status'])) {
            $sql .= " AND status = ?";
            $types .= "s";
            $params[] = $filters['status'];
        }

        if (!empty($filters['start_date'])) {
            $sql .= " AND appt_date >= ?";
            $types .= "s";
            $params[] = $filters['start_date'];
        }

        if (!empty($filters['end_date'])) {
            $sql .= " AND appt_date <= ?";
            $types .= "s";
            $params[] = $filters['end_date'];
        }

        $result = $this->execute($sql, $types, $params);

        return $result->fetch_assoc()['total'];
    }
}