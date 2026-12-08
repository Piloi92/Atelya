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
    <section class="engagements" aria-label="Nos engagements">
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
        <p class="rubrique">La sélection de la maison</p>
        <h2>De petits objets, de grandes histoires</h2>
        <a href="#" class="voir-plus">Voir la boutique ↗</a>
      </div>
      <div class="grille">
        <?php foreach ($produits as $produit): ?>
  <article class="creation">
    <div class="visuel">
      <img src="https://placehold.co/300x300?text=Creation" alt="<?= htmlspecialchars($produit["nom"]) ?>">
      <button type="button" class="favori" aria-label="Ajouter <?= htmlspecialchars($produit["nom"]) ?> aux favoris">♡</button>
    </div>
    <h3><a href="#"><?= htmlspecialchars($produit["nom"]) ?></a></h3>
    <p class="prix"><?= number_format((float) $produit["prix"], 2, ",", " ") ?> €</p>
    <p class="artisan"><?= htmlspecialchars($produit["prenom"] . " " . $produit["nom_artisan"]) ?> · <?= htmlspecialchars($produit["ville"]) ?></p>
  </article>
<?php endforeach; ?>
      </div>
    </section>

    <!-- Portrait d'artisan -->
    <section class="portrait">
      <img src="https://placehold.co/500x600?text=Portrait" alt="Portrait de Camille Roussel, céramiste">
      <div class="histoire">
        <p class="rubrique">Derrière chaque objet</p>
        <h2>Camille, la terre<br>et le temps.</h2>
        <p>À Lyon, Camille Roussel façonne des pièces simples et sensibles. Ses gestes donnent à la terre une seconde vie, et à nos tables un supplément d'âme.</p>
        <blockquote>« J'aime les objets qui gardent la trace de la main. »</blockquote>
        <a href="#" class="bouton">Rencontrer Camille</a>
      </div>
    </section>

    <!-- Ateliers / événements -->
    <section class="ateliers">
      <div class="entete-section">
        <p class="rubrique">Et si vous essayiez ?</p>
        <h2>Le plaisir de faire, ensemble</h2>
        <a href="#" class="voir-plus">Tous les ateliers ↗</a>
      </div>
      <div class="grille">
        <?php foreach ($evenements as $evenement): ?>
          <article class="atelier">
            <img src="https://placehold.co/400x260?text=Atelier" alt="<?= htmlspecialchars($evenement["titre"]) ?>">
            <p class="theme"><?= htmlspecialchars(ucfirst($evenement["type"])) ?>
              <span class="tarif"><?= number_format((float) $evenement["prix"], 2, ",", " ") ?> € / pers.</span></p>
            <h3><?= htmlspecialchars($evenement["titre"]) ?></h3>
            <p><?= htmlspecialchars($evenement["ville"]) ?> · Atelier <?= htmlspecialchars($evenement["nom_artisan"]) ?><br>
              <time datetime="<?= date("Y-m-d\TH:i", strtotime($evenement["date_evenement"])) ?>"><?= date("d/m/Y à H\hi", strtotime($evenement["date_evenement"])) ?></time></p>
            <p><?= (int) $evenement["nb_places"] ?> places · <a href="#">Découvrir ↗</a></p>
          </article>
        <?php endforeach; ?>
      </div>
      <a href="index.php?cible=carte" class="bouton">Voir les ateliers sur la carte</a>
    </section>

    <!-- Étapes -->
    <section class="etapes">
      <p class="rubrique">Votre prochaine parenthèse</p>
      <h2>De la curiosité au premier geste</h2>
      <ol>
        <li>
          <h3>Trouvez votre atelier</h3>
          <p>Une ville, une matière, une envie. Choisissez une expérience près de chez vous.</p>
        </li>
        <li>
          <h3>Réservez votre place</h3>
          <p>Sélectionnez votre session et venez seul, à deux ou entre amis.</p>
        </li>
        <li>
          <h3>Créez, tout simplement</h3>
          <p>L'artisan vous accompagne. Vous repartez avec un savoir-faire et votre création.</p>
        </li>
      </ol>
    </section>

    <!-- Journal -->
    <section class="journal">
      <div class="entete-section">
        <p class="rubrique">Les carnets d'Atelya</p>
        <h2>À lire, à sentir, à partager</h2>
        <a href="#" class="voir-plus">Ouvrir le journal ↗</a>
      </div>
      <div class="grille">
        <article>
          <img src="https://placehold.co/400x260?text=Journal" alt="Mains d'artisan au travail">
          <p class="rubrique">Savoir-faire · 6 min</p>
          <h3>Pourquoi le fait main nous touche</h3>
          <a href="#">Lire l'histoire ↗</a>
        </article>
        <article>
          <img src="https://placehold.co/400x260?text=Journal" alt="Pièces en grès">
          <p class="rubrique">Matières · 4 min</p>
          <h3>Le grès, une beauté qui dure</h3>
          <a href="#">Lire l'histoire ↗</a>
        </article>
        <article>
          <img src="https://placehold.co/400x260?text=Journal" alt="Marché des créateurs">
          <p class="rubrique">Rencontres · 5 min</p>
          <h3>Un dimanche au marché des créateurs</h3>
          <a href="#">Lire l'histoire ↗</a>
        </article>
      </div>
    </section>

    <!-- Témoignage (exemple de maquette : à remplacer par un vrai avis) -->
    <section class="temoignage">
      <p class="note-etoiles" aria-label="5 étoiles sur 5">★★★★★</p>
      <blockquote>« Deux heures à oublier le téléphone et à retrouver mes mains. Mon bol est un peu de travers, et je l'aime encore plus. »</blockquote>
      <p>Louise · Atelier de céramique à Lyon</p>
    </section>

    <!-- Newsletter -->
    <section class="newsletter">
      <p class="rubrique">Gardons le lien</p>
      <h2>Un peu de beau dans votre boîte mail.</h2>
      <p>Nouveaux objets, ateliers de saison et histoires d'artisans. Une lettre par mois, pas plus.</p>
      <form action="#" method="post">
        <label for="email-newsletter">Votre adresse e-mail</label>
        <input type="email" id="email-newsletter" name="email" placeholder="vous@exemple.fr" required>
        <button type="submit">M'inscrire</button>
      </form>
      <p class="mention">En vous inscrivant, vous acceptez notre <a href="#">politique de confidentialité</a>. Désinscription à tout moment.</p>
    </section>

<?php require __DIR__ . "/pied.php"; ?>
