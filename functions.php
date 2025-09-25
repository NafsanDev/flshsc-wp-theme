<?php
/**
 * GeneratePress child theme functions and definitions.
 *
 * Add your custom PHP in this file.
 * Only edit this file if you have direct access to it on your server (to fix errors if they happen).
 */

// Add Banner, Headline, Search
add_action('generate_after_header', 'page_title_banner_search');
function page_title_banner_search(){
	$page_title = get_the_title();
	if ( is_front_page() ) {
		echo "<div class='section-hero hero-back'><div class='grid-container hero-flex'>";
		echo "<img src='https://dev.flshsc.com/wp-content/uploads/2025/09/FLS_logo3.png' alt='' width='454' height='158'/>";
		echo "<p class='hero-text'>FLS LLC is a dedicated human services consulting firm with decades of experience managing and supporting Medicaid and other government-funded programs in both the public and private sector.</p>";
		echo "<a href='https://flshsc.com/what-we-do/' class='btn btn-hero'>Learn More</a>";
		echo "</div></div>";
	} elseif (is_page('who-we-are')){
		echo "<div class='page-hero'><div class='grid-container'>";
		echo "<h1 class='page-title'>" . $page_title . "</h1></div>";
		echo "<div class='wwa-back'></div></div>";
	} else {
		echo "<div class='page-hero'><div class='grid-container'>";
		echo "<h1 class='page-title'>" . $page_title . "</h1>";
		echo "</div></div>";
	}
	
}

// Add scripts
add_action('wp_enqueue_scripts', 'my_custom_scripts');
function my_custom_scripts() {
    wp_enqueue_script(
        'my-custom-script',
        get_stylesheet_directory_uri() . '/public/scripts.js',
        array(), // Depends on jQuery
        '1.0',
        true // Load in the footer
    );
}

// Copyrights
add_filter('generate_copyright', 'custom_footer_texts');
function custom_footer_texts() { ?>
	<p style="margin-bottom: 0;">© <span id='year'></span> All Rights Reserved | FLS (Friel, Lokuta, Stauffer LLC)</p>
	<script>
    	document.getElementById("year").textContent = new Date().getFullYear();
	</script>
	<?php
}

