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
     * $meal[id][id] / $meal[id][nom] / $meal[id][total] / $meal[id][ingredients]
     */
    function formatMealsInfo(array $mealsFromType) : array {
        $meals = [];
        foreach($mealsFromType as $row) {
            $id = (int) $row['id_repas'];

            if( !isset($meals[$id]) ) {
                $meals[$id] = [
                    'id' => (int) $id,
                    'nom' => $row['nomRepas'],
                    'total' => [
                        'calories' => 0,
                        'proteines' => 0,
                        'glucides' => 0,
                        'lipides' => 0,
                    ],
                    'ingredients' => [],
                ];
            }

            $nutrition = calculIngredientNutrition($row);

            // boucle sur calories, proteines, glucides, lipides
            foreach( $nutrition as $key => $value){
                $meals[$id]['total'][$key] += $value;
            }

            $meals[$id]['ingredients'][] =  [
                'nomIngredient' => $row['nomIngredient'],
                'quantite_g' => $row['quantite_g']
            ];
        }
        return $meals;
    }