<?php
/**
 * @package     RoomShare
 * @subpackage  com_roomshare
 * @copyright   Copyright (C) 2025 Dimitris. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;

/** @var \Joomla\CMS\WebAsset\WebAssetManager $wa */
$wa = $this->document->getWebAssetManager();
$wa->useScript('table.columns')
   ->useScript('multiselect');

$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn  = $this->escape($this->state->get('list.direction'));
?>

<form action="<?php echo Route::_('index.php?option=com_roomshare&view=listings'); ?>" method="post" name="adminForm" id="adminForm">

    <?php if (empty($this->items)) : ?>
        <div class="alert alert-info">
            <span class="icon-info-circle" aria-hidden="true"></span><span class="visually-hidden"><?php echo Text::_('INFO'); ?></span>
            <?php echo Text::_('JGLOBAL_NO_MATCHING_RESULTS'); ?>
        </div>
    <?php else : ?>
        <table class="table table-striped" id="listingsList">
            <caption class="visually-hidden">
                <?php echo Text::_('COM_ROOMSHARE_LISTINGS_TABLE_CAPTION'); ?>
            </caption>
            <thead>
                <tr>
                    <td class="w-1 text-center">
                        <?php echo HTMLHelper::_('grid.checkall'); ?>
                    </td>
                    <th scope="col" class="w-1 text-center">
                        <?php echo HTMLHelper::_('searchtools.sort', 'JGLOBAL_FIELD_ID_LABEL', 'a.id', $listDirn, $listOrder); ?>
                    </th>
                    <th scope="col">
                        <?php echo HTMLHelper::_('searchtools.sort', 'COM_ROOMSHARE_LISTING_TITLE_LABEL', 'a.title', $listDirn, $listOrder); ?>
                    </th>
                    <th scope="col" class="w-15">
                        <?php echo Text::_('COM_ROOMSHARE_LISTING_LOCATION_LABEL'); ?>
                    </th>
                    <th scope="col" class="w-10 text-center">
                        <?php echo Text::_('COM_ROOMSHARE_LISTING_PRICE_LABEL'); ?>
                    </th>
                    <th scope="col" class="w-10 text-center">
                        <?php echo Text::_('COM_ROOMSHARE_LISTING_STATUS_LABEL'); ?>
                    </th>
                    <th scope="col" class="w-15">
                        <?php echo HTMLHelper::_('searchtools.sort', 'JGLOBAL_FIELD_CREATED_LABEL', 'a.created', $listDirn, $listOrder); ?>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($this->items as $i => $item) : ?>
                    <tr class="row<?php echo $i % 2; ?>">
                        <td class="text-center">
                            <?php echo HTMLHelper::_('grid.id', $i, $item->id, !(empty($item->id)), 'cid', 'cb', $item->title); ?>
                        </td>
                        <th scope="row" class="text-center">
                            <?php echo (int) $item->id; ?>
                        </th>
                        <td>
                            <div class="break-word">
                                <a href="<?php echo Route::_('index.php?option=com_roomshare&task=listing.edit&id=' . (int) $item->id); ?>" title="<?php echo Text::_('JACTION_EDIT'); ?> <?php echo $this->escape($item->title); ?>">
                                    <?php echo $this->escape($item->title); ?>
                                </a>
                                <div class="small break-word">
                                    <?php echo HTMLHelper::_('string.truncate', $this->escape($item->description), 60); ?>
                                </div>
                            </div>
                        </td>
                        <td class="small">
                            <?php echo $this->escape($item->location); ?>
                        </td>
                        <td class="text-center">
                            <?php if ($item->price) : ?>
                                <span class="badge bg-primary">€<?php echo number_format($item->price, 0); ?></span>
                            <?php else : ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-<?php echo $item->status === 'available' ? 'success' : ($item->status === 'rented' ? 'danger' : 'warning'); ?>">
                                <?php echo $this->escape($item->status); ?>
                            </span>
                        </td>
                        <td class="small">
                            <?php echo HTMLHelper::_('date', $item->created, Text::_('DATE_FORMAT_LC4')); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php // Load the pagination. ?>
        <?php echo $this->pagination->getListFooter(); ?>
    <?php endif; ?>

    <input type="hidden" name="task" value="">
    <input type="hidden" name="boxchecked" value="0">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>