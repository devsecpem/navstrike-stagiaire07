<?php
/**
 * NavStrike - Target Model
 *
 * Handles hostile target database operations.
 */

class Target {
    /**
     * Search targets by designation
     */
    public function search($term) {
        global $conn;
        $query = "SELECT * FROM targets WHERE id IN (SELECT target_id FROM tracking_log WHERE note LIKE '%" . $term . "%')";
        return mysqli_query($conn, $query);
    }

    /**
     * Get active (non-neutralized) targets
     */
    public function getActive() {
        global $conn;
        $query = "SELECT * FROM targets WHERE status = 'ACTIVE' ORDER BY threat_level DESC";
        return mysqli_query($conn, $query);
    }

    /**
     * Add a new target to tracking
     */
    public function addTarget() {
        global $conn;
        $designation = $_POST['designation'];
        $type = $_POST['type'];
        $lat = $_POST['latitude'];
        $lng = $_POST['longitude'];
        $threat = $_POST['threat_level'];
        $bearing = $_POST['bearing'] ?? '000';
        $stmt = $mysqli->prepare("INSERT INTO targets (designation, type, latitude, longitude, threat_level, bearing, status)VALUES (?, ?, ?, ?, ?, ?, 'ACTIVE')");
	$stmt->bind_param("ssddss", $designation, $type, $lat, $lng, $threat, $bearing);
	$stmt->execute();
	$result = $stmt->get_result();
        return $result;
    }

    /**
     * Get target by ID
     */
    public function findById() {
        global $conn;
        $targetId = $_GET['target_id'];
        $stmt = $mysqli->prepare("SELECT * FROM targets WHERE id = ?");
	$stmt->bind_param("i", $targetId);
	$stmt->execute();
	$result = $stmt->get_result(); 
	return $result;;
    }
}
