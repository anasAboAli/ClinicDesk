<?php

require_once 'BaseModel.php';

class UserModel extends BaseModel
{
    public function findById($id)
    {
        $result = $this->execute(
            "SELECT * FROM users WHERE id = ? LIMIT 1",
            "i",
            [$id]
        );

        return $result->fetch_assoc() ?: null;
    }

    public function findByEmail($email)
    {
        $result = $this->execute(
            "SELECT * FROM users WHERE email = ? LIMIT 1",
            "s",
            [$email]
        );

        return $result->fetch_assoc() ?: null;
    }

    public function create($data)
    {
        $this->execute(
            "INSERT INTO users (name,email,password,role,phone)
             VALUES (?,?,?,?,?)",
            "sssss",
            [
                $data['name'],
                $data['email'],
                $data['password'],
                $data['role'],
                $data['phone']
            ]
        );

        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        return $this->execute(
            "UPDATE users SET name=?, phone=?, avatar=? WHERE id=?",
            "sssi",
            [
                $data['name'],
                $data['phone'],
                $data['avatar'],
                $id
            ]
        );
    }

    public function updatePassword($id, $newHash)
    {
        return $this->execute(
            "UPDATE users SET password=? WHERE id=?",
            "si",
            [$newHash, $id]
        );
    }

    public function getAllPaginated($limit, $offset, $role = '')
    {
        if (!empty($role)) {
            $result = $this->execute(
                "SELECT * FROM users WHERE role=? LIMIT ? OFFSET ?",
                "sii",
                [$role, $limit, $offset]
            );
        } else {
            $result = $this->execute(
                "SELECT * FROM users LIMIT ? OFFSET ?",
                "ii",
                [$limit, $offset]
            );
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function countAll($role = '')
    {
        if (!empty($role)) {
            $result = $this->execute(
                "SELECT COUNT(*) as total FROM users WHERE role=?",
                "s",
                [$role]
            );
        } else {
            $result = $this->execute(
                "SELECT COUNT(*) as total FROM users"
            );
        }

        return $result->fetch_assoc()['total'];
    }

    public function toggleActive($id)
    {
        return $this->execute(
            "UPDATE users SET is_active = NOT is_active WHERE id=?",
            "i",
            [$id]
        );
    }

    public function countByRole()
    {
        $result = $this->execute(
            "SELECT role, COUNT(*) as total
            FROM users
            GROUP BY role"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function countByRoleFilter($role)
    {
        $result = $this->execute(
            "SELECT COUNT(*) as total
            FROM users
            WHERE role = ?",
            "s",
            [$role]
        );

        return $result->fetch_assoc()['total'];
    }

    public function getByRolePaginated($role, $limit, $offset)
    {
        $result = $this->execute(
            "SELECT *
            FROM users
            WHERE role = ?
            ORDER BY id DESC
            LIMIT ? OFFSET ?",
            "sii",
            [$role, $limit, $offset]
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}