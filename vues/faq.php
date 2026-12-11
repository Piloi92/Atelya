<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>

<?php if ($questions === []): ?>
  <p><?= htmlspecialchars(t("faq_vide")) ?></p>
<?php else: ?>
  <section class="faq">
  <?php foreach ($questions as $q): ?>
    <details>
      <summary><?= htmlspecialchars($q["question"]) ?></summary>
      <p><?= nl2br(htmlspecialchars($q["reponse"])) ?></p>
    </details>
  <?php endforeach; ?>
  </section>
<?php endif; ?>
<?php require __DIR__ . "/pied.php"; ?>
