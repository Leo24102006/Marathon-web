<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Rythme;
use App\Models\User;
use Faker\Factory;
use Illuminate\Database\Seeder;

class ArticlesSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $faker = Factory::create('fr_FR');

        $titre = "Au clair de la lune";
        $texte = "Ah, Au clair de la lune, cette ballade intemporelle où l’on découvre que la première urgence, au XVIIIᵉ siècle, n’était ni la faim, ni la guerre, ni même la météo… mais un manque de bougie. Le héros, manifestement équipé d’une mémoire de poisson rouge, se retrouve plongé dans l’obscurité totale et décide d’aller sonner chez son voisin Pierrot, spécialiste incontesté de la gestion d’inventaire… enfin, c’est ce qu’il espère. Pierrot, bien sûr, dort. Car personne ne dort jamais dans une chanson, sauf quand on a besoin d’une bougie.<br />

Après quoi, la quête du luminaire devient soudain une tragicomédie du quotidien : on gratte, on cherche, on soupire… et on réalise que toute l'intrigue repose sur un objet disparu qui aurait pu être remplacé par absolument n’importe quoi. Une torche ? Une lanterne ? Une luciole motivée ? Non. Il faut une bougie. Et tant pis si l’on réveille tout le voisinage au passage.<br />

Cette chanson, finalement, est une sorte de tutoriel poétique sur le thème : “Comment créer du drame avec un accessoire à deux sous.” Et ça fonctionne encore aujourd’hui, car rien n’est plus universel que de chercher quelque chose dans le noir, de ne pas le trouver, et d’accuser un ami innocent au passage.<br />

Bref : une aventure nocturne minimaliste, un suspense à hauteur d’enfant, et une morale simple — mieux vaut vérifier sa réserve de bougies avant l’heure du coucher.<br />";

        $resume = "Un homme cherche désespérément une bougie dans la nuit et finit par réveiller tout son entourage pour résoudre un minuscule problème d’éclairage.";

        $titre1 = "Le ska, une musique née pour rassembler";
        $texte1 = "Le ska, né à la fin des années 1950 en Jamaïque, va au-delà d'être un genre musical : c'est une manifestation de bonheur, un appel irrésistible à se joindre à la danse !

Dès les premières notes, impossible de rester immobile. Les cuivres éclatants, la guitare en contretemps et le piano chantant créent un mélange unique qui donne au ska cette identité immédiatement reconnaissable et profondément contagieuse.
Le ska, c’est la musique de la fête, mais aussi celle du lien. Effectivement, il unit les générations, franchit les frontières et évolue tout en préservant son essence. Du premier mouvement jamaïcain aux scènes britanniques, en passant par les interprétations contemporaines qui fusionnent punk, rock ou reggae, le ska démontre une faculté plutôt exceptionnelle à progresser tout en demeurant fidèle à son essence initiale : la convivialité, la danse et l'effervescence collective.
Ce style se distingue par son optimisme assumé. Là où d’autres musiques s’enferment dans la mélancolie, le ska choisit la lumière et la joie. Même lorsqu’il aborde des thèmes sociaux ou politiques, il le fait avec une énergie transmissible, très engagée, mais toujours portée par le groove. C’est une musique qui fait sourire autant qu’elle fait réfléchir et demande de la réflexion.
Sur scène, le ska devient une véritable célébration. Les musiciens débordent d’énergie, le public répond en chœur, et l’ambiance se transforme en un tourbillon de mouvements et de bonne humeur. 
A la fin de chaque concert, on peut être sûr de ressortir de celui-ci le cœur léger, peut être le corps fatigué mais l’esprit déchaîné.
Le ska, c’est la preuve éclatante que la musique peut être à la fois engagée, festive et profondément humaine. 
Un style vivant, qui aujourd’hui, est encore indémodable.";

        $resume1 = "Né en Jamaïque à la fin des années 50, le ska est bien plus qu'une musique : c'est une célébration optimiste et intergénérationnelle qui invite irrésistiblement à la danse et à la bonne humeur.";

        $titre2 = "One Step Beyond… : un succès largement surestimé";
        $texte2 = "One Step Beyond est le premier album studio du groupe Madness, il est paru en 1979 et selon moi, il ne mérite absolument pas son succès et on va voir pourquoi.

Premièrement, lorsque l’on écoute cet album pour la première fois, on croirait entendre une parodie voir même une caricature ! Le ton de l’album paraît clownesque et ne délivre aucun message. Alors que des groupes comme The Specials ou The Selecter, quant à eux, dénoncent les tensions sociales dans la société avec le même genre musical.

Ensuite, le groupe s'approprie le style et se permet de le modifier en séparant des racines du genre. Dans cet album on met totalement de côté les origines jamaicaines du ska, la musique est totalement anglicisée, on perd le côté reggae au profit d’un son plus pop et punk typiquement anglais.

On peut également noter que l’album est très répétitif, c’est toujours le même rythme, le schéma des musiques est assez similaire, on a plus l’impression d’écouter une collection de single plutôt qu’un véritable album.

En ce qui concerne les choix des paroles, c’est très faible au niveau des sujets abordés, globalement les paroles sont légères et assez absurdes, si l’on compare avec d’autres groupes du mouvement 2 tone, Madness se montre beaucoup moins engagé.

Étant donné que One Step Beyond… est le premier album du groupe, il est loin d’être parfait, il est rempli de bonnes idées mais elles sont mal exécutées, l’écriture est encore loin d’être maîtrisée et on ne retrouve pas encore la profondeur mélodique et narrative qui caractérise le groupe.

