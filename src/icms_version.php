<?php
/**
 * Module version information
 *
 * This file holds the configuration information of the module. Replace the placeholders
 * below; the release build (bin/build-release.php) reads 'version' and 'status_version'.
 *
 * @license http://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License (GPL)
 */
defined('ICMS_ROOT_PATH') || die('ICMS root path not defined');

$modversion = array(
	'name' => 'Module name',
	'version' => '0.1.0',
	'description' => 'Module description',
	'author' => 'Author name',
	'license' => 'GNU General Public License (GPL)',
	'official' => 0,
	'dirname' => basename(__DIR__),
	'modname' => basename(__DIR__),

	'status_version' => 'Alpha',
	'status' => 'Alpha',
	'date' => '2026-01-01',

	'hasAdmin' => 0,
	'hasMain' => 0,
);
