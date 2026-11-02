<?php
/**
 * This file is part of the Lynk Components Package.
 *
 * (c) Brandon Garcia <me@bgarcia.dev>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * @package Lynk Components
 * @subpackage Functions
 * @author Brandon Garcia <me@bgarcia.dev>
 */

/**
 * Instantiate class to load functions file.
 */
(new \lynk\Functions());

# /lynk/env shortcut function.
if (!function_exists('env')) {
	function env($key) {
		return \lynk\env($key);
	}
}
