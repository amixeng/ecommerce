{ cat <<'EOF'
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <title><?= htmlspecialchars($titre ?? 'Hexashop') ?></title>
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-hexashop.css">
    <link rel="stylesheet" href="assets/css/owl-carousel.css">
    <link rel="stylesheet" href="assets/css/lightbox.css">
</head>
<body>
<?= $header ?>
<?= $contenu ?>
<?= $footer ?>

EOF
sed -n '/<!-- jQuery -->/,/<\/body>/p' "$T/index.html" | sed 's#custom.js"></script>#custom.js"></script>\n    <script src="assets/js/quantity.js"></script>#'
echo '</html>'; } > app/views/layout.php