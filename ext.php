<?php

/**
 *
 * @package phpBB Extension - mChat Fix (mirtayna)
 * @copyright (c) 2026 mirtayna.ru
 * @license http://opensource.org/licenses/gpl-2.0.php GNU General Public License v2
 *
 */

namespace mirtayna\mchatfix;

use phpbb\extension\base;

class ext extends base
{
	/**
	 * Включаемся только когда включён mChat (dmzx/mchat) и ядро 3.3.x.
	 *
	 * @return bool
	 */
	public function is_enableable()
	{
		$ext_manager = $this->container->get('ext.manager');

		return $ext_manager->is_enabled('dmzx/mchat')
			&& phpbb_version_compare(PHPBB_VERSION, '3.3.0', '>=')
			&& phpbb_version_compare(PHP_VERSION, '7.1.3', '>=');
	}
}