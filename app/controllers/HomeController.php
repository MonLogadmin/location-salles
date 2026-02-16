<?php

class HomeController extends Controller {

    public function index()
    {
        $db = new Database();
        $connexion = $db->getConnection();

        if ($connexion) {
            echo "Connexion MySQL réussie 🎉";
        } else {
            echo "Problème de connexion ❌";
        }
    }

}
