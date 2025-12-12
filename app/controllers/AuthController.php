<?php
class AuthController extends Controller {
    public function showLogin() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
        $this->view('auth/login', ['title' => 'Login | Business CRM']);
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login');
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->validateLogin($email, $password);

        if ($user) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_role'] = $user->role;
            $this->redirect('/dashboard');
        } else {
            $_SESSION['error'] = 'Invalid email or password';
            $this->redirect('/login');
        }
    }

    public function showRegister() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
        $this->view('auth/register', ['title' => 'Register | Business CRM']);
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/register');
        }

        $data = [
            'email' => $_POST['email'] ?? '',
            'password' => $_POST['password'] ?? '',
            'full_name' => $_POST['full_name'] ?? '',
            'role' => 'user'
        ];

        // Basic validation
        if (empty($data['email']) || empty($data['password']) || empty($data['full_name'])) {
            $_SESSION['error'] = 'All fields are required';
            $this->redirect('/register');
        }

        $userModel = new User();
        
        // Check if email already exists
        if ($userModel->findByEmail($data['email'])) {
            $_SESSION['error'] = 'Email already registered';
            $this->redirect('/register');
        }

        // Create user
        if ($userModel->create($data)) {
            $_SESSION['success'] = 'Registration successful! Please login.';
            $this->redirect('/login');
        } else {
            $_SESSION['error'] = 'Registration failed. Please try again.';
            $this->redirect('/register');
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('/login');
    }
}
