<?php

class Route{
    private $conn;

    public function __construct($db){
        $this->conn = $db;
    }

    public function getAllRoutes() {
        $sql = "SELECT * FROM routes ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $routes = [];
        if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $routes[] = $row;
            }
        }
        return $routes;
    }

    public function getRouteById($id) {
        $sql = "SELECT * FROM routes WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function addRoute($source, $destination, $fare) {
        $sql = "INSERT INTO routes(source, destination, fare) VALUES(?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $source, $destination, $fare);
        return $stmt->execute();
    }

    public function updateRoute($id, $source, $destination, $fare) {
        $sql = "UPDATE routes SET source=?, destination=?, fare=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssii", $source, $destination, $fare, $id);
        return $stmt->execute();
    }

    public function deleteRoute($id) {
        $sql = "DELETE FROM routes WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
