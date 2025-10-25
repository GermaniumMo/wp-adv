<?php get_header(); ?>


		<article class="content px-3 py-5 p-md-5">
			<?php
                if (have_posts()) {
                    while (have_posts()) {

                        the_post();
                        get_template_part('template-parts/content', 'archive');
                    }
                }
            ?>
            <!--<?php
    the_posts_pagination([
        'mid_size'  => 2,
        'prev_text' => __('&laquo; Previous', 'textdomain'),
        'next_text' => __('Next &raquo;', 'textdomain'),
]);
?> -->
	    </article>


<?php get_footer(); ?>