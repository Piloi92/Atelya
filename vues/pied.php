  </main>

  <!-- Pied de page -->
  <footer class="pied-de-page">
    <div class="identite">
      <img src="img/logo-atelya.jpg" alt="Atelya" width="160">
      <p><?= htmlspecialchars(t("pied_slogan")) ?></p>
      <p><a href="#">Instagram</a> · <a href="#">Pinterest</a></p>
    </div>

    <nav aria-label="Explorer">
      <h2><?= htmlspecialchars(t("pied_explorer")) ?></h2>
      <ul>
        <li><a href="#"><?= htmlspecialchars(t("menu_boutique")) ?></a></li>
        <li><a href="#"><?= htmlspecialchars(t("menu_ateliers")) ?></a></li>
        <li><a href="index.php?cible=carte"><?= htmlspecialchars(t("menu_artisans")) ?></a></li>
        <li><a href="#"><?= htmlspecialchars(t("menu_journal")) ?></a></li>
      </ul>
    </nav>

    <nav aria-label="À votre écoute">
      <h2><?= htmlspecialchars(t("pied_ecoute")) ?></h2>
      <ul>
        <li><a href="index.php?cible=faq"><?= htmlspecialchars(t("pied_faq")) ?></a></li>
        <li><a href="index.php?cible=contact"><?= htmlspecialchars(t("pied_contact")) ?></a></li>
      </ul>
    </nav>

    <nav aria-label="Notre maison">
      <h2><?= htmlspecialchars(t("pied_maison")) ?></h2>
      <ul>
        <li><a href="#"><?= htmlspecialchars(t("pied_histoire")) ?></a></li>
        <li><a href="#"><?= htmlspecialchars(t("pied_engagements")) ?></a></li>
        <li><a href="#"><?= htmlspecialchars(t("pied_partenaire")) ?></a></li>
      </ul>
    </nav>

    <p class="copyright">© 2026 Atelya — <?= htmlspecialchars(t("pied_copyright")) ?></p>
    <p class="legal">
      <a href="index.php?cible=mentions"><?= htmlspecialchars(t("pied_mentions")) ?></a> · <a href="#"><?= htmlspecialchars(t("pied_confidentialite")) ?></a> · <a href="index.php?cible=cgu"><?= htmlspecialchars(t("pied_cgu")) ?></a>
    </p>
  </footer>

</body>
</html>