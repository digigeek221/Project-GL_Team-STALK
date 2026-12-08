<?php

namespace App\Support;

/**
 * Format commun des numéros de téléphone (E3-02).
 *
 * En base, un téléphone est toujours enregistré en 9 chiffres, sans espaces ni indicatif :
 * « +221 77 123 45 67 » devient « 771234567 ».
 * Les inscriptions (CONV-00, VOY-00) et la connexion utilisent toutes cette fonction,
 * pour qu'un numéro tapé de n'importe quelle façon soit toujours retrouvé.
 */
class Telephone
{
    public static function normaliser(string $numero): string
    {
        // On ne garde que les chiffres : espaces, points, tirets et « + » disparaissent.
        $chiffres = preg_replace('/\D/', '', $numero);

        // On retire l'indicatif du Sénégal (221 ou 00221) devant un numéro à 9 chiffres.
        return preg_replace('/^(00)?221(?=\d{9}$)/', '', $chiffres);
    }
}
