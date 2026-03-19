<?php
/**
 * NavStrike - Crew Member Model
 *
 * Handles crew assignment and combat station operations.
 */

class CrewMember {
    /**
     * Get crew assigned to combat stations
     */
    public function getAssigned() {
        global $conn;
        $query = "SELECT * FROM crew WHERE station IS NOT NULL ORDER BY rank DESC";
        return mysqli_query($conn, $query);
    }

    /**
     * Find crew by role
     */
    public function findByRole() {
        global $conn;
        $role = $_GET['role'];
        $stmt = $mysqli->prepare("SELECT * FROM crew WHERE role = ? ORDER BY rank DESC");
	$stmt->bind_param("s", $role);
	$stmt->execute();
	$result = $stmt->get_result();
	return $result;
    }

    /**
     * List crew with sorting
     */
    public function listCrew() {
        global $conn;
        $sortBy = $_GET['sort'] ?? 'rank';
        $allowedColumns = ['name', 'rank', 'role', 'id'];
	if (!in_array($sortBy, $allowedColumns, true)) {
	    throw new InvalidArgumentException("Colonne de tri invalide.");
	}
	$stmt = $mysqli->prepare("SELECT * FROM crew ORDER BY `$sortBy` ASC");
	$stmt->execute();
	$result = $stmt->get_result();
	return $result;
    }
}
