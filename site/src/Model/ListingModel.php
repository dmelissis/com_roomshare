<?php

// =============================================================================
// FILE 4: site/src/Model/ListingModel.php (Enhanced)
// =============================================================================
namespace Joomla\Component\Roomshare\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ItemModel;

/**
 * Site Listing Model (Single Listing)
 */
class ListingModel extends ItemModel
{
    /**
     * Model context string.
     *
     * @var    string
     */
    protected $_context = 'com_roomshare.listing';

    /**
     * Method to get an item
     */
    public function getItem($pk = null)
    {
        $pk = (!empty($pk)) ? $pk : (int) $this->getState('listing.id');

        if ($this->_item === null) {
            $this->_item = [];
        }

        if (!isset($this->_item[$pk])) {
            try {
                $db = $this->getDatabase();
                $query = $db->getQuery(true);

                $query->select([
                    'a.*',
                    'u.name AS member_name',
                    'u.email AS member_email',
                    'm.phone AS member_phone',
                    'm.age AS member_age',
                    'm.occupation AS member_occupation',
                    'm.bio AS member_bio',
                    'm.profile_photo AS member_photo',
                    'm.verified AS member_verified'
                ]);

                $query->from($db->quoteName('#__roomshare_listings', 'a'));
                
                // Join with members and users
                $query->join('LEFT', $db->quoteName('#__roomshare_members', 'm') . ' ON ' . $db->quoteName('m.id') . ' = ' . $db->quoteName('a.member_id'));
                $query->join('LEFT', $db->quoteName('#__users', 'u') . ' ON ' . $db->quoteName('u.id') . ' = ' . $db->quoteName('m.user_id'));

                $query->where($db->quoteName('a.id') . ' = :pk')
                      ->bind(':pk', $pk, \Joomla\Database\ParameterType::INTEGER);

                // Only show published listings
                $query->where($db->quoteName('a.status') . ' = 1');

                $db->setQuery($query);
                $data = $db->loadObject();

                if (empty($data)) {
                    throw new \Exception(\Joomla\CMS\Language\Text::_('COM_ROOMSHARE_ERROR_LISTING_NOT_FOUND'), 404);
                }

                $this->_item[$pk] = $data;
            } catch (\Exception $e) {
                $this->setError($e->getMessage());
                $this->_item[$pk] = false;
            }
        }

        return $this->_item[$pk];
    }

    /**
     * Method to auto-populate the model state.
     */
    protected function populateState()
    {
        $app = Factory::getApplication();

        // Load the object state
        $id = $app->getInput()->getInt('id');
        $this->setState('listing.id', $id);

        // Load the parameters
        $params = $app->getParams();
        $this->setState('params', $params);
    }

    /**
     * Get related listings (same location or room type)
     */
    public function getRelatedListings($limit = 4)
    {
        $item = $this->getItem();
        if (!$item) {
            return [];
        }

        $db = $this->getDatabase();
        $query = $db->getQuery(true);

        $query->select([
            'a.*',
            'u.name AS member_name'
        ]);

        $query->from($db->quoteName('#__roomshare_listings', 'a'));
        $query->join('LEFT', $db->quoteName('#__roomshare_members', 'm') . ' ON ' . $db->quoteName('m.id') . ' = ' . $db->quoteName('a.member_id'));
        $query->join('LEFT', $db->quoteName('#__users', 'u') . ' ON ' . $db->quoteName('u.id') . ' = ' . $db->quoteName('m.user_id'));

        // Exclude current item
        $query->where($db->quoteName('a.id') . ' != :current_id')
              ->bind(':current_id', $item->id, \Joomla\Database\ParameterType::INTEGER);

        // Only published listings
        $query->where($db->quoteName('a.status') . ' = 1');

        // Prefer same location or room type
        $query->where('(' . $db->quoteName('a.location') . ' = :location OR ' . $db->quoteName('a.room_type') . ' = :room_type)')
              ->bind(':location', $item->location, \Joomla\Database\ParameterType::STRING)
              ->bind(':room_type', $item->room_type, \Joomla\Database\ParameterType::STRING);

        $query->order('RAND()');
        $query->setLimit($limit);

        $db->setQuery($query);
        return $db->loadObjectList();
    }
}