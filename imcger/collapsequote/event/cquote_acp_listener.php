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

class cquote_acp_listener implements EventSubscriberInterface
{
	/**
	 * Constructor
	 */
	public function __construct
	(
		protected \phpbb\template\template $template,
		protected \phpbb\language\language $language,
		protected \phpbb\request\request $request,
	)
	{
	}

	/**
	 * Assign functions defined in this class to event listeners in the core
	 */
	public static function getSubscribedEvents(): array
	{
		return [
			'core.acp_users_prefs_modify_data'			=> 'acp_users_prefs_modify_data',
			'core.acp_users_prefs_modify_sql'			=> 'acp_users_prefs_modify_sql',
			'core.acp_users_prefs_modify_template_data' => 'acp_users_prefs_modify_template_data',
		];
	}

	/**
	 * Add collapsequote language file
	 * Modify users preferences data
	 */
	public function acp_users_prefs_modify_data(object $event): void
	{
		$event['user_row'] = array_merge($event['user_row'], [
			'user_collapsequote_aktive'		=> $this->request->variable('user_collapsequote_aktive', (bool) $event['user_row']['user_collapsequote_aktive']),
			'user_collapsequote_text_top'	=> $this->request->variable('user_collapsequote_text_top', (bool) $event['user_row']['user_collapsequote_text_top']),
			'user_collapsequote_lines'		=> max(2, min(999, $this->request->variable('user_collapsequote_lines', (int) $event['user_row']['user_collapsequote_lines']))),
		]);
	}

	/**
	 * Modify SQL query before users preferences are updated
	 */
	public function acp_users_prefs_modify_sql(object $event): void
	{
		$event['sql_ary'] = array_merge($event['sql_ary'], [
			'user_collapsequote_aktive'		=> $event['user_row']['user_collapsequote_aktive'],
			'user_collapsequote_text_top'	=> $event['user_row']['user_collapsequote_text_top'],
			'user_collapsequote_lines'		=> $event['user_row']['user_collapsequote_lines'],
		]);
	}

	/**
	 * Modify users preferences data before assigning it to the template
	 */
	public function acp_users_prefs_modify_template_data(object $event): void
	{
		$event['user_prefs_data'] = array_merge($event['user_prefs_data'], [
			'TOGGLECTRL_CQ'						=> 'radio',
			'UCP_COLLAPSEQUOTE_AKTIVE'			=> $event['user_row']['user_collapsequote_aktive'],
			'UCP_COLLAPSEQUOTE_LINES'	 		=> $event['user_row']['user_collapsequote_lines'],
			'UCP_COLLAPSEQUOTE_TEXT_TOP' 		=> $event['user_row']['user_collapsequote_text_top'],
			'UCP_COLLAPSEQUOTE_TEXT_TOP_OPTION' => [
				'COLLAPSEQUOTE_TOP'		=> 1,
				'COLLAPSEQUOTE_BOTTOM'	=> 0,
			],
		]);
	}
}
