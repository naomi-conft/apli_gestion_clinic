<?php
require_once '../../classes/Consultation.php';
$consultation = new Consultation();
$consultations = $consultation->getAll();
?>

<h2>Consultations</h2>

<a href="add.php">➕ Nouvelle consultation</a>

<table border="1">
<tr>
    <th>Patient</th>
    <th>Médecin</th>
    <th>Date</th>
    <th>Actions</th>
</tr>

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
