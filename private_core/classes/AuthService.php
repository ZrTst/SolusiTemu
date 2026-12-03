<?php
class AuthService
{
    // Define variable
    private PDO $pdo;
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // db_verifyPassword()
    public function verifyPassword(array &$user, string $password)
    {
        $dummy_hash = '$2y$10$abcdefghijklmnopqrstuvwxyzaaaaaaaaaaaaaaaaaaaaaaaaaaa'; //Random hashed string
        $stored_password = $user['Pswd_P'] ?? $user['Pswd_S'] ?? $dummy_hash;
        $is_match = password_verify($password, $stored_password);
        if (empty($user) || (!isset($user['Pswd_P']) && !isset($user['Pswd_S']))) {
            return false;
        }
        if ($is_match) {
            unset($user['Pswd_P']); // Delete password in $user array
            unset($user['Pswd_S']);
        }
        return $is_match;
    }

    // db_destroySession()
    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        //Clear all the data inside the session array
        $_SESSION = array();

        //Delete session in server
        session_destroy();

        //Delete cookie that include session(PHPSESSID) in user's browser
        $sessionName = session_name();
        if (isset($_COOKIE[$sessionName])) {
            setcookie(
                //Session name
                $sessionName,
                //Change $sessionName become empty string
                '',
                //Let the cookie expire
                time() - 42000,
                //At directory '/' (Whole website)
                '/'
            );
        }
    }
}