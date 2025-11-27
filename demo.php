<?php
/**
 * Demo Page - PHP Fundamentals Showcase
 * This page demonstrates various PHP concepts in action
 */

// Include configuration and functions
require_once 'php/config.php';
require_once 'php/functions.php';

// Start session for demo purposes
session_start();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Fundamentals Demo - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/base.css">
    <style>
        .demo-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 10px;
        }
        .demo-section {
            margin: 30px 0;
            padding: 20px;
            background: white;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        .code-example {
            background: #2d3748;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            margin: 10px 0;
            overflow-x: auto;
        }
        .output {
            background: #e6fffa;
            border: 1px solid #38b2ac;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="demo-container">
        <h1>🐘 PHP Fundamentals Demo</h1>
        <p>Esta página demonstra conceitos fundamentais do PHP para estudantes iniciantes.</p>

        <!-- Variables and Constants -->
        <div class="demo-section">
            <h2>1. Variáveis e Constantes</h2>
            <div class="code-example">
// Constantes (não podem ser alteradas)<br>
define('SITE_NAME', '<?php echo SITE_NAME; ?>');<br>
define('CURRENT_YEAR', <?php echo CURRENT_YEAR; ?>);<br><br>
// Variáveis (podem ser alteradas)<br>
$site_version = '<?php echo $site_version; ?>';<br>
$user_count = <?php echo $user_count; ?>;
            </div>
            <div class="output">
                <strong>Saída:</strong><br>
                Site: <?php echo SITE_NAME; ?><br>
                Ano: <?php echo CURRENT_YEAR; ?><br>
                Versão: <?php echo $site_version; ?><br>
                Usuários: <?php echo number_format($user_count); ?>
            </div>
        </div>

        <!-- Arrays -->
        <div class="demo-section">
            <h2>2. Arrays (Matrizes)</h2>
            <div class="code-example">
// Array Indexado<br>
$navigation_menu = <?php echo json_encode($navigation_menu, JSON_UNESCAPED_UNICODE); ?>;<br><br>
// Array Associativo<br>
$product_info = <?php echo json_encode($product_info, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
            </div>
            <div class="output">
                <strong>Menu de Navegação:</strong><br>
                <?php
                foreach ($navigation_menu as $index => $item) {
                    echo "[$index] $item<br>";
                }
                ?>
                <br>
                <strong>Informações do Produto:</strong><br>
                Nome: <?php echo $product_info['name']; ?><br>
                Preço Básico: $<?php echo $product_info['price_basic']; ?><br>
                Vida da Bateria: <?php echo $product_info['battery_life']; ?>
            </div>
        </div>

        <!-- Loops -->
        <div class="demo-section">
            <h2>3. Loops (Laços de Repetição)</h2>
            <div class="code-example">
// Loop FOR<br>
for ($i = 1; $i <= 3; $i++) {<br>
&nbsp;&nbsp;&nbsp;&nbsp;echo "Número: $i";<br>
}<br><br>
// Loop FOREACH<br>
foreach ($features as $feature) {<br>
&nbsp;&nbsp;&nbsp;&nbsp;echo $feature['title'];<br>
}
            </div>
            <div class="output">
                <strong>Loop FOR:</strong><br>
                <?php
                for ($i = 1; $i <= 3; $i++) {
                    echo "Número: $i<br>";
                }
                ?>
                <br>
                <strong>Loop FOREACH (Características):</strong><br>
                <?php
                foreach ($features as $feature) {
                    echo "• " . $feature['title'] . "<br>";
                }
                ?>
            </div>
        </div>

        <!-- Conditional Statements -->
        <div class="demo-section">
            <h2>4. Condicionais (if/else)</h2>
            <div class="code-example">
$hour = <?php echo date('H'); ?>;<br><br>
if ($hour < 12) {<br>
&nbsp;&nbsp;&nbsp;&nbsp;$greeting = 'Bom dia';<br>
} elseif ($hour < 18) {<br>
&nbsp;&nbsp;&nbsp;&nbsp;$greeting = 'Boa tarde';<br>
} else {<br>
&nbsp;&nbsp;&nbsp;&nbsp;$greeting = 'Boa noite';<br>
}
            </div>
            <div class="output">
                <strong>Hora atual:</strong> <?php echo date('H:i'); ?><br>
                <strong>Saudação:</strong> <?php echo getTimeGreeting(); ?>
            </div>
        </div>

        <!-- Functions -->
        <div class="demo-section">
            <h2>5. Funções</h2>
            <div class="code-example">
function formatPrice($price) {<br>
&nbsp;&nbsp;&nbsp;&nbsp;return '$' . number_format($price, 0);<br>
}<br><br>
function calculateDiscount($price, $percent) {<br>
&nbsp;&nbsp;&nbsp;&nbsp;$discount = $price * ($percent / 100);<br>
&nbsp;&nbsp;&nbsp;&nbsp;return $price - $discount;<br>
}
            </div>
            <div class="output">
                <strong>Exemplos de Funções:</strong><br>
                Preço original: <?php echo formatPrice(299); ?><br>
                Com 10% desconto: <?php echo formatPrice(calculateDiscount(299, 10)); ?><br>
                Plano mais caro: <?php $expensive = getMostExpensivePlan($pricing_plans); echo $expensive['name'] . ' - ' . formatPrice($expensive['price']); ?><br>
                Plano mais barato: <?php $cheap = getCheapestPlan($pricing_plans); echo $cheap['name'] . ' - ' . formatPrice($cheap['price']); ?>
            </div>
        </div>

        <!-- String Manipulation -->
        <div class="demo-section">
            <h2>6. Manipulação de Strings</h2>
            <div class="code-example">
$title = "<?php echo SITE_NAME; ?>";<br>
$slug = createSlug($title);<br>
$message = generateWelcomeMessage('João', 'Boa tarde');
            </div>
            <div class="output">
                <strong>Título:</strong> <?php echo SITE_NAME; ?><br>
                <strong>Slug:</strong> <?php echo createSlug(SITE_NAME); ?><br>
                <strong>Mensagem:</strong> <?php echo generateWelcomeMessage('João', 'Boa tarde'); ?><br>
                <strong>Comprimento:</strong> <?php echo strlen(SITE_NAME); ?> caracteres<br>
                <strong>Maiúsculo:</strong> <?php echo strtoupper(SITE_NAME); ?>
            </div>
        </div>

        <!-- Array Functions -->
        <div class="demo-section">
            <h2>7. Funções de Array</h2>
            <div class="code-example">
$prices = [<?php echo implode(', ', array_column($pricing_plans, 'price')); ?>];<br>
$average = calculateAverage(...$prices);<br>
$sorted_plans = sortPlansByPrice($pricing_plans, false);
            </div>
            <div class="output">
                <strong>Preços:</strong> [<?php echo implode(', ', array_map('formatPrice', array_column($pricing_plans, 'price'))); ?>]<br>
                <strong>Média:</strong> <?php echo formatPrice(calculateAverage(...array_column($pricing_plans, 'price'))); ?><br>
                <strong>Total de planos:</strong> <?php echo count($pricing_plans); ?><br>
                <strong>Planos ordenados por preço (decrescente):</strong><br>
                <?php
                $sorted = sortPlansByPrice($pricing_plans, false);
                foreach ($sorted as $plan) {
                    echo "• {$plan['name']}: " . formatPrice($plan['price']) . "<br>";
                }
                ?>
            </div>
        </div>

        <!-- Date and Time -->
        <div class="demo-section">
            <h2>8. Data e Hora</h2>
            <div class="code-example">
$today = date('Y-m-d H:i:s');<br>
$year = date('Y');<br>
$formatted_date = date('d/m/Y');
            </div>
            <div class="output">
                <strong>Data/Hora atual:</strong> <?php echo date('Y-m-d H:i:s'); ?><br>
                <strong>Ano:</strong> <?php echo date('Y'); ?><br>
                <strong>Data formatada:</strong> <?php echo date('d/m/Y'); ?><br>
                <strong>Dia da semana:</strong> <?php echo date('l'); ?><br>
                <strong>Timestamp:</strong> <?php echo time(); ?>
            </div>
        </div>

        <div style="text-align: center; margin-top: 40px;">
            <a href="index.php" style="background: #667eea; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px;">
                ← Voltar para o Site Principal
            </a>
        </div>
    </div>
</body>
</html>
