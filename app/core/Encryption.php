<?php
/**
 * Encryption Helper Class
 * Simple hash-based encryption for IDs
 */
class Encryption {
    private static $key = 'mal_encryption_key_2026';
    
    /**
     * Encrypt ID to hash
     */
    public static function encrypt($id) {
        return base64_encode(self::xorCipher($id, self::$key));
    }
    
    /**
     * Decrypt hash to ID
     */
    public static function decrypt($hash) {
        if ($hash === null) return false;
        try {
            $decoded = base64_decode($hash);
            if ($decoded === false) return false;
            return self::xorCipher($decoded, self::$key);
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Simple XOR cipher
     */
    private static function xorCipher($data, $key) {
        if ($data === false || $data === null) return '';
        $output = '';
        $keyLength = strlen((string)$key);
        $dataLength = strlen((string)$data);
        
        for ($i = 0; $i < $dataLength; $i++) {
            $output .= chr(ord($data[$i]) ^ ord($key[$i % $keyLength]));
        }
        
        return $output;
    }
    
    /**
     * Generate secure token for sharing (no expiry)
     */
    public static function generateToken($id) {
        // Simple encryption without timestamp - token never expires
        return self::encrypt('laptop_' . $id);
    }

    /**
     * Validate token and return ID (no expiry check)
     */
    public static function validateToken($token) {
        try {
            $decoded = self::decrypt($token);
            if (!$decoded) return false;

            // Check if it's a laptop token
            if (strpos($decoded, 'laptop_') === 0) {
                // Extract ID from 'laptop_{id}'
                return str_replace('laptop_', '', $decoded);
            }

            return false;
        } catch (Exception $e) {
            return false;
        }
    }
}
