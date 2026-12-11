<?php require __DIR__ . "/entete.php"; ?>

    <!-- Accroche principale -->
    <section class="promesse">
      <div class="editorial">
        <p class="rubrique"><?= htmlspecialchars(t("accueil_rubrique")) ?></p>
        <h1><?= htmlspecialchars(t("accueil_titre_1")) ?><br><?= htmlspecialchars(t("accueil_titre_2")) ?><br><?= htmlspecialchars(t("accueil_titre_3")) ?></h1>
        <p class="intro"><?= htmlspecialchars(t("accueil_intro")) ?></p>
        <div class="actions">
          <a href="#" class="bouton"><?= htmlspecialchars(t("accueil_btn_boutique")) ?></a>
          <a href="#" class="bouton bouton-secondaire"><?= htmlspecialchars(t("accueil_btn_atelier")) ?></a>
        </div>
        <p class="note"><?= htmlspecialchars(t("accueil_note")) ?></p>
      </div>

      <figure class="savoir-faire">
        <img src="https://placehold.co/600x700?text=Atelier" alt="<?= htmlspecialchars(t("accueil_photo_alt")) ?>">
        <figcaption>
          <strong><?= htmlspecialchars(t("accueil_photo")) ?></strong><br>
          <?= htmlspecialchars(t("accueil_photo_txt")) ?>
        </figcaption>
      </figure>
    </section>

    <!-- Engagements -->
    <section class="engagements" aria-label="<?= htmlspecialchars(t("accueil_engagements")) ?>">
      <ul>
        <li><img src="https://placehold.co/24x24" alt=""> <?= htmlspecialchars(t("accueil_fait_main")) ?></li>
        <li><img src="https://placehold.co/24x24" alt=""> <?= htmlspecialchars(t("accueil_regions")) ?></li>
        <li><img src="https://placehold.co/24x24" alt=""> <?= htmlspecialchars(t("accueil_matieres")) ?></li>
        <li><img src="https://placehold.co/24x24" alt=""> <?= htmlspecialchars(t("accueil_liens")) ?></li>
      </ul>
    </section>

    <!-- Univers / catégories -->
    <section class="univers">
      <div class="entete-section">
        <p class="rubrique"><?= htmlspecialchars(t("accueil_univers_rubrique")) ?></p>
        <h2><?= htmlspecialchars(t("accueil_univers_titre")) ?></h2>
        <a href="#" class="voir-plus"><?= htmlspecialchars(t("accueil_tous_objets")) ?></a>
      </div>
      <div class="grille">
        <article class="categorie">
          <img src="https://placehold.co/400x300?text=Univers" alt="<?= htmlspecialchars(t("accueil_alt_ceramique")) ?>">
          <h3><a href="#"><?= htmlspecialchars(t("accueil_ceramique")) ?></a></h3>
          <p><?= htmlspecialchars(t("accueil_ceramique_txt")) ?></p>
        </article>
        <article class="categorie">
          <img src="https://placehold.co/400x300?text=Univers" alt="<?= htmlspecialchars(t("accueil_alt_bois")) ?>">
          <h3><a href="#"><?= htmlspecialchars(t("accueil_bois")) ?></a></h3>
          <p><?= htmlspecialchars(t("accueil_bois_txt")) ?></p>
        </article>
        <article class="categorie">
          <img src="https://placehold.co/400x300?text=Univers" alt="<?= htmlspecialchars(t("accueil_alt_textile")) ?>">
          <h3><a href="#"><?= htmlspecialchars(t("accueil_textile")) ?></a></h3>
          <p><?= htmlspecialchars(t("accueil_textile_txt")) ?></p>
        </article>
      </div>
    </section>

    <!-- Sélection de créations -->
    <section class="selection">
      <div class="entete-section">
        <p class="rubrique"><?= htmlspecialchars(t("accueil_selection_rubrique")) ?></p>
        <h2><?= htmlspecialchars(t("accueil_selection_titre")) ?></h2>
        <a href="#" class="voir-plus"><?= htmlspecialchars(t("accueil_voir_boutique")) ?></a>
      </div>
      <div class="grille">
        <?php foreach ($produits as $produit): ?>
  <article class="creation">
    <div class="visuel">
      <img src="https://placehold.co/300x300?text=Creation" alt="<?= htmlspecialchars($produit["nom"]) ?>">
      <button type="button" class="favori" aria-label="<?= htmlspecialchars(t("accueil_favori_1")) ?> <?= htmlspecialchars($produit["nom"]) ?> <?= htmlspecialchars(t("accueil_favori_2")) ?>">♡</button>
    </div>
    <h3><a href="#"><?= htmlspecialchars($produit["nom"]) ?></a></h3>
    <p class="prix"><?= number_format((float) $produit["prix"], 2, ",", " ") ?> €</p>
    <p class="artisan"><?= htmlspecialchars($produit["prenom"] . " " . $produit["nom_artisan"]) ?> · <?= htmlspecialchars($produit["ville"]) ?></p>
  </article>
