<?php
namespace Joomla\Component\Roomshare\Administrator\View\Listing;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ContentHelper;

/**
 * View to edit a listing.
 */
class HtmlView extends BaseHtmlView
{
    /**
     * The Form object
     *
     * @var    \Joomla\CMS\Form\Form
     */
    protected $form;

    /**
     * The active item
     *
     * @var    object
     */
    protected $item;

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
        $this->form = $this->get('Form');
        $this->item = $this->get('Item');
        $this->state = $this->get('State');

        // Check for errors
        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        // Add the toolbar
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
        Factory::getApplication()->getInput()->set('hidemainmenu', true);

        $user = $this->getCurrentUser();
        $isNew = ($this->item->id == 0);
        $canDo = ContentHelper::getActions('com_roomshare', 'listing', $this->item->id);

        // Set page title
        if ($isNew) {
            ToolbarHelper::title(Text::_('COM_ROOMSHARE_LISTING_NEW'), 'plus listing');
        } else {
            ToolbarHelper::title(Text::_('COM_ROOMSHARE_LISTING_EDIT'), 'pencil-alt listing');
        }

        // Build the actions for new and existing records.
        if ($isNew) {
            // For new records, check the create permission.
            if ($canDo->get('core.create')) {
                ToolbarHelper::apply('listing.apply');
                ToolbarHelper::save('listing.save');
                ToolbarHelper::save2new('listing.save2new');
            }

            ToolbarHelper::cancel('listing.cancel');
        } else {
            // Since it's an existing record, check the edit permission, or fall back to edit own if the owner.
            $itemEditable = $canDo->get('core.edit') || ($canDo->get('core.edit.own') && $this->item->created_by == $user->id);

            if ($itemEditable) {
                ToolbarHelper::apply('listing.apply');
                ToolbarHelper::save('listing.save');

                if ($canDo->get('core.create')) {
                    ToolbarHelper::save2new('listing.save2new');
                }
            }

            // Fixed: Use isClient() instead of isSite() which doesn't exist
            $app = Factory::getApplication();
            $saveGroup = $app->isClient('site') ? 32 : 64;

            if ($canDo->get('core.create')) {
                ToolbarHelper::save2copy('listing.save2copy');
            }

            ToolbarHelper::cancel('listing.cancel', 'JTOOLBAR_CLOSE');
        }

        ToolbarHelper::divider();
        ToolbarHelper::help('COM_ROOMSHARE_LISTING_HELP');
    }
}