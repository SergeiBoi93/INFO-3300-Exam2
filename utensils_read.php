<?php
session_start();
require_once '../model/utensils_db.php';
include '../view/header.php';

$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

$utensils = get_utensils();
$utensil_types = get_utensil_types();

// Create a mapping of type_id to type_name
$type_map = array();
foreach ($utensil_types as $type) {
    $type_map[$type['utensil_type_id']] = $type['utensil_type_name'];
}
?>
<main>
    <h1>All Utensils</h1>
    
    <?php if ($message) : ?>
    <p style="color: green; font-weight: bold;">
        <?php echo htmlspecialchars($message); ?>
    </p>
    <?php endif; ?>
    
    <p>
        <a href="utensil_create.php">Add Utensil</a>
    </p>
    
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Utensil Name</th>
                <th>Utensil Description</th>
                <th>Utensil Type</th>
                <th>Utensil Yr Purchased</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($utensils as $utensil) : ?>
            <tr>
                <td><?php echo htmlspecialchars($utensil['utensil_name']); ?></td>
                <td><?php echo htmlspecialchars($utensil['utensil_description']); ?></td>
                <td><?php echo htmlspecialchars($utensil['utensil_type'] ?? ($type_map[$utensil['utensil_type_id'] ?? 0] ?? 'Unknown')); ?></td>
                <td><?php echo htmlspecialchars($utensil['utensil_year_purchased'] ?? 'N/A'); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php include '../view/footer.php'; ?>
