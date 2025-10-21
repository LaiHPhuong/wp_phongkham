	</div> <!-- .website_body -->
    
    <div style="clear:both;"></div>
    <footer class="footer-container p2u_footer">
    	<?php get_template_part( 'template-parts/footer/footer', 'wrapper' ); ?>
    </footer>

    <script type='text/javascript' src='<?php echo bloginfo('template_directory'); ?>/js/jquery-3.6.0.min.js' ></script>
    <script type="text/javascript" src="<?php echo bloginfo('template_directory'); ?>/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="<?php echo bloginfo('template_directory'); ?>/js/slick/slick.js"></script>
    
    <input type="hidden" id="base_url" name="base_url" value="<?php echo bloginfo('template_directory');?>">
    <script type="text/javascript" src="<?php echo bloginfo('template_directory'); ?>/js/app.js"></script>

    <?php
    //include 'modules/banner_trai/index.php';
    //include 'modules/hkt-popup-center/index.php';
    ?>

</div><!-- #page -->
<?php wp_footer(); ?>

</body>
</html>
