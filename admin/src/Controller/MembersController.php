<?php
namespace Joomla\Component\Roomshare\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\AdminController;

/**
 * Members list controller class.
 */
class MembersController extends AdminController
{
    /**
     * Method to get a model object, loading it if required.
     *
     * @param   string  $name    The model name. Optional.
     * @param   string  $prefix  The class prefix. Optional.
     * @param   array   $config  Configuration array for model. Optional.
     *
     * @return  \Joomla\CMS\MVC\Model\BaseDatabaseModel|boolean  Model object on success; otherwise false on failure.
     */
    public function getModel($name = 'Member', $prefix = 'Administrator', $config = ['ignore_request' => true])
    {
        return parent::getModel($name, $prefix, $config);
    }

    /**
     * Method to save the submitted ordering values for records via AJAX.
     *
     * @return  void
     */
    public function saveOrderAjax()
    {
        // Get the input
        $input = $this->app->getInput();
        $pks   = $input->post->get('cid', [], 'array');
        $order = $input->post->get('order', [], 'array');

        // Sanitize the input
        \Joomla\Utilities\ArrayHelper::toInteger($pks);
        \Joomla\Utilities\ArrayHelper::toInteger($order);

        // Get the model
        $model = $this->getModel();

        // Save the ordering
        $return = $model->saveorder($pks, $order);

        if ($return) {
            echo "1";
        }

        // Close the application
        $this->app->close();
    }

    /**
     * Method to toggle the verification status of a list of members.
     *
     * @return  void
     */
    public function verify()
    {
        // Check for request forgeries
        $this->checkToken();

        $ids = $this->input->get('cid', [], 'array');
        
        if (empty($ids)) {
            $this->app->enqueueMessage(\Joomla\CMS\Language\Text::_('COM_ROOMSHARE_NO_MEMBERS_SELECTED'), 'warning');
        } else {
            // Get the model
            $model = $this->getModel();
            
            // Verify the members
            if ($model->verify($ids, 1)) {
                $this->app->enqueueMessage(\Joomla\CMS\Language\Text::plural('COM_ROOMSHARE_N_MEMBERS_VERIFIED', count($ids)), 'success');
            } else {
                $this->app->enqueueMessage($model->getError(), 'error');
            }
        }

        $this->setRedirect('index.php?option=com_roomshare&view=members');
    }

    /**
     * Method to remove verification from a list of members.
     *
     * @return  void
     */
    public function unverify()
    {
        // Check for request forgeries
        $this->checkToken();

        $ids = $this->input->get('cid', [], 'array');
        
        if (empty($ids)) {
            $this->app->enqueueMessage(\Joomla\CMS\Language\Text::_('COM_ROOMSHARE_NO_MEMBERS_SELECTED'), 'warning');
        } else {
            // Get the model
            $model = $this->getModel();
            
            // Unverify the members
            if ($model->verify($ids, 0)) {
                $this->app->enqueueMessage(\Joomla\CMS\Language\Text::plural('COM_ROOMSHARE_N_MEMBERS_UNVERIFIED', count($ids)), 'success');
            } else {
                $this->app->enqueueMessage($model->getError(), 'error');
            }
        }

        $this->setRedirect('index.php?option=com_roomshare&view=members');
    }
}