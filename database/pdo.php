<?php
/* Fichier où seront placées les fonctions relatives aux requêtes en base de données */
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

/* Fonctions liées aux Calories */
function getMealsFromType(string $typeOfMeal): array {
    $query = "SELECT r.id_repas, r.nomRepas, 
       ri.quantite_g,
       i.nomIngredient, i.calories_100g, i.proteines_100g, i.lipides_100g, i.glucides_100g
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


function saveMeal(int $idUser, string $type, string $date, int $idMeal) : bool {
    $connexion = getConnexion();

    try {
        $connexion->beginTransaction();
        $query = "INSERT INTO repas_consomme (id_user, id_repas, dateConsommation, type_repas) 
                VALUES(:idUser, :idRepas, :dateConso, :typeRepas);";
        $stmt = $connexion->prepare($query);
        $stmt->bindValue(':idUser', $idUser);
        $stmt->bindValue(':idRepas', $idMeal);
        $stmt->bindValue(':dateConso', $date);
        $stmt->bindValue(':typeRepas', $type);

        $stmt->execute();
        $connexion->commit();

        return true;
    } catch( PDOException ){
        if($connexion->inTransaction()){
            $connexion->rollback();
        }
        return false;
    }

}

