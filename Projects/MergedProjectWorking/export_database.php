<?php
/**
 * Unified Insurance Database Export
 * Exports complete unified_insurance database with schema and data
 */

try {
    $pdo = new PDO('mysql:host=localhost;dbname=unified_insurance;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = "-- ============================================================================\n";
    $sql .= "-- UNIFIED INSURANCE MANAGEMENT SYSTEM - DATABASE EXPORT\n";
    $sql .= "-- Database: unified_insurance\n";
    $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
    $sql .= "-- ============================================================================\n\n";
    
    $sql .= "-- Drop and create database\n";
    $sql .= "DROP DATABASE IF EXISTS `unified_insurance`;\n";
    $sql .= "CREATE DATABASE `unified_insurance` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\n";
    $sql .= "USE `unified_insurance`;\n\n";
    
    $sql .= "-- ============================================================================\n";
    $sql .= "-- TABLE SCHEMAS\n";
    $sql .= "-- ============================================================================\n\n";
    
    $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
    
    // Get all table create statements
    $result = $pdo->query("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA='unified_insurance'");
    $tables = $result->fetchAll(PDO::FETCH_COLUMN);
    sort($tables);
    
    foreach ($tables as $table) {
        $result = $pdo->query("SHOW CREATE TABLE `$table`");
        $row = $result->fetch(PDO::FETCH_ASSOC);
        $createStatement = $row['Create Table'];
        
        $sql .= "-- Table: " . strtoupper($table) . "\n";
        $sql .= "DROP TABLE IF EXISTS `$table`;\n";
        $sql .= $createStatement . ";\n\n";
    }
    
    $sql .= "SET FOREIGN_KEY_CHECKS=1;\n\n";
    
    $sql .= "-- ============================================================================\n";
    $sql .= "-- TABLE DATA\n";
    $sql .= "-- ============================================================================\n\n";
    
    $rowCounts = [];
    
    foreach ($tables as $table) {
        $result = $pdo->query("SELECT * FROM `$table`");
        $rows = $result->fetchAll(PDO::FETCH_ASSOC);
        $rowCounts[$table] = count($rows);
        
        if (!empty($rows)) {
            $sql .= "-- Data for table: " . strtoupper($table) . " (" . count($rows) . " rows)\n";
            
            $result = $pdo->query("DESCRIBE `$table`");
            $columns = $result->fetchAll(PDO::FETCH_ASSOC);
            $columnNames = array_column($columns, 'Field');
            
            foreach ($rows as $row) {
                $columnList = '`' . implode('`, `', $columnNames) . '`';
                $values = [];
                
                foreach ($columnNames as $col) {
                    $value = $row[$col];
                    if ($value === null) {
                        $values[] = 'NULL';
                    } else {
                        $values[] = "'" . addslashes($value) . "'";
                    }
                }
                
                $valueList = implode(', ', $values);
                $sql .= "INSERT INTO `$table` ($columnList) VALUES ($valueList);\n";
            }
            
            $sql .= "\n";
        } else {
            $sql .= "-- Table: " . strtoupper($table) . " (empty)\n\n";
        }
    }
    
    echo "\n=== ROW COUNTS BY TABLE ===\n\n";
    foreach ($rowCounts as $table => $count) {
        echo str_pad($table, 20) . ": " . str_pad($count, 5) . " rows\n";
    }
    
    $sql .= "\n-- ============================================================================\n";
    $sql .= "-- EXPORT SUMMARY\n";
    $sql .= "-- ============================================================================\n";
    $sql .= "-- Export completed: " . date('Y-m-d H:i:s') . "\n";
    $sql .= "-- Total tables: " . count($tables) . "\n";
    
    $totalRows = array_sum($rowCounts);
    
    $sql .= "-- Total rows: " . $totalRows . "\n";
    $sql .= "-- Database: unified_insurance\n";
    $sql .= "-- Charset: utf8mb4\n";
    
    $sql .= "\n-- TABLE ROW BREAKDOWN:\n";
    foreach ($rowCounts as $table => $count) {
        $sql .= "--   " . str_pad($table, 20) . ": " . str_pad($count, 5) . " rows\n";
    }
    
    $sql .= "\n-- ============================================================================\n";
    
    $outputFile = 'c:\\xampp\\htdocs\\Projects\\MergedProjectWorking\\unified_insurance_full_export.sql';
    file_put_contents($outputFile, $sql);
    
    echo "\n=== EXPORT VERIFICATION ===\n";
    echo "Total tables: " . count($tables) . "\n";
    echo "Total rows: " . $totalRows . "\n";
    echo "Export completed!\n";
    echo "File saved to: $outputFile\n";
    echo "File size: " . round(filesize($outputFile) / 1024, 2) . " KB\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    die(1);
}
?>
