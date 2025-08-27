<?php
namespace Joomla\Component\Roomshare\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\ParameterType;

/**
 * Methods supporting a list of Roomshare members.
 */
class MembersModel extends ListModel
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
                'full_name', 'a.full_name',
                'user_id', 'a.user_id',
                'email', 'a.email',
                'phone', 'a.phone',
                'age', 'a.age',
                'occupation', 'a.occupation',
                'verified', 'a.verified',
                'status', 'a.status',
                'rating', 'a.rating',
                'created', 'a.created',
                'modified', 'a.modified',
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
        // Search state
        $search = $this->getUserStateFromRequest($this->context . '.filter.search', 'filter_search', '', 'string');
        $this->setState('filter.search', $search);

        // Status filter
        $status = $this->getUserStateFromRequest($this->context . '.filter.status', 'filter_status', '', 'string');
        $this->setState('filter.status', $status);

        // Verification filter
        $verified = $this->getUserStateFromRequest($this->context . '.filter.verified', 'filter_verified', '', 'string');
        $this->setState('filter.verified', $verified);

        // Age range filter
        $ageRange = $this->getUserStateFromRequest($this->context . '.filter.age_range', 'filter_age_range', '', 'string');
        $this->setState('filter.age_range', $ageRange);

        // Occupation filter
        $occupation = $this->getUserStateFromRequest($this->context . '.filter.occupation', 'filter_occupation', '', 'string');
        $this->setState('filter.occupation', $occupation);

        // Load the parameters.
        $this->setState('params', \Joomla\CMS\Component\ComponentHelper::getParams('com_roomshare'));

        // List state information.
        parent::populateState($ordering, $direction);
    }

    /**
     * Method to get a store id based on model configuration state.
     *
     * @param   string  $id  A prefix for the store id.
     *
     * @return  string  A store id.
     */
    protected function getStoreId($id = '')
    {
        // Compile the store id.
        $id .= ':' . $this->getState('filter.search');
        $id .= ':' . $this->getState('filter.status');
        $id .= ':' . $this->getState('filter.verified');
        $id .= ':' . $this->getState('filter.age_range');
        $id .= ':' . $this->getState('filter.occupation');

        return parent::getStoreId($id);
    }

    /**
     * Build an SQL query to load the list data.
     *
     * @return  \Joomla\Database\DatabaseQuery
     */
    protected function getListQuery()
    {
        // Create a new query object.
        $db = $this->getDatabase();
        $query = $db->getQuery(true);

        // Select the required fields from the table.
        $query->select([
            $db->quoteName('a.id'),
            $db->quoteName('a.user_id'),
            $db->quoteName('a.full_name'),
            $db->quoteName('a.email'),
            $db->quoteName('a.phone'),
            $db->quoteName('a.age'),
            $db->quoteName('a.occupation'),
            $db->quoteName('a.bio'),
            $db->quoteName('a.verified'),
            $db->quoteName('a.rating'),
            $db->quoteName('a.total_reviews'),
            $db->quoteName('a.status'),
            $db->quoteName('a.created'),
            $db->quoteName('a.modified'),
            $db->quoteName('a.profile_image'),
        ]);

        $query->from($db->quoteName('#__roomshare_members', 'a'));

        // Join with users table for user details
        $query->select([
            $db->quoteName('u.username'),
            $db->quoteName('u.name', 'user_name'),
            $db->quoteName('u.email', 'user_email'),
            $db->quoteName('u.lastvisitDate'),
        ])
        ->join('LEFT', $db->quoteName('#__users', 'u') . ' ON ' . $db->quoteName('u.id') . ' = ' . $db->quoteName('a.user_id'));

        // Filter by search in full_name, phone, or occupation
        $search = $this->getState('filter.search');
        if (!empty($search)) {
            if (stripos($search, 'id:') === 0) {
                $query->where($db->quoteName('a.id') . ' = ' . (int) substr($search, 3));
            } else {
                // **FIXED: Proper search query syntax**
                $search = $db->quote('%' . str_replace(' ', '%', $db->escape(trim($search), true)) . '%');
                $query->where('(' . $db->quoteName('a.full_name') . ' LIKE ' . $search . 
                             ' OR ' . $db->quoteName('a.phone') . ' LIKE ' . $search . 
                             ' OR ' . $db->quoteName('a.occupation') . ' LIKE ' . $search . 
                             ' OR ' . $db->quoteName('a.email') . ' LIKE ' . $search . 
                             ' OR ' . $db->quoteName('u.username') . ' LIKE ' . $search . 
                             ' OR ' . $db->quoteName('u.email') . ' LIKE ' . $search . ')');
            }
        }

        // Filter by status
        $status = $this->getState('filter.status');
        if ($status !== '') {
            $query->where($db->quoteName('a.status') . ' = ' . $db->quote($status));
        }

        // Filter by verification status
        $verified = $this->getState('filter.verified');
        if ($verified !== '') {
            $query->where($db->quoteName('a.verified') . ' = ' . (int) $verified);
        }

        // Filter by age range
        $ageRange = $this->getState('filter.age_range');
        if (!empty($ageRange)) {
            switch ($ageRange) {
                case '18-25':
                    $query->where($db->quoteName('a.age') . ' >= 18 AND ' . $db->quoteName('a.age') . ' <= 25');
                    break;
                case '26-35':
                    $query->where($db->quoteName('a.age') . ' >= 26 AND ' . $db->quoteName('a.age') . ' <= 35');
                    break;
                case '36-50':
                    $query->where($db->quoteName('a.age') . ' >= 36 AND ' . $db->quoteName('a.age') . ' <= 50');
                    break;
                case '50+':
                    $query->where($db->quoteName('a.age') . ' > 50');
                    break;
            }
        }

        // Filter by occupation
        $occupation = $this->getState('filter.occupation');
        if (!empty($occupation)) {
            $query->where($db->quoteName('a.occupation') . ' LIKE ' . $db->quote('%' . $occupation . '%'));
        }

        // Add the list ordering clause.
        $orderCol = $this->state->get('list.ordering', 'a.created');
        $orderDirn = $this->state->get('list.direction', 'DESC');

        if ($orderCol && $orderDirn) {
            $query->order($db->escape($orderCol) . ' ' . $db->escape($orderDirn));
        }

        return $query;
    }

    /**
     * Get available statuses for filter
     *
     * @return  array
     */
    public function getStatuses()
    {
        return [
            'active' => 'COM_ROOMSHARE_MEMBER_STATUS_ACTIVE',
            'inactive' => 'COM_ROOMSHARE_MEMBER_STATUS_INACTIVE',
            'suspended' => 'COM_ROOMSHARE_MEMBER_STATUS_SUSPENDED'
        ];
    }

    /**
     * Get available age ranges for filter
     *
     * @return  array
     */
    public function getAgeRanges()
    {
        return [
            '18-25' => 'COM_ROOMSHARE_AGE_RANGE_18_25',
            '26-35' => 'COM_ROOMSHARE_AGE_RANGE_26_35',
            '36-50' => 'COM_ROOMSHARE_AGE_RANGE_36_50',
            '50+' => 'COM_ROOMSHARE_AGE_RANGE_50_PLUS'
        ];
    }

    /**
     * Get popular occupations for filter
     *
     * @return  array
     */
    public function getOccupations()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('DISTINCT ' . $db->quoteName('occupation'))
            ->from($db->quoteName('#__roomshare_members'))
            ->where($db->quoteName('occupation') . ' != ' . $db->quote(''))
            ->where($db->quoteName('occupation') . ' IS NOT NULL')
            ->order($db->quoteName('occupation'));

        $db->setQuery($query);
        
        try {
            $occupations = $db->loadColumn();
            return $occupations ?: [];
        } catch (\RuntimeException $e) {
            return [];
        }
    }

    /**
     * Method to change the verification status of members.
     *
     * @param   array    $pks     A list of the primary keys to change.
     * @param   integer  $value   The value of the verification status.
     *
     * @return  boolean  True on success.
     */
    public function verify(&$pks, $value = 1)
    {
        // Sanitize the ids.
        $pks = array_unique($pks);
        \Joomla\Utilities\ArrayHelper::toInteger($pks);

        // Remove any values of zero.
        $pks = array_filter($pks);

        if (empty($pks)) {
            $this->setError(\Joomla\CMS\Language\Text::_('COM_ROOMSHARE_NO_MEMBERS_SELECTED'));
            return false;
        }

        $db = $this->getDatabase();

        try {
            $query = $db->getQuery(true)
                ->update($db->quoteName('#__roomshare_members'))
                ->set($db->quoteName('verified') . ' = ' . (int) $value)
                ->where($db->quoteName('id') . ' IN (' . implode(',', $pks) . ')');

            $db->setQuery($query);
            $db->execute();
        } catch (\Exception $e) {
            $this->setError($e->getMessage());
            return false;
        }

        return true;
    }
}