<?php
/**
 * Configuration File - PHP Fundamentals Demo
 * This file demonstrates PHP variables, constants, and arrays
 */

// PHP Constants - values that cannot be changed
define('SITE_NAME', 'TechWatch Pro');
define('SITE_TAGLINE', 'O smartwatch que revoluciona sua vida digital');
define('CURRENT_YEAR', date('Y'));
define('COMPANY_EMAIL', 'contato@techwatch.com');

// PHP Variables - can be changed during execution
$site_version = '2.0';
$is_maintenance = false;
$user_count = 15420;

// Associative Array - Product Information
$product_info = [
    'name' => 'TechWatch Pro',
    'price_basic' => 199,
    'price_premium' => 299,
    'price_enterprise' => 499,
    'battery_life' => '7 dias',
    'warranty_basic' => '1 ano',
    'warranty_premium' => '2 anos',
    'warranty_enterprise' => 'vitalícia'
];

// Indexed Array - Navigation Menu
$navigation_menu = [
    'Características',
    'Como Funciona', 
    'Preços'
];

// Multidimensional Array - Features
$features = [
    [
        'icon' => '⌚',
        'title' => 'Design Premium',
        'description' => 'Acabamento em alumínio aeroespacial com tela AMOLED de alta resolução. Elegante e resistente para o dia a dia.'
    ],
    [
        'icon' => '💪',
        'title' => 'Monitoramento de Saúde',
        'description' => 'Acompanhe batimentos cardíacos, qualidade do sono, níveis de oxigênio e muito mais em tempo real.'
    ],
    [
        'icon' => '🔋',
        'title' => 'Bateria Duradoura',
        'description' => 'Até ' . $product_info['battery_life'] . ' de uso contínuo com uma única carga. Carregamento rápido em apenas 30 minutos.'
    ]
];

// Multidimensional Array - Pricing Plans
$pricing_plans = [
    'basic' => [
        'name' => 'Básico',
        'price' => $product_info['price_basic'],
        'features' => [
            '✓ TechWatch Pro',
            '✓ Pulseira Esportiva',
            '✓ Garantia ' . $product_info['warranty_basic'],
            '✓ App básico'
        ],
        'featured' => false
    ],
    'premium' => [
        'name' => 'Premium',
        'price' => $product_info['price_premium'],
        'features' => [
            '✓ TechWatch Pro',
            '✓ 3 Pulseiras Premium',
            '✓ Garantia ' . $product_info['warranty_premium'],
            '✓ App completo',
            '✓ Suporte prioritário'
        ],
        'featured' => true
    ],
    'enterprise' => [
        'name' => 'Empresarial',
        'price' => $product_info['price_enterprise'],
        'features' => [
            '✓ TechWatch Pro',
            '✓ Kit completo',
            '✓ Garantia ' . $product_info['warranty_enterprise'],
            '✓ App empresarial',
            '✓ Treinamento incluído'
        ],
        'featured' => false
    ]
];

// PHP Function - Format Price
function formatPrice($price) {
    return '$' . number_format($price, 0);
}

// PHP Function - Generate Random User Count (for demo)
function getActiveUsers() {
    global $user_count;
    return number_format($user_count + rand(1, 100));
}

// PHP Function - Check if site is in maintenance
function isMaintenanceMode() {
    global $is_maintenance;
    return $is_maintenance;
}

// PHP Function - Get greeting based on time
function getTimeGreeting() {
    $hour = date('H');
    
    if ($hour < 12) {
        return 'Bom dia';
    } elseif ($hour < 18) {
        return 'Boa tarde';
    } else {
        return 'Boa noite';
    }
}
?>
