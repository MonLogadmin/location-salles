<?php

class Router {

    public function run()
    {
        // Récupération du chemin
        $uri = $_SERVER['REQUEST_URI'];

        // Supprimer les paramètres GET
        $uri = parse_url($uri, PHP_URL_PATH);

        // Nettoyage
        $uri = trim($uri, '/');

        // Découpage
        $parts = explode('/', $uri);

        // Valeurs par défaut
        $controller = !empty($parts[0]) ? $parts[0] : 'home';
        $method     = $parts[1] ?? 'index';
        $param      = $parts[2] ?? null;

        // Nom du contrôleur
        $controllerName = ucfirst($controller) . 'Controller';
        $controllerFile = ROOT . '/app/controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            die('Contrôleur introuvable : ' . $controllerName);
        }

        require_once $controllerFile;

        $controllerObject = new $controllerName();

        if (!method_exists($controllerObject, $method)) {
            die('Méthode introuvable : ' . $method);
        }

        if ($param) {
            $controllerObject->$method($param);
        } else {
            $controllerObject->$method();
        }
    }
}
