<?php
require_once 'database.php';

// Get all utensils
function get_utensils() {
    global $db;
    $query = 'SELECT * FROM utensils ORDER BY utensil_id';
    $statement = $db->prepare($query);
    $statement->execute();
    return $statement->fetchAll();
}

// Get all utensil types
function get_utensil_types() {
    $types = array(
        array('utensil_type_id' => 1, 'utensil_type_name' => 'food prep'),
        array('utensil_type_id' => 2, 'utensil_type_name' => 'food access'),
        array('utensil_type_id' => 3, 'utensil_type_name' => 'kitchen protect'),
        array('utensil_type_id' => 4, 'utensil_type_name' => 'food measure')
    );
    return $types;
}

// Return whether the utensils table has a specific column
function utensils_has_column($column_name) {
    global $db;
    $query = 'SHOW COLUMNS FROM utensils LIKE :column';
    $statement = $db->prepare($query);
    $statement->bindValue(':column', $column_name);
    $statement->execute();
    return $statement->fetch() !== false;
}

// Add a new utensil
function add_utensil($utensil_name, $utensil_description, $utensil_type_id, $utensil_year_purchased) {
    global $db;

    if (utensils_has_column('utensil_type')) {
        // Store the type name if the table uses a text column for type
        $type_name = '';
        foreach (get_utensil_types() as $type) {
            if ($type['utensil_type_id'] == $utensil_type_id) {
                $type_name = $type['utensil_type_name'];
                break;
            }
        }
        $query = 'INSERT INTO utensils (utensil_name, utensil_description, utensil_type, utensil_year_purchased) 
                  VALUES (:utensil_name, :utensil_description, :utensil_type, :utensil_year_purchased)';
        $statement = $db->prepare($query);
        $statement->bindValue(':utensil_name', $utensil_name);
        $statement->bindValue(':utensil_description', $utensil_description);
        $statement->bindValue(':utensil_type', $type_name);
        $statement->bindValue(':utensil_year_purchased', $utensil_year_purchased);
    } else {
        // Fallback to type_id if the table stores a numeric type id
        $query = 'INSERT INTO utensils (utensil_name, utensil_description, utensil_type_id, utensil_year_purchased) 
                  VALUES (:utensil_name, :utensil_description, :utensil_type_id, :utensil_year_purchased)';
        $statement = $db->prepare($query);
        $statement->bindValue(':utensil_name', $utensil_name);
        $statement->bindValue(':utensil_description', $utensil_description);
        $statement->bindValue(':utensil_type_id', $utensil_type_id);
        $statement->bindValue(':utensil_year_purchased', $utensil_year_purchased);
    }

    $statement->execute();
}
?>
