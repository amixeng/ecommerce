<?php
function liste_categories() {
    return Flight::db()->query('SELECT * FROM categorie ORDER BY id')->fetchAll();
}