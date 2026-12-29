<?php

function responseJson($ary = [], $status = 200)
{
    header('Content-Type: application/json; charset=utf-8');
    if ($status != 200 && !isCommandLineInterface()) {
        http_response_code($status);
    }
    if (is_array($ary) || is_object($ary)) {
        echo json_encode($ary);
    } else {
        echo $ary;
    }
}

function request($key = null, $default=null)
{
    if (is_null($key)) {
        return null;
    }
    static $request;
    if (is_null($request) || isCommandLineInterface()) {
        if (!isCommandLineInterface()) {
        //if ($_SERVER["REQUEST_METHOD"] == "PUT") {
            $jsonData = file_get_contents('php://input');
            //$jsonData = explode("&", $jsonData);
            //foreach ($jsonData as $value) {
            //    $row = explode("=", $value);
            //    $request[$row[0]] = $row[1];
            //}
            $jsonData = json_decode($jsonData, true);
            $request = [];
            if (is_array($jsonData)) {
                foreach ($jsonData as $name => $value) {
                    $request[$name] = $value;
                }
            }
            $request = array_merge($request, $_GET);

        //} else {
        //    $request = $_GET + $_POST;
        //}
        } else {
            $request = getCommandRequest();
        }
    }
    Log::debug($request);

    if (!array_key_exists($key, $request)) {
        return $default;
    }

    return $request[$key];
}

function routeProc() {
    global $routes;

    $uri = $_SERVER['REQUEST_URI'];
    $path = parse_url($uri, PHP_URL_PATH); // クエリストリングを除去

    $ret = null;
    if (isset($routes[$path])) {
        $handler = $routes[$path];
        $ret = is_callable($handler) ? $handler() : null;
    } else {
        $params = null;
        $handler = null;
        foreach ($routes as $routePath => $routeHandler) {
            if (strpos($routePath, '{') === false) {
                continue;
            }
            $placeholderPath = preg_replace('/\{[^\/]+\}/', '@@PARAM@@', $routePath);
            $pattern = '#^' . str_replace('@@PARAM@@', '([^/]+)', preg_quote($placeholderPath, '#')) . '$#';
            if (preg_match($pattern, $path, $matches)) {
                $handler = $routeHandler;
                $params = array_slice($matches, 1);
                break;
            }
        }

        if ($handler !== null) {
            $ret = is_callable($handler) ? call_user_func_array($handler, $params) : null;
        } else {
            // 未定義のルート
            http_response_code(404);
            $ret = 'Not Found';
        }
    }
    return $ret;
}
