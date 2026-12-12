<?php
class TechnicianDB {

    public static function getTechnicians() {
        $db = Database::getDB();

        $query = 'SELECT * FROM technicians
                  ORDER BY lastName';

        $statement = $db->prepare($query);
        $statement->execute();
        $rows = $statement->fetchAll();
        $statement->closeCursor();

        foreach ($rows as $row) {
            $technician = new Technician(
                $row['techID'],
                $row['firstName'],
                $row['lastName'],
                $row['email'],
                $row['phone'],
                $row['password']
            );

            $technicians[] = $technician;
        }

        return $technicians;
    }

    public static function deleteTechnician($technician_id) {
        $db = Database::getDB();

        $query = 'DELETE FROM technicians
                  WHERE techID = :technician_id';

        $statement = $db->prepare($query);
        $statement->bindValue(':technician_id', $technician_id);
        $statement->execute();
        $statement->closeCursor();
    }

    public static function addTechnician($technician) {
        $db = Database::getDB();

        $first_name = $technician->getFirstName();
        $last_name = $technician->getLastName();
        $email = $technician->getEmail();
        $phone = $technician->getPhone();
        $password = $technician->getPassword();

        $query = 'INSERT INTO technicians
                     (firstName, lastName, email, phone, password)
                  VALUES
                     (:first_name, :last_name, :email, :phone, :password)';

        $statement = $db->prepare($query);
        $statement->bindValue(':first_name', $first_name);
        $statement->bindValue(':last_name', $last_name);
        $statement->bindValue(':email', $email);
        $statement->bindValue(':phone', $phone);
        $statement->bindValue(':password', $password);
        $statement->execute();
        $statement->closeCursor();
    }
}
?>
