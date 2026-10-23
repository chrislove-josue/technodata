<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // [titre, catégorie, fichier image (public/img/achievements)]
        $items = [
            ['Interconnexion de site par la technologie RADWIN', 'reseaux', 'G2AgWquDKfjyAl5Iv7yyPsKJIjgk9cWrVhF0XZBa.png'],
            ['Fourniture de serveur physique et création de plusieurs serveurs virtuels', 'hosting', 'GBOpruzvFRlAWdOLkQ6jfkbxdinVJKwZbZdyYlC4'],
            ['Fourniture, installation et configuration de pare-feu Juniper, pfSense, LDAP, LOG', 'reseaux', 'oCtcaJMMnQiujBxZd91L6SsXf3gjHDZ4X6EQvGNJ.jpg'],
            ['Interconnexion de site par la technologie Fiber 5U', 'reseaux', '99pWntjqMiBHioy10l4oW3Ted1Q6G5JW7rTSyioz.jpg'],
            ['opensi.co', 'app-web', 'fUsLhSjijDgj3ioLOmm5NfIOPJIouRqhQ4UsYLNz.jpg'],
            ['segub.bj', 'app-web', 'SHV8Dka9pnkbPvcEywbyTpw9Y1njMrh2Gwg8ziEa.jpg'],
            ['apiex.bj', 'app-web', 'iHVYvhyPMRZ4xbXZxsFdtA8VJ4n0oCU5OID10HiI.jpg'],
            ['Rangement de la salle IT', 'reseaux', 'HXDHNiLBWePlJHH6aDo36JqlQWsC2IKhFAig0rVx.jpg'],
            ['Plateforme de formation au profit de TECHNODATA', 'app-web', 'QvAX9jFgM1VVfOiHwsf3EbqAy8BTq4HmAmO0y8XE.png'],
            ['Hébergement web et services cloud', 'hosting', 'YD6BANMNvkxXT2o9PT5GceeAv5B291RB4iH8s94v.png'],
            ["Plateforme d'apprentissage au profit du MAEP", 'app-web', 'nzPPSzU64OV5CC661lTLNkEPhwTuFyvNwvhQJuuq.jpg'],
            ['Travaux de câblage du réseau Ethernet', 'reseaux', 'nUbx1ca0mFJkRyStKSx0paQHZMhFmlnmfOOYQSRT.png'],
            ['Installation solution internet VSAT au Point Triple (Burkina Faso)', 'reseaux', 'dZTYTkPNB7M9WIDUFIuwMl5DEnHxaJeEbcQq3Ays.png'],
            ['Fourniture Windows Server 2022', 'hosting', 'emybOQfj0WlVPQ7wIjNbvxN37UuP55VDSPikr191.png'],
            ['Interconnexion des agences de la CMMB', 'reseaux', 'ereadLaSpCli5lBwtpFYrZjEhU35q2uL9oNMzbjM.png'],
            ['POWER BUSINESS', 'app-web', 'FDdF4On9OckeS7kbJRDeE6058tUBcQGqM9l5STHm.png'],
            ['DSI CLUB BENIN', 'app-web', '21hA18qdQ4Cm8Ed5vCamURV2eold6zFTMar4TjGS.png'],
        ];

        foreach ($items as [$title, $category, $image]) {
            Achievement::updateOrCreate(['title' => $title], compact('category', 'image'));
        }
    }
}
