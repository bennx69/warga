<?php
header('Content-Type: application/json');

$host = 'localhost';
$user = 'root';
$pass = ''; // Ganti jika ada password
$port = 3306;

try {
    $pdo = new PDO("mysql:host=$host;port=$port", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    if (isset($_GET['action'])) {
        switch ($_GET['action']) {
            case 'get_databases':
                $stmt = $pdo->query("SHOW DATABASES");
                $databases = $stmt->fetchAll(PDO::FETCH_COLUMN);
                $databases = array_filter($databases, function($db) {
                    return !in_array($db, ['information_schema', 'mysql', 'performance_schema', 'sys']);
                });
                echo json_encode(['success' => true, 'databases' => array_values($databases)]);
                break;
                
            case 'get_tables':
                $database = $_GET['database'];
                $pdo->exec("USE `$database`");
                $stmt = $pdo->query("SHOW TABLES");
                $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                echo json_encode(['success' => true, 'tables' => $tables]);
                break;
                
            case 'export':
                $data = json_decode(file_get_contents('php://input'), true);
                $database = $data['database'];
                $tables = $data['tables'];
                $mode = $data['mode'];
                
                $pdo = new PDO("mysql:host=$host;port=$port;dbname=$database", $user, $pass);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                $sql = "-- Database Export: $database\n";
                $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
                $sql .= "CREATE DATABASE IF NOT EXISTS `$database`;\n";
                $sql .= "USE `$database`;\n\n";
                
                foreach ($tables as $table) {
                    if ($mode === 'structure' || $mode === 'both') {
                        $sql .= "-- Table structure for `$table`\n";
                        $sql .= "DROP TABLE IF EXISTS `$table`;\n";
                        
                        $stmt = $pdo->query("SHOW CREATE TABLE `$table`");
                        $row = $stmt->fetch(PDO::FETCH_ASSOC);
                        $sql .= $row['Create Table'] . ";\n\n";
                    }
                    
                    if ($mode === 'data' || $mode === 'both') {
                        $sql .= "-- Data for table `$table`\n";
                        
                        if ($mode === 'data') {
                            $sql .= "TRUNCATE TABLE `$table`;\n";
                        }
                        
                        $stmt = $pdo->query("SELECT * FROM `$table`");
                        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        if (count($rows) > 0) {
                            foreach ($rows as $row) {
                                $values = array_map(function($val) use ($pdo) {
                                    return $val === null ? 'NULL' : $pdo->quote($val);
                                }, array_values($row));
                                
                                $sql .= "INSERT INTO `$table` VALUES (" . implode(', ', $values) . ");\n";
                            }
                            $sql .= "\n";
                        }
                    }
                }
                
                header('Content-Type: application/sql');
                header('Content-Disposition: attachment; filename="' . $database . '_' . time() . '.sql"');
                echo $sql;
                exit;
        }
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

if (isset($_POST['mode']) && isset($_FILES['sql_file'])) {
    $mode = $_POST['mode'];
    $sqlFile = $_FILES['sql_file']['tmp_name'];
    
    try {
        $sql = file_get_contents($sqlFile);
        
        $pdo = new PDO("mysql:host=$host;port=$port", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $pdo->exec($sql);
        
        echo json_encode(['success' => true, 'message' => 'Import berhasil! Database dan tabel telah dibuat/diperbarui.']);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>