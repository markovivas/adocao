<?php
defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="adocao-single-wrapper">
    <?php
    while ( have_posts() ) :
        the_post();
        AdocaoPets_Single::render();
    endwhile;
    ?>
</div>
<?php
get_footer();
