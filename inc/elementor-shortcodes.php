<?php
// Shortcode to display recent projects
// Usage in Elementor: [recent_projects count="3"]
function wp_bloging_site_recent_projects_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'count' => 3,
    ), $atts, 'recent_projects' );

    $query_args = array(
        'post_type'      => 'project',
        'posts_per_page' => intval( $atts['count'] ),
        'post_status'    => 'publish',
    );

    $projects_query = new WP_Query( $query_args );

    ob_start();

    if ( $projects_query->have_posts() ) {
        // We output a grid structure that Elementor can position.
        echo '<div class="custom-projects-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">';
        
        while ( $projects_query->have_posts() ) {
            $projects_query->the_post();
            
            // Example of grabbing a custom field
            $client_name = get_post_meta( get_the_ID(), 'client_name', true );
            
            echo '<div class="project-card" style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: #fff;">';
            
            if ( has_post_thumbnail() ) {
                echo '<div class="project-thumbnail" style="width: 100%; height: 200px; overflow: hidden;">';
                echo get_the_post_thumbnail( get_the_ID(), 'medium', array( 'style' => 'width: 100%; height: 100%; object-fit: cover;' ) );
                echo '</div>';
            }
            
            echo '<div class="project-content" style="padding: 20px;">';
            echo '<h3 style="margin-top:0;"><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h3>';
            
            if ( $client_name ) {
                echo '<p class="project-client"><strong>Client:</strong> ' . esc_html( $client_name ) . '</p>';
            }
            
            echo '<div class="project-excerpt">' . get_the_excerpt() . '</div>';
            echo '<a class="button project-read-more" href="' . esc_url( get_permalink() ) . '" style="display: inline-block; margin-top: 10px; padding: 8px 15px; background: #0073aa; color: #fff; text-decoration: none; border-radius: 4px;">Read More</a>';
            echo '</div>';
            echo '</div>';
        }
        
        echo '</div>';
        wp_reset_postdata();
    } else {
        echo '<p>No projects found. Try creating some "Projects" in the WordPress dashboard!</p>';
    }

    return ob_get_clean();
}
add_shortcode( 'recent_projects', 'wp_bloging_site_recent_projects_shortcode' );
