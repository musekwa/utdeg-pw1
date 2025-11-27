<?php
/**
 * Main Index File - PHP Fundamentals Demo
 * This file demonstrates various PHP concepts for beginner students:
 * - Variables and Constants
 * - Arrays (indexed, associative, multidimensional)
 * - Loops (for, foreach)
 * - Conditional statements (if/else)
 * - Functions
 * - Include/Require
 * - String manipulation
 */

// Include header (demonstrates include/require)
include 'includes/header.php';

// PHP Variables for dynamic content
$greeting = getTimeGreeting();
$hero_title = SITE_NAME;
$hero_description = SITE_TAGLINE;
?>

    <!-- Seção Hero com Formulário -->
    <section id="hero">
      <h1><?php echo $greeting; ?>! Conheça o <?php echo $hero_title; ?></h1>
      <p><?php echo $hero_description; ?></p>
      
      <?php
      // PHP Conditional - Show different form based on maintenance mode
      if (!isMaintenanceMode()) {
      ?>
      <form id="form" action="https://www.freecodecamp.com/email-submit">
        <input
          id="email"
          type="email"
          name="email"
          placeholder="Digite seu email para novidades"
          required
        />
        <input id="submit" type="submit" value="Quero Saber Mais" />
      </form>
      <?php
      } else {
          echo "<p style='background: rgba(255,255,255,0.2); padding: 20px; border-radius: 10px;'>Site em manutenção. Volte em breve!</p>";
      }
      ?>
    </section>

    <!-- Seção de Características -->
    <section id="features">
      <h2>Características Incríveis</h2>
      <div class="features-container">
        <?php
        // PHP Foreach Loop - Generate features dynamically from array
        foreach ($features as $feature) {
            echo '<div class="feature">';
            echo '<div class="feature-icon">' . $feature['icon'] . '</div>';
            echo '<h3>' . $feature['title'] . '</h3>';
            echo '<p>' . $feature['description'] . '</p>';
            echo '</div>';
        }
        ?>
      </div>
    </section>

    <!-- Seção de Vídeo -->
    <section id="how-it-works">
      <h2>Veja Como Funciona</h2>
      <video id="video" controls autoplay muted loop>
        <source src="assets/videos/sample-demo.mp4" type="video/mp4" />
        Your browser does not support the video tag.
      </video>
    </section>

    <!-- Seção de Preços -->
    <section id="pricing">
      <h2>Escolha Seu Plano</h2>
      <div class="pricing-container">
        <?php
        // PHP Foreach Loop with Key-Value pairs - Generate pricing cards
        foreach ($pricing_plans as $plan_key => $plan) {
            // PHP String concatenation and conditional classes
            $card_class = 'pricing-card';
            if ($plan['featured']) {
                $card_class .= ' featured';
            }
            
            echo '<div class="' . $card_class . '">';
            echo '<h3>' . $plan['name'] . '</h3>';
            echo '<div class="price">' . formatPrice($plan['price']) . '</div>';
            echo '<ul>';
            
            // PHP Nested loop - Display features for each plan
            foreach ($plan['features'] as $feature) {
                echo '<li>' . $feature . '</li>';
            }
            
            echo '</ul>';
            echo '<button>Selecionar</button>';
            echo '</div>';
        }
        ?>
      </div>
      
      <?php
      // PHP Math operations and string formatting
      $total_plans = count($pricing_plans);
      $average_price = array_sum(array_column($pricing_plans, 'price')) / $total_plans;
      ?>
      <p style="text-align: center; margin-top: 30px; color: #666;">
        <?php echo "Oferecemos $total_plans planos com preço médio de " . formatPrice($average_price); ?>
      </p>
    </section>

<?php
// Include footer (demonstrates include/require)
include 'includes/footer.php';
?>