Pour conclure, One Step Beyond… est certes un disque fondateur du ska britannique, mais aussi un album qui sacrifie parfois la profondeur et l’héritage jamaïcain pour privilégier l'humour et l'efficacité pop."; // Point-virgule ajouté ici

        $resume2 = "Critique du premier album de Madness : bien que fondateur, il est ici jugé répétitif et trop éloigné des racines jamaïcaines du ska, privilégiant un ton clownesque et pop au détriment de la profondeur sociale.";


        Article::create([
            'titre' => $titre,
            'resume' => $resume,
            'texte' => $texte,
            'image' => '/images/ska3.png',
            'media' => 'https://comptines.tv/musiques/au_clair_de_la_lune.mp3',
            "en_ligne" => 1,
            "nb_vues" => 50,
            "user_id" => 1,
            "rythme_id" => 5,
            "accessibilite_id" => 3,
            "conclusion_id" => 1,
        ]);

        Article::create([
            'titre' => $titre1,
            'resume' => $resume1,
            'texte' => $texte1,
            'image' => '/images/article1-photo.jpg',
            'media' => 'locust-chill-rasta-reggae-brotheration-records-314406.mp3',
            "en_ligne" => 1,
            "nb_vues" => 168,
            "user_id" => 1,
            "rythme_id" => 5,
            "accessibilite_id" => 5,
            "conclusion_id" => 5,
        ]);

        Article::create([
            'titre' => $titre2,
            'resume' => $resume2,
            'texte' => $texte2,
            'image' => '/images/article2-photo.jpg',
            'media' => 'locust-chill-rasta-reggae-brotheration-records-314406.mp3',
            "en_ligne" => 1,
            "nb_vues" => 125,
            "user_id" => 1,
            "rythme_id" => 5,
            "accessibilite_id" => 5,
            "conclusion_id" => 5,
        ]);

        for($i = 1; $i <= 10; $i++)
            Article::create([
                'titre' => $faker->text(20),
                'resume' => $faker->realTextBetween(30, 100,  2),
                'texte' => $faker->realTextBetween(160, 500,  2),
                'image' => "/images/ska$i.jpg",
                'media' => 'https://comptines.tv/musiques/au_clair_de_la_lune.mp3',
                "user_id" =>  $faker->numberBetween(1, 10),
                "rythme_id" => $faker->numberBetween(1, 5),
                "accessibilite_id" => $faker->numberBetween(1, 5),
                "conclusion_id" => $faker->numberBetween(1, 5),
                "en_ligne" => $faker->numberBetween(0,1),
                "nb_vues" => $faker->numberBetween(0, 20),
            ]);
        for($i = 1; $i <= 10; $i++)
            Article::create([
                'titre' => $faker->text(20),
                'resume' => $faker->realTextBetween(30, 100,  2),
                'texte' => $faker->realTextBetween(160, 500,  2),
                'image' => "/images/ska$i.jpg",
                'media' => 'https://comptines.tv/musiques/au_clair_de_la_lune.mp3',
                "user_id" =>  $faker->numberBetween(11, 20),
                "rythme_id" => $faker->numberBetween(1, 5),
                "accessibilite_id" => $faker->numberBetween(1, 5),
                "conclusion_id" => $faker->numberBetween(1, 5),
                "en_ligne" => $faker->numberBetween(0,1),
                "nb_vues" => $faker->numberBetween(0, 20),
            ]);
        for($i = 1; $i <= 10; $i++)
            Article::create([
                'titre' => $faker->text(20),
                'resume' => $faker->realTextBetween(30, 100,  2),
                'texte' => $faker->realTextBetween(160, 500,  2),
                'image' => "/images/ska$i.jpg",
                'media' => 'https://comptines.tv/musiques/au_clair_de_la_lune.mp3',
                "user_id" =>  $faker->numberBetween(21, 30),
                "rythme_id" => $faker->numberBetween(1, 5),
                "accessibilite_id" => $faker->numberBetween(1, 5),
                "conclusion_id" => $faker->numberBetween(1, 5),
                "en_ligne" => $faker->numberBetween(0,1),
                "nb_vues" => $faker->numberBetween(0, 20),
            ]);
        for($i = 1; $i <= 10; $i++)
            Article::create([
                'titre' => $faker->text(20),
                'resume' => $faker->realTextBetween(30, 100,  2),
                'texte' => $faker->realTextBetween(160, 500,  2),
                'image' => "/images/ska$i.jpg",
                'media' => 'https://comptines.tv/musiques/au_clair_de_la_lune.mp3',
                "user_id" =>  $faker->numberBetween(31, 40),
                "rythme_id" => $faker->numberBetween(1, 5),
                "accessibilite_id" => $faker->numberBetween(1, 5),
                "conclusion_id" => $faker->numberBetween(1, 5),
                "en_ligne" => $faker->numberBetween(0,1),
                "nb_vues" => $faker->numberBetween(0, 20),
            ]);
        for($i = 1; $i <= 10; $i++)
            Article::create([
                'titre' => $faker->text(20),
                'resume' => $faker->realTextBetween(30, 100,  2),
                'texte' => $faker->realTextBetween(160, 500,  2),
                'image' => "/images/ska$i.jpg",
                'media' => 'https://comptines.tv/musiques/au_clair_de_la_lune.mp3',
                "user_id" =>  $faker->numberBetween(41, 50),
                "rythme_id" => $faker->numberBetween(1, 5),
                "accessibilite_id" => $faker->numberBetween(1, 5),
                "conclusion_id" => $faker->numberBetween(1, 5),
                "en_ligne" => $faker->numberBetween(0,1),
                "nb_vues" => $faker->numberBetween(0, 20),
            ]);
    }
}