<!doctype html>
<html lang="id">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Database Export/Import Manager</title>
  <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100%;
            padding: 20px;
        }
        
        html {
            height: 100%;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header p {
            opacity: 0.9;
            font-size: 14px;
        }
        
        .tabs {
            display: flex;
            background: #f8f9fa;
            border-bottom: 2px solid #e9ecef;
        }
        
        .tab {
            flex: 1;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            font-weight: 600;
            color: #6c757d;
            transition: all 0.3s;
            border: none;
            background: transparent;
            font-size: 16px;
        }
        
        .tab:hover {
            background: #e9ecef;
        }
        
        .tab.active {
            color: #667eea;
            background: white;
            border-bottom: 3px solid #667eea;
        }
        
        .content {
            padding: 30px;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        
        select, input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: border 0.3s;
        }
        
        select:focus, input[type="file"]:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .checkbox-group {
            max-height: 300px;
            overflow-y: auto;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            background: #f8f9fa;
        }
        
        .checkbox-item {
            padding: 10px;
            margin-bottom: 8px;
            background: white;
            border-radius: 6px;
            display: flex;
            align-items: center;
            transition: all 0.2s;
        }
        
        .checkbox-item:hover {
            background: #e7f3ff;
            transform: translateX(5px);
        }
        
        .checkbox-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 10px;
            cursor: pointer;
        }
        
        .checkbox-item label {
            margin: 0;
            cursor: pointer;
            font-weight: 500;
            flex: 1;
        }
        
        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }
        
        .radio-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            background: #f8f9fa;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }
        
        .radio-item:hover {
            background: #e7f3ff;
        }
        
        .radio-item input[type="radio"] {
            width: 18px;
            height: 18px;
            margin-right: 10px;
            cursor: pointer;
        }
        
        .radio-item input[type="radio"]:checked + label {
            color: #667eea;
            font-weight: 600;
        }
        
        .radio-item.selected {
            background: #e7f3ff;
            border-color: #667eea;
        }
        
        .btn {
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn-primary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(17, 153, 142, 0.3);
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
            animation: slideDown 0.3s;
        }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .alert.show {
            display: block;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border-left: 4px solid #17a2b8;
        }
        
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }
        
        .loading.show {
            display: block;
        }
        
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .info-box h3 {
            color: #1976D2;
            margin-bottom: 8px;
            font-size: 16px;
        }
        
        .info-box ul {
            margin-left: 20px;
            color: #555;
        }
        
        .info-box li {
            margin-bottom: 5px;
            font-size: 14px;
        }
        
        .select-all {
            padding: 10px;
            background: #667eea;
            color: white;
            border-radius: 6px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            font-weight: 600;
        }
        
        .select-all input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 10px;
            cursor: pointer;
        }
    </style>
  <style>@view-transition { navigation: auto; }</style>
  <script src="/_sdk/data_sdk.js" type="text/javascript"></script>
  <script src="/_sdk/element_sdk.js" type="text/javascript"></script>
  <script src="https://cdn.tailwindcss.com" type="text/javascript"></script>
 </head>
 <body>
  <div class="container">
   <header class="header">
    <h1>🗄️ Database Export/Import Manager</h1>
    <p>Kelola Export &amp; Import Database MySQL dengan Mudah</p>
   </header>
   <div class="tabs"><button class="tab active" onclick="switchTab('export')">📤 Export Database</button> <button class="tab" onclick="switchTab('import')">📥 Import Database</button>
   </div>
   <main class="content"><!-- EXPORT TAB -->
    <div id="export-tab" class="tab-content active">
     <div class="info-box">
      <h3>ℹ️ Cara Export:</h3>
      <ul>
       <li>Pilih database yang ingin di-export</li>
       <li>Pilih tabel (bisa satu atau lebih)</li>
       <li>Pilih mode: Struktur saja, Data saja, atau Keduanya</li>
       <li>Klik tombol Export untuk download file .sql</li>
      </ul>
     </div>
     <div id="export-alert" class="alert"></div>
     <form id="export-form">
      <div class="form-group"><label for="export-database">Pilih Database:</label> <select id="export-database" required> <option value="">-- Pilih Database --</option> </select>
      </div>
      <div class="form-group" id="export-tables-group" style="display:none;"><label>Pilih Tabel:</label>
       <div class="select-all"><input type="checkbox" id="select-all-export"> <label for="select-all-export" style="cursor:pointer;">Pilih Semua Tabel</label>
       </div>
       <div id="export-tables" class="checkbox-group"></div>
      </div>
      <div class="form-group"><label>Mode Export:</label>
       <div class="radio-group">
        <div class="radio-item"><input type="radio" id="mode-structure" name="export-mode" value="structure" checked> <label for="mode-structure">Struktur Tabel Saja</label>
        </div>
        <div class="radio-item"><input type="radio" id="mode-data" name="export-mode" value="data"> <label for="mode-data">Data Tabel Saja</label>
        </div>
        <div class="radio-item"><input type="radio" id="mode-both" name="export-mode" value="both"> <label for="mode-both">Struktur + Data</label>
        </div>
       </div>
      </div>
      <div class="btn-group"><button type="submit" class="btn btn-primary"> <span>📥</span> Export Database </button>
      </div>
     </form>
     <div id="export-loading" class="loading">
      <div class="spinner"></div>
      <p>Sedang memproses export...</p>
     </div>
    </div><!-- IMPORT TAB -->
    <div id="import-tab" class="tab-content">
     <div class="info-box">
      <h3>ℹ️ Cara Import:</h3>
      <ul>
       <li>Pilih file .sql hasil export</li>
       <li>Pilih mode import (Replace akan menghapus data lama)</li>
       <li>Database akan dibuat otomatis jika belum ada</li>
       <li>Klik tombol Import untuk menjalankan</li>
      </ul>
     </div>
     <div id="import-alert" class="alert"></div>
     <form id="import-form">
      <div class="form-group"><label for="import-file">Pilih File SQL:</label> <input type="file" id="import-file" accept=".sql" required>
      </div>
      <div class="form-group"><label>Mode Import:</label>
       <div class="radio-group">
        <div class="radio-item"><input type="radio" id="import-replace" name="import-mode" value="replace" checked> <label for="import-replace">Replace (Hapus &amp; Ganti Data Lama)</label>
        </div>
        <div class="radio-item"><input type="radio" id="import-append" name="import-mode" value="append"> <label for="import-append">Append (Tambahkan ke Data Lama)</label>
        </div>
       </div>
      </div>
      <div class="btn-group"><button type="submit" class="btn btn-success"> <span>📤</span> Import Database </button>
      </div>
     </form>
     <div id="import-loading" class="loading">
      <div class="spinner"></div>
      <p>Sedang memproses import...</p>
     </div>
    </div>
   </main>
  </div>
  <script>
        // Konfigurasi Database
        const DB_CONFIG = {
            host: 'localhost',
            user: 'root',
            password: '', // Ganti jika ada password
            port: 3306
        };

        // Switch Tab
        function switchTab(tabName) {
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
            
            event.target.classList.add('active');
            document.getElementById(tabName + '-tab').classList.add('active');
        }

        // Show Alert
        function showAlert(elementId, message, type) {
            const alert = document.getElementById(elementId);
            alert.className = `alert alert-${type} show`;
            alert.textContent = message;
            
            setTimeout(() => {
                alert.classList.remove('show');
            }, 5000);
        }

        // Load Databases
        async function loadDatabases() {
            try {
                const response = await fetch('api.php?action=get_databases');
                const text = await response.text();
                
                // Debug: tampilkan response
                console.log('Response:', text);
                
                // Cek apakah PHP berjalan
                if (text.trim().startsWith('<!DOCTYPE') || text.trim().startsWith('<html')) {
                    showAlert('export-alert', '❌ PHP tidak berjalan! SOLUSI: 1) Pastikan Laragon RUNNING (Start All), 2) Buat file api.php (lihat console untuk kode), 3) Refresh halaman', 'error');
                    console.error('PHP tidak diproses. Response adalah HTML, bukan JSON.');
                    console.error('BUAT FILE BARU: api.php dengan kode berikut:');
                    console.log(`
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
                $pdo->exec("USE \\`$database\\`");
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
                
                $sql = "-- Database Export: $database\\n";
                $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\\n\\n";
                $sql .= "CREATE DATABASE IF NOT EXISTS \\`$database\\`;\\n";
                $sql .= "USE \\`$database\\`;\\n\\n";
                
                foreach ($tables as $table) {
                    if ($mode === 'structure' || $mode === 'both') {
                        $sql .= "-- Table structure for \\`$table\\`\\n";
                        $sql .= "DROP TABLE IF EXISTS \\`$table\\`;\\n";
                        
                        $stmt = $pdo->query("SHOW CREATE TABLE \\`$table\\`");
                        $row = $stmt->fetch(PDO::FETCH_ASSOC);
                        $sql .= $row['Create Table'] . ";\\n\\n";
                    }
                    
                    if ($mode === 'data' || $mode === 'both') {
                        $sql .= "-- Data for table \\`$table\\`\\n";
                        
                        if ($mode === 'data') {
                            $sql .= "TRUNCATE TABLE \\`$table\\`;\\n";
                        }
                        
                        $stmt = $pdo->query("SELECT * FROM \\`$table\\`");
                        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        if (count($rows) > 0) {
                            foreach ($rows as $row) {
                                $values = array_map(function($val) use ($pdo) {
                                    return $val === null ? 'NULL' : $pdo->quote($val);
                                }, array_values($row));
                                
                                $sql .= "INSERT INTO \\`$table\\` VALUES (" . implode(', ', $values) . ");\\n";
                            }
                            $sql .= "\\n";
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
                    `);
                    return;
                }
                
                let result;
                try {
                    result = JSON.parse(text);
                } catch (e) {
                    showAlert('export-alert', 'Error parsing response. Lihat console untuk detail.', 'error');
                    console.error('Parse error:', e);
                    console.error('Response text:', text);
                    return;
                }
                
                if (result.success) {
                    const select = document.getElementById('export-database');
                    select.innerHTML = '<option value="">-- Pilih Database --</option>';
                    
                    if (result.databases && result.databases.length > 0) {
                        result.databases.forEach(db => {
                            const option = document.createElement('option');
                            option.value = db;
                            option.textContent = db;
                            select.appendChild(option);
                        });
                        showAlert('export-alert', `✅ Berhasil memuat ${result.databases.length} database`, 'success');
                    } else {
                        showAlert('export-alert', 'Tidak ada database ditemukan', 'info');
                    }
                } else {
                    showAlert('export-alert', 'Gagal memuat database: ' + (result.message || 'Unknown error'), 'error');
                }
            } catch (error) {
                showAlert('export-alert', 'Gagal memuat database: ' + error.message, 'error');
                console.error('Load databases error:', error);
            }
        }

        // Load Tables
        async function loadTables(database) {
            try {
                const response = await fetch(`api.php?action=get_tables&database=${database}`);
                const result = await response.json();
                
                if (result.success) {
                    const container = document.getElementById('export-tables');
                    container.innerHTML = '';
                    
                    result.tables.forEach(table => {
                        const div = document.createElement('div');
                        div.className = 'checkbox-item';
                        div.innerHTML = `
                            <input type="checkbox" id="table-${table}" name="tables[]" value="${table}">
                            <label for="table-${table}">${table}</label>
                        `;
                        container.appendChild(div);
                    });
                    
                    document.getElementById('export-tables-group').style.display = 'block';
                }
            } catch (error) {
                showAlert('export-alert', 'Gagal memuat tabel: ' + error.message, 'error');
            }
        }

        // Select All Tables
        document.getElementById('select-all-export').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('#export-tables input[type="checkbox"]');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });

        // Database Change Event
        document.getElementById('export-database').addEventListener('change', function() {
            if (this.value) {
                loadTables(this.value);
            } else {
                document.getElementById('export-tables-group').style.display = 'none';
            }
        });

        // Radio Button Styling
        document.querySelectorAll('.radio-item').forEach(item => {
            item.addEventListener('click', function() {
                const radio = this.querySelector('input[type="radio"]');
                radio.checked = true;
                
                this.parentElement.querySelectorAll('.radio-item').forEach(r => r.classList.remove('selected'));
                this.classList.add('selected');
            });
        });

        // Export Form Submit
        document.getElementById('export-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const database = document.getElementById('export-database').value;
            const tables = Array.from(document.querySelectorAll('#export-tables input:checked')).map(cb => cb.value);
            const mode = document.querySelector('input[name="export-mode"]:checked').value;
            
            if (tables.length === 0) {
                showAlert('export-alert', 'Pilih minimal satu tabel!', 'error');
                return;
            }
            
            document.getElementById('export-loading').classList.add('show');
            
            try {
                const response = await fetch('api.php?action=export', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ database, tables, mode })
                });
                
                const blob = await response.blob();
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `${database}_${new Date().getTime()}.sql`;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);
                
                showAlert('export-alert', 'Export berhasil! File sedang diunduh...', 'success');
            } catch (error) {
                showAlert('export-alert', 'Export gagal: ' + error.message, 'error');
            } finally {
                document.getElementById('export-loading').classList.remove('show');
            }
        });

        // Import Form Submit
        document.getElementById('import-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const fileInput = document.getElementById('import-file');
            const mode = document.querySelector('input[name="import-mode"]:checked').value;
            
            if (!fileInput.files[0]) {
                showAlert('import-alert', 'Pilih file SQL terlebih dahulu!', 'error');
                return;
            }
            
            const formData = new FormData();
            formData.append('sql_file', fileInput.files[0]);
            formData.append('mode', mode);
            
            document.getElementById('import-loading').classList.add('show');
            
            try {
                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showAlert('import-alert', result.message, 'success');
                    fileInput.value = '';
                } else {
                    showAlert('import-alert', 'Import gagal: ' + result.message, 'error');
                }
            } catch (error) {
                showAlert('import-alert', 'Import gagal: ' + error.message, 'error');
            } finally {
                document.getElementById('import-loading').classList.remove('show');
            }
        });

        // Load databases on page load
        loadDatabases();
    </script>
 <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'99ff6a05037a0884',t:'MTc2MzM4NDQ1OS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>