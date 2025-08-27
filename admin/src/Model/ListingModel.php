<?php
namespace Joomla\Component\Roomshare\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Table\Table;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

/**
 * Item Model for a Listing.
 */
class ListingModel extends AdminModel
{
    /**
     * The type alias for this content type.
     *
     * @var    string
     */
    public $typeAlias = 'com_roomshare.listing';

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
        $form = $this->loadForm('com_roomshare.listing', 'listing', ['control' => 'jform', 'load_data' => $loadData]);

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
        $data = $app->getUserState('com_roomshare.edit.listing.data', []);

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
    public function getTable($type = 'Listing', $prefix = 'Administrator', $config = [])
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
            // New listing
            if (empty($table->created)) {
                $table->created = $date->toSql();
            }

            if (empty($table->created_by)) {
                $table->created_by = $user->id;
            }
        } else {
            // Existing listing
            $table->modified = $date->toSql();
            $table->modified_by = $user->id;
        }

        // Set default values
        if (empty($table->status)) {
            $table->status = 'available';
        }

        if (!isset($table->published)) {
            $table->published = 1;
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

        // Handle price formatting
        if (isset($data['price'])) {
            $data['price'] = (float) str_replace(',', '.', $data['price']);
        }

        // **FIXED: Handle both available_from AND available_to dates**
        if (isset($data['available_from'])) {
            if (empty($data['available_from']) || $data['available_from'] === '') {
                $data['available_from'] = null;
            } else {
                try {
                    $data['available_from'] = Factory::getDate($data['available_from'])->format('Y-m-d');
                } catch (Exception $e) {
                    $data['available_from'] = null;
                }
            }
        }

        // **NEW: Handle available_to date**
        if (isset($data['available_to'])) {
            if (empty($data['available_to']) || $data['available_to'] === '') {
                $data['available_to'] = null;
            } else {
                try {
                    $data['available_to'] = Factory::getDate($data['available_to'])->format('Y-m-d');
                } catch (Exception $e) {
                    $data['available_to'] = null;
                }
            }
        }

        // **NEW: Validate date logic - available_to should be after available_from**
        if (!empty($data['available_from']) && !empty($data['available_to'])) {
            $fromDate = Factory::getDate($data['available_from']);
            $toDate = Factory::getDate($data['available_to']);
            
            if ($toDate < $fromDate) {
                $this->setError(Text::_('COM_ROOMSHARE_ERROR_AVAILABLE_TO_BEFORE_FROM'));
                return false;
            }
        }

        // **NEW: Handle multiple image uploads**
        $files = $input->files->get('jform', [], 'array');
        if (!empty($files['images']['name'][0])) {
            $imageResult = $this->handleMultipleImageUpload($files['images']);
            if ($imageResult['success']) {
                $data['images'] = json_encode($imageResult['paths']);
            } else {
                $this->setError($imageResult['error']);
                return false;
            }
        }

        return parent::save($data);
    }

    /**
     * Handle multiple image uploads for listings
     *
     * @param   array  $files  Files data from upload
     *
     * @return  array  Result with success status and paths or error
     */
    protected function handleMultipleImageUpload($files)
    {
        $uploadedPaths = [];
        $uploadDir = JPATH_ROOT . '/images/roomshare/listings';

        // Create upload directory if it doesn't exist
        if (!\Joomla\CMS\Filesystem\Folder::exists($uploadDir)) {
            if (!\Joomla\CMS\Filesystem\Folder::create($uploadDir)) {
                return ['success' => false, 'error' => Text::_('COM_ROOMSHARE_ERROR_CREATE_DIRECTORY')];
            }
        }

        // Handle multiple files
        $fileCount = count($files['name']);
        for ($i = 0; $i < $fileCount; $i++) {
            // Skip empty files
            if (empty($files['name'][$i]) || $files['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }

            // Validate file type
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            if (!in_array($files['type'][$i], $allowedTypes)) {
                return ['success' => false, 'error' => Text::_('COM_ROOMSHARE_ERROR_INVALID_IMAGE_TYPE')];
            }

            // Validate file size (5MB max per image)
            $maxSize = 5 * 1024 * 1024; // 5MB
            if ($files['size'][$i] > $maxSize) {
                return ['success' => false, 'error' => Text::_('COM_ROOMSHARE_ERROR_IMAGE_TOO_LARGE')];
            }

            // Generate unique filename
            $fileExt = \Joomla\CMS\Filesystem\File::getExt($files['name'][$i]);
            $fileName = uniqid('listing_') . '_' . $i . '.' . $fileExt;
            $filePath = $uploadDir . '/' . $fileName;

            // Move uploaded file
            if (!\Joomla\CMS\Filesystem\File::upload($files['tmp_name'][$i], $filePath)) {
                return ['success' => false, 'error' => Text::_('COM_ROOMSHARE_ERROR_MOVE_FILE')];
            }

            // Store relative path
            $uploadedPaths[] = 'images/roomshare/listings/' . $fileName;
        }

        if (empty($uploadedPaths)) {
            return ['success' => false, 'error' => Text::_('COM_ROOMSHARE_ERROR_NO_VALID_IMAGES')];
        }

        return ['success' => true, 'paths' => $uploadedPaths];
    }

    /**
     * Method to change the published state of one or more records.
     *
     * @param   array    $pks    A list of the primary keys to change.
     * @param   integer  $value  The value of the published state.
     *
     * @return  boolean  True on success.
     */
    public function publish(&$pks, $value = 1)
    {
        return parent::publish($pks, $value);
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
        // Delete associated images before deleting records
        foreach ($pks as $pk) {
            $item = $this->getItem($pk);
            if ($item && !empty($item->images)) {
                $images = json_decode($item->images, true);
                if (is_array($images)) {
                    foreach ($images as $imagePath) {
                        $fullPath = JPATH_ROOT . '/' . $imagePath;
                        if (\Joomla\CMS\Filesystem\File::exists($fullPath)) {
                            \Joomla\CMS\Filesystem\File::delete($fullPath);
                        }
                    }
                }
            }
        }

        return parent::delete($pks);
    }
}