<?php
/**
 * Database Export Script using PHP
 * This script exports the WordPress database to a SQL file
 */

// Load WordPress
require_once( __DIR__ . '/wp-load.php' );

global $wpdb;

$timestamp = date( 'Y-m-d_H-i-s' );

// Try to write to the project root first, if not, use a writable directory
$backup_filename = __DIR__ . '/emsundecor_production_' . $timestamp . '.sql';

// If not writable, try wp-content
if ( ! is_writable( dirname( $backup_filename ) ) ) {
	$backup_filename = WP_CONTENT_DIR . '/emsundecor_production_' . $timestamp . '.sql';
}

// Get all tables
$tables = $wpdb->get_col( 'SHOW TABLES' );

$sql_content = "-- EMSUNDECOR WordPress Database Backup\n";
$sql_content .= "-- Generated: " . current_time( 'mysql' ) . "\n";
$sql_content .= "-- Host: " . DB_HOST . "\n";
$sql_content .= "-- Database: " . DB_NAME . "\n\n";

$sql_content .= "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n";
$sql_content .= "START TRANSACTION;\n";
$sql_content .= "SET time_zone = '+00:00';\n\n";

$sql_content .= "/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;\n";
$sql_content .= "/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;\n";
$sql_content .= "/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;\n";
$sql_content .= "/*!40101 SET NAMES utf8mb4 */;\n\n";

foreach ( $tables as $table ) {
	// Drop table if exists
	$sql_content .= "DROP TABLE IF EXISTS `" . $table . "`;\n";
	
	// Get create table statement
	$create_table = $wpdb->get_row( "SHOW CREATE TABLE `" . $table . "`", ARRAY_A );
	$sql_content .= $create_table['Create Table'] . ";\n\n";
	
	// Get all rows from table
	$rows = $wpdb->get_results( "SELECT * FROM `" . $table . "`", ARRAY_A );
	
	if ( ! empty( $rows ) ) {
		$sql_content .= "INSERT INTO `" . $table . "` VALUES\n";
		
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
			$sql_content .= "(" . implode( ', ', $values ) . ")";
			
			if ( $index < $row_count - 1 ) {
				$sql_content .= ",\n";
			} else {
				$sql_content .= ";\n";
			}
		}
		$sql_content .= "\n";
	}
}

$sql_content .= "COMMIT;\n";
$sql_content .= "/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;\n";
$sql_content .= "/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;\n";
$sql_content .= "/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;\n";

// Write to file
if ( file_put_contents( $backup_filename, $sql_content ) !== false ) {
	$file_size = filesize( $backup_filename );
	echo "✅ Database backup created successfully!\n";
	echo "File: " . basename( $backup_filename ) . "\n";
	echo "Size: " . number_format( $file_size / 1024 / 1024, 2 ) . " MB\n";
	echo "Path: " . $backup_filename . "\n";
	echo "Download URL: /emsundecor_production_" . $timestamp . ".sql\n";
} else {
	echo "❌ Failed to write backup file to " . $backup_filename . "\n";
	echo "Directory not writable: " . dirname( $backup_filename ) . "\n";
}
?>
