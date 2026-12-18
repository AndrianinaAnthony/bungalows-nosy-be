<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Contrôle de disponibilité d'un bungalow (R2). */
final class Disponibilite
{
    /**
     * Retourne true si le bungalow est libre sur [arrivee, depart).
     * @param int|null $ignorerId réservation à ignorer (pour une modification future)
     */
    public static function libre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool
    {
        // Réservations CONFIRMEE en conflit
        $sql = "SELECT COUNT(*) FROM reservation
                WHERE id_bungalow = :b
                  AND statut = 'CONFIRMEE'
                  AND arrivee < :depart
                  AND depart > :arrivee";
        $params = [
            ':b' => $idBungalow,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
        ];
        if ($ignorerId !== null) {
            $sql .= " AND id <> :ignorer";
            $params[':ignorer'] = $ignorerId;
        }
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        if ((int) $stmt->fetchColumn() > 0) {
            return false;
        }

        // Fermetures en conflit (mêmes bornes)
        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM fermeture
             WHERE id_bungalow = :b
               AND debut < :depart
               AND fin > :arrivee"
        );
        $stmt->execute([
            ':b' => $idBungalow,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
        ]);
        return (int) $stmt->fetchColumn() === 0;
    }
}