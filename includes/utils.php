<?php require_once __DIR__ . '/../config/init.php'; ?>
<?php
    function calculIngredientNutrition(array $ingredient): array {
        $qte = $ingredient['quantite_g'];
        return [
            'calories' => $qte * $ingredient['calories_100g'] / 100,
            'proteines' => $qte * $ingredient['proteines_100g'] / 100,
            'glucides' => $qte * $ingredient['glucides_100g'] / 100,
            'lipides' => $qte * $ingredient['lipides_100g'] / 100
        ];
    }

    /*
     * Résultat sous forme :
     * $meal[id][idRepas] / $meal[id][nom] / $meal[id][total] / $meal[id][ingredients]
     *
     * param nameIdColumn: string => le nom de l'identifiant de la column (id_repas ou id_conso)
     */
    function formatMealsInfo(array $rows, string $nameIdColumn = 'id_repas') : array {
        $meals = [];
        foreach($rows as $row) {
            $id = (int) $row[$nameIdColumn];

            if( !isset($meals[$id]) ) {
                $meals[$id] = [
                    'id' => (int) $id, // id_repas ou id_conso en fonction de 'nameIdColumn'
                    'id_repas' => $row['id_repas'],
                    'type' => $row['type_repas'] ?? null,
                    'nom' => $row['nomRepas'],
                    'total' => [
                        'calories' => 0,
                    ],
                    'ingredients' => [],
                ];
            }

            $meals[$id]['total']['calories'] += (float) $row['quantite_g'] * (float) $row['calories_100g'] / 100;

            $meals[$id]['ingredients'][] =  [
                'nomIngredient' => $row['nomIngredient'],
                'quantite_g' => $row['quantite_g']
            ];
        }
        return $meals;
    }

    function getValideDate($date) : string {
        if( is_string($date) ){
            $validDate = DateTimeImmutable::createFromFormat(FORMAT_DATE_DB, $date);

            // si format $date n'est pas celui attendu en bdd/FORMAT_DATE_DB (ex. 2026-3-33 => 2026-04-02) : date du jour
            if ( $validDate !== false && $validDate->format(FORMAT_DATE_DB) === $date ){
                return $date;
            }
        }
        return date(FORMAT_DATE_DB);
    }

    /* marque si le repas est favoris ou non (accessible avec $meal['favorite'] = 'true'/'false';*/
    function markFavoriteMeals(array $meals, array $favMeals) : array {
        // retourne le tableau réindexé par 'id_repas' de repas
        $favMealsIds = array_column($favMeals, 'id_repas', null);

        foreach ( $meals as &$meal ){
            $meal['favorite'] = in_array($meal['id_repas'], $favMealsIds);
        }
        unset($meal); // référence reste active sur dernier élément du tableau

        return $meals;
    }

    function getSessionDate() : string {
        return $_SESSION['date'] ?? date(FORMAT_DATE_DB);
    }