<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des étudiants</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { text-decoration: none; color: blue; margin-right: 10px; }
        button { background-color: red; color: white; border: none; padding: 5px 10px; cursor: pointer; }
        .success { color: green; margin-bottom: 10px; }
        form { display: inline; }
        input, select { padding: 5px; margin: 5px 0; width: 100%; }
        label { font-weight: bold; }
        .container { max-width: 800px; margin: auto; }
        h1 { text-align: center; }
    </style>

    
</head>
<body>
    <div class="container mt-5">
        @yield('content')
    </div>

    <!-- Bootstrap JS  -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Sélectionner tous les formulaires de suppression
    document.addEventListener('DOMContentLoaded', function() {
        const deleteForms = document.querySelectorAll('form[data-delete="true"]');

        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // Empêche la soumission immédiate
                const studentName = form.dataset.name; // récupérer le nom de l'étudiant
                if (confirm(`Êtes-vous sûr de vouloir supprimer ${studentName} ?`)) {
                    form.submit(); // si confirmé, soumettre le formulaire
                }
            });
        });
    });
</script>

</body>
</html>
