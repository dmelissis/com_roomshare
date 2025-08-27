<?php
namespace Joomla\Component\Roomshare\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Table\Table;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Filesystem\File;
use Joomla\CMS\Filesystem\Folder;

/**
 * Item Model for a Member.
 */
class MemberModel extends AdminModel
{
    /**
     * The type alias for this content type.
     *
     * @var    string
     */
    public $typeAlias = 'com_roomshare.member';

    /**
     * Method to get the record form.
     *
     * @param   array    $data      Data for the form.
     * @param   boolean  $loadData  True if the form is to load its own data (default case), false if not.
     *
     * @return  \Joomla\CMS\Form\Form|boolean  A Form object on success, false on failure
     */
    public function getForm($data = [], $loadData = true)
    {
        // Get the form.
        $form = $this->loadForm('com_roomshare.member', 'member', ['control' => 'jform', 'load_data' => $loadData]);

        if (empty($form)) {
            return false;
        }

        return $form;
    }

    /**
     * Method to get the data that should be injected in the form.
     *
     * @return  mixed  The data for the form.
     */
    protected function loadFormData()
    {
        // Check the session for previously entered form data.
        $app = Factory::getApplication();
        $data = $app->getUserState('com_roomshare.edit.member.data', []);

        if (empty($data)) {
            $data = $this->getItem();
        }

        return $data;
    }

    /**
     * Method to get a table object, load it if necessary.
     *
     * @param   string  $type    The table name. Optional.
     * @param   string  $prefix  The class prefix. Optional.
     * @param   array   $config  Configuration array for table. Optional.
     *
     * @return  Table  A Table object
     */
    public function getTable($type = 'Member', $prefix = 'Administrator', $config = [])
    {
        return parent::getTable($type, $prefix, $config);
    }

    /**
     * Prepare and sanitise the table prior to saving.
     *
     * @param   Table  $table  A Table object.
     *
     * @return  void
     */
    protected function prepareTable($table)
    {
        $date = Factory::getDate();
        $user = $this->getCurrentUser();

        if (empty($table->id)) {
            // New member
            if (empty($table->created)) {
                $table->created = $date->toSql();
            }
        } else {
            // Existing member
            $table->modified = $date->toSql();
        }

        // Set default values
        if (empty($table->status)) {
            $table->status = 'active';
        }

        if (!isset($table->verified)) {
            $table->verified = 0;
        }

        if (empty($table->rating)) {
            $table->rating = 0.00;
        }

        if (empty($table->total_reviews)) {
            $table->total_reviews = 0;
        }
    }

    /**
     * Method to save the form data.
     *
     * @param   array  $data  The form data.
     *
     * @return  boolean  True on success.
     */
    public function save($data)
    {
        $input = Factory::getApplication()->getInput();

        // **FIXED: Handle name field compatibility**
        if (isset($data['full_name']) && !empty($data['full_name'])) {
            // Ensure we have the name field for compatibility
            $data['name'] = $data['full_name'];
        } elseif (isset($data['name']) && !empty($data['name'])) {
            // If only name is provided, use it for full_name
            $data['full_name'] = $data['name'];
        }

        // Handle rating formatting
        if (isset($data['rating'])) {
            $data['rating'] = (float) str_replace(',', '.', $data['rating']);
            // Ensure rating is between 0 and 5
            $data['rating'] = max(0, min(5, $data['rating']));
        }

        // Handle age validation
        if (isset($data['age'])) {
            $data['age'] = (int) $data['age'];
            if ($data['age'] < 18 || $data['age'] > 120) {
                $data['age'] = null;
            }
        }

        // Handle phone formatting
        if (isset($data['phone']) && !empty($data['phone'])) {
            // Basic phone number cleanup
            $data['phone'] = preg_replace('/[^\d\+\-\(\)\s]/', '', $data['phone']);
        }

        // **Handle email validation**
        if (isset($data['email']) && !empty($data['email'])) {
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $this->setError(Text::_('COM_ROOMSHARE_ERROR_INVALID_EMAIL'));
                return false;
            }
        }

