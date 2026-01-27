<?php
/**
 * Configuration file for Adopt Tree pages
 * Adjust paths and settings according to your project
 */

// Base paths - adjust these to match your project structure
define('BASE_URL', '/');  // Change to your base URL
define('ASSETS_PATH', 'assets/');
define('CSS_PATH', 'css/');
define('JS_PATH', 'js/');

// Session start for user authentication
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is authenticated
 */
function is_authenticated() {
    return isset($_SESSION['user']) && !empty($_SESSION['user']);
}

/**
 * Get current user data
 */
function get_current_user() {
    if (is_authenticated()) {
        return $_SESSION['user'];
    }
    return null;
}

/**
 * Get planting projects (future projects only)
 * TODO: Replace with actual API call
 */
function get_planting_projects($only_future = true) {
    $all_projects = [
        [
            'id' => 'cumpana',
            'name' => 'Acțiune de reîmpădurire a comunei Cumpăna, Constanța',
            'date' => '25 aprilie 2026',
            'date_raw' => strtotime('2026-04-25'),
            'price_per_tree' => 5
        ],
        [
            'id' => 'brasov',
            'name' => 'Reîmpădurire zona periurbană Brașov',
            'date' => '8 mai 2026',
            'date_raw' => strtotime('2026-05-08'),
            'price_per_tree' => 5
        ],
        [
            'id' => 'cluj',
            'name' => 'Plantare în pădurea comunitară Cluj-Napoca',
            'date' => '15 mai 2026',
            'date_raw' => strtotime('2026-05-15'),
            'price_per_tree' => 5
        ],
        [
            'id' => 'timisoara',
            'name' => 'Plantare comunitară în Timișoara',
            'date' => '22 iunie 2026',
            'date_raw' => strtotime('2026-06-22'),
            'price_per_tree' => 5
        ],
        [
            'id' => 'sibiu',
            'name' => 'Acțiune de plantare în Șura Mare, Sibiu',
            'date' => '10 septembrie 2026',
            'date_raw' => strtotime('2026-09-10'),
            'price_per_tree' => 5
        ]
    ];

    if ($only_future) {
        $today = time();
        return array_filter($all_projects, function($p) use ($today) {
            return $p['date_raw'] > $today;
        });
    }

    return $all_projects;
}

/**
 * Translation function
 * TODO: Replace with your actual translation system
 */
function t($key, $default = null) {
    $translations = [
        // Navigation
        'nav.logout' => 'Deconectare',

        // Adopt Tree page
        'adopt_tree.page_title' => 'Adoptă un Copac',
        'adopt_tree.hero_title_1' => 'Plantează în',
        'adopt_tree.hero_title_2' => 'România.',
        'adopt_tree.hero_title_3' => 'Adoptă un arbore',
        'adopt_tree.hero_description' => 'Alătură-te mișcării de reîmpădurire a României. Fiecare copac plantat contribuie la un viitor mai verde pentru generațiile următoare.',
        'adopt_tree.cta_adopt' => 'Adoptă acum',
        'adopt_tree.about_label' => '[DESPRE PROIECT]',
        'adopt_tree.about_p1' => 'Plantează în România este un proiect dedicat naturii, care aduce oamenii împreună pentru a proteja mediul și ecosistemele. Îi implică activ în plantări și acțiuni de restaurare a teritoriilor degradate, contribuind la consolidarea soluțiilor, crearea de noi păduri și protejarea biodiversității.',
        'adopt_tree.about_p2' => 'Adopția unui arbore îți permite să susții direct Împădurirea în România, alegând proiectul și numărul de arbori pe care vrei să îi adopți. Contribuie la plantarea și îngrijirea arborilor, protejarea solului și a biodiversității, și promovează biodiversificarea.',
        'adopt_tree.trees_planted_label' => 'Copaci plantați',
        'adopt_tree.trees_unit' => 'copaci',
        'adopt_tree.adopt_now_cta' => 'Adoptă',
        'adopt_tree.co2_label' => 'CO2 absorbit / arbore / an',
        'adopt_tree.oxygen_label' => 'Oxigen produs / arbore / an',
        'adopt_tree.community_label' => '[COMUNITATE]',
        'adopt_tree.community_title' => 'Contribuția ta la natură și comunitate',
        'adopt_tree.benefit_1_title' => 'Susține proiecte de mediu cu impact social',
        'adopt_tree.benefit_1_desc' => 'Implicarea în proiectele noastre înseamnă mai mult decât plantarea naturii. Fiecare acțiune este gândită pentru a răspunde unor nevoi reale ale comunităților.',
        'adopt_tree.benefit_2_title' => 'Educație ecologică pentru toți',
        'adopt_tree.benefit_2_desc' => 'Prin participări în cadrul proiectelor de educație ecologică în activități locale, contribuie la formarea unei relații autentice între oameni și natură.',
        'adopt_tree.benefit_3_title' => 'Îngrijire pe termen lung',
        'adopt_tree.benefit_3_desc' => 'De la plantarea noilor arbori până la îngrijirea celor existenți, acțiunile tale ajută la restaurarea echilibrului natural pe termen lung.',
        'adopt_tree.steps_label' => '[PAȘI]',
        'adopt_tree.steps_title' => 'Cum funcționează adopția',
        'adopt_tree.step_1_title' => 'Alege proiectul și numărul de arbori',
        'adopt_tree.step_1_desc' => 'Selectează proiectul de reîmpădurire și numărul de arbori pe care vrei să îi adopți.',
        'adopt_tree.step_2_title' => 'Finalizează plata',
        'adopt_tree.step_2_desc' => 'Completează formularul de plată pentru a confirma adopția arborilor.',
        'adopt_tree.step_3_title' => 'Primește diploma',
        'adopt_tree.step_3_desc' => 'După confirmarea plății, îți generezi o diplomă anuală personalizată.',
        'adopt_tree.sdg_label' => '[SDG-URI]',
        'adopt_tree.sdg_title' => 'Obiective de dezvoltare durabilă',
        'adopt_tree.sdg_description' => 'Obiectivele de dezvoltare durabilă (SDG-urile) sunt scopuri globale stabilite pentru a crea o lume mai echilibrată și durabilă.',
        'adopt_tree.sdg_11_title' => 'Orașe și comunități durabile',
        'adopt_tree.sdg_11_desc' => 'Susținem dezvoltarea urbană durabilă prin spații verzi și reîmpădurire.',
        'adopt_tree.sdg_13_title' => 'Acțiune pentru climă',
        'adopt_tree.sdg_15_title' => 'Viață pe uscat',
        'adopt_tree.faq_label' => '[FAQ]',
        'adopt_tree.faq_title' => 'Întrebări frecvente',
        'adopt_tree.faq_description' => 'Pentru orice întrebări sau informații suplimentare despre asociație și proiectele pe care le derulăm, vă invităm cu drag să ne contactați.',
        'adopt_tree.faq_q1' => 'Ce este Creștem România Împreună?',
        'adopt_tree.faq_q2' => 'Cum pot adopta un arbore?',
        'adopt_tree.faq_q3' => 'Cum pot participa și la alte proiecte?'
    ];

    return $translations[$key] ?? ($default ?? $key);
}

/**
 * Generate asset URL
 */
function asset_url($path) {
    return BASE_URL . ASSETS_PATH . $path;
}

/**
 * Generate CSS URL
 */
function css_url($path) {
    return BASE_URL . CSS_PATH . $path;
}

/**
 * Generate JS URL
 */
function js_url($path) {
    return BASE_URL . JS_PATH . $path;
}
