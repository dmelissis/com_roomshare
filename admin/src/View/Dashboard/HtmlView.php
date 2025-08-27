<?php
namespace Joomla\Component\Roomshare\Administrator\View\Dashboard;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;

/**
 * View class for the RoomShare dashboard.
 */
class HtmlView extends BaseHtmlView
{
    /**
     * The model state
     *
     * @var    \Joomla\CMS\Object\CMSObject
     */
    protected $state;

    /**
     * Dashboard statistics
     *
     * @var    array
     */
    protected $statistics;

    /**
     * Recent listings
     *
     * @var    array
     */
    protected $recentListings;

    /**
     * Recent members
     *
     * @var    array
     */
    protected $recentMembers;

    /**
     * Listings by status for charts
     *
     * @var    array
     */
    protected $listingsByStatus;

    /**
     * Display the view
     *
     * @param   string  $tpl  The name of the template file to parse
     *
     * @return  void
     */
    public function display($tpl = null)
    {
        // Get data from the model
        $model = $this->getModel();
        $this->statistics = $model->getStatistics();
        $this->recentListings = $model->getRecentListings();
        $this->recentMembers = $model->getRecentMembers();
        $this->listingsByStatus = $model->getListingsByStatus();
        $this->state = $model->getState();

        // Check for errors
        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        // Add submenu
        \Joomla\Component\Roomshare\Administrator\Helper\RoomshareHelper::addSubmenu('dashboard');

        // Set the toolbar
        $this->addToolbar();

        // Display the template
        parent::display($tpl);
    }

    /**
     * Add the page title and toolbar.
     *
     * @return  void
     */
    protected function addToolbar()
    {
        // Set page title
        ToolbarHelper::title(Text::_('COM_ROOMSHARE_DASHBOARD'), 'home-2');

        // Add toolbar buttons
        ToolbarHelper::preferences('com_roomshare');
        ToolbarHelper::help('COM_ROOMSHARE_DASHBOARD_HELP');
    }
}