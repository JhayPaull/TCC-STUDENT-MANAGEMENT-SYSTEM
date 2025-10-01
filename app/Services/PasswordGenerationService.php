<?php

namespace App\Services;

class PasswordGenerationService
{
    /**
     * Generate a random password with specified length and complexity
     * 
     * @param int $length Password length (default: 12)
     * @return string
     */
    public static function generatePassword($length = 12)
    {
        // Character sets for password generation
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $symbols = '!@#%&*';
        
        // Ensure password has at least one character from each set
        $password = '';
        $password .= $lowercase[random_int(0, strlen($lowercase) - 1)];
        $password .= $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $symbols[random_int(0, strlen($symbols) - 1)];
        
        // Fill the rest with random characters from all sets
        $allChars = $lowercase . $uppercase . $numbers . $symbols;
        for ($i = 4; $i < $length; $i++) {
            $password .= $allChars[random_int(0, strlen($allChars) - 1)];
        }
        
        // Shuffle the password to randomize the order
        return str_shuffle($password);
    }
    
    /**
     * Generate a memorable password using word combinations
     * 
     * @return string
     */
    public static function generateMemorablePassword()
    {
        $adjectives = ['Quick', 'Bright', 'Smart', 'Strong', 'Swift', 'Bold', 'Calm', 'Cool'];
        $nouns = ['Lion', 'Eagle', 'Tiger', 'Wolf', 'Bear', 'Hawk', 'Fox', 'Star'];
        
        $adjective = $adjectives[array_rand($adjectives)];
        $noun = $nouns[array_rand($nouns)];
        $number = random_int(10, 99);
        $symbol = ['!', '@', '#', '%'][array_rand(['!', '@', '#', '%'])];
        
        return $adjective . $noun . $number . $symbol;
    }
    
    /**
     * Generate a secure random password suitable for initial user accounts
     * 
     * @return string
     */
    public static function generateSecurePassword()
    {
        return self::generatePassword(16);
    }
    
    /**
     * Generate a user-friendly password that's easier to communicate
     * 
     * @return string
     */
    public static function generateUserFriendlyPassword()
    {
        return self::generateMemorablePassword();
    }
}