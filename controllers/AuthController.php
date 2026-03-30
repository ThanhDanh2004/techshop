<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $user;

    public function __construct($db) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->user = new User($db);
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            include __DIR__ . '/../views/auth/register.php';
            return;
        }

        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm = $_POST['confirm_password'];
        $role = isset($_POST['role']) && $_POST['role'] === 'admin' ? 'admin' : 'customer';

        if ($password !== $confirm) {
            $error = 'Mật khẩu xác nhận không khớp';
            include __DIR__ . '/../views/auth/register.php';
            return;
        }

        $existingUser = $this->user->findByEmail($email);
        if ($existingUser) {
            $error = 'Email đã tồn tại. Vui lòng đăng nhập hoặc dùng email khác.';
            include __DIR__ . '/../views/auth/register.php';
            return;
        }

        if ($role === 'admin' && (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin')) {
            $error = 'Chỉ admin mới được tạo admin mới.';
            include __DIR__ . '/../views/auth/register.php';
            return;
        }

        if (!$this->user->create($name, $email, $password, $role)) {
            $error = 'Không thể đăng ký. Vui lòng thử lại.';
            include __DIR__ . '/../views/auth/register.php';
            return;
        }

        header('Location: /techshop/auth/login');
    }

    public function userLogin() {
        $this->login('customer');
    }

    public function adminLogin() {
        $this->login('admin');
    }

    public function loginPage() {
        $requestedRole = isset($_GET['role']) && $_GET['role'] === 'admin' ? 'admin' : 'customer';
        $this->login($requestedRole);
    }

    private function login($requiredRole = 'customer') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $role = $requiredRole;
            include __DIR__ . '/../views/auth/login.php';
            return;
        }

        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $role = $_POST['role'] ?? $requiredRole;

        $user = $this->user->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $error = 'Email hoặc mật khẩu không đúng';
            include __DIR__ . '/../views/auth/login.php';
            return;
        }

        if ($role === 'admin' && $user['role'] !== 'admin') {
            $error = 'Bạn không có quyền admin.';
            include __DIR__ . '/../views/auth/login.php';
            return;
        }

        if ($role === 'customer' && $user['role'] !== 'customer') {
            $error = 'Bạn không thể đăng nhập chức năng khách hàng.';
            include __DIR__ . '/../views/auth/login.php';
            return;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'role' => $user['role'] === 'admin' ? 'admin' : 'customer'
        ];

        if ($user['role'] === 'admin') {
            header('Location: /techshop/admin');
        } else {
            header('Location: /techshop/');
        }
        exit();
    }

    public function googleAuth() {
        $state = bin2hex(random_bytes(16));
        $_SESSION['google_oauth_state'] = $state;

        $params = http_build_query([
            'response_type' => 'code',
            'client_id' => GOOGLE_CLIENT_ID,
            'redirect_uri' => GOOGLE_REDIRECT_URI,
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'offline',
            'prompt' => 'select_account',
        ]);

        header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . $params);
        exit();
    }

    public function googleCallback() {
        if (!isset($_GET['code']) || !isset($_GET['state']) || $_GET['state'] !== ($_SESSION['google_oauth_state'] ?? '')) {
            $error = 'Google OAuth state không hợp lệ. Vui lòng thử lại.';
            $_SESSION['google_oauth_state'] = null;
            include __DIR__ . '/../views/auth/login.php';
            return;
        }

        $code = $_GET['code'];

        $tokenResponse = $this->fetchGoogleToken($code);
        if (!$tokenResponse || empty($tokenResponse['access_token'])) {
            $error = 'Không lấy được access token từ Google.';
            include __DIR__ . '/../views/auth/login.php';
            return;
        }

        $userInfo = $this->fetchGoogleUserInfo($tokenResponse['access_token']);
        if (!$userInfo || empty($userInfo['email'])) {
            $error = 'Không thể xác định email từ Google.';
            include __DIR__ . '/../views/auth/login.php';
            return;
        }

        $email = $userInfo['email'];
        $name = $userInfo['name'] ?? explode('@', $email)[0];

        $user = $this->user->findByEmail($email);

        if (!$user) {
            $randomPass = bin2hex(random_bytes(8));
            $role = 'customer';
            $this->user->create($name, $email, $randomPass, $role);
            $user = $this->user->findByEmail($email);
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'role' => $user['role'] === 'admin' ? 'admin' : 'customer'
        ];

        if ($user['role'] === 'admin') {
            header('Location: /techshop/admin');
        } else {
            header('Location: /techshop/');
        }
        exit();
    }

    private function fetchGoogleToken($code) {
        $postData = [
            'code' => $code,
            'client_id' => GOOGLE_CLIENT_ID,
            'client_secret' => GOOGLE_CLIENT_SECRET,
            'redirect_uri' => GOOGLE_REDIRECT_URI,
            'grant_type' => 'authorization_code',
        ];

        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
        $response = curl_exec($ch);
        curl_close($ch);

        return $response ? json_decode($response, true) : null;
    }

    private function fetchGoogleUserInfo($accessToken) {
        $ch = curl_init('https://www.googleapis.com/oauth2/v2/userinfo');
        curl_setopt($ch, CURLOPT_URL, 'https://www.googleapis.com/oauth2/v2/userinfo?access_token=' . urlencode($accessToken));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

        return $response ? json_decode($response, true) : null;
    }

    public function logout() {
        session_destroy();
        header('Location: /techshop/auth/login');
    }
}