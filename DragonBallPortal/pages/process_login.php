PHP
<?php
$warriorName = $_POST["warrior_name"] ?? "Son Goku";
$email       = $_POST["email"] ?? "goku@capsulecorp.com";
$password    = $_POST["password"] ?? "";
$powerLevel  = isset($_POST["power_level"]) ? (int)$_POST["power_level"] : 1500;
$wish        = $_POST["wish"] ?? "Unlimited Senzu Beans";

function calculateSuperSaiyanPower($basePower) {
    $superSaiyanPower = $basePower * 50;
    return $superSaiyanPower;
}

function getWarriorRank($power) {
    if ($power >= 7000) {
        return "ELITE SAIYAN WARRIOR";
    } elseif ($power >= 3000) {
        return "Z-FIGHTER CAPTAIN";
    } else {
        return "EARTHLING MARTIAL ARTIST";
    }
}

function displayFighterCard($name, $email, $basePower, $ssjPower, $rank, $wish) {
    echo "<div class='comic-panel p-4 bg-white'>";
    echo "<h2 class='text-success border-bottom border-dark border-3 pb-2'>✅ CAPSULE CORP ACCESS GRANTED!</h2>";
    echo "<p class='fs-5'><strong>Warrior Alias:</strong> " . htmlspecialchars($name) . "</p>";
    echo "<p class='fs-5'><strong>Registered Email:</strong> " . htmlspecialchars($email) . "</p>";
    echo "<p class='fs-5'><strong>Warrior Rank:</strong> <span class='badge bg-warning text-dark border border-dark'>" . $rank . "</span></p>";
    echo "<p class='fs-5'><strong>Base Power Level:</strong> " . $basePower . "</p>";
    echo "<p class='fs-5 text-danger'><strong>Super Saiyan Power (x50):</strong> " . number_format($ssjPower) . "</p>";
    echo "<div class='speech-bubble mt-3'>SHENRON'S LOG: Wish recorded — <em>\"" . htmlspecialchars($wish) . "\"</em></div>";
    echo "<p class='mt-3 mb-0 fw-bold text-primary'>Returning to The 7 Dragon Balls page in 3 seconds...</p>";
    echo "</div>";
}

$transformedPower = calculateSuperSaiyanPower($powerLevel);
$warriorRank      = getWarriorRank($powerLevel);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Auto-redirect to The 7 Dragon Balls after 3 seconds -->
    <meta http-equiv="refresh" content="3;url=pages/dragonballs.html">
    <title>Scouter Verification | Dragon Ball Zine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container my-5" style="max-width: 650px;">
        <?php
            displayFighterCard($warriorName, $email, $powerLevel, $transformedPower, $warriorRank, $wish);
        ?>
        <div class="mt-4 text-center">
            <a href="pages/dragonballs.html" class="btn btn-warning btn-comic me-2">🟠 GO TO THE 7 DRAGON BALLS NOW</a>
            <a href="index.html" class="btn btn-primary btn-comic">⬅ RETURN TO HOME</a>
        </div>
    </div>
</body>
</html>