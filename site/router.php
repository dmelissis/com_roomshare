<?php
// Enhanced router.php with proper SEF URL support
defined('_JEXEC') or die;

use Joomla\CMS\Component\Router\RouterViewConfiguration;
use Joomla\CMS\Component\Router\RouterView;
use Joomla\CMS\Component\Router\Rules\StandardRules;
use Joomla\CMS\Component\Router\Rules\NomenuRules;
use Joomla\CMS\Component\Router\Rules\MenuRules;
use Joomla\CMS\Factory;
use Joomla\Database\ParameterType;

/**
 * Enhanced Routing class for com_roomshare with SEF URLs
 */
class RoomshareRouter extends RouterView
{
    protected $noIDs = false;

    /**
     * The constructor
     */
    public function __construct($app = null, $menu = null)
    {
        // Main listings view
        $listings = new RouterViewConfiguration('listings');
        $listings->setKey('id');
        $this->registerView($listings);

        // Single listing view with parent relationship
        $listing = new RouterViewConfiguration('listing');
        $listing->setKey('id')
                ->setParent($listings)
                ->setNestable(true);
        $this->registerView($listing);

        parent::__construct($app, $menu);

        $this->attachRule(new MenuRules($this));
        $this->attachRule(new StandardRules($this));
        $this->attachRule(new NomenuRules($this));
    }

    /**
     * Method to get the segment(s) for a listing
     */
    public function getListingSegment($id, $query)
    {
        // Get the listing title for SEF URL
        if ($title = $this->getListingTitle($id)) {
            return [
                $id => $this->stringURLSafe($title)
            ];
        }
        
        return [(int) $id => $id];
    }

    /**
     * Method to get the ID for a listing segment
     */
    public function getListingId($segment, $query)
    {
        // Try to extract ID from SEF segment
        if (preg_match('/^(\d+)-/', $segment, $matches)) {
            return (int) $matches[1];
        }
        
        // Fallback: search by alias/title
        if ($id = $this->getListingIdByAlias($segment)) {
            return $id;
        }
        
        return (int) $segment;
    }

    /**
     * Get listing title for SEF URL
     */
    protected function getListingTitle($id)
    {
        $db = Factory::getDbo();
        $query = $db->getQuery(true)
            ->select($db->quoteName('title'))
            ->from($db->quoteName('#__roomshare_listings'))
            ->where($db->quoteName('id') . ' = :id')
            ->bind(':id', $id, ParameterType::INTEGER);

        $db->setQuery($query);
        
        try {
            return $db->loadResult();
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Get listing ID by alias/title
     */
    protected function getListingIdByAlias($alias)
    {
        $db = Factory::getDbo();
        
        // Create a URL-safe version to match against
        $urlSafeAlias = $this->stringURLSafe($alias);
        
        $query = $db->getQuery(true)
            ->select($db->quoteName('id'))
            ->from($db->quoteName('#__roomshare_listings'))
            ->where('REPLACE(REPLACE(REPLACE(LOWER(' . $db->quoteName('title') . '), " ", "-"), "_", "-"), "--", "-") = :alias')
            ->bind(':alias', $urlSafeAlias, ParameterType::STRING);

        $db->setQuery($query);
        
        try {
            return (int) $db->loadResult();
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Method to create a URL safe string
     */
    protected function stringURLSafe($string)
    {
        // Remove Greek accents and convert to Latin
        $string = $this->transliterateGreek($string);
        
        // Standard URL safe conversion
        $string = \Joomla\CMS\Filter\OutputFilter::stringURLSafe($string);
        
        return $string;
    }

    /**
     * Transliterate Greek characters to Latin
     */
    protected function transliterateGreek($string)
    {
        $greek = [
            'α' => 'a', 'β' => 'v', 'γ' => 'g', 'δ' => 'd', 'ε' => 'e', 'ζ' => 'z',
            'η' => 'i', 'θ' => 'th', 'ι' => 'i', 'κ' => 'k', 'λ' => 'l', 'μ' => 'm',
            'ν' => 'n', 'ξ' => 'ks', 'ο' => 'o', 'π' => 'p', 'ρ' => 'r', 'σ' => 's',
            'ς' => 's', 'τ' => 't', 'υ' => 'y', 'φ' => 'f', 'χ' => 'ch', 'ψ' => 'ps',
            'ω' => 'o', 'ά' => 'a', 'έ' => 'e', 'ή' => 'i', 'ί' => 'i', 'ό' => 'o',
            'ύ' => 'y', 'ώ' => 'o', 'ΐ' => 'i', 'ΰ' => 'y',
            'Α' => 'A', 'Β' => 'V', 'Γ' => 'G', 'Δ' => 'D', 'Ε' => 'E', 'Ζ' => 'Z',
            'Η' => 'I', 'Θ' => 'TH', 'Ι' => 'I', 'Κ' => 'K', 'Λ' => 'L', 'Μ' => 'M',
            'Ν' => 'N', 'Ξ' => 'KS', 'Ο' => 'O', 'Π' => 'P', 'Ρ' => 'R', 'Σ' => 'S',
            'Τ' => 'T', 'Υ' => 'Y', 'Φ' => 'F', 'Χ' => 'CH', 'Ψ' => 'PS', 'Ω' => 'O',
            'Ά' => 'A', 'Έ' => 'E', 'Ή' => 'I', 'Ί' => 'I', 'Ό' => 'O', 'Ύ' => 'Y', 'Ώ' => 'O'
        ];

        return strtr($string, $greek);
    }
}

/**
 * Router factory function
 */
function RoomshareRouterBuildRoute($app, $menu)
{
    return new RoomshareRouter($app, $menu);
}

/**
 * Router parse function for parsing URLs
 */
function RoomshareRouterParseRoute($router, $uri)
{
    return $router->parse($uri);
}