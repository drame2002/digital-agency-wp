// Activer le lazy loading natif de WordPress
add_filter('wp_lazy_loading_enabled', '__return_true');

// ==========================================
// ANIMATIONS - EVALUATION WORDPRESS
// ==========================================

// Ajouter les animations CSS au theme
function ajouter_animations_css() {
    echo '<style>
    /* Animation d entree */
    .animate-enter {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }
    .animate-enter.visible {
        opacity: 1;
        transform: translateY(0);
    }
    
    /* Effet hover sur les cartes */
    .card-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    }
    
    /* Animation compteur */
    .counter {
        transition: all 1s ease-out;
    }
    </style>';
    
    // Script pour les animations au scroll
    echo '<script>
    document.addEventListener("DOMContentLoaded", function() {
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("visible");
                }
            });
        });
        document.querySelectorAll(".animate-enter").forEach(function(el) {
            observer.observe(el);
        });
    });
    </script>';
}
add_action('wp_head', 'ajouter_animations_css');
