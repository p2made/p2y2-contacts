<?php
/**
 * views/channelTypes.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 */

/** Validation-list view; customise this wrapper or the shared row editor. */
echo $this->render('_lookupList', compact('list', 'title', 'fields', 'model', 'revision', 'editing', 'rows', 'choices'));
