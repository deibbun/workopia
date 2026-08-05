<?php

namespace Framework;

use App\Controllers\ErrorController;

class Router
{

    protected $routes = [];

    /**
     * Register a route with the router
     * 
     * @param string $method
     * @param string $uri
     * @param string $action
     * @return void
     */
    public function registerRoute($method, $uri, $action)
    {
        list($controller, $method_name) = explode('@', $action);
        // inspect($controller);
        // inspect($method_name);

        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller,
            'controller_method' => $method_name,
        ];
    }

    /**
     * Add a GET route
     * 
     * @param string $uri
     * @param string $controller
     * @return void
     */
    public function get($uri, $controller)
    {
        $this->registerRoute('GET', $uri, $controller);
    }

    /**
     * Add a PUT route
     * 
     * @param string $uri
     * @param string $controller
     * @return void
     */
    public function put($uri, $controller)
    {
        $this->registerRoute('PUT', $uri, $controller);
    }

    /**
     * Add a POST route
     * 
     * @param string $uri
     * @param string $controller
     * @return void
     */
    public function post($uri, $controller)
    {
        $this->registerRoute('POST', $uri, $controller);
    }

    /**
     * Add a DELETE route
     * 
     * @param string $uri
     * @param string $controller
     * @return void
     */
    public function delete($uri, $controller)
    {
        $this->registerRoute('DELETE', $uri, $controller);
    }

    /**
     * Route the request to the appropriate controller based on the
     * registered routes
     * 
     * @param string $uri
     * @return void
     */
    public function route($uri)
    {

        $request_method = $_SERVER['REQUEST_METHOD'];

        // Check for _method input
        if($request_method === 'POST' && isset($_POST['_method'])){

            // Override the request method with the value of _method
            $request_method = strtoupper($_POST['_method']);

        }

        foreach ($this->routes as $route) {
            // Split current uri into segments
            $uri_segments = explode('/', trim($uri, '/'));

            // Split route uri into segments
            $route_segments = explode('/', trim($route['uri'], '/'));

            $match = true;
            $params = [];

            // Check if the number of segments is the same
            if (count($uri_segments) === count($route_segments) && strtoupper($route['method'] === $request_method)) {

                // Loop through each segment and check for matches
                foreach ($route_segments as $index => $segment) {
                    if (preg_match('/^{\w+}$/', $segment)) {
                        $param_name = trim($segment, '{}');
                        $params[$param_name] = $uri_segments[$index];

                        // This is a parameter, so we can skip the match check
                        continue;
                    }

                    if ($segment !== $uri_segments[$index]) {
                        $match = false;
                        break;
                    }
                }
            } else {
                $match = false;
            }

            if ($match) {    // Extract the controller and method from the route
                $controller = 'App\\Controllers\\' . $route['controller'];
                $controller_method = $route['controller_method'];

                // Instantiate the controller and call the method
                $controller_instance = new $controller();
                $controller_instance->$controller_method($params);

                return;
            }

            
        }

        ErrorController::notFound();
    }
}
