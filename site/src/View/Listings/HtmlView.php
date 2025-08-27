<?php

// FILE 1: site/src/View/Listings/HtmlView.php
// =============================================================================
namespace Joomla\Component\Roomshare\Site\View\Listings;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Helper\ContentHelper;

/**
 * View class for listing all roomshare listings (site)
 */
class HtmlView extends BaseHtmlView
{
    /**
     * An array of items
     *
     * @var    array
     */
    protected $items;

    /**
     * The pagination object
     *
     * @var    \Joomla\CMS\Pagination\Pagination
     */
    protected $pagination;

    /**
     * The model state
     *
     * @var    \Joomla\CMS\Object\CMSObject
     */
    protected $state;

    /**
     * Component parameters
     *
     * @var    \Joomla\Registry\Registry
     */
    protected $params;

    /**
     * Search form
     */
    protected $searchForm;

    /**
     * Available locations for filter
     */
    protected $locations;

    /**
     * Room types for filter
     */
    protected $roomTypes;

    /**
     * Display the view
     *
     * @param   string  $tpl  The name of the template file to parse
     *
     * @return  void
     */
    public function display($tpl = null)
    {
        $app = Factory::getApplication();
        
        // Get data from the model
        $this->items = $this->get('Items');
        $this->pagination = $this->get('Pagination');
        $this->state = $this->get('State');
        $this->params = $app->getParams();

        // Get search filters
        $model = $this->getModel();
        $this->locations = $model->getAvailableLocations();
        $this->roomTypes = $model->getRoomTypes();

        // Check for errors
        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        // Set page title
        $title = $this->params->get('page_title', Text::_('COM_ROOMSHARE_LISTINGS_TITLE'));
        $app->getDocument()->setTitle($title);

        // Set meta description
        $description = $this->params->get('menu-meta_description');
        if ($description) {
            $app->getDocument()->setDescription($description);
        }

        // Display the template
        parent::display($tpl);
    }
}