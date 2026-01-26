<?php
// Vérifie si on a une page précédente pour le bouton retour
$hasPrevious = !empty($_SERVER['HTTP_REFERER']);
?>

<?php if ($hasPrevious): ?>
    <a href="<?= htmlspecialchars($_SERVER['HTTP_REFERER']) ?>" class="btn-retour">⬅ Retour</a>
<?php endif; ?>

<style>
.btn-retour {
    position: fixed;        /* Fixe le bouton sur la page */
    top: 20px;              /* Distance du haut */
    left: 20px;             /* Distance de la gauche */
    z-index: 9999;          /* Pour être au-dessus des autres éléments */
    
    padding: 10px 18px;
    background-color: #0a7bdc;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 600;
    transition: background-color 0.3s;
}

.btn-retour:hover {
    background-color: #065fa8;
}
</style>
