<?php
namespace Joomla\Component\Roomshare\Administrator\Table;

defined('_JEXEC') or die;

use Joomla\CMS\Table\Table;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseDriver;

/**
 * Listing Table class
 */
class ListingTable extends Table
{
    /**
     * Constructor
     *
     * @param   DatabaseDriver  $db  Database connector object
     */
    public function __construct(DatabaseDriver $db)
    {
        $this->typeAlias = 'com_roomshare.listing';
        
        parent::__construct('#__roomshare_listings', 'id', $db);
    }

    /**
     * Method to store a row in the database from the Table instance properties.
     *
     * @param   boolean  $updateNulls  True to update fields even if they are null.
     *
     * @return  boolean  True on success.
     */
    public function store($updateNulls = true)
    {
        $date = Factory::getDate();
        $user = Factory::getApplication()->getIdentity();

        // Set created date if new
        if (!(int) $this->id) {
            $this->created = $date->toSql();
        }

        // Set modified date
        $this->modified = $date->toSql();

        // Set user_id if new
        if (!(int) $this->id && !$this->user_id) {
            $this->user_id = $user->id;
        }

        return parent::store($updateNulls);
    }

    /**
     * Method to perform sanity checks on the Table instance properties to ensure they are safe to store in the database.
     *
     * @return  boolean  True if the instance is sane and able to be stored in the database.
     */
    public function check()
    {
        // Check for valid title
        if (trim($this->title) == '') {
            $this->setError('Title is required');
            return false;
        }

        // Check for valid description
        if (trim($this->description) == '') {
            $this->setError('Description is required');
            return false;
        }

        return true;
    }
}