<?php
/**
 * Database Export Script - Direct Download
 * This script exports the WordPress database and forces download
 */

// Disable any output buffering
@ob_end_clean();

// Load WordPress
require_once( __DIR__ . '/wp-load.php' );

global $wpdb;

$timestamp = date( 'Y-m-d_H-i-s' );
$filename = 'emsundecor_production_' . $timestamp . '.sql';

// Set headers for download
header( 'Content-Type: application/octet-stream' );
header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
header( 'Cache-Control: no-cache, no-store, must-revalidate' );
header( 'Pragma: no-cache' );
header( 'Expires: 0' );

// Get all tables
$tables = $wpdb->get_col( 'SHOW TABLES' );

echo "-- EMSUNDECOR WordPress Database Backup\n";
echo "-- Generated: " . current_time( 'mysql' ) . "\n";
echo "-- Host: " . DB_HOST . "\n";
echo "-- Database: " . DB_NAME . "\n\n";

echo "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n";
echo "START TRANSACTION;\n";
echo "SET time_zone = '+00:00';\n\n";

echo "/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;\n";
echo "/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;\n";
echo "/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;\n";
echo "/*!40101 SET NAMES utf8mb4 */;\n\n";

foreach ( $tables as $table ) {
	// Drop table if exists
	echo "DROP TABLE IF EXISTS `" . $table . "`;\n";
	
	// Get create table statement
	$create_table = $wpdb->get_row( "SHOW CREATE TABLE `" . $table . "`", ARRAY_A );
	echo $create_table['Create Table'] . ";\n\n";
	
	// Get all rows from table
	$rows = $wpdb->get_results( "SELECT * FROM `" . $table . "`", ARRAY_A );
	
	if ( ! empty( $rows ) ) {
		echo "INSERT INTO `" . $table . "` VALUES\n";
		
		$row_count = count( $rows );
		foreach ( $rows as $index => $row ) {
			$values = array();
			foreach ( $row as $value ) {
				if ( is_null( $value ) ) {
					$values[] = 'NULL';
				} else {
					$values[] = "'" . addslashes( $value ) . "'";
				}
			}
			echo "(" . implode( ', ', $values ) . ")";
			
			if ( $index < $row_count - 1 ) {
				echo ",\n";
			} else {
				echo ";\n";
			}
		}
		echo "\n";
	}
}

echo "COMMIT;\n";
echo "/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;\n";
echo "/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;\n";
echo "/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;\n";
?>
