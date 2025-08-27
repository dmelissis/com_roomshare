<?php
namespace Joomla\Component\Roomshare\Administrator\View\Member;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ContentHelper;

/**
 * View to edit a member.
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
     * Available users for selection
     *
     * @var    array
     */
    protected $availableUsers;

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

        // Get available users for new members
        if (empty($this->item->id)) {
            $model = $this->getModel();
            $this->availableUsers = $model->getAvailableUsers();
        }

        // Check for errors
        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        // **CRITICAL: Add the toolbar**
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
        // **FIXED: Hide main menu in edit mode**
        Factory::getApplication()->getInput()->set('hidemainmenu', true);

        $user = $this->getCurrentUser();
        $isNew = ($this->item->id == 0);
        $canDo = ContentHelper::getActions('com_roomshare', 'member', $this->item->id);

        // **FIXED: Set page title properly**
        if ($isNew) {
            ToolbarHelper::title(
                Text::_('COM_ROOMSHARE_MEMBER_NEW'), 
                'fas fa-user-plus'
            );
        } else {
            ToolbarHelper::title(
                Text::sprintf('COM_ROOMSHARE_MEMBER_EDIT', $this->item->full_name), 
                'fas fa-user-edit'
            );
        }

        // **FIXED: Build proper toolbar for new and existing records**
        if ($isNew) {
            // For new records, check the create permission
            if ($canDo->get('core.create')) {
                ToolbarHelper::apply('member.apply', 'JTOOLBAR_APPLY');
                ToolbarHelper::save('member.save', 'JTOOLBAR_SAVE');
                ToolbarHelper::save2new('member.save2new', 'JTOOLBAR_SAVE_AND_NEW');
            }

            ToolbarHelper::cancel('member.cancel', 'JTOOLBAR_CANCEL');
        } else {
            // Since it's an existing record, check the edit permission
            $itemEditable = $canDo->get('core.edit') || 
                          ($canDo->get('core.edit.own') && $this->item->user_id == $user->id);

            if ($itemEditable) {
                ToolbarHelper::apply('member.apply', 'JTOOLBAR_APPLY');
                ToolbarHelper::save('member.save', 'JTOOLBAR_SAVE');

                if ($canDo->get('core.create')) {
                    ToolbarHelper::save2new('member.save2new', 'JTOOLBAR_SAVE_AND_NEW');
                }
            }

            if ($canDo->get('core.create')) {
                ToolbarHelper::save2copy('member.save2copy', 'JTOOLBAR_SAVE_AS_COPY');
            }

            // **FIXED: Custom verification toggle button**
            if ($canDo->get('core.edit.state')) {
                ToolbarHelper::divider();
                
                $verificationText = $this->item->verified ? 
                    Text::_('COM_ROOMSHARE_REMOVE_VERIFICATION') : 
                    Text::_('COM_ROOMSHARE_VERIFY_MEMBER');
                    
                $verificationIcon = $this->item->verified ? 'fas fa-user-times' : 'fas fa-user-check';
                
                ToolbarHelper::custom(
                    'member.toggleVerification', 
                    $verificationIcon, 
                    '', 
                    $verificationText, 
                    false
                );
            }

            ToolbarHelper::cancel('member.cancel', 'JTOOLBAR_CLOSE');
        }

        ToolbarHelper::divider();
        ToolbarHelper::help('COM_ROOMSHARE_MEMBER_HELP');
    }
}