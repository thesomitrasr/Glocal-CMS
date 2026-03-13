<?php
/**
 * Social sharing buttons
 */
class CheerUp_SocialShare
{
	/**
	 * Get an array of sharing services with links
	 */
	public function share_services($post_id = '') 
	{
		if (empty($post_id)) {
			$post_id = get_the_ID();
		}
		
		// Post and media URL
		$url   = rawurlencode(get_permalink($post_id));
		$media = rawurlencode(
			wp_get_attachment_url(get_post_thumbnail_id($post_id))
		);

		$the_title = get_post_field('post_title', $post_id, 'raw');
		$title     = rawurlencode($the_title);
		
		// Social Services
		$services = array(
			'facebook' => [
				'label'      => esc_html__('Facebook', 'cheerup'),
				'label_full' => esc_html__('Share on Facebook', 'cheerup'), 
				'icon'       => 'tsi tsi-facebook',
				'url'        => 'https://www.facebook.com/sharer.php?u=' . $url,
			],
				
			'twitter' => [
				'label'      => esc_html__('Twitter', 'cheerup'), 
				'label_full' => esc_html__('Share on X (Twitter)', 'cheerup'), 
				'icon'       => 'tsi tsi-twitter',
				'url'        => 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title,
			],

			'pinterest' => [
				'label'      => esc_html__('Pinterest', 'cheerup'), 
				'label_full' => esc_html__('Share on Pinterest', 'cheerup'), 
				'icon'       => 'tsi tsi-pinterest',
				'url'        => 'https://pinterest.com/pin/create/button/?url='. $url . '&media=' . $media . '&description=' . $title,
				'key'        => 'sf_instagram_id',
			],
			
			'linkedin' => [
				'label'      => esc_html__('LinkedIn', 'cheerup'), 
				'label_full' => esc_html__('Share on LinkedIn', 'cheerup'), 
				'icon'       => 'tsi tsi-linkedin',
				'url'        => 'https://www.linkedin.com/shareArticle?mini=true&url=' . $url,
			],
				
			'tumblr' => [
				'label'      => esc_html__('Tumblr', 'cheerup'), 
				'label_full' => esc_html__('Share on Tumblr', 'cheerup'), 
				'icon'       => 'tsi tsi-tumblr',
				'url'        => 'https://www.tumblr.com/share/link?url=' . $url . '&name=' . $title,
			],

			'vk'     => [
				'label'      => esc_html__('VKontakte', 'cheerup'),
				'label_full' => esc_html__('Share on VKontakte', 'cheerup'), 
				'icon'       => 'tsi tsi-vk',
				'url'        => 'https://vk.com/share.php?url='. $url .'&title=' . $title,
			],
				
			'email'  => [
				'label'      => esc_html__('Email', 'cheerup'),
				'label_full' => esc_html__('Share via Email', 'cheerup'), 
				'icon'       => 'tsi tsi-envelope-o',
				'url'        => 'mailto:?subject='. $title .'&body=' . $url,
			],

			'whatsapp' => [
				'label'      => esc_html__('WhatsApp', 'cheerup'),
				'label_full' => esc_html__('Share on WhatsApp', 'cheerup'), 
				'icon'       => 'tsi tsi-whatsapp',

				// rawurlencode to preserve space properly
				'url'   => 'https://wa.me/?text='. $title . rawurlencode(' ') . $url,
			],

			'reddit' => [
				'label'      => esc_html__('Reddit', 'cheerup'),
				'label_full' => esc_html__('Share on Reddit', 'cheerup'), 
				'icon'       => 'tsi tsi-reddit-alien',
				'url'        => 'https://www.reddit.com/submit?url=' . $url . '&title='. $title,
			],

			'telegram' => [
				'label'      => esc_html__('Telegram', 'cheerup'),
				'label_full' => esc_html__('Share on Telegram', 'cheerup'), 
				'icon'       => 'tsi tsi-telegram',
				'url'        => 'https://t.me/share/url?url=' . $url . '&title='. $title,
			]
		);
		
		return apply_filters('bunyad_social_share_services', $services);
	}

	/**
	 * Render social sharing
	 */
	public function render($type = '')
	{
		include CheerUp_Core::instance()->path . 'social-share/views/' . sanitize_file_name($type) . '.php';
	}
}

// init and make available in Bunyad::get('cheerup_social')
Bunyad::register('cheerup_social', array(
	'class' => 'CheerUp_SocialShare',
	'init' => true
));