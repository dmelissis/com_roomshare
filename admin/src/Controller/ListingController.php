<?php
namespace Joomla\Component\Roomshare\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\FormController;

/**
 * Controller for a single listing
 */
class ListingController extends FormController
{
    /**
     * The prefix to use with controller messages.
     *
     * @var    string
     */
    protected $text_prefix = 'COM_ROOMSHARE_LISTING';

    /**
     * Method to get a model object, loading it if required.
     *
     * @param   string  $name    The model name. Optional.
     * @param   string  $prefix  The class prefix. Optional.
     * @param   array   $config  Configuration array for model. Optional.
     *
     * @return  \Joomla\CMS\MVC\Model\BaseDatabaseModel
     */
    public function getModel($name = 'Listing', $prefix = 'Administrator', $config = array('ignore_request' => true))
    {
        return parent::getModel($name, $prefix, $config);
    }

    /**
     * Method to run batch operations.
     *
     * @param   object  $model  The model.
     *
     * @return  boolean  True if successful, false otherwise and the error is set.
     */
    public function batch($model = null)
    {
        $this->checkToken();

        $model = $this->getModel('Listing', 'Administrator', array());

        // Preset the redirect
        $this->setRedirect('index.php?option=com_roomshare&view=listings');

        return parent::batch($model);
    }
}