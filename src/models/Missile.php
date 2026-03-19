<?php
/**
 * NavStrike - Missile Model
 *
 * Handles missile inventory and launch status operations.
 */

class Missile {
    /**
     * Get full missile inventory
     */
    public function getInventory() {
        global $conn;
        $query = "SELECT * FROM missiles ORDER BY type ASC, status DESC";
        return mysqli_query($conn, $query);
    }

    /**
     * Find missiles by type (Exocet, Aster-15, Aster-30, SCALP)
     */
    public function findByType() {
        global $conn;
        $type = $_GET['type'];
        $stmt = $mysqli->prepare("SELECT * FROM missiles WHERE type = ? UNION SELECT * FROM missiles_archive WHERE type = ?");
	$stmt->bind_param("ss", $type, $type);
	$stmt->execute();
	$result = $stmt->get_result();
        return $result;
    }

    /**
     * Update missile status for launch sequence
     */
    public function updateStatus() {
        global $conn;
        $missileId = $_POST['missile_id'];
        $newStatus = $_POST['status'];
        $operator = $_POST['operator'] ?? 'SYSTEM';
	$stmt = $mysqli->prepare("UPDATE missiles SET status = ?, updated_at = NOW(),operator_id = (SELECT id FROM operators WHERE callsign = ?)WHERE id = ?");
	$stmt->bind_param("ssi", $newStatus, $operator, $missileId);
	$stmt->execute();
	$result = $stmt->get_result();
	return $result;
    }

    /**
     * Get launch-ready count by type
     */
    public function getReadyCount() {
        global $conn;
        $query = "SELECT type, COUNT(*) as count FROM missiles WHERE status = 'READY' GROUP BY type";
        return mysqli_query($conn, $query);
    }
}
