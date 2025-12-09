<?php
/**
 * Point d'entrée de l'application MVC
 */

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Charger les classes de base
require_once __DIR__ . '/controllers/BaseController.php';
require_once __DIR__ . '/models/BaseModel.php';
require_once __DIR__ . '/views/helpers.php';

// Autoloader pour les contrôleurs et modèles
// Autoloader pour les contrôleurs et modèles
spl_autoload_register(function ($class) {
    // Handle PHPMailer specifically
    if (strpos($class, 'PHPMailer\\PHPMailer\\') === 0) {
        $file = str_replace('PHPMailer\\PHPMailer\\', '', $class);
        $path = __DIR__ . '/models/libraries/PHPMailer/' . $file . '.php';
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }

    $paths = [
        __DIR__ . '/controllers/' . $class . '.php',
        __DIR__ . '/models/' . $class . '.php',
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Routes
$routes = [
    ['GET', '/', 'ReclamationController@index'],
    ['GET', '/login', 'AuthController@showLogin'],
    ['POST', '/login', 'AuthController@login'],
    ['GET', '/register', 'AuthController@showRegister'],
    ['POST', '/register', 'AuthController@register'],
    ['GET', '/logout', 'AuthController@logout'],
    ['GET', '/reclamations', 'ReclamationController@index'],
    ['GET', '/dashboard/analytics', 'ReclamationController@dashboard'],
    ['GET', '/admin/banned-users', 'UserController@bannedUsers'],
    ['POST', '/admin/users/(?P<id>\d+)/unban', 'UserController@unban'],
    ['GET', '/reclamations/create', 'ReclamationController@create'],
    ['POST', '/reclamations', 'ReclamationController@store'],
    ['GET', '/reclamations/(?P<id>\d+)', 'ReclamationController@show'],
    ['GET', '/reclamations/(?P<id>\d+)/edit', 'ReclamationController@edit'],
    ['POST', '/reclamations/(?P<id>\d+)', 'ReclamationController@update'],
    ['POST', '/reclamations/(?P<id>\d+)/delete', 'ReclamationController@destroy'],
    ['POST', '/reclamations/(?P<id>\d+)/toggle-visibility', 'ReclamationController@toggleVisibility'],
    ['POST', '/reclamations/(?P<reclamation_id>\d+)/responses', 'ResponseController@store'],
    ['GET', '/responses/(?P<id>\d+)/edit', 'ResponseController@edit'],
    ['POST', '/responses/(?P<id>\d+)', 'ResponseController@update'],
    ['POST', '/responses/(?P<id>\d+)/delete', 'ResponseController@destroy'],
    ['GET', '/admin/dashboard', 'DashboardController@index'],
    ['GET', '/profile', 'ProfileController@index'],
    ['POST', '/profile/update', 'ProfileController@update'],
    ['GET', '/settings', 'SettingsController@index'],
    ['POST', '/settings/update', 'SettingsController@update'],
];

// Récupérer la méthode et l'URI
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$basePath = str_replace('\\', '/', dirname($scriptName));
$uri = $_SERVER['REQUEST_URI'] ?? '/';

// Remove base path from URI to get the route path
if ($basePath !== '/' && $basePath !== '.') {
    if (strpos($uri, $basePath) === 0) {
        $uri = substr($uri, strlen($basePath));
    }
}

// Remove /index.php from URI if present (fallback for no .htaccess)
if (strpos($uri, '/index.php') === 0) {
    $uri = substr($uri, strlen('/index.php'));
}

// Ensure URI starts with /
$uri = '/' . ltrim($uri, '/');

// Remove query string if present
if (($pos = strpos($uri, '?')) !== false) {
    $uri = substr($uri, 0, $pos);
}

// Trouver la route correspondante
$matched = false;
foreach ($routes as $route) {
    list($routeMethod, $routePattern, $handler) = $route;
    
    if ($routeMethod !== $method) {
        continue;
    }
    
    // Convertir le pattern en regex et extraire les paramètres nommés
    preg_match_all('/\(\?P<(\w+)>\\\d\+\)/', $routePattern, $paramMatches);
    $paramNames = $paramMatches[1] ?? [];
    
    // Construire le pattern regex  
    $pattern = '/^' . preg_replace(
        ['/\(\?P<(\w+)>\\\d\+\)/', '/\//'],
        ['(\d+)', '\/'],
        $routePattern
    ) . '$/';
    
    if (preg_match($pattern, $uri, $matches)) {
        // Extraire les paramètres nommés
        $params = [];
        foreach ($paramNames as $index => $paramName) {
            if (isset($matches[$index + 1])) {
                $params[$paramName] = (int)$matches[$index + 1];
            }
        }
        
        // Appeler le contrôleur
        list($controllerName, $methodName) = explode('@', $handler);
        
        if (class_exists($controllerName)) {
            $controller = new $controllerName();
            if (method_exists($controller, $methodName)) {
                // Passer les paramètres à la méthode
                if (!empty($params)) {
                    $reflection = new ReflectionMethod($controller, $methodName);
                    $args = [];
                    foreach ($reflection->getParameters() as $param) {
                        $args[] = $params[$param->getName()] ?? null;
                    }
                    $controller->$methodName(...$args);
                } else {
                    $controller->$methodName();
                }
                $matched = true;
                break;
            }
        }
    }
}

if (!$matched) {
    http_response_code(404);
    echo "Page not found: {$uri}";
}
