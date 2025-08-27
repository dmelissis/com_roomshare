<?php
namespace Joomla\Component\Roomshare\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;

/**
 * Methods supporting a list of Roomshare listings.
 */
class ListingsModel extends ListModel
{
    /**
     * Constructor.
     *
     * @param   array  $config  An optional associative array of configuration settings.
     */
    public function __construct($config = [])
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = [
                'id', 'a.id',
                'title', 'a.title',
                'location', 'a.location',
                'price', 'a.price',
                'room_type', 'a.room_type',
                'status', 'a.status',
                'created', 'a.created',
                'published', 'a.published'
            ];
        }

        parent::__construct($config);
    }

    /**
     * Method to auto-populate the model state.
     *
     * @param   string  $ordering   Elements order
     * @param   string  $direction  Order direction
     *
     * @return void
     */
    protected function populateState($ordering = 'a.created', $direction = 'DESC')
    {
        // Load the parameters.
        $this->setState('params', \Joomla\CMS\Component\ComponentHelper::getParams('com_roomshare'));

        // List state information.
        parent::populateState($ordering, $direction);
    }

    /**
     * Build an SQL query to load the list data.
     * ULTRA SIMPLE VERSION - NO ERRORS!
     *
     * @return  \Joomla\Database\DatabaseQuery
     */
    protected function getListQuery()
    {
        // Create a new query object.
        $db = $this->getDatabase();
        $query = $db->getQuery(true);

        // ULTRA SIMPLE QUERY - NO COMPLICATIONS!
        $query->select([
            'a.id',
            'a.title',
            'a.location', 
            'a.price',
            'a.room_type',
            'a.status',
            'a.created',
            'a.created_by',
            'a.published'
        ]);

        $query->from($db->quoteName('#__roomshare_listings', 'a'));

        // Simple join with users
        $query->select('u.name AS created_by_name')
              ->join('LEFT', $db->quoteName('#__users', 'u') . ' ON u.id = a.created_by');

        // SIMPLE ORDER - NO getState() CALLS!
        $query->order('a.created DESC');

        return $query;
    }

    /**
     * Get available room types for filter
     *
     * @return  array
     */
    public function getRoomTypes()
    {
        return [
            'private' => 'COM_ROOMSHARE_ROOM_TYPE_PRIVATE',
            'shared' => 'COM_ROOMSHARE_ROOM_TYPE_SHARED',
            'studio' => 'COM_ROOMSHARE_ROOM_TYPE_STUDIO',
            'apartment' => 'COM_ROOMSHARE_ROOM_TYPE_APARTMENT'
        ];
    }

    /**
     * Get available statuses for filter
     *
     * @return  array
     */
    public function getStatuses()
    {
        return [
            'available' => 'COM_ROOMSHARE_STATUS_AVAILABLE',
            'pending' => 'COM_ROOMSHARE_STATUS_PENDING',
            'rented' => 'COM_ROOMSHARE_STATUS_RENTED',
            'inactive' => 'COM_ROOMSHARE_STATUS_INACTIVE'
        ];
    }
}