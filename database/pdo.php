<?php
/* Fichier où seront placés les fonctions relatives aux requêtes en base de données */
function getConnexion(): PDO {
    static $connexion = null;
    if ( $connexion === null) {
        try {
            $connexion = new PDO('mysql:host=localhost;dbname=Be_Healthy', 'root', '',
                [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
            $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die('Erreur PDO : ' . $e->getMessage());
        } catch (Exception $e) {
            die('Erreur Générale : ' . $e->getMessage());
        }
    }
    return $connexion;
}

function saveMeal(int $idUser, string $type, string $date, int $idMeal) : bool {
    $connexion = getConnexion();

    try {
        $query = "INSERT INTO repas_consomme (id_user, id_repas, dateConsommation, type_repas) 
                VALUES(:idUser, :idRepas, :dateConso, :typeRepas);";
        $stmt = $connexion->prepare($query);
        $stmt->bindValue(':idUser', $idUser);
        $stmt->bindValue(':idRepas', $idMeal);
        $stmt->bindValue(':dateConso', $date);
        $stmt->bindValue(':typeRepas', $type);

        $stmt->execute();

        return true;
    } catch( PDOException $e ){
        erreur_log('saveMeal : ' . $e->getMessage());
        return false;
    }

}

function deleteMealConsume(int $idConso, int $idUser): bool {
    $connexion = getConnexion();
    try {
        $stmt = $connexion->prepare('DELETE FROM repas_consomme WHERE :idConso = id_conso AND :idUser = id_user;');

        $stmt->bindValue(':idConso', $idConso);
        $stmt->bindValue(':idUser', $idUser);
        $stmt->execute();

        return true;
    } catch ( PDOException $e ) {
        erreur_log('deleteMealConsume : ' . $e->getMessage());
        return false;
    }
}

/* Fonctions liées aux Calories */
function getMealsFromType(string $typeOfMeal): array {
    $query = "SELECT r.id_repas, r.nomRepas, 
       ri.quantite_g,
       i.nomIngredient, i.calories_100g
                FROM repas r
                JOIN repas_ingredient ri ON ri.id_repas = r.id_repas 
                JOIN ingredient i ON i.id_ingredient = ri.id_ingredient 
                WHERE r.type_repas=:type
                ORDER BY r.id_repas, i.nomIngredient;
                    ";

    $stmt = getConnexion()->prepare($query);
    $stmt->bindValue(':type', $typeOfMeal);
    $stmt->execute();

    return $stmt->fetchAll();
}

function getMealsConsume(int $idUser, string $date) : array {
    $query = "SELECT rc.id_conso, rc.type_repas, rc.id_repas,
       r.nomRepas,
       ri.quantite_g,
       i.nomIngredient, i.calories_100g
       FROM repas_consomme rc
           JOIN repas r ON rc.id_repas = r.id_repas
           JOIN repas_ingredient ri ON ri.id_repas = r.id_repas
           JOIN ingredient i ON i.id_ingredient = ri.id_ingredient
       WHERE rc.id_user = :idUser AND rc.dateConsommation = :date
       ORDER BY rc.type_repas, i.nomIngredient;
       ";
    $stmt = getConnexion()->prepare($query);
    $stmt->bindValue(":idUser", $idUser);
    $stmt->bindValue(":date", $date);
    $stmt->execute();

    return $stmt->fetchAll();
}

/* Récupère les id_repas des repas favoris : moins lourd que getFavoritesMealsOfUser (pas de jointure) */
function getFavoriteMealsIds(int $idUser) : array {
    $stmt = getConnexion()->prepare("SELECT id_repas FROM favoris_repas WHERE id_user=:idUser");
    $stmt->bindValue(':idUser', $idUser);
    $stmt->execute();

    return $stmt->fetchAll();
}

/* Récupère les repas favoris de l'utilisateur donné */
function getFavoritesMealsOfUser(int $idUser) : array {
    $query = "SELECT fr.id_repas, fr.id_user,
        r.type_repas, r.nomRepas,
        ri.quantite_g,
        i.nomIngredient, i.calories_100g
        FROM favoris_repas fr
           JOIN repas r ON fr.id_repas = r.id_repas
           JOIN repas_ingredient ri ON ri.id_repas = r.id_repas
           JOIN ingredient i ON i.id_ingredient = ri.id_ingredient
       WHERE fr.id_user = :idUser
       ORDER BY r.type_repas, i.nomIngredient;
       ";

    $stmt = getConnexion()->prepare($query);
    $stmt->bindValue(':idUser', $idUser);
    $stmt->execute();

    return $stmt->fetchAll();
}

function setFavoriteMeal($idUser, $idMeal): bool {
    $connexion = getConnexion();

    try {
        $stmt = $connexion->prepare('INSERT INTO favoris_repas (id_user, id_repas) VALUES(:idUser, :idMeal);');

        $stmt->bindValue(':idUser', $idUser);
        $stmt->bindValue(':idMeal', $idMeal);
        $stmt->execute();

        return true;
    } catch ( PDOException $e ){
        erreur_log('deleteMealConsume : ' . $e->getMessage());
        return false;
    }
}

function unsetFavoriteMeal($idUser, $idMeal): bool {
    $connexion = getConnexion();

    try {
        $stmt = $connexion->prepare('DELETE FROM favoris_repas WHERE :idUser = id_user AND :idMeal = id_repas;');

        $stmt->bindValue(':idUser', $idUser);
        $stmt->bindValue(':idMeal', $idMeal);
        $stmt->execute();

        return true;
    } catch ( PDOException $e ){
        erreur_log('deleteMealConsume : ' . $e->getMessage());
        return false;
    }
}
