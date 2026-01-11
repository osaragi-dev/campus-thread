<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load core files
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/core/auth.php';
require_once __DIR__ . '/../app/core/helpers.php';

$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? null;

// Handle AJAX actions
if ($action) {
    handleAction($action);
    exit;
}

// Redirect to login if not logged in
if (!isLoggedIn() && !in_array($page, ['login', 'register'])) {
    $page = 'login';
}

// Check if user is banned
if (isLoggedIn()) {
    checkBanned();
}

function handleAction($action) {
    switch($action) {
        case 'register':
            require_once __DIR__ . '/../app/controllers/AuthController.php';
            $controller = new AuthController();
            $controller->register();
            break;
            
        case 'login':
            require_once __DIR__ . '/../app/controllers/AuthController.php';
            $controller = new AuthController();
            $controller->login();
            break;
            
        case 'search_users':
            requireLogin();
            require_once __DIR__ . '/../app/controllers/UserController.php';
            $controller = new UserController();
            $controller->search();
            break;
            
        case 'create_post':
            requireLogin();
            require_once __DIR__ . '/../app/controllers/PostController.php';
            $controller = new PostController();
            $controller->create();
            break;
            
        case 'get_feed':
            requireLogin();
            require_once __DIR__ . '/../app/controllers/PostController.php';
            $controller = new PostController();
            $controller->getFeed();
            break;
            
        case 'delete_post':
            requireLogin();
            require_once __DIR__ . '/../app/controllers/PostController.php';
            $controller = new PostController();
            $controller->delete();
            break;
            
        case 'like_post':
            requireLogin();
            require_once __DIR__ . '/../app/controllers/PostController.php';
            $controller = new PostController();
            $controller->like();
            break;
            
        case 'create_comment':
            requireLogin();
            require_once __DIR__ . '/../app/controllers/CommentController.php';
            $controller = new CommentController();
            $controller->create();
            break;
            
        case 'get_comments':
            requireLogin();
            require_once __DIR__ . '/../app/controllers/CommentController.php';
            $controller = new CommentController();
            $controller->getComments();
            break;
            
        case 'delete_comment':
            requireLogin();
            require_once __DIR__ . '/../app/controllers/CommentController.php';
            $controller = new CommentController();
            $controller->delete();
            break;
            
        case 'like_comment':
            requireLogin();
            require_once __DIR__ . '/../app/controllers/CommentController.php';
            $controller = new CommentController();
            $controller->like();
            break;
            
        case 'get_profile':
            requireLogin();
            require_once __DIR__ . '/../app/controllers/UserController.php';
            $controller = new UserController();
            $controller->getProfile();
            break;
            
        case 'update_profile':
            requireLogin();
            require_once __DIR__ . '/../app/controllers/UserController.php';
            $controller = new UserController();
            $controller->updateProfile();
            break;
            
        case 'toggle_dark_mode':
            requireLogin();
            require_once __DIR__ . '/../app/controllers/UserController.php';
            $controller = new UserController();
            $controller->toggleDarkMode();
            break;
            
        case 'get_user_posts':
            requireLogin();
            require_once __DIR__ . '/../app/controllers/UserController.php';
            $controller = new UserController();
            $controller->getUserPosts();
            break;
            
        case 'admin_stats':
            requireAdmin();
            require_once __DIR__ . '/../app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->getStatistics();
            break;
            
        case 'admin_users':
            requireAdmin();
            require_once __DIR__ . '/../app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->getUsers();
            break;
            
        case 'ban_user':
            requireAdmin();
            require_once __DIR__ . '/../app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->banUser();
            break;
            
        case 'unban_user':
            requireAdmin();
            require_once __DIR__ . '/../app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->unbanUser();
            break;
            
        case 'delete_user':
            requireAdmin();
            require_once __DIR__ . '/../app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->deleteUser();
            break;
            
        case 'admin_delete_post':
            requireAdmin();
            require_once __DIR__ . '/../app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->deletePost();
            break;
            
        case 'admin_delete_comment':
            requireAdmin();
            require_once __DIR__ . '/../app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->deleteComment();
            break;
            
        default:
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Action not found']);
            break;
    }
}

// Routing pages
switch($page) {
    case 'login':
        if (isLoggedIn()) {
            redirect(BASE_URL . '?page=home');
        }
        include __DIR__ . '/../app/views/auth/login.php';
        break;
        
    case 'register':
        if (isLoggedIn()) {
            redirect(BASE_URL . '?page=home');
        }
        include __DIR__ . '/../app/views/auth/register.php';
        break;
        
    case 'logout':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;
        
    case 'home':
        requireLogin();
        include __DIR__ . '/../app/views/pages/home.php';
        break;
        
    case 'profile':
        requireLogin();
        include __DIR__ . '/../app/views/pages/profile.php';
        break;
        
    case 'admin':
        requireAdmin();
        include __DIR__ . '/../app/views/admin/dashboard.php';
        break;
        
    default:
        requireLogin();
        include __DIR__ . '/../app/views/pages/home.php';
        break;
}
?>