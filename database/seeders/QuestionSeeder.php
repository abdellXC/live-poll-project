<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            // ─── SECTEUR IT ───
            'secteur-it' => [
                ['body' => 'Quel langage de programmation est principalement utilisé pour le développement Android natif ?', 'options' => ['Swift', 'Kotlin', 'Ruby', 'Perl'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'Que signifie l\'acronyme HTML ?', 'options' => ['HyperText Markup Language', 'High Tech Modern Language', 'HyperTransfer Markup Language', 'Home Tool Markup Language'], 'correct_answer' => 0, 'difficulty' => 'easy'],
                ['body' => 'Quel protocole est utilisé pour sécuriser les communications web ?', 'options' => ['FTP', 'SMTP', 'HTTPS', 'SNMP'], 'correct_answer' => 2, 'difficulty' => 'easy'],
                ['body' => 'Quelle commande Linux permet de lister les fichiers d\'un répertoire ?', 'options' => ['dir', 'ls', 'list', 'show'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'Quel est le port par défaut du protocole HTTP ?', 'options' => ['443', '21', '80', '8080'], 'correct_answer' => 2, 'difficulty' => 'medium'],
                ['body' => 'Qu\'est-ce qu\'un conteneur Docker ?', 'options' => ['Un serveur physique', 'Une machine virtuelle', 'Un environnement isolé et léger', 'Un système d\'exploitation'], 'correct_answer' => 2, 'difficulty' => 'medium'],
                ['body' => 'Quel design pattern Laravel utilise-t-il principalement ?', 'options' => ['Singleton', 'MVC', 'Observer', 'Factory'], 'correct_answer' => 1, 'difficulty' => 'medium'],
                ['body' => 'Quelle est la complexité temporelle d\'une recherche binaire ?', 'options' => ['O(n)', 'O(n²)', 'O(log n)', 'O(1)'], 'correct_answer' => 2, 'difficulty' => 'hard'],
                ['body' => 'Quel type de base de données est PostgreSQL ?', 'options' => ['NoSQL', 'Relationnelle', 'Graphe', 'Clé-valeur'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'Que fait la commande "git merge" ?', 'options' => ['Supprime une branche', 'Fusionne deux branches', 'Crée un commit', 'Clone un dépôt'], 'correct_answer' => 1, 'difficulty' => 'medium'],
                ['body' => 'Quel est le rôle d\'un reverse proxy comme Nginx ?', 'options' => ['Compiler du code', 'Distribuer le trafic vers les serveurs backend', 'Gérer les bases de données', 'Créer des conteneurs'], 'correct_answer' => 1, 'difficulty' => 'medium'],
                ['body' => 'En CSS, quelle propriété permet de créer une grille ?', 'options' => ['display: flex', 'display: grid', 'display: table', 'display: block'], 'correct_answer' => 1, 'difficulty' => 'easy'],
            ],

            // ─── CULTURE GÉNÉRALE ───
            'culture-generale' => [
                ['body' => 'Quelle est la capitale de l\'Australie ?', 'options' => ['Sydney', 'Melbourne', 'Canberra', 'Brisbane'], 'correct_answer' => 2, 'difficulty' => 'medium'],
                ['body' => 'En quelle année l\'homme a-t-il marché sur la Lune pour la première fois ?', 'options' => ['1965', '1969', '1971', '1973'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'Quel est le plus long fleuve du monde ?', 'options' => ['L\'Amazone', 'Le Nil', 'Le Mississippi', 'Le Yangtsé'], 'correct_answer' => 1, 'difficulty' => 'medium'],
                ['body' => 'Combien de pays font partie de l\'Union Européenne (2024) ?', 'options' => ['25', '27', '28', '30'], 'correct_answer' => 1, 'difficulty' => 'medium'],
                ['body' => 'Qui a peint la Joconde ?', 'options' => ['Michel-Ange', 'Raphaël', 'Léonard de Vinci', 'Botticelli'], 'correct_answer' => 2, 'difficulty' => 'easy'],
                ['body' => 'Quel est le plus grand désert du monde ?', 'options' => ['Le Sahara', 'Le Gobi', 'L\'Antarctique', 'Le Kalahari'], 'correct_answer' => 2, 'difficulty' => 'hard'],
                ['body' => 'Quelle est la monnaie du Japon ?', 'options' => ['Won', 'Yuan', 'Yen', 'Ringgit'], 'correct_answer' => 2, 'difficulty' => 'easy'],
                ['body' => 'Quel pays a la plus grande population au monde ?', 'options' => ['États-Unis', 'Inde', 'Chine', 'Indonésie'], 'correct_answer' => 1, 'difficulty' => 'medium'],
                ['body' => 'En quelle année a eu lieu la Révolution française ?', 'options' => ['1776', '1789', '1804', '1815'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'Quel est le plus petit pays du monde ?', 'options' => ['Monaco', 'Vatican', 'San Marin', 'Liechtenstein'], 'correct_answer' => 1, 'difficulty' => 'medium'],
            ],

            // ─── MUSIQUE ───
            'musique' => [
                ['body' => 'Quel groupe a chanté "Bohemian Rhapsody" ?', 'options' => ['The Beatles', 'Led Zeppelin', 'Queen', 'Pink Floyd'], 'correct_answer' => 2, 'difficulty' => 'easy'],
                ['body' => 'Combien de cordes possède une guitare standard ?', 'options' => ['4', '5', '6', '7'], 'correct_answer' => 2, 'difficulty' => 'easy'],
                ['body' => 'Quel artiste est surnommé "The King of Pop" ?', 'options' => ['Elvis Presley', 'Michael Jackson', 'Prince', 'Stevie Wonder'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'De quel pays vient le genre musical "Reggae" ?', 'options' => ['Cuba', 'Brésil', 'Jamaïque', 'Trinidad'], 'correct_answer' => 2, 'difficulty' => 'easy'],
                ['body' => 'Quel compositeur est devenu sourd mais a continué à composer ?', 'options' => ['Mozart', 'Bach', 'Beethoven', 'Chopin'], 'correct_answer' => 2, 'difficulty' => 'medium'],
                ['body' => 'Quel instrument Jimi Hendrix jouait-il principalement ?', 'options' => ['Batterie', 'Basse', 'Guitare électrique', 'Piano'], 'correct_answer' => 2, 'difficulty' => 'easy'],
                ['body' => 'Quelle chanteuse a interprété "Rolling in the Deep" ?', 'options' => ['Beyoncé', 'Rihanna', 'Adele', 'Taylor Swift'], 'correct_answer' => 2, 'difficulty' => 'easy'],
                ['body' => 'Combien de touches possède un piano standard ?', 'options' => ['76', '82', '88', '92'], 'correct_answer' => 2, 'difficulty' => 'medium'],
                ['body' => 'Quel rappeur français est connu pour l\'album "Civilisation" ?', 'options' => ['Nekfeu', 'Orelsan', 'Booba', 'PNL'], 'correct_answer' => 1, 'difficulty' => 'medium'],
                ['body' => 'Quel est le vrai nom de The Weeknd ?', 'options' => ['Abel Tesfaye', 'Aubrey Graham', 'Shawn Carter', 'Marshall Mathers'], 'correct_answer' => 0, 'difficulty' => 'hard'],
            ],

            // ─── SPORT ───
            'sport' => [
                ['body' => 'Combien de joueurs composent une équipe de football sur le terrain ?', 'options' => ['9', '10', '11', '12'], 'correct_answer' => 2, 'difficulty' => 'easy'],
                ['body' => 'Dans quel pays se sont déroulés les JO d\'été 2024 ?', 'options' => ['Japon', 'États-Unis', 'France', 'Australie'], 'correct_answer' => 2, 'difficulty' => 'easy'],
                ['body' => 'Quel joueur détient le record de Ballons d\'Or ?', 'options' => ['Cristiano Ronaldo', 'Lionel Messi', 'Pelé', 'Zinédine Zidane'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'Combien de sets faut-il gagner pour remporter un match de tennis en Grand Chelem (hommes) ?', 'options' => ['2', '3', '4', '5'], 'correct_answer' => 1, 'difficulty' => 'medium'],
                ['body' => 'Quel pays a remporté la Coupe du Monde FIFA 2022 ?', 'options' => ['Brésil', 'France', 'Argentine', 'Allemagne'], 'correct_answer' => 2, 'difficulty' => 'easy'],
                ['body' => 'Dans quel sport utilise-t-on un volant (shuttlecock) ?', 'options' => ['Tennis de table', 'Badminton', 'Squash', 'Volleyball'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'Quelle est la distance d\'un marathon ?', 'options' => ['40,195 km', '42,195 km', '44,195 km', '38,195 km'], 'correct_answer' => 1, 'difficulty' => 'medium'],
                ['body' => 'Quel nageur détient le record de médailles d\'or olympiques ?', 'options' => ['Ian Thorpe', 'Michael Phelps', 'Mark Spitz', 'Ryan Lochte'], 'correct_answer' => 1, 'difficulty' => 'medium'],
                ['body' => 'Combien de points vaut un touchdown au football américain ?', 'options' => ['3', '5', '6', '7'], 'correct_answer' => 2, 'difficulty' => 'medium'],
                ['body' => 'Quel club de football a remporté le plus de Ligues des Champions ?', 'options' => ['FC Barcelone', 'AC Milan', 'Real Madrid', 'Bayern Munich'], 'correct_answer' => 2, 'difficulty' => 'medium'],
            ],

            // ─── SCIENCE ───
            'science' => [
                ['body' => 'Quel est le symbole chimique de l\'or ?', 'options' => ['Or', 'Au', 'Ag', 'Fe'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'Quelle planète est surnommée la "planète rouge" ?', 'options' => ['Jupiter', 'Venus', 'Mars', 'Saturne'], 'correct_answer' => 2, 'difficulty' => 'easy'],
                ['body' => 'Quel est le gaz le plus abondant dans l\'atmosphère terrestre ?', 'options' => ['Oxygène', 'Azote', 'CO2', 'Argon'], 'correct_answer' => 1, 'difficulty' => 'medium'],
                ['body' => 'Combien d\'os compte le corps humain adulte ?', 'options' => ['186', '196', '206', '216'], 'correct_answer' => 2, 'difficulty' => 'medium'],
                ['body' => 'Quelle est la vitesse de la lumière (approximative) ?', 'options' => ['100 000 km/s', '200 000 km/s', '300 000 km/s', '400 000 km/s'], 'correct_answer' => 2, 'difficulty' => 'medium'],
                ['body' => 'Qui a formulé la théorie de la relativité ?', 'options' => ['Isaac Newton', 'Albert Einstein', 'Niels Bohr', 'Max Planck'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'Quel organe produit l\'insuline ?', 'options' => ['Foie', 'Rein', 'Pancréas', 'Estomac'], 'correct_answer' => 2, 'difficulty' => 'medium'],
                ['body' => 'Quelle est la formule chimique de l\'eau ?', 'options' => ['H2O', 'CO2', 'NaCl', 'O2'], 'correct_answer' => 0, 'difficulty' => 'easy'],
                ['body' => 'Combien de chromosomes possède une cellule humaine ?', 'options' => ['23', '44', '46', '48'], 'correct_answer' => 2, 'difficulty' => 'medium'],
                ['body' => 'Quel scientifique a découvert la pénicilline ?', 'options' => ['Louis Pasteur', 'Alexander Fleming', 'Marie Curie', 'Robert Koch'], 'correct_answer' => 1, 'difficulty' => 'medium'],
            ],

            // ─── CINÉMA ───
            'cinema' => [
                ['body' => 'Qui a réalisé le film "Titanic" (1997) ?', 'options' => ['Steven Spielberg', 'James Cameron', 'Ridley Scott', 'Christopher Nolan'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'Dans quel film peut-on entendre "Je suis ton père" ?', 'options' => ['Star Trek', 'Star Wars', 'Alien', 'Blade Runner'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'Quel acteur joue le rôle de Jack Sparrow ?', 'options' => ['Brad Pitt', 'Johnny Depp', 'Orlando Bloom', 'Leonardo DiCaprio'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'Quel film d\'animation Pixar met en scène des jouets vivants ?', 'options' => ['Cars', 'Nemo', 'Toy Story', 'Monsters Inc.'], 'correct_answer' => 2, 'difficulty' => 'easy'],
                ['body' => 'Combien de films composent la saga "Harry Potter" ?', 'options' => ['6', '7', '8', '9'], 'correct_answer' => 2, 'difficulty' => 'easy'],
                ['body' => 'Quel réalisateur est connu pour "Inception" et "Interstellar" ?', 'options' => ['Denis Villeneuve', 'Christopher Nolan', 'Martin Scorsese', 'David Fincher'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'Quel film a remporté l\'Oscar du meilleur film en 2020 ?', 'options' => ['1917', 'Joker', 'Parasite', 'Once Upon a Time in Hollywood'], 'correct_answer' => 2, 'difficulty' => 'medium'],
                ['body' => 'Qui joue le rôle de Black Panther dans le MCU ?', 'options' => ['Michael B. Jordan', 'Chadwick Boseman', 'Idris Elba', 'John Boyega'], 'correct_answer' => 1, 'difficulty' => 'easy'],
                ['body' => 'Quel est le film le plus rentable de tous les temps (2024) ?', 'options' => ['Avengers: Endgame', 'Avatar', 'Titanic', 'Star Wars VII'], 'correct_answer' => 1, 'difficulty' => 'medium'],
                ['body' => 'Dans "Matrix", quelle pilule Neo choisit-il ?', 'options' => ['Bleue', 'Rouge', 'Verte', 'Jaune'], 'correct_answer' => 1, 'difficulty' => 'easy'],
            ],
        ];

        foreach ($questions as $slug => $categoryQuestions) {
            $category = Category::where('slug', $slug)->first();

            if (!$category) continue;

            foreach ($categoryQuestions as $q) {
                Question::create([
                    'category_id' => $category->id,
                    'body' => $q['body'],
                    'options' => $q['options'],
                    'correct_answer' => $q['correct_answer'],
                    'difficulty' => $q['difficulty'],
                ]);
            }
        }
    }
}
