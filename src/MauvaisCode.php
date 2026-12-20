<?php
// Fichier de TEST : code de mauvaise qualité volontaire.
// Copiez-le dans src/ (Étape 6) pour voir réagir le Quality Gate.

class MauvaisCode
{
    public function connexion($user)
    {
        $password = "admin123";      // mot de passe en dur
        $inutile = 42;               // variable inutilisée
        $autre = "jamais utilisée";  // variable inutilisée

        if ($user == "admin") {
            if ($password == "admin123") {
                for ($i = 0; $i < 10; $i++) {
                    if ($i % 2 == 0) {
                        if ($i > 5) {
                            echo "complexe";
                        } else {
                            echo "trop";
                        }
                    }
                }
            }
        }
        return true;
    }
}
