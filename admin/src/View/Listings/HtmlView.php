<?php
namespace Joomla\Component\Roomshare\Administrator\View\Listings;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Helper\ContentHelper;

/**
 * View class for a list of listings.
 */
class HtmlView extends BaseHtmlView
{
    /**
     * An array of items
     *
     * @var  array
     */
    protected $items;

    /**
     * The pagination object
     *
     * @var  \Joomla\CMS\Pagination\Pagination
     */
    protected $pagination;

    /**
     * The model state
     *
     * @var  \Joomla\CMS\Object\CMSObject
     */
    protected $state;

    /**
     * Display the view
     *
     * @param   string  $tpl  The name of the template file to parse
     *
     * @return  void
     */
    public function display($tpl = null)
    {
        $this->items = $this->get('Items');
        $this->pagination = $this->get('Pagination');
        $this->state = $this->get('State');

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        $this->addToolbar();

        parent::display($tpl);
    }

    /**
     * Add the page title and toolbar.
     *
     * @return  void
     */
    protected function addToolbar()
    {
        $canDo = ContentHelper::getActions('com_roomshare');

        ToolbarHelper::title(Text::_('COM_ROOMSHARE_LISTINGS_TITLE'), 'home');

        if ($canDo->get('core.create')) {
            // FIXED: Correct task for new listing
            ToolbarHelper::addNew('listing.add');
        }

        if ($canDo->get('core.edit')) {
            // FIXED: Correct task for edit listing  
            ToolbarHelper::editList('listing.edit');
        }

        if ($canDo->get('core.edit.state')) {
            ToolbarHelper::publish('listings.publish', 'JTOOLBAR_PUBLISH', true);
            ToolbarHelper::unpublish('listings.unpublish', 'JTOOLBAR_UNPUBLISH', true);
            ToolbarHelper::checkin('listings.checkin');
        }

        if ($canDo->get('core.delete')) {
            ToolbarHelper::deleteList('JGLOBAL_CONFIRM_DELETE', 'listings.delete', 'JTOOLBAR_DELETE');
        }

        ToolbarHelper::preferences('com_roomshare');
    }
}