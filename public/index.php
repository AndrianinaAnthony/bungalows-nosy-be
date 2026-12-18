<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Validation;
use Bungalows\Disponibilite;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

// Niveau 1 : POST /devis
Flight::route('POST /devis', function () {
    $d = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    // Recuperer le bungalow
    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
    $stmt->execute([':id' => $d['id_bungalow']]);
    $bungalow = $stmt->fetch();

    if (!$bungalow) {
        page([
            'saisie' => $d,
            'resultat' => ['erreurs' => ["Le bungalow demandé n'existe pas."]],
            'jour' => $jour,
        ]);
        return;
    }

    // R1, R3, R4
    $erreurs = Validation::erreurs($d, $bungalow, $jour);

    //controler la disponibilite (R2)
    if ($erreurs === []) {
        if (!Disponibilite::libre($db, $d['id_bungalow'], $d['arrivee'], $d['depart'])) {
            $erreurs[] = "Le bungalow n'est pas disponible sur cette période.";
        }
    }

    if ($erreurs !== []) {
        page([
            'saisie' => $d,
            'resultat' => ['erreurs' => $erreurs],
            'jour' => $jour,
        ]);
        return;
    }

    // Niveau 1 : demande acceptable
    page([
        'saisie' => $d,
        'resultat' => [
            'erreurs' => [],
            'lignes' => [['Demande', 'acceptable']],
            'reservable' => false,
        ],
        'jour' => $jour,
    ]);
});


Flight::start();