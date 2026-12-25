<?php
require_once 'header.php';
require_once 'data.php';
?>

<!-- ============ HERO ============ -->
<section class="hero" id="accueil">
    <div class="hero-bg"></div>
    <div class="container hero-inner">
        <div class="hero-content">
            <span class="badge reveal">Solutions technologiques & numériques</span>
            <h1 class="reveal">Le numérique <span class="grad">au service du citoyen</span></h1>
            <p class="hero-lead reveal">
                Just Us est une entreprise béninoise qui conçoit, développe et intègre des systèmes
                d'information fiables, sécurisés et adaptés aux réalités du terrain : connectivité limitée,
                faible littératie numérique, fragmentation des données, exigences réglementaires fortes.
            </p>
            <div class="hero-actions reveal">
                <a href="#domaines" class="btn btn-primary">Découvrir nos domaines</a>
                <a href="#etude" class="btn btn-ghost">Voir l'étude de cas</a>
            </div>
            <ul class="hero-points reveal">
                <li>API-first &amp; interopérable</li>
                <li>Mode hors ligne</li>
                <li>Conformité APDP</li>
            </ul>
        </div>

        <div class="hero-card reveal">
            <div class="hero-card-head">
                <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
                <span class="hero-card-title">just-us.bj — système</span>
            </div>
            <pre class="hero-code"><span class="c-key">POST</span> /api/fhir/Patient
<span class="c-str">→ 201 Created</span>
{
  <span class="c-key">"resourceType"</span>: <span class="c-str">"Patient"</span>,
  <span class="c-key">"id"</span>: <span class="c-str">"citoyen-042"</span>,
  <span class="c-key">"synchronized"</span>: <span class="c-bool" id="net-sync">true</span>,
  <span class="c-key">"offlineQueue"</span>: <span class="c-num" id="net-queue">0</span>
}

<span class="c-comment">// 10+ projets livrés · 5+ secteurs</span></pre>
            <div class="net">
                <p id="net-state" role="status">En ligne. Tout est synchronisé. Essayez de couper le réseau.</p>
                <button type="button" class="net-btn" id="net-toggle">Couper le réseau</button>
                <button type="button" class="net-btn alt" id="net-add">Enregistrer un patient</button>
            </div>
        </div>
    </div>
</section>

<!-- ============ QUI SOMMES-NOUS ============ -->
<section class="section" id="apropos">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Qui sommes-nous ?</span>
            <h2>Une équipe ancrée dans le terrain</h2>
            <p>
                Nous intervenons sur l'ensemble du cycle de vie d'un projet numérique : cadrage, conception,
                développement, intégration, déploiement, formation et maintenance. Notre approche est
                API-first, interopérable et centrée sur l'utilisateur final.
            </p>
        </div>

        <div class="mission-card reveal">
            <div>
                <h3>Notre mission</h3>
                <p>
                    Concevoir des solutions numériques qui résolvent des problèmes concrets, s'intègrent
                    dans l'existant et restent utilisables par tous, y compris dans les contextes à faibles ressources.
                </p>
            </div>
        </div>

        <div class="grid grid-5 valeurs-grid">
            <?php foreach ($valeurs as $i => $v): ?>
                <article class="card valeur-card reveal" style="--delay: <?= $i * 80 ?>ms">
                    <h3><?= htmlspecialchars($v['titre']) ?></h3>
                    <p><?= htmlspecialchars($v['texte']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ DOMAINES ============ -->
<section class="section section-alt" id="domaines">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Nos domaines d'intervention</span>
            <h2>Quatre expertises complémentaires</h2>
        </div>

        <div class="grid grid-4 domaines-grid">
            <?php foreach ($domaines as $i => $d): ?>
                <article class="card domaine-card reveal" style="--delay: <?= $i * 100 ?>ms">
                    <h3><?= htmlspecialchars($d['titre']) ?></h3>
                    <ul class="check-list">
                        <?php foreach ($d['items'] as $item): ?>
                            <li><?= htmlspecialchars($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ MÉTHODOLOGIE ============ -->
<section class="section" id="methode">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Notre méthodologie</span>
            <h2>Un cycle de vie maîtrisé, en 6 phases</h2>
            <p>Chaque phase produit des livrables clairs et mesurables, avec des démonstrations régulières.</p>
        </div>

        <div class="timeline">
            <?php foreach ($methodologie as $i => $m): ?>
                <div class="timeline-item reveal" style="--delay: <?= $i * 90 ?>ms">
                    <div class="timeline-num"><?= $m['num'] ?></div>
                    <div class="timeline-body">
                        <h3><?= htmlspecialchars($m['titre']) ?></h3>
                        <p><?= htmlspecialchars($m['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ OFFRE ============ -->
<section class="section section-alt" id="offre">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Notre offre</span>
            <h2>Cinq formats d'intervention</h2>
        </div>

        <div class="grid grid-3 offre-grid">
            <?php foreach ($offres as $i => $o): ?>
                <article class="card offre-card reveal" style="--delay: <?= $i * 80 ?>ms">
                    <h3><?= htmlspecialchars($o['titre']) ?></h3>
                    <p><?= htmlspecialchars($o['desc']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ ÉTUDE DE CAS ============ -->
<section class="section etude" id="etude">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Étude de cas</span>
            <h2>Plateforme nationale de synchronisation des données de santé</h2>
        </div>

        <div class="etude-grid">
            <div class="etude-col reveal">
                <h3>Contexte</h3>
                <p><?= htmlspecialchars($etudeCas['contexte']) ?></p>

                <h3>Solution développée</h3>
                <ul class="check-list">
                    <?php foreach ($etudeCas['solution'] as $s): ?>
                        <li><?= htmlspecialchars($s) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="etude-col reveal">
                <h3>Architecture</h3>
                <div class="arch">
                    <div class="arch-layer">
                        <span class="arch-label">Couche applicative</span>
                        <div class="arch-row">
                            <span class="arch-node">Hôpital (SIH)</span>
                            <span class="arch-node">Centre de santé</span>
                            <span class="arch-node">Pharmacie</span>
                            <span class="arch-node">Citoyen (mobile)</span>
                        </div>
                    </div>
                    <div class="arch-arrow">↓</div>
                    <div class="arch-box">Passerelle d'autorisation — Moteur de règles</div>
                    <div class="arch-arrow">↓</div>
                    <div class="arch-box strong">Noyau FHIR R4 (append-only)</div>
                    <div class="arch-arrow">↓</div>
                    <div class="arch-layer">
                        <span class="arch-label">Couche d'intégration</span>
                        <div class="arch-row">
                            <span class="arch-node">AlafiaComm</span>
                            <span class="arch-node">DHIS2</span>
                            <span class="arch-node">SIH</span>
                        </div>
                    </div>
                </div>

                <h3>Résultats attendus</h3>
                <ul class="check-list">
                    <?php foreach ($etudeCas['resultats'] as $r): ?>
                        <li><?= htmlspecialchars($r) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ============ ENGAGEMENTS + CHIFFRES ============ -->
<section class="section section-alt" id="engagements">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Nos engagements</span>
            <h2>Des promesses vérifiables</h2>
        </div>

        <div class="grid grid-5 engagements-grid">
            <?php foreach ($engagements as $i => $e): ?>
                <article class="card engagement-card reveal" style="--delay: <?= $i * 70 ?>ms">
                    <h3><?= htmlspecialchars($e['titre']) ?></h3>
                    <p><?= htmlspecialchars($e['texte']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="stats-band reveal">
            <?php foreach ($chiffres as $c): ?>
                <div class="stat">
                    <span class="stat-value" data-count="<?= $c['valeur'] ?>"><?= $c['valeur'] ?></span>
                    <span class="stat-label"><?= htmlspecialchars($c['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ CONTACT ============ -->
<section class="section contact" id="contact">
    <div class="container contact-grid">
        <div class="contact-info reveal">
            <span class="eyebrow">Contact</span>
            <h2>Parlons de votre projet</h2>
            <p>Nous répondons sous 24h, en français, sur site ou à distance.</p>

            <ul class="contact-list">
                <li><span>Adresse</span> <?= SITE_ADDRESS ?></li>
                <li><span>Téléphone</span> <?= SITE_PHONE ?></li>
                <li><span>Email</span> <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></li>
                <li><span>Web</span> <?= SITE_WEB ?></li>
                <li><span>Réseaux</span> LinkedIn · Facebook · X</li>
            </ul>
        </div>

        <form class="contact-form card reveal" id="contact-form" novalidate>
            <h3>Envoyer un message</h3>

            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom complet *</label>
                    <input type="text" id="nom" name="nom" required placeholder="Votre nom">
                </div>
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required placeholder="vous@exemple.com">
                </div>
            </div>

            <div class="form-group">
                <label for="sujet">Sujet</label>
                <select id="sujet" name="sujet">
                    <option value="Devis">Demande de devis</option>
                    <option value="Partenariat">Partenariat</option>
                    <option value="Information">Demande d'information</option>
                    <option value="Autre">Autre</option>
                </select>
            </div>

            <div class="form-group">
                <label for="message">Message *</label>
                <textarea id="message" name="message" rows="5" required placeholder="Décrivez votre besoin..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <span class="btn-text">Envoyer le message</span>
                <span class="btn-spinner" hidden></span>
            </button>

            <p class="form-status" id="form-status" role="status"></p>
        </form>
    </div>
</section>

<?php require_once 'footer.php'; ?>