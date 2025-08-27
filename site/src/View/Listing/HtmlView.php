<?php

/// =============================================================================
namespace Joomla\Component\Roomshare\Site\View\Listing;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Helper\ContentHelper;

/**
 * View class for single listing (site)
 */
class HtmlView extends BaseHtmlView
{
    /**
     * The listing item
     *
     * @var    object
     */
    protected $item;

    /**
     * Component parameters
     *
     * @var    \Joomla\Registry\Registry
     */
    protected $params;

    /**
     * The model state
     *
     * @var    \Joomla\CMS\Object\CMSObject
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
        $app = Factory::getApplication();
        
        // Get data from the model
        $this->item = $this->get('Item');
        $this->state = $this->get('State');
        $this->params = $app->getParams();

        // Check for errors
        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        // Check if listing exists and is published
        if (!$this->item || $this->item->status != 1) {
            throw new \Exception(Text::_('COM_ROOMSHARE_ERROR_LISTING_NOT_FOUND'), 404);
        }

        // Set page title
        $title = $this->item->title;
        $app->getDocument()->setTitle($title);

        // Set meta description
        $description = strip_tags($this->item->description);
        if (strlen($description) > 150) {
            $description = substr($description, 0, 150) . '...';
        }
        $app->getDocument()->setDescription($description);

        // Add Open Graph meta tags for social sharing
        $this->addOpenGraphTags();

        // Display the template
        parent::display($tpl);
    }

    /**
     * Add Open Graph meta tags for social sharing
     */
    protected function addOpenGraphTags()
    {
        $document = Factory::getApplication()->getDocument();
        
        // Basic OG tags
        $document->addCustomTag('<meta property="og:title" content="' . htmlspecialchars($this->item->title) . '" />');
        $document->addCustomTag('<meta property="og:type" content="website" />');
        $document->addCustomTag('<meta property="og:url" content="' . htmlspecialchars(\Joomla\CMS\Uri\Uri::current()) . '" />');
        
        $description = strip_tags($this->item->description);
        if (strlen($description) > 200) {
            $description = substr($description, 0, 200) . '...';
        }
        $document->addCustomTag('<meta property="og:description" content="' . htmlspecialchars($description) . '" />');
        
        // Add price and location info
        $document->addCustomTag('<meta property="og:site_name" content="RoomShare" />');
        $document->addCustomTag('<meta name="twitter:card" content="summary_large_image" />');
    }
}