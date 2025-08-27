<?php
// =============================================================================
namespace Joomla\Component\Roomshare\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\ParameterType;

/**
 * Site Listings Model (Enhanced for Frontend)
 */
class ListingsModel extends ListModel
{
    /**
     * Constructor.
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
                'available_from', 'a.available_from',
                'available_to', 'a.available_to'
            ];
        }

        parent::__construct($config);
    }

    /**
     * Method to auto-populate the model state.
     */
    protected function populateState($ordering = 'a.created', $direction = 'DESC')
    {
        $app = Factory::getApplication();

        // Search filter
        $search = $app->getUserStateFromRequest($this->context . '.filter.search', 'filter_search', '', 'string');
        $this->setState('filter.search', $search);

        // Location filter
        $location = $app->getUserStateFromRequest($this->context . '.filter.location', 'filter_location', '', 'string');
        $this->setState('filter.location', $location);

        // Room type filter
        $roomType = $app->getUserStateFromRequest($this->context . '.filter.room_type', 'filter_room_type', '', 'string');
        $this->setState('filter.room_type', $roomType);

        // Price range filters
        $priceMin = $app->getUserStateFromRequest($this->context . '.filter.price_min', 'filter_price_min', '', 'int');
        $this->setState('filter.price_min', $priceMin);

        $priceMax = $app->getUserStateFromRequest($this->context . '.filter.price_max', 'filter_price_max', '', 'int');
        $this->setState('filter.price_max', $priceMax);

        // Date filters
        $dateFrom = $app->getUserStateFromRequest($this->context . '.filter.date_from', 'filter_date_from', '', 'string');
        $this->setState('filter.date_from', $dateFrom);

        $dateTo = $app->getUserStateFromRequest($this->context . '.filter.date_to', 'filter_date_to', '', 'string');
        $this->setState('filter.date_to', $dateTo);

        // List state information
        parent::populateState($ordering, $direction);

        // Component parameters
        $params = $app->getParams();
        $this->setState('params', $params);

        // Set limit for listings
        $limit = $params->get('num_listings', 10);
        $this->setState('list.limit', $limit);
    }

    /**
     * Build an SQL query to load the list data.
     */
    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true);

        // Select fields
        $query->select([
            'a.*',
            'u.name AS member_name',
            'u.email AS member_email'
        ]);

        $query->from($db->quoteName('#__roomshare_listings', 'a'));

        // Join with members table to get member info
        $query->join('LEFT', $db->quoteName('#__roomshare_members', 'm') . ' ON ' . $db->quoteName('m.id') . ' = ' . $db->quoteName('a.member_id'));
        $query->join('LEFT', $db->quoteName('#__users', 'u') . ' ON ' . $db->quoteName('u.id') . ' = ' . $db->quoteName('m.user_id'));

        // Filter by published status (only show published listings)
        $query->where($db->quoteName('a.status') . ' = 1');

        // Filter by search term
        $search = $this->getState('filter.search');
        if (!empty($search)) {
            $search = $db->quote('%' . str_replace(' ', '%', $db->escape(trim($search), true) . '%'));
            $query->where('(' . $db->quoteName('a.title') . ' LIKE ' . $search . 
                         ' OR ' . $db->quoteName('a.description') . ' LIKE ' . $search . 
                         ' OR ' . $db->quoteName('a.location') . ' LIKE ' . $search . ')');
        }

        // Filter by location
        $location = $this->getState('filter.location');
        if (!empty($location)) {
            $query->where($db->quoteName('a.location') . ' = :location')
                  ->bind(':location', $location, ParameterType::STRING);
        }

        // Filter by room type
        $roomType = $this->getState('filter.room_type');
        if (!empty($roomType)) {
            $query->where($db->quoteName('a.room_type') . ' = :room_type')
                  ->bind(':room_type', $roomType, ParameterType::STRING);
        }

        // Filter by price range
        $priceMin = $this->getState('filter.price_min');
        if (!empty($priceMin)) {
            $query->where($db->quoteName('a.price') . ' >= :price_min')
                  ->bind(':price_min', $priceMin, ParameterType::INTEGER);
        }

        $priceMax = $this->getState('filter.price_max');
        if (!empty($priceMax)) {
            $query->where($db->quoteName('a.price') . ' <= :price_max')
                  ->bind(':price_max', $priceMax, ParameterType::INTEGER);
        }

        // Filter by availability dates
        $dateFrom = $this->getState('filter.date_from');
        if (!empty($dateFrom)) {
            $query->where($db->quoteName('a.available_from') . ' <= :date_from')
                  ->bind(':date_from', $dateFrom, ParameterType::STRING);
        }

        $dateTo = $this->getState('filter.date_to');
        if (!empty($dateTo)) {
            $query->where('(' . $db->quoteName('a.available_to') . ' >= :date_to OR ' . $db->quoteName('a.available_to') . ' IS NULL)')
                  ->bind(':date_to', $dateTo, ParameterType::STRING);
        }

        // Order the results
        $orderCol = $this->state->get('list.ordering', 'a.created');
        $orderDirn = $this->state->get('list.direction', 'DESC');
        $query->order($db->escape($orderCol) . ' ' . $db->escape($orderDirn));

        return $query;
    }

    /**
     * Get available locations for filter dropdown
     */
    public function getAvailableLocations()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true);

        $query->select('DISTINCT ' . $db->quoteName('location'))
              ->from($db->quoteName('#__roomshare_listings'))
              ->where($db->quoteName('status') . ' = 1')
              ->where($db->quoteName('location') . ' IS NOT NULL')
              ->where($db->quoteName('location') . ' != ' . $db->quote(''))
              ->order($db->quoteName('location'));

        $db->setQuery($query);
        return $db->loadColumn();
    }

    /**
     * Get available room types for filter dropdown
     */
    public function getRoomTypes()
    {
        return [
            'single' => \Joomla\CMS\Language\Text::_('COM_ROOMSHARE_ROOM_TYPE_SINGLE'),
            'double' => \Joomla\CMS\Language\Text::_('COM_ROOMSHARE_ROOM_TYPE_DOUBLE'),
            'shared' => \Joomla\CMS\Language\Text::_('COM_ROOMSHARE_ROOM_TYPE_SHARED'),
            'studio' => \Joomla\CMS\Language\Text::_('COM_ROOMSHARE_ROOM_TYPE_STUDIO'),
            'apartment' => \Joomla\CMS\Language\Text::_('COM_ROOMSHARE_ROOM_TYPE_APARTMENT')
        ];
    }

    /**
     * Get statistics for the listings page
     */
    public function getStatistics()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true);

        $stats = new \stdClass();

        // Total available listings
        $query->clear()
              ->select('COUNT(*)')
              ->from($db->quoteName('#__roomshare_listings'))
              ->where($db->quoteName('status') . ' = 1');
        $db->setQuery($query);
        $stats->total_listings = (int) $db->loadResult();

        // Average price
        $query->clear()
              ->select('AVG(' . $db->quoteName('price') . ')')
              ->from($db->quoteName('#__roomshare_listings'))
              ->where($db->quoteName('status') . ' = 1');
        $db->setQuery($query);
        $stats->average_price = round((float) $db->loadResult(), 2);

        // Locations count
        $query->clear()
              ->select('COUNT(DISTINCT ' . $db->quoteName('location') . ')')
              ->from($db->quoteName('#__roomshare_listings'))
              ->where($db->quoteName('status') . ' = 1');
        $db->setQuery($query);
        $stats->locations_count = (int) $db->loadResult();

        return $stats;
    }
}