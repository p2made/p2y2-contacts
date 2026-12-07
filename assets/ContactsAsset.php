<?php
/**
 * assets/ContactsAsset.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 * @class \p2m\contacts\assets\ContactsAsset
 */

namespace p2m\contacts\assets;

/** Behaviour only. Bootstrap and the host theme own visual styling. */
class ContactsAsset extends \yii\web\AssetBundle
{
	public $sourcePath = __DIR__ . '/lib';

	public $js = [
		'js/contacts.min.js',
	];

	public $depends = [
		\p2m\assets\P2SimpleDatatablesAsset::class,
	];

	public function init()
	{
		parent::init();
		if (defined('YII_ENV_DEV') && YII_ENV_DEV) {
			$this->publishOptions['forceCopy'] = true;
		}
	}
}