        // **Handle profile image upload**
        $files = $input->files->get('jform', [], 'array');
        if (!empty($files['profile_image']['name'])) {
            $imageResult = $this->handleImageUpload($files['profile_image'], 'profile');
            if ($imageResult['success']) {
                $data['profile_image'] = $imageResult['path'];
            } else {
                $this->setError($imageResult['error']);
                return false;
            }
        }

        // **VALIDATE REQUIRED FIELDS BEFORE SAVING**
        if (empty($data['user_id'])) {
            $this->setError(Text::_('COM_ROOMSHARE_ERROR_USER_REQUIRED'));
            return false;
        }

        if (empty($data['full_name']) && empty($data['name'])) {
            $this->setError(Text::_('COM_ROOMSHARE_ERROR_NAME_REQUIRED'));
            return false;
        }

        return parent::save($data);
    }

    /**
     * Handle profile image upload
     *
     * @param   array   $file  File data from upload
     * @param   string  $type  Type of upload (profile, etc.)
     *
     * @return  array  Result with success status and path or error
     */
    protected function handleImageUpload($file, $type = 'profile')
    {
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => Text::_('COM_ROOMSHARE_ERROR_UPLOAD_FAILED')];
        }

        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            return ['success' => false, 'error' => Text::_('COM_ROOMSHARE_ERROR_INVALID_IMAGE_TYPE')];
        }

        // Validate file size (2MB max)
        $maxSize = 2 * 1024 * 1024; // 2MB
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'error' => Text::_('COM_ROOMSHARE_ERROR_IMAGE_TOO_LARGE')];
        }

        // Create upload directory if it doesn't exist
        $uploadDir = JPATH_ROOT . '/images/roomshare/' . $type;
        if (!Folder::exists($uploadDir)) {
            if (!Folder::create($uploadDir)) {
                return ['success' => false, 'error' => Text::_('COM_ROOMSHARE_ERROR_CREATE_DIRECTORY')];
            }
        }

        // Generate unique filename
        $fileExt = File::getExt($file['name']);
        $fileName = uniqid('profile_') . '.' . $fileExt;
        $filePath = $uploadDir . '/' . $fileName;

        // Move uploaded file
        if (!File::upload($file['tmp_name'], $filePath)) {
            return ['success' => false, 'error' => Text::_('COM_ROOMSHARE_ERROR_MOVE_FILE')];
        }

        // Return relative path for database storage
        $relativePath = 'images/roomshare/' . $type . '/' . $fileName;
        
        return ['success' => true, 'path' => $relativePath];
    }

    /**
     * Method to change the verification status of one or more records.
     *
     * @param   array    $pks    A list of the primary keys to change.
     * @param   integer  $value  The value of the verification status.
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
            $this->setError(Text::_('COM_ROOMSHARE_NO_MEMBERS_SELECTED'));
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

    /**
     * Method to delete one or more records.
     *
     * @param   array  $pks  An array of record primary keys.
     *
     * @return  boolean  True if successful, false if an error occurs.
     */
    public function delete(&$pks)
    {
        // Delete associated profile images before deleting records
        foreach ($pks as $pk) {
            $item = $this->getItem($pk);
            if ($item && !empty($item->profile_image)) {
                $imagePath = JPATH_ROOT . '/' . $item->profile_image;
                if (File::exists($imagePath)) {
                    File::delete($imagePath);
                }
            }
        }

        return parent::delete($pks);
    }

    /**
     * Get available Joomla users for the user_id field
     *
     * @return  array
     */
    public function getAvailableUsers()
    {
        $db = $this->getDatabase();
        
        // Get users that are not already members
        $query = $db->getQuery(true)
            ->select([
                $db->quoteName('u.id'),
                $db->quoteName('u.username'),
                $db->quoteName('u.name'),
                $db->quoteName('u.email')
            ])
            ->from($db->quoteName('#__users', 'u'))
            ->leftJoin($db->quoteName('#__roomshare_members', 'm') . ' ON ' . $db->quoteName('m.user_id') . ' = ' . $db->quoteName('u.id'))
            ->where($db->quoteName('m.id') . ' IS NULL')
            ->where($db->quoteName('u.block') . ' = 0')
            ->order($db->quoteName('u.name'));

        $db->setQuery($query);
        
        try {
            return $db->loadObjectList();
        } catch (\RuntimeException $e) {
            return [];
        }
    }
}