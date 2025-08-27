<?php
defined('_JEXEC') or die;

use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\MVC\Factory\MVCFactory;
use Joomla\Component\Roomshare\Administrator\Extension\RoomShareComponent;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

return new class implements ServiceProviderInterface
{
    public function register(Container $container)
    {
        $container->set(
            ComponentInterface::class,
            function (Container $container) {
                $component = new RoomShareComponent($container->get('dispatcher'));
                $component->setMVCFactory(new MVCFactory('\\Joomla\\Component\\Roomshare'));
                
                return $component;
            }
        );
    }
};