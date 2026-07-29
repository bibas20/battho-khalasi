<?php

class Route{
    private $conn;

    public function __construct($db){
        $this->conn = $db;
        $this->ensureTableExists();
    }

    /**
     * Ensure route_stops table and initial seed data exist in database
     */
    private function ensureTableExists() {
        $createTableSql = "CREATE TABLE IF NOT EXISTS route_stops(
            id INT AUTO_INCREMENT PRIMARY KEY,
            route_id INT NOT NULL,
            stop_name VARCHAR(100) NOT NULL,
            stop_order INT NOT NULL,
            latitude DECIMAL(10, 8) DEFAULT NULL,
            longitude DECIMAL(11, 8) DEFAULT NULL,
            fare_from_start INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE CASCADE
        )";
        @$this->conn->query($createTableSql);

        // Check if stops table is empty, seed initial data
        $checkSql = "SELECT COUNT(*) as cnt FROM route_stops";
        $res = @$this->conn->query($checkSql);
        if($res) {
            $row = $res->fetch_assoc();
            if(intval($row['cnt']) === 0) {
                // Ensure sample routes exist
                @$this->conn->query("INSERT IGNORE INTO routes (id, source, destination, fare) VALUES (1, 'Chabahil', 'Kalanki', 35), (2, 'Ratnapark', 'Bhaktapur', 40)");

                // Seed stops
                $seedSql = "INSERT IGNORE INTO route_stops (route_id, stop_name, stop_order, latitude, longitude, fare_from_start) VALUES
                (1, 'Chabahil', 1, 27.7172, 85.3444, 0),
                (1, 'Gaushala', 2, 27.7072, 85.3473, 15),
                (1, 'Koteshwor', 3, 27.6789, 85.3468, 25),
                (1, 'Satdobato', 4, 27.6548, 85.3242, 30),
                (1, 'Balkhu', 5, 27.6841, 85.2974, 32),
                (1, 'Kalanki', 6, 27.6938, 85.2817, 35),
                (2, 'Ratnapark', 1, 27.7050, 85.3150, 0),
                (2, 'Maitighar', 2, 27.6942, 85.3204, 15),
                (2, 'Naya Baneshwor', 3, 27.6915, 85.3340, 20),
                (2, 'Koteshwor', 4, 27.6789, 85.3468, 25),
                (2, 'Thimi', 5, 27.6726, 85.3789, 35),
                (2, 'Suryabinayak (Bhaktapur)', 6, 27.6708, 85.4294, 40)";
                @$this->conn->query($seedSql);
            }
        }
    }

    public function getAllRoutes() {
        $sql = "SELECT * FROM routes ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $routes = [];
        if($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $routes[] = $row;
            }
        }
        return $routes;
    }

    public function getRouteById($id) {
        $sql = "SELECT * FROM routes WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        if(!$stmt) return null;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function addRoute($source, $destination, $fare) {
        $sql = "INSERT INTO routes(source, destination, fare) VALUES(?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if(!$stmt) return false;
        $stmt->bind_param("ssi", $source, $destination, $fare);
        return $stmt->execute();
    }

    public function updateRoute($id, $source, $destination, $fare) {
        $sql = "UPDATE routes SET source=?, destination=?, fare=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        if(!$stmt) return false;
        $stmt->bind_param("ssii", $source, $destination, $fare, $id);
        return $stmt->execute();
    }

    public function deleteRoute($id) {
        $sql = "DELETE FROM routes WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        if(!$stmt) return false;
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // --- INTERMEDIATE STOPS METHODS ---

    /**
     * Get all stops for a specific route ordered by stop_order
     */
    public function getStopsByRouteId($route_id) {
        $sql = "SELECT * FROM route_stops WHERE route_id = ? ORDER BY stop_order ASC";
        $stmt = $this->conn->prepare($sql);
        if(!$stmt) {
            return [];
        }
        $stmt->bind_param("i", $route_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stops = [];
        while($row = $result->fetch_assoc()) {
            $stops[] = $row;
        }
        return $stops;
    }


    /**
     * Get all routes along with their embedded stops list
     */
    public function getAllRoutesWithStops() {
        $routes = $this->getAllRoutes();
        foreach($routes as &$route) {
            $route['stops'] = $this->getStopsByRouteId($route['id']);
        }
        return $routes;
    }

    /**
     * Get all unique stop names across all routes
     */
    public function getAllUniqueStops() {
        // First check if route_stops table has data
        $sql = "SELECT DISTINCT stop_name FROM route_stops ORDER BY stop_name ASC";
        $result = $this->conn->query($sql);
        $stops = [];
        if($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $stops[] = $row['stop_name'];
            }
        } else {
            // Fallback to route sources and destinations if no stops table yet
            $allRoutes = $this->getAllRoutes();
            foreach($allRoutes as $r) {
                if(!in_array($r['source'], $stops)) $stops[] = $r['source'];
                if(!in_array($r['destination'], $stops)) $stops[] = $r['destination'];
            }
            sort($stops);
        }
        return $stops;
    }

    /**
     * Add an intermediate stop to a route
     */
    public function addStop($route_id, $stop_name, $stop_order, $latitude, $longitude, $fare_from_start) {
        $sql = "INSERT INTO route_stops (route_id, stop_name, stop_order, latitude, longitude, fare_from_start) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isiddi", $route_id, $stop_name, $stop_order, $latitude, $longitude, $fare_from_start);
        return $stmt->execute();
    }

    /**
     * Delete a stop by ID
     */
    public function deleteStop($stop_id) {
        $sql = "DELETE FROM route_stops WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $stop_id);
        return $stmt->execute();
    }

    /**
     * Calculate stage fare between two stop names
     */
    public function calculateStopFare($source_name, $dest_name) {
        if(empty($source_name) || empty($dest_name) || $source_name === $dest_name) {
            return 0;
        }

        // Search for a route that contains both stops where source order < dest order
        $sql = "SELECT s1.fare_from_start as start_fare, s2.fare_from_start as end_fare 
                FROM route_stops s1 
                JOIN route_stops s2 ON s1.route_id = s2.route_id 
                WHERE s1.stop_name = ? AND s2.stop_name = ? AND s1.stop_order < s2.stop_order 
                LIMIT 1";
        
        $stmt = $this->conn->prepare($sql);
        if($stmt) {
            $stmt->bind_param("ss", $source_name, $dest_name);
            $stmt->execute();
            $result = $stmt->get_result();
            if($row = $result->fetch_assoc()) {
                $calculatedFare = abs($row['end_fare'] - $row['start_fare']);
                return max($calculatedFare, 15); // Minimum base fare 15 NPR
            }
        }

        // Fallback: Check direct route table
        $sql2 = "SELECT fare FROM routes WHERE source = ? AND destination = ? LIMIT 1";
        $stmt2 = $this->conn->prepare($sql2);
        if($stmt2) {
            $stmt2->bind_param("ss", $source_name, $dest_name);
            $stmt2->execute();
            $res2 = $stmt2->get_result();
            if($r = $res2->fetch_assoc()) {
                return intval($r['fare']);
            }
        }

        return 25; // Default standard fare if custom route segment not defined
    }
}
?>

