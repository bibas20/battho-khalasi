<?php

class Bus{
    private $conn;

    public function __construct($db){
        $this->conn = $db;
    }

    public function getAllBuses() {
        // Join with routes to get the route source and destination
        $sql = "SELECT buses.*, routes.source, routes.destination 
                FROM buses 
                LEFT JOIN routes ON buses.route_id = routes.id 
                ORDER BY buses.id DESC";
        $result = $this->conn->query($sql);
        $buses = [];
        if($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $buses[] = $row;
            }
        }
        return $buses;
    }

    public function addBus($bus_number, $capacity, $route_id) {
        $sql = "INSERT INTO buses(bus_number, capacity, route_id) VALUES(?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if($route_id == "") $route_id = null;
        $stmt->bind_param("sii", $bus_number, $capacity, $route_id);
        return $stmt->execute();
    }

    public function updateBus($id, $bus_number, $capacity, $route_id) {
        $sql = "UPDATE buses SET bus_number=?, capacity=?, route_id=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        if($route_id == "") $route_id = null;
        $stmt->bind_param("siii", $bus_number, $capacity, $route_id, $id);
        return $stmt->execute();
    }

    public function deleteBus($id) {
        $sql = "DELETE FROM buses WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
