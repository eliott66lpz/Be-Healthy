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

    function formatMealsInfo(array $mealsFromType) : array {
        $meals = [];
        foreach($mealsFromType as $row) {
            (int) $id = $row['id_repas'];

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
            $meals[$id]['total']['calories'] += $nutrition['calories'];
            $meals[$id]['total']['proteines'] += $nutrition['proteines'];
            $meals[$id]['total']['glucides'] += $nutrition['glucides'];
            $meals[$id]['total']['lipides'] += $nutrition['lipides'];

            $meals[$id]['ingredients'][] =  [
                'nomIngredient' => $row['nomIngredient'],
                'quantite_g' => $row['quantite_g']
            ];
        }
        return $meals;
    }