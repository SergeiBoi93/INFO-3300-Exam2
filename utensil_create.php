<?php
session_start();
require_once '../model/utensils_db.php';
include '../view/header.php';

$utensil_name = '';
$utensil_description = '';
$utensil_type_id = '';
$utensil_year_purchased = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $utensil_name = filter_input(INPUT_POST, 'utensil_name', FILTER_SANITIZE_STRING);
    $utensil_description = filter_input(INPUT_POST, 'utensil_description', FILTER_SANITIZE_STRING);
    $utensil_type_id = filter_input(INPUT_POST, 'utensil_type_id', FILTER_SANITIZE_NUMBER_INT);
    $utensil_year_purchased = filter_input(INPUT_POST, 'utensil_year_purchased', FILTER_SANITIZE_NUMBER_INT);
    
    if ($utensil_name && $utensil_description && $utensil_type_id && $utensil_year_purchased) {
        add_utensil($utensil_name, $utensil_description, $utensil_type_id, $utensil_year_purchased);
        $_SESSION['message'] = 'Utensil Added';
        header('Location: utensils_read.php');
        exit();
    }
}

$utensil_types = get_utensil_types();
?>
<main>
    <h1>Add a Utensil</h1>
    
    <form method="POST" action="utensil_create.php">
        <div>
            <label for="utensil_name">Utensil Name:</label>
            <input type="text" id="utensil_name" name="utensil_name" required value="<?php echo htmlspecialchars($utensil_name); ?>">
        </div>
        
        <div>
            <label for="utensil_description">Utensil Description:</label>
            <input type="text" id="utensil_description" name="utensil_description" required value="<?php echo htmlspecialchars($utensil_description); ?>">
        </div>
        
        <div>
            <label for="utensil_type_id">Utensil Type:</label>
            <select id="utensil_type_id" name="utensil_type_id" required>
                <option value="">-- Select a Type --</option>
                <?php foreach ($utensil_types as $type) : ?>
                <option value="<?php echo htmlspecialchars($type['utensil_type_id']); ?>" <?php if ($utensil_type_id == $type['utensil_type_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($type['utensil_type_name']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div>
            <label for="utensil_year_purchased">Utensil Year Purchased:</label>
            <input type="number" id="utensil_year_purchased" name="utensil_year_purchased" min="1900" max="<?php echo date('Y'); ?>" required value="<?php echo htmlspecialchars($utensil_year_purchased); ?>">
        </div>
        
        <div>
            <button type="submit">Add Utensil</button>
        </div>
    </form>
    
    <p>
        <a href="utensils_read.php">Back to All Utensils</a>
    </p>
</main>
<?php include '../view/footer.php'; ?>
