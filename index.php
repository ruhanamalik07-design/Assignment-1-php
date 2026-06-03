<?php
$data = include('api.php');

if (!isset($data["results"])) {
    die("User data not loaded properly.");
}

$user = $data["results"][0];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Random User Generator API</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Random User Generator</h1>
</header>

<main>

    <section class="card">

        <img src="<?php echo $user['picture']['large']; ?>" alt="User Profile Picture">

        <h2>
            <?php echo $user['name']['first'] . " " . $user['name']['last']; ?>
        </h2>

        <p><strong>Email:</strong> <?php echo $user['email']; ?></p>

        <p><strong>Country:</strong> <?php echo $user['location']['country']; ?></p>

        <p><strong>Phone:</strong> <?php echo $user['phone']; ?></p>

        <button onclick="location.reload()">Generate New User</button>

    </section>

</main>

</body>
</html>