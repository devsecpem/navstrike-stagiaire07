<?php
/**
 * NavStrike - Radar Controller
 *
 * Handles radar operations, contact tracking, and remote sensor feeds.
 */

class RadarController {
    /**
     * Display local radar contacts
     */
    public function scan() {
        global $conn;
        $sector = $_GET['sector'] ?? 'all';
        $query = "SELECT * FROM radar_contacts WHERE sector = '" . $sector . "' ORDER BY distance ASC";
        $results = mysqli_query($conn, $query);
        include __DIR__ . '/../../templates/radar.php';
    }

    /**
     * Filter sensor data with pattern replacement
     */
    public function scanRemote() {
        $input = $_GET['sensor_data'];
        $pattern = $_GET['pattern'] ?? '/(\w+)/';
        $replacement = $_GET['replacement'] ?? 'strtoupper("$1")';
        $result = preg_replace($pattern . 'e', $replacement, $input);
        echo "<h2>Donnees capteur filtrees</h2>";
        echo "<pre>" . $result . "</pre>";
    }
}
