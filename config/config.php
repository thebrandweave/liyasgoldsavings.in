<?php
date_default_timezone_set('Asia/Kolkata');

class Database
{
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    // Base URL configuration
    public static $baseUrl = "https://liyasgoldsavings.in/";

    public function getConnection()
    {
        $this->conn = null;

        // Automatically detect if running locally (localhost / Windows)
        $isLocalhost = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1']) || 
                       (isset($_SERVER['SERVER_ADDR']) && $_SERVER['SERVER_ADDR'] === '127.0.0.1') ||
                       strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';

        if ($isLocalhost) {
            $this->host = "127.0.0.1";
            $this->db_name = "lbnew"; 
            $this->username = "root";
            $this->password = "";
        } else {
            $this->host = "localhost";
            $this->db_name = "u232955123_LB_DB";
            $this->username = "u232955123_LB_DB";
            $this->password = "Brandweave@24";
        }

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Ensure CustomerUniqueID sequence starts at LC1000 using CustomerLCCounter
            static $triggerChecked = false;
            if (!$triggerChecked) {
                $triggerChecked = true;
                try {
                    // 1. Create dedicated CustomerLCCounter sequence table starting at 1000
                    $this->conn->exec("
                        CREATE TABLE IF NOT EXISTS CustomerLCCounter (
                            id INT PRIMARY KEY AUTO_INCREMENT
                        ) AUTO_INCREMENT = 1000
                    ");

                    // 2. Remap any customer created as LC17862 to LC1000
                    $this->conn->exec("UPDATE Customers SET CustomerUniqueID = 'LC1000' WHERE CustomerUniqueID = 'LC17862'");
                    $this->conn->exec("UPDATE WalletLogs SET Message = REPLACE(Message, 'LC17862', 'LC1000') WHERE Message LIKE '%LC17862%'");
                    $this->conn->exec("UPDATE ActivityLogs SET Details = REPLACE(Details, 'LC17862', 'LC1000') WHERE Details LIKE '%LC17862%'");

                    // 3. Align CustomerLCCounter auto_increment to max(1001, max_lc + 1)
                    $maxLcStmt = $this->conn->query("
                        SELECT MAX(CAST(SUBSTRING(CustomerUniqueID, 3) AS UNSIGNED)) as max_num 
                        FROM Customers 
                        WHERE CustomerUniqueID LIKE 'LC%' AND CustomerUniqueID != 'LC17862'
                    ");
                    $maxLc = (int)($maxLcStmt ? $maxLcStmt->fetchColumn() : 0);
                    if ($maxLc >= 1000) {
                        $this->conn->exec("INSERT IGNORE INTO CustomerLCCounter (id) VALUES ($maxLc)");
                        $nextAuto = $maxLc + 1;
                        $this->conn->exec("ALTER TABLE CustomerLCCounter AUTO_INCREMENT = $nextAuto");
                    }

                    // 4. Ensure trigger uses CustomerLCCounter and starts from LC1000
                    $trigStmt = $this->conn->query("SHOW CREATE TRIGGER before_customers_insert");
                    $trig = $trigStmt ? $trigStmt->fetch(PDO::FETCH_ASSOC) : null;
                    $sql = $trig ? ($trig['SQL Original Statement'] ?? '') : '';
                    if (empty($sql) || stripos($sql, 'CustomerLCCounter') === false) {
                        $this->conn->exec("DROP TRIGGER IF EXISTS before_customers_insert");
                        $this->conn->exec("
                            CREATE TRIGGER before_customers_insert
                            BEFORE INSERT ON Customers
                            FOR EACH ROW
                            BEGIN
                                DECLARE newCounter INT;
                                IF NEW.CustomerUniqueID IS NULL OR NEW.CustomerUniqueID = '' OR NEW.CustomerUniqueID LIKE 'LB%' OR NEW.CustomerUniqueID = 'LC17862' THEN
                                    INSERT INTO CustomerLCCounter () VALUES ();
                                    SET newCounter = (SELECT MAX(id) FROM CustomerLCCounter);
                                    SET NEW.CustomerUniqueID = CONCAT('LC', newCounter);
                                END IF;
                            END
                        ");
                    }
                } catch (Throwable $t) {
                    // Fail gracefully if database privileges restrict trigger modification
                }
            }
        } catch (PDOException $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            $this->conn = null;
        }
    
        return $this->conn;
    }
}


class EmailConfig {
    public static $smtpHost = "smtp.hostinger.com";
    public static $smtpPort = 465;
    public static $smtpUser = "info@liyasgoldsavings.in"; // Set Hostinger SMTP username
    public static $smtpPass = "vwd4-qpbx-ibti-mkph";                         // Set Hostinger SMTP password
    public static $fromEmail = "info@liyasgoldsavings.in";
    public static $fromName = "Liyas Gold Savings Careers";
}
