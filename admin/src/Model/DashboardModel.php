<?php
namespace Joomla\Component\Roomshare\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Factory;

/**
 * Dashboard model for RoomShare component.
 */
class DashboardModel extends BaseDatabaseModel
{
    /**
     * Get dashboard statistics
     *
     * @return  array
     */
    public function getStatistics()
    {
        $db = $this->getDatabase();
        $stats = [];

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

        // Pending listings
        $query = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__roomshare_listings'))
            ->where($db->quoteName('status') . ' = ' . $db->quote('pending'));
        $db->setQuery($query);
        $stats['pending_listings'] = (int) $db->loadResult();

        // Rented listings
        $query = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__roomshare_listings'))
            ->where($db->quoteName('status') . ' = ' . $db->quote('rented'));
        $db->setQuery($query);
        $stats['rented_listings'] = (int) $db->loadResult();

        // Total members
        $query = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__roomshare_members'));
        $db->setQuery($query);
        $stats['total_members'] = (int) $db->loadResult();

        // Active members
        $query = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__roomshare_members'))
            ->where($db->quoteName('status') . ' = ' . $db->quote('active'));
        $db->setQuery($query);
        $stats['active_members'] = (int) $db->loadResult();

        // Verified members
        $query = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__roomshare_members'))
            ->where($db->quoteName('verified') . ' = 1');
        $db->setQuery($query);
        $stats['verified_members'] = (int) $db->loadResult();

        return $stats;
    }

    /**
     * Get recent listings
     *
     * @param   int  $limit  Number of listings to return
     *
     * @return  array
     */
    public function getRecentListings($limit = 5)
    {
        $db = $this->getDatabase();
        
        $query = $db->getQuery(true)
            ->select([
                $db->quoteName('id'),
                $db->quoteName('title'),
                $db->quoteName('location'),
                $db->quoteName('price'),
                $db->quoteName('status'),
                $db->quoteName('created')
            ])
            ->from($db->quoteName('#__roomshare_listings'))
            ->order($db->quoteName('created') . ' DESC')
            ->setLimit($limit);

        $db->setQuery($query);
        return $db->loadObjectList();
    }

    /**
     * Get recent members
     *
     * @param   int  $limit  Number of members to return
     *
     * @return  array
     */
    public function getRecentMembers($limit = 5)
    {
        $db = $this->getDatabase();
        
        $query = $db->getQuery(true)
            ->select([
                $db->quoteName('id'),
                $db->quoteName('full_name'),
                $db->quoteName('occupation'),
                $db->quoteName('status'),
                $db->quoteName('verified'),
                $db->quoteName('created')
            ])
            ->from($db->quoteName('#__roomshare_members'))
            ->order($db->quoteName('created') . ' DESC')
            ->setLimit($limit);

        $db->setQuery($query);
        return $db->loadObjectList();
    }

    /**
     * Get listings by status for chart
     *
     * @return  array
     */
    public function getListingsByStatus()
    {
        $db = $this->getDatabase();
        
        $query = $db->getQuery(true)
            ->select([
                $db->quoteName('status'),
                'COUNT(*) as count'
            ])
            ->from($db->quoteName('#__roomshare_listings'))
            ->group($db->quoteName('status'));

        $db->setQuery($query);
        return $db->loadObjectList();
    }
}