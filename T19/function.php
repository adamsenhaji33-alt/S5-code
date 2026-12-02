<?php
/**
 * Summary of get_categories
 * @return array
 */
function get_competence(){
    $fichier = __DIR__ . '/data/competence.json';

    if (!file_exists($fichier)){
        return []; }

    $json_contenu = file_get_contents($fichier);
    $competence = json_decode($json_contenu,true);
    return is_array($competence) ? $competence : [];
}
/**
 * Summary of get_categories
 * @return array
 */
function get_projets(){
    $fichier = __DIR__ . '/data/projets.json';

    if (!file_exists($fichier)){
        return []; }

    $json_contenu = file_get_contents($fichier);
    $projets = json_decode($json_contenu,true);
    return is_array($projets) ? $projets : [];
}
