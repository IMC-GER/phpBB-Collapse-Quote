<?php
/**
 * Collapse Quote
 * An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2022, Thorsten Ahlers
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace imcger\collapsequote\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class cquote_ucp_listener implements EventSubscriberInterface
{
	/**
	 * Constructor
	 */
	public function __construct
	(
		protected \phpbb\config\config $config,
		protected \phpbb\template\template $template,
		protected \phpbb\user $user,
		protected \phpbb\language\language $language,
		protected \phpbb\request\request $request,
		protected \phpbb\db\driver\driver_interface $db,
	)
	{
	}

	/**
	 * Assign functions defined in this class to event listeners in the core
	 */
	public static function getSubscribedEvents(): array
	{
		return [
			'core.ucp_display_module_before'	=> 'ucp_display_module_before',
			'core.ucp_prefs_view_data'			=> 'ucp_prefs_get_data',
			'core.ucp_prefs_view_update_data'	=> 'ucp_prefs_set_data',
			'core.ucp_register_register_after'	=> 'ucp_register_set_data',
		];
	}

	/**
	 * Add collapsequote language file
	 */
	public function ucp_display_module_before(): void
	{
		// Add language file in UCP
		$this->language->add_lang('info_acp_collapsequote', 'imcger/collapsequote');
	}

	/**
	 * Add UCP edit display options data before they are assigned to the template or submitted
	 */
	public function ucp_prefs_get_data(object $event): void
	{
		$event['data'] = array_merge($event['data'], [
			'user_collapsequote_aktive'		=> $this->request->variable('user_collapsequote_aktive', (bool) $this->user->data['user_collapsequote_aktive']),
			'user_collapsequote_text_top'	=> $this->request->variable('user_collapsequote_text_top', (bool) $this->user->data['user_collapsequote_text_top']),
			'user_collapsequote_lines'		=> max(2, min(999, $this->request->variable('user_collapsequote_lines', (int) $this->user->data['user_collapsequote_lines']))),
		]);

		if (!$event['submit'])
		{
			$this->template->assign_vars([
				'TOGGLECTRL_CQ'						=> 'radio',
				'UCP_COLLAPSEQUOTE_AKTIVE'			=> $event['data']['user_collapsequote_aktive'],
				'UCP_COLLAPSEQUOTE_LINES'			=> $event['data']['user_collapsequote_lines'],
				'UCP_COLLAPSEQUOTE_TEXT_TOP'		=> $event['data']['user_collapsequote_text_top'],
				'UCP_COLLAPSEQUOTE_TEXT_TOP_OPTION' => [
					'COLLAPSEQUOTE_TOP'		=> 1,
					'COLLAPSEQUOTE_BOTTOM'	=> 0,
				],
			]);
		}
	}

	/**
	 * Update UCP edit display options data on form submit
	 */
	public function ucp_prefs_set_data(object $event): void
	{
		$event['sql_ary'] = array_merge($event['sql_ary'], [
			'user_collapsequote_aktive'		=> $event['data']['user_collapsequote_aktive'],
			'user_collapsequote_text_top'	=> $event['data']['user_collapsequote_text_top'],
			'user_collapsequote_lines'		=> $event['data']['user_collapsequote_lines'],
		]);
	}

	/**
	 * After new user registration, set user parameters to default
	 */
	public function ucp_register_set_data(object $event): void
	{
		// Read guest account settings as default
		$sql = 'SELECT user_collapsequote_aktive, user_collapsequote_text_top, user_collapsequote_lines
				FROM ' . USERS_TABLE . '
				WHERE user_id = ' . ANONYMOUS;

		$result	= $this->db->sql_query_limit($sql, 1);
		$user_data = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		// Set user data whith default
		$sql = 'UPDATE ' . USERS_TABLE . '
				SET ' . $this->db->sql_build_array('UPDATE', $user_data) . '
				WHERE user_id = ' . (int) $event['user_id'];

		$this->db->sql_query($sql);
	}
}
