<?php
require_once '../../classes/Consultation.php';
require_once '../partials/header.php';

$consultation = new Consultation();
$consultations = $consultation->getAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des consultations</title>
    <style>
        /* =====================
           RESET + BASE
        ====================== */
        * {
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI','Roboto',sans-serif;
            transition: all 0.25s ease-in-out;
        }

        body {
            background: linear-gradient(135deg,#f0faff,#fff9d9);
            color:#1e293b;
            min-height:100vh;
            padding:30px;
        }

        body.dark {
            background: linear-gradient(135deg,#1f2937,#111827);
            color:#f8fafc;
        }

        h2 {
            font-size:28px;
            margin-bottom:20px;
            color:#0284c7;
        }

        body.dark h2 {
            color:#60a5fa;
        }

        a {
            display:inline-block;
            margin-bottom:20px;
            padding:10px 16px;
            border-radius:12px;
            background: linear-gradient(135deg,#3b82f6,#06b6d4);
            color:white;
            text-decoration:none;
            font-weight:600;
            transition: all 0.3s ease;
        }

        a:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow:0 8px 25px rgba(0,0,0,0.15);
        }

        /* =====================
           TABLE STYLÉE
        ====================== */
        table {
            width:100%;
            border-collapse:collapse;
            border-radius:12px;
            overflow:hidden;
            box-shadow:0 8px 20px rgba(0,0,0,0.1);
            background:white;
        }

        body.dark table {
            background:#1f2937;
        }

        th, td {
            padding:14px 12px;
            text-align:left;
            border-bottom:1px solid #e5e7eb;
        }

        body.dark th, body.dark td {
            border-color:#374151;
        }

        th {
            background:#3b82f6;
            color:white;
        }

        tr:hover {
            background:#e0f2fe;
        }

        body.dark tr:hover {
            background:#374151;
        }

        /* =====================
           BOUTONS ACTION
        ====================== */
        .btn-action {
            padding:6px 12px;
            border-radius:10px;
            font-size:14px;
            font-weight:600;
            text-decoration:none;
            color:white;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: #10b981;
        }

        .btn-edit:hover {
            background:#059669;
        }

        .btn-delete {
            background: #ef4444;
        }

        .btn-delete:hover {
            background:#dc2626;
        }

        /* =====================
           RESPONSIVE
        ====================== */
        @media(max-width:768px){
            table, th, td { font-size:14px; }
            a { padding:8px 12px; font-size:14px; }
        }
    </style>
</head>
<body>

<h2>🩺 Liste des consultations</h2>

<a href="add.php">➕ Ajouter une consultation</a>

<table>
    <tr>
        <th>Patient</th>
        <th>Médecin</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>

    <?php foreach($consultations as $c): ?>
    <tr>
        <td><?= $c['patient_nom'].' '.$c['patient_prenom'] ?></td>
        <td><?= $c['medecin_nom'].' '.$c['medecin_prenom'] ?></td>
        <td><?= $c['date_consultation'] ?></td>
        <td>
            <a class="btn-action btn-edit" href="edit.php?id=<?= $c['id'] ?>">Modifier</a>
            <a class="btn-action btn-delete" href="delete.php?id=<?= $c['id'] ?>">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>


<?php foreach ($consultations as $c): ?>
<tr>
    <td><?= $c['patient_nom'] . ' ' . $c['patient_prenom'] ?></td>
    <td><?= $c['medecin_nom'] . ' ' . $c['medecin_prenom'] ?></td>
    <td><?= $c['date_consultation'] ?></td>
    <td>
        <a href="../ordonnance/add.php?consultation_id=<?= $c['id'] ?>">💊 Ordonnance</a>
        <a href="../facture/add.php?consultation_id=<?= $c['id'] ?>">💵 Facture</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
