<?php

class Controller {

    protected function view($view, $data = [])
    {
        extract($data);

        $file = ROOT . '/app/views/' . $view . '.php';

        if (file_exists($file)) {
            require $file;
        } else {
            die('Vue introuvable');
        }
    }
}
