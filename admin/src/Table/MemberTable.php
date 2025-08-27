<?php
namespace Joomla\Component\Roomshare\Administrator\Table;

defined('_JEXEC') or die;

use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Versioning\VersionableTableInterface;

/**
 * Member table
 */
class MemberTable extends Table implements VersionableTableInterface
{
    /**
     * Constructor
     *
     * @param   DatabaseDriver  $db  Database connector object
     */
    public function __construct(DatabaseDriver $db)
    {
        $this->typeAlias = 'com_roomshare.member';

        parent::__construct('#__roomshare_members', 'id', $db);
    }

    /**
     * Method to compute the default name of the asset.
     *
     * @return  string
     */
    protected function _getAssetName()
    {
        $k = $this->_tbl_key;

        return 'com_roomshare.member.' . (int) $this->$k;
    }

    /**
     * Method to return the title to use for the asset table.
     *
     * @return  string
     */
    protected function _getAssetTitle()
    {
        return $this->full_name;
    }

    /**
     * Method to get the parent asset under which to register this one.
     *
     * @param   Table   $table  A Table object for the asset parent.
     * @param   integer  $id     Id to look up
     *
     * @return  integer
     */
    protected function _getAssetParentId(Table $table = null, $id = null)
    {
        $assetId = null;

        // Build the query to get the asset id for the component.
        if ($assetId === null) {
            $db = $this->getDbo();
            $query = $db->getQuery(true)
                ->select($db->quoteName('id'))
                ->from($db->quoteName('#__assets'))
                ->where($db->quoteName('name') . ' = ' . $db->quote('com_roomshare'));

            $db->setQuery($query);
            $result = $db->loadResult();

            if ($result) {
                $assetId = (int) $result;
            }
        }

        return $assetId;
    }

    /**
     * Overloaded bind function to pre-process the params.
     *
     * @param   array  $array   Named array
     * @param   mixed  $ignore  Optional array or list of parameters to ignore
     *
     * @return  boolean  True on success.
     */
    public function bind($array, $ignore = '')
    {
        if (isset($array['params']) && is_array($array['params'])) {
            $array['params'] = json_encode($array['params']);
        }

        if (isset($array['preferences']) && is_array($array['preferences'])) {
            $array['preferences'] = json_encode($array['preferences']);
        }

        return parent::bind($array, $ignore);
    }

    /**
     * Overloaded check function
     *
     * @return  boolean
     */
    public function check()
    {
        try {
            parent::check();
        } catch (\Exception $e) {
            $this->setError($e->getMessage());
            return false;
        }

        // Check for valid user_id
        if (!$this->user_id || $this->user_id <= 0) {
            $this->setError(Text::_('COM_ROOMSHARE_VALIDATION_USER_REQUIRED'));
            return false;
        }

        // Check for valid full_name (handle both 'name' and 'full_name' for compatibility)
        $nameField = !empty($this->full_name) ? $this->full_name : $this->name;
        if (trim($nameField) == '') {
            $this->setError(Text::_('COM_ROOMSHARE_VALIDATION_FULL_NAME_REQUIRED'));
            return false;
        }
        
        // Ensure full_name is set if name is provided (for compatibility)
        if (!empty($this->name) && empty($this->full_name)) {
            $this->full_name = $this->name;
        }

        // **NEW: Validate email if provided**
        if (!empty($this->email)) {
            if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
                $this->setError(Text::_('COM_ROOMSHARE_VALIDATION_EMAIL_INVALID'));
                return false;
            }
        }

        // Check for unique user_id (except for current record)
        if ($this->user_id) {
            $db = $this->getDbo();
            $query = $db->getQuery(true)
                ->select('COUNT(*)')
                ->from($db->quoteName('#__roomshare_members'))
                ->where($db->quoteName('user_id') . ' = ' . (int) $this->user_id);

            if ($this->id) {
                $query->where($db->quoteName('id') . ' != ' . (int) $this->id);
            }

            $db->setQuery($query);
            $count = $db->loadResult();

            if ($count > 0) {
                $this->setError(Text::_('COM_ROOMSHARE_VALIDATION_USER_ALREADY_MEMBER'));
                return false;
            }
        }

        // **NEW: Check for unique email (except for current record)**
        if (!empty($this->email)) {
            $db = $this->getDbo();
            $query = $db->getQuery(true)
                ->select('COUNT(*)')
                ->from($db->quoteName('#__roomshare_members'))
                ->where($db->quoteName('email') . ' = ' . $db->quote($this->email));

            if ($this->id) {
                $query->where($db->quoteName('id') . ' != ' . (int) $this->id);
            }

            $db->setQuery($query);
            $count = $db->loadResult();

            if ($count > 0) {
                $this->setError(Text::_('COM_ROOMSHARE_VALIDATION_EMAIL_ALREADY_EXISTS'));
                return false;
            }
        }

        // Validate phone number format if provided
        if (!empty($this->phone)) {
            // Basic phone validation - allow numbers, spaces, +, -, (, )
            if (!preg_match('/^[\+\d\s\-\(\)]+$/', $this->phone)) {
                $this->setError(Text::_('COM_ROOMSHARE_VALIDATION_PHONE_INVALID'));
                return false;
            }
        }

        // Validate age if provided
        if ($this->age !== null && $this->age !== '') {
            $this->age = (int) $this->age;
            if ($this->age < 18 || $this->age > 120) {
                $this->setError(Text::_('COM_ROOMSHARE_VALIDATION_AGE_INVALID'));
                return false;
            }
        }

        // Validate rating
        if ($this->rating !== null && $this->rating !== '') {
            $this->rating = (float) $this->rating;
            if ($this->rating < 0 || $this->rating > 5) {
                $this->rating = 0;
            }
        } else {
            $this->rating = 0;
        }

        // Validate total_reviews
        if ($this->total_reviews !== null && $this->total_reviews !== '') {
            $this->total_reviews = (int) $this->total_reviews;
            if ($this->total_reviews < 0) {
                $this->total_reviews = 0;
            }
        } else {
            $this->total_reviews = 0;
        }

        // Check for valid status
        $validStatuses = ['active', 'inactive', 'suspended'];
        if (!in_array($this->status, $validStatuses)) {
            $this->status = 'active';
        }

        // Ensure verified is boolean
        $this->verified = $this->verified ? 1 : 0;

        // Set created date if not set
        if (!$this->id) {
            $now = Factory::getDate()->toSql();
            if (!$this->created) {
                $this->created = $now;
            }
        }

        // Set modified date
        $this->modified = Factory::getDate()->toSql();

        return true;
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
        return parent::store($updateNulls);
    }

    /**
     * Get the type alias for the history table
     *
     * @return  string  The alias as described above
     */
    public function getTypeAlias()
    {
        return $this->typeAlias;
    }

    /**
     * Method to set the verification status.
     *
     * @param   integer  $verified  The verification status
     *
     * @return  boolean  True on success.
     */
    public function setVerified($verified)
    {
        $this->verified = $verified ? 1 : 0;
        return $this->store();
    }
}