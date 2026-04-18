<?php
class connexion {
    public function CNXbase() {
        try {
            $dbc = new PDO('mysql:host=localhost;dbname=makeup_store;charset=utf8', 'root', '');
            $dbc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $dbc;
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }
}
?>