<?php endforeach; ?>
      </div>
    </section>

    <!-- À rendre dynamique plus tard : artisan à la une tiré de la base (manque photo + citation dans la table utilisateur) -->
    <!-- Portrait d'artisan -->
    <section class="portrait">
      <img src="https://placehold.co/500x600?text=Portrait" alt="<?= htmlspecialchars(t("accueil_alt_portrait")) ?>">
      <div class="histoire">
        <p class="rubrique"><?= htmlspecialchars(t("accueil_portrait_rubrique")) ?></p>
        <h2><?= htmlspecialchars(t("accueil_portrait_titre_1")) ?><br><?= htmlspecialchars(t("accueil_portrait_titre_2")) ?></h2>
        <p><?= htmlspecialchars(t("accueil_portrait_txt")) ?></p>
        <blockquote><?= htmlspecialchars(t("accueil_citation")) ?></blockquote>
        <a href="#" class="bouton"><?= htmlspecialchars(t("accueil_rencontrer")) ?></a>
      </div>
    </section>

    <!-- Ateliers / événements -->
    <section class="ateliers">
      <div class="entete-section">
        <p class="rubrique"><?= htmlspecialchars(t("accueil_ateliers_rubrique")) ?></p>
        <h2><?= htmlspecialchars(t("accueil_ateliers_titre")) ?></h2>
        <a href="#" class="voir-plus"><?= htmlspecialchars(t("accueil_tous_ateliers")) ?></a>
      </div>
      <div class="grille">
        <?php foreach ($evenements as $evenement): ?>
          <article class="atelier">
            <img src="https://placehold.co/400x260?text=Atelier" alt="<?= htmlspecialchars($evenement["titre"]) ?>">
            <p class="theme"><?= htmlspecialchars(ucfirst($evenement["type"])) ?>
              <span class="tarif"><?= number_format((float) $evenement["prix"], 2, ",", " ") ?> € <?= htmlspecialchars(t("accueil_par_personne")) ?></span></p>
            <h3><?= htmlspecialchars($evenement["titre"]) ?></h3>
            <p><?= htmlspecialchars($evenement["ville"]) ?> · <?= htmlspecialchars(t("accueil_atelier_de")) ?> <?= htmlspecialchars($evenement["nom_artisan"]) ?><br>
              <time datetime="<?= date(t("accueil_format_date"), strtotime($evenement["date_evenement"])) ?></time></p>
            <p><p><?= (int) $evenement["nb_places"] ?> <?= htmlspecialchars(t("accueil_places")) ?> · <a href="#"><?= htmlspecialchars(t("accueil_decouvrir")) ?></a></p></a></p>
          </article>
        <?php endforeach; ?>
      </div>
      <a href="index.php?cible=carte" class="bouton"><?= htmlspecialchars(t("accueil_voir_carte")) ?></a>
    </section>

    <!-- Étapes -->
    <section class="etapes">
      <p class="rubrique"><?= htmlspecialchars(t("accueil_etapes_rubrique")) ?></p>
      <h2><?= htmlspecialchars(t("accueil_etapes_titre")) ?></h2>
      <ol>
        <li>
          <h3><?= htmlspecialchars(t("accueil_etape1_titre")) ?></h3>
          <p><?= htmlspecialchars(t("accueil_etape1_txt")) ?></p>
        </li>
        <li>
          <h3><?= htmlspecialchars(t("accueil_etape2_titre")) ?></h3>
          <p><?= htmlspecialchars(t("accueil_etape2_txt")) ?></p>
        </li>
        <li>
          <h3><?= htmlspecialchars(t("accueil_etape3_titre")) ?></h3>
          <p><?= htmlspecialchars(t("accueil_etape3_txt")) ?></p>
        </li>
      </ol>
    </section>

    <!-- Journal -->
    <section class="journal">
      <div class="entete-section">
        <p class="rubrique"><?= htmlspecialchars(t("accueil_journal_rubrique")) ?></p>
        <h2><?= htmlspecialchars(t("accueil_journal_titre")) ?></h2>
        <a href="#" class="voir-plus"><?= htmlspecialchars(t("accueil_ouvrir_journal")) ?></a>
      </div>
      <div class="grille">
        <article>
          <img src="https://placehold.co/400x260?text=Journal" alt="<?= htmlspecialchars(t("accueil_alt_article1")) ?>">
          <p class="rubrique"><?= htmlspecialchars(t("accueil_article1_rubrique")) ?></p>
          <h3><?= htmlspecialchars(t("accueil_article1_titre")) ?></h3>
          <a href="#"><?= htmlspecialchars(t("accueil_lire")) ?></a>
        </article>
        <article>
          <img src="https://placehold.co/400x260?text=Journal" alt="<?= htmlspecialchars(t("accueil_alt_article2")) ?>">
          <p class="rubrique"><?= htmlspecialchars(t("accueil_article2_rubrique")) ?></p>
          <h3><?= htmlspecialchars(t("accueil_article2_titre")) ?></h3>
          <a href="#"><?= htmlspecialchars(t("accueil_lire")) ?></a>
        </article>
        <article>
          <img src="https://placehold.co/400x260?text=Journal" alt="<?= htmlspecialchars(t("accueil_alt_article3")) ?>">
          <p class="rubrique"><?= htmlspecialchars(t("accueil_article3_rubrique")) ?></p>
          <h3><?= htmlspecialchars(t("accueil_article3_titre")) ?></h3>
          <a href="#"><?= htmlspecialchars(t("accueil_lire")) ?></a>
        </article>
      </div>
    </section>

    <!-- Témoignage (exemple de maquette : à remplacer par un vrai avis) -->
    <section class="temoignage">
      <p class="note-etoiles" aria-label="<?= htmlspecialchars(t("accueil_etoiles")) ?>">★★★★★</p>
      <blockquote><?= htmlspecialchars(t("accueil_temoignage")) ?></blockquote>
      <p><?= htmlspecialchars(t("accueil_temoignage_auteur")) ?></p>
    </section>

    <!-- Newsletter -->
    <section class="newsletter">
      <p class="rubrique"><?= htmlspecialchars(t("accueil_news_rubrique")) ?></p>
      <h2><?= htmlspecialchars(t("accueil_news_titre")) ?></h2>
      <p><?= htmlspecialchars(t("accueil_news_txt")) ?></p>
      <form action="#" method="post">
        <label for="email-newsletter"><?= htmlspecialchars(t("accueil_news_label")) ?></label>
        <input type="email" id="email-newsletter" name="email" placeholder="<?= htmlspecialchars(t("accueil_news_placeholder")) ?>" required>
        <button type="submit"><?= htmlspecialchars(t("accueil_news_bouton")) ?></button>
      </form>
      <p class="mention"><?= htmlspecialchars(t("accueil_news_mention_1")) ?> <a href="#"><?= htmlspecialchars(t("accueil_news_mention_lien")) ?></a>. <?= htmlspecialchars(t("accueil_news_mention_2")) ?></p>
    </section>

<?php require __DIR__ . "/pied.php"; ?>
