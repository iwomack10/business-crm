<?php

class Router {
    protected $routes = [];
    protected $params = [];

    public function __construct() {
        $this->add('GET', '/', ['controller' => 'HomeController', 'action' => 'index', 'middleware' => 'auth']);
        $this->add('GET', '/dashboard', ['controller' => 'HomeController', 'action' => 'index', 'middleware' => 'auth']);
        $this->add('GET', '/login', ['controller' => 'AuthController', 'action' => 'showLogin']);
        $this->add('POST', '/auth/login', ['controller' => 'AuthController', 'action' => 'login']);
        $this->add('GET', '/register', ['controller' => 'AuthController', 'action' => 'showRegister']);
        $this->add('POST', '/auth/register', ['controller' => 'AuthController', 'action' => 'register']);
        $this->add('GET', '/logout', ['controller' => 'AuthController', 'action' => 'logout']);
    }

    public function add($method, $route, $controller) {
        $this->routes[$method][$route] = $controller;
    }

    public function match($method, $url) {
        if (isset($this->routes[$method][$url])) {
            $this->params = $this->routes[$method][$url];
            return true;
        }
        return false;
    }

    public function dispatch($method, $url) {
        $url = $this->removeQueryStringVariables($url);
        
        if ($this->match($method, $url)) {
            $controller = $this->params['controller'];
            $action = $this->params['action'];
            
            if (class_exists($controller)) {
                $controller_object = new $controller();
                
                // Check for middleware
                if (isset($this->params['middleware'])) {
                    $controller_object->middleware($this->params['middleware']);
                }
                
                if (method_exists($controller_object, $action)) {
                    $controller_object->$action();
                } else {
                    throw new \Exception("Method $action in controller $controller not found");
                }
            } else {
                throw new \Exception("Controller class $controller not found");
            }
        } else {
            throw new \Exception('No route matched.', 404);
        }
    }

    protected function removeQueryStringVariables($url) {
        if ($url != '') {
            $parts = explode('&', $url, 2);
            if (strpos($parts[0], '=') === false) {
                $url = $parts[0];
            } else {
                $url = '';
            }
        }
        return $url;
    }
}
