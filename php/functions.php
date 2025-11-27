<?php
/**
 * Functions File - PHP Fundamentals Demo
 * This file demonstrates PHP functions, parameters, return values, and scope
 */

/**
 * Function with parameters and return value
 * Calculates discount price based on original price and discount percentage
 */
function calculateDiscount($original_price, $discount_percent) {
    $discount_amount = $original_price * ($discount_percent / 100);
    $final_price = $original_price - $discount_amount;
    return round($final_price, 2);
}

/**
 * Function with default parameters
 * Generates a welcome message with optional personalization
 */
function generateWelcomeMessage($name = 'Visitante', $time_of_day = null) {
    if ($time_of_day === null) {
        $time_of_day = getTimeGreeting();
    }
    
    return "$time_of_day, $name! Bem-vindo ao " . SITE_NAME;
}

/**
 * Function that works with arrays
 * Returns the most expensive product from pricing plans
 */
function getMostExpensivePlan($plans) {
    $max_price = 0;
    $expensive_plan = null;
    
    foreach ($plans as $plan_key => $plan) {
        if ($plan['price'] > $max_price) {
            $max_price = $plan['price'];
            $expensive_plan = $plan;
        }
    }
    
    return $expensive_plan;
}

/**
 * Function that works with arrays
 * Returns the cheapest product from pricing plans
 */
function getCheapestPlan($plans) {
    $min_price = PHP_INT_MAX;
    $cheap_plan = null;
    
    foreach ($plans as $plan_key => $plan) {
        if ($plan['price'] < $min_price) {
            $min_price = $plan['price'];
            $cheap_plan = $plan;
        }
    }
    
    return $cheap_plan;
}

/**
 * Function with variable-length argument list (PHP 5.6+)
 * Calculates the average of multiple numbers
 */
function calculateAverage(...$numbers) {
    if (empty($numbers)) {
        return 0;
    }
    
    $sum = array_sum($numbers);
    $count = count($numbers);
    
    return round($sum / $count, 2);
}

/**
 * Function that demonstrates string manipulation
 * Creates a slug from a title (URL-friendly string)
 */
function createSlug($title) {
    // Convert to lowercase
    $slug = strtolower($title);
    
    // Replace spaces with hyphens
    $slug = str_replace(' ', '-', $slug);
    
    // Remove special characters
    $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
    
    // Remove multiple hyphens
    $slug = preg_replace('/-+/', '-', $slug);
    
    // Trim hyphens from start and end
    $slug = trim($slug, '-');
    
    return $slug;
}

/**
 * Function that demonstrates date/time manipulation
 * Returns how many days until a specific date
 */
function daysUntilDate($target_date) {
    $today = new DateTime();
    $target = new DateTime($target_date);
    $interval = $today->diff($target);
    
    return $interval->days;
}

/**
 * Function that demonstrates array manipulation
 * Sorts pricing plans by price (ascending or descending)
 */
function sortPlansByPrice($plans, $ascending = true) {
    // Create a copy to avoid modifying original array
    $sorted_plans = $plans;
    
    if ($ascending) {
        uasort($sorted_plans, function($a, $b) {
            return $a['price'] <=> $b['price'];
        });
    } else {
        uasort($sorted_plans, function($a, $b) {
            return $b['price'] <=> $a['price'];
        });
    }
    
    return $sorted_plans;
}

/**
 * Function that demonstrates session handling (basic)
 * Simulates user preferences storage
 */
function saveUserPreference($key, $value) {
    if (!isset($_SESSION)) {
        session_start();
    }
    $_SESSION['user_preferences'][$key] = $value;
}

/**
 * Function to get user preference
 */
function getUserPreference($key, $default = null) {
    if (!isset($_SESSION)) {
        session_start();
    }
    
    return $_SESSION['user_preferences'][$key] ?? $default;
}
?>
