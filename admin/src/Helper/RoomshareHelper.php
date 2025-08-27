<?php
namespace Joomla\Component\Roomshare\Administrator\Helper;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/**
 * RoomShare component helper.
 */
class RoomshareHelper
{
    /**
     * Configure the Linkbar.
     *
     * @param   string  $vName  The name of the active view.
     *
     * @return  void
     */
    public static function addSubmenu($vName = 'dashboard')
    {
        \Joomla\CMS\HTML\HTMLHelper::_('sidebar.addEntry',
            Text::_('COM_ROOMSHARE_SUBMENU_DASHBOARD'),
            'index.php?option=com_roomshare&view=dashboard',
            $vName == 'dashboard'
        );

        \Joomla\CMS\HTML\HTMLHelper::_('sidebar.addEntry',
            Text::_('COM_ROOMSHARE_SUBMENU_LISTINGS'),
            'index.php?option=com_roomshare&view=listings',
            $vName == 'listings'
        );

        \Joomla\CMS\HTML\HTMLHelper::_('sidebar.addEntry',
            Text::_('COM_ROOMSHARE_SUBMENU_MEMBERS'),
            'index.php?option=com_roomshare&view=members',
            $vName == 'members'
        );

        \Joomla\CMS\HTML\HTMLHelper::_('sidebar.addEntry',
            Text::_('COM_ROOMSHARE_SUBMENU_REPORTS'),
            'index.php?option=com_roomshare&view=reports',
            $vName == 'reports'
        );
    }

    /**
     * Gets a list of the actions that can be performed.
     *
     * @param   integer  $categoryId  The category ID.
     * @param   integer  $itemId      The item ID.
     *
     * @return  \Joomla\CMS\Object\CMSObject
     */
    public static function getActions($categoryId = 0, $itemId = 0)
    {
        $user   = \Joomla\CMS\Factory::getUser();
        $result = new \Joomla\CMS\Object\CMSObject();

        if (empty($itemId)) {
            $assetName = 'com_roomshare';
        } else {
            $assetName = 'com_roomshare.item.' . (int) $itemId;
        }

        $actions = [
            'core.admin', 'core.manage', 'core.create', 'core.edit', 'core.edit.own', 'core.edit.state', 'core.delete'
        ];

        foreach ($actions as $action) {
            $result->set($action, $user->authorise($action, $assetName));
        }

        return $result;
    }

    /**
     * Get component statistics for dashboard
     *
     * @return  array
     */
    public static function getStats()
    {
        $db = \Joomla\CMS\Factory::getDbo();
        $stats = [];

        try {
            // Total listings
            $query = $db->getQuery(true)
                ->select('COUNT(*)')
                ->from($db->quoteName('#__roomshare_listings'));
            $db->setQuery($query);
            $stats['total_listings'] = (int) $db->loadResult();

            // Available listings
            $query = $db->getQuery(true)
                ->select('COUNT(*)')
                ->from($db->quoteName('#__roomshare_listings'))
                ->where($db->quoteName('status') . ' = ' . $db->quote('available'));
            $db->setQuery($query);
            $stats['available_listings'] = (int) $db->loadResult();

            // Total members
            $query = $db->getQuery(true)
                ->select('COUNT(*)')
                ->from($db->quoteName('#__roomshare_members'));
            $db->setQuery($query);
            $stats['total_members'] = (int) $db->loadResult();

            // Verified members
            $query = $db->getQuery(true)
                ->select('COUNT(*)')
                ->from($db->quoteName('#__roomshare_members'))
                ->where($db->quoteName('verified') . ' = 1');
            $db->setQuery($query);
            $stats['verified_members'] = (int) $db->loadResult();

        } catch (\Exception $e) {
            // Return zeros if database error
            $stats = [
                'total_listings' => 0,
                'available_listings' => 0,
                'total_members' => 0,
                'verified_members' => 0
            ];
        }

        return $stats;
    }
}