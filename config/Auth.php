<?php
class Auth {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function validateApiKey() {
        $apiKey = $this->getApiKeyFromHeader();

        if (!$apiKey) {
            return false;
        }

        try {
            $query = "SELECT id, user_id, is_active FROM api_keys WHERE api_key = :api_key LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':api_key', $apiKey);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($row['is_active'] == 1) {
                    return $row;
                }
            }

            return false;
        } catch(PDOException $e) {
            error_log("Ошибка проверки API-ключа: " . $e->getMessage());
            return false;
        }
    }

    private function getApiKeyFromHeader() {
        $headers = getallheaders();
        
        if (isset($headers['X-API-Key'])) {
            return $headers['X-API-Key'];
        }
        
        if (isset($_SERVER['HTTP_X_API_KEY'])) {
            return $_SERVER['HTTP_X_API_KEY'];
        }

        return null;
    }

    public function createApiKey($userId) {
        try {
            $apiKey = bin2hex(random_bytes(32));
            
            $query = "INSERT INTO api_keys (api_key, user_id, is_active) VALUES (:api_key, :user_id, 1)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':api_key', $apiKey);
            $stmt->bindParam(':user_id', $userId);
            $stmt->execute();

            return $apiKey;
        } catch(PDOException $e) {
            error_log("Ошибка создания API-ключа: " . $e->getMessage());
            return false;
        }
    }
}
?>

