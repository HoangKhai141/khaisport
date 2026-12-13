<?php if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 

$allowed_html = array(
	'ol'    => array(),
	'ul'    => array(),
	'li'   	=> array(),
	'strong'   	=> array(),
	'em'   	=> array(),
	'p'     => array(),
	'span'     => array(),
	'a'     => array(),
); 
?>
<div class="heading_five <?php echo esc_attr($this->heading_card_class )?>">
	<?php if($show_heading == 'yes'){ ?>
		<<?php echo esc_attr($heading_tag); ?> class="title">	
		<?php if (!empty($link)) {
			echo '<a href="' . esc_url($link) . '"';
			if ($settings['card_link']['is_external']) echo ' target="' . esc_attr('_blank') . '"';
			if ($settings['card_link']['nofollow']) echo ' rel="' . esc_attr('nofollow') . '"';
			echo '>';
		}
		echo esc_html( $before_title );
				if(!empty($title)){ echo '<span>'.esc_html($title).'</span>'; }
			echo esc_html( $after_title );
		if (!empty($link)){ echo'</a>'; } ?>
		</<?php echo esc_attr($heading_tag); ?>>
	<?php } ?>
	<?php if($show_subtext == 'yes'){ ?>
		<div class="text"><?php echo wp_kses($subtext, $allowed_html); ?></div>
	<?php } ?>
</div>