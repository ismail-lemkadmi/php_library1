<?php

function getOuvrages($pdo, $search = '')
{
    if ($search !== '') {

        // Recherche par titre ou auteur

        $sql = "SELECT * FROM ouvrage
                WHERE titre LIKE :titre ESCAPE '!'
                OR auteur LIKE :auteur ESCAPE '!'
                ORDER BY titre ASC";

        $stmt = $pdo->prepare($sql);

        $search = strtr($search, [
            '!' => '!!',
            '%' => '!%',
            '_' => '!_'
        ]);

        $stmt->execute([
            'titre' => '%' . $search . '%',
            'auteur' => '%' . $search . '%'
        ]);

    } else {

        // Afficher tous les ouvrages

        $sql = "SELECT * FROM ouvrage
                ORDER BY titre ASC";

        $stmt = $pdo->prepare($sql);

        $stmt->execute();
    }

    return $stmt->fetchAll();
}