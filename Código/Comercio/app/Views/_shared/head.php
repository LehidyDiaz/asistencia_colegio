<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $ViewData['title']; ?></title>
    <link rel="icon" href="../../../public/images/logo_comercio.ico" type="image/x-icon">
    <?php
    if (!empty($ViewData['links'])) {
        foreach ($ViewData['links'] as $link) {
            echo $link;
        }
    }
    ?>
</head>