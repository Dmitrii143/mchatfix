<?php

/**
 *
 * @package phpBB Extension - mChat Fix (mirtayna)
 * @copyright (c) 2026 mirtayna.ru
 * @license http://opensource.org/licenses/gpl-2.0.php GNU General Public License v2
 *
 */

namespace mirtayna\mchatfix\event;

use phpbb\event\data;
use phpbb\template\template;
use phpbb\user;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class main_listener implements EventSubscriberInterface
{
	/** @var template */
	protected $template;

	/** @var user */
	protected $user;

	/** Скрывать тексты сообщений чата на главной от гостей */
	const HIDE_ROWS_FOR_GUESTS = true;

	/** Скрывать тексты сообщений чата на главной от ботов */
	const HIDE_ROWS_FOR_BOTS = true;

	/** Ставить noindex, follow на кастомную страницу чата и архив */
	const NOINDEX_MCHAT_PAGES = true;

	public function __construct(template $template, user $user)
	{
		$this->template = $template;
		$this->user = $user;
	}

	public static function getSubscribedEvents()
	{
		return [
			'dmzx.mchat.render_page_after' => 'render_page_after',
		];
	}

	/**
	 * @event dmzx.mchat.render_page_after
	 * @var string $page
	 * @var array  $actions
	 * @var array  $template_data
	 *
	 * @param data $event
	 */
	public function render_page_after(data $event)
	{
		$page = $event['page'];

		// Кастомная страница чата и архив — служебные страницы без уникального контента
		if (self::NOINDEX_MCHAT_PAGES && ($page === 'custom' || $page === 'archive'))
		{
			$this->template->assign_var('S_MCHATFIX_NOINDEX', true);
		}

		// Не отдавать тексты сообщений чата гостям и поисковым роботам
		if ($page === 'index' && $this->hide_messages())
		{
			$this->template->destroy_block_vars('mchatrow');
		}
	}

	/**
	 * @return bool
	 */
	protected function hide_messages()
	{
		if (self::HIDE_ROWS_FOR_BOTS && !empty($this->user->data['is_bot']))
		{
			return true;
		}

		if (self::HIDE_ROWS_FOR_GUESTS && empty($this->user->data['is_registered']))
		{
			return true;
		}

		return false;
	}
}
