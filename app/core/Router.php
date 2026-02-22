<?php

class Router
{
    private $routes = [];
    private $params = [];

    public function add($route, $params = [])
    {
        // Convert route to regex
        $route = preg_replace('/\//', '\\/', $route);
        $route = preg_replace('/\{([a-z]+)\}/', '(?P<\1>[a-z0-9-]+)', $route);
        $route = preg_replace('/\{([a-z]+):([^\}]+)\}/', '(?P<\1>\2)', $route);
        $route = '/^' . $route . '$/i';
        $this->routes[$route] = $params;
    }

    public function match ($url)
    {
        foreach ($this->routes as $route => $params) {
            if (preg_match($route, $url, $matches)) {
                foreach ($matches as $key => $match) {
                    if (is_string($key)) {
                        $params[$key] = $match;
                    }
                }
                $this->params = $params;
                return true;
            }
        }
        return false;
    }

    public function dispatch($url)
    {
        $url = $this->removeQueryString($url);
        $url = trim($url, '/');

        if ($this->match($url)) {
            $controller = $this->params['controller'] ?? '';
            $controller = $this->convertToStudlyCaps($controller) . 'Controller';
            $action = $this->params['action'] ?? 'index';
            $action = $this->convertToCamelCase($action);

            unset($this->params['controller'], $this->params['action']);

            if (class_exists($controller)) {
                $controllerObj = new $controller();
                if (is_callable([$controllerObj, $action])) {
                    call_user_func_array([$controllerObj, $action], $this->params);
                }
                else {
                    $this->error404();
                }
            }
            else {
                $this->error404();
            }
        }
        else {
            $this->error404();
        }
    }

    private function convertToStudlyCaps($string)
    {
        return str_replace(' ', '', ucwords(str_replace('-', ' ', $string)));
    }

    private function convertToCamelCase($string)
    {
        return lcfirst($this->convertToStudlyCaps($string));
    }

    private function removeQueryString($url)
    {
        if ($url != '') {
            $parts = explode('&', $url, 2);
            if (strpos($parts[0], '=') === false) {
                $url = $parts[0];
            }
            else {
                $url = '';
            }
        }
        return $url;
    }

    private function error404()
    {
        http_response_code(404);
        include BASE_PATH . '/app/views/errors/404.php';
        exit;
    }

    public function getParams()
    {
        return $this->params;
    }
}
