<?php
// FILE: site/tmpl/listings/default.php
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

HTMLHelper::_('bootstrap.framework');
HTMLHelper::_('formbehavior.chosen', 'select');

// Get application for getting input values
$app = Joomla\CMS\Factory::getApplication();
$input = $app->getInput();

// Current filter values
$searchFilter = $input->getString('filter_search', '');
$locationFilter = $input->getString('filter_location', '');
$roomTypeFilter = $input->getString('filter_room_type', '');
$priceMinFilter = $input->getInt('filter_price_min', '');
$priceMaxFilter = $input->getInt('filter_price_max', '');
$dateFromFilter = $input->getString('filter_date_from', '');
$dateToFilter = $input->getString('filter_date_to', '');

// Get statistics
$stats = $this->getModel()->getStatistics();
?>

<div class="roomshare-listings">
    <!-- Hero Section -->
    <div class="hero-section bg-primary text-white py-5 mb-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold"><?php echo Text::_('COM_ROOMSHARE_FIND_YOUR_PERFECT_ROOM'); ?></h1>
                    <p class="lead"><?php echo Text::_('COM_ROOMSHARE_HERO_SUBTITLE'); ?></p>
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="stat-card">
                                <h3 class="h4 fw-bold"><?php echo $stats->total_listings; ?></h3>
                                <p class="mb-0"><?php echo Text::_('COM_ROOMSHARE_AVAILABLE_ROOMS'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <h3 class="h4 fw-bold">€<?php echo number_format($stats->average_price, 0); ?></h3>
                                <p class="mb-0"><?php echo Text::_('COM_ROOMSHARE_AVERAGE_PRICE'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <h3 class="h4 fw-bold"><?php echo $stats->locations_count; ?></h3>
                                <p class="mb-0"><?php echo Text::_('COM_ROOMSHARE_LOCATIONS'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Search & Filter Section -->
        <div class="search-filters bg-light p-4 rounded-3 mb-4">
            <form action="<?php echo Route::_('index.php?option=com_roomshare&view=listings'); ?>" method="post" id="adminForm">
                
                <div class="row g-3">
                    <!-- Search -->
                    <div class="col-lg-4">
                        <label for="filter_search" class="form-label fw-semibold">
                            <i class="fas fa-search me-1"></i>
                            <?php echo Text::_('COM_ROOMSHARE_SEARCH'); ?>
                        </label>
                        <input type="text" class="form-control" id="filter_search" name="filter_search" 
                               value="<?php echo $this->escape($searchFilter); ?>" 
                               placeholder="<?php echo Text::_('COM_ROOMSHARE_SEARCH_PLACEHOLDER'); ?>">
                    </div>

                    <!-- Location -->
                    <div class="col-lg-2">
                        <label for="filter_location" class="form-label fw-semibold">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            <?php echo Text::_('COM_ROOMSHARE_LOCATION'); ?>
                        </label>
                        <select class="form-select" id="filter_location" name="filter_location">
                            <option value=""><?php echo Text::_('COM_ROOMSHARE_ALL_LOCATIONS'); ?></option>
                            <?php foreach ($this->locations as $location): ?>
                                <option value="<?php echo $this->escape($location); ?>" 
                                        <?php echo ($locationFilter === $location) ? 'selected' : ''; ?>>
                                    <?php echo $this->escape($location); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Room Type -->
                    <div class="col-lg-2">
                        <label for="filter_room_type" class="form-label fw-semibold">
                            <i class="fas fa-bed me-1"></i>
                            <?php echo Text::_('COM_ROOMSHARE_ROOM_TYPE'); ?>
                        </label>
                        <select class="form-select" id="filter_room_type" name="filter_room_type">
                            <option value=""><?php echo Text::_('COM_ROOMSHARE_ALL_ROOM_TYPES'); ?></option>
                            <?php foreach ($this->roomTypes as $value => $label): ?>
                                <option value="<?php echo $value; ?>" 
                                        <?php echo ($roomTypeFilter === $value) ? 'selected' : ''; ?>>
                                    <?php echo $label; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div class="col-lg-2">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-euro-sign me-1"></i>
                            <?php echo Text::_('COM_ROOMSHARE_PRICE_RANGE'); ?>
                        </label>
                        <div class="row g-1">
                            <div class="col-6">
                                <input type="number" class="form-control form-control-sm" name="filter_price_min" 
                                       value="<?php echo $priceMinFilter; ?>" placeholder="Min">
                            </div>
                            <div class="col-6">
                                <input type="number" class="form-control form-control-sm" name="filter_price_max" 
                                       value="<?php echo $priceMaxFilter; ?>" placeholder="Max">
                            </div>
                        </div>
                    </div>

                    <!-- Date Range -->
                    <div class="col-lg-2">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-calendar me-1"></i>
                            <?php echo Text::_('COM_ROOMSHARE_DATES'); ?>
                        </label>
                        <div class="row g-1">
                            <div class="col-6">
                                <input type="date" class="form-control form-control-sm" name="filter_date_from" 
                                       value="<?php echo $dateFromFilter; ?>">
                            </div>
                            <div class="col-6">
                                <input type="date" class="form-control form-control-sm" name="filter_date_to" 
                                       value="<?php echo $dateToFilter; ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search me-1"></i>
                            <?php echo Text::_('COM_ROOMSHARE_SEARCH_BUTTON'); ?>
                        </button>
                        <a href="<?php echo Route::_('index.php?option=com_roomshare&view=listings'); ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-undo me-1"></i>
                            <?php echo Text::_('COM_ROOMSHARE_CLEAR_FILTERS'); ?>
                        </a>
                    </div>
                </div>

                <input type="hidden" name="task" value="">
                <?php echo HTMLHelper::_('form.token'); ?>
            </form>
        </div>

        <!-- Results Section -->
        <div class="results-section">
            <?php if (empty($this->items)): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-info-circle fa-3x mb-3 text-muted"></i>
                    <h4><?php echo Text::_('COM_ROOMSHARE_NO_LISTINGS_FOUND'); ?></h4>
                    <p class="mb-0"><?php echo Text::_('COM_ROOMSHARE_NO_LISTINGS_DESCRIPTION'); ?></p>
                </div>
            <?php else: ?>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="h5 mb-0">
                        <?php echo Text::sprintf('COM_ROOMSHARE_LISTINGS_COUNT', count($this->items)); ?>
                    </h3>
                    <div class="view-toggle">
                        <button type="button" class="btn btn-sm btn-outline-secondary active" id="grid-view">
                            <i class="fas fa-th-large"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="list-view">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>

                <!-- Listings Grid -->
                <div class="row" id="listings-container">
                    <?php foreach ($this->items as $item): ?>
                        <div class="col-lg-4 col-md-6 mb-4 listing-card">
                            <div class="card h-100 shadow-sm">
                                <!-- Listing Image -->
                                <div class="card-img-top position-relative">
                                    <img src="<?php echo Uri::root(); ?>media/com_roomshare/images/room-placeholder.jpg" 
                                         class="img-fluid" alt="<?php echo $this->escape($item->title); ?>" 
                                         style="height: 200px; object-fit: cover;">
                                    
                                    <!-- Price Badge -->
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-primary fs-6">€<?php echo number_format($item->price); ?>/μήνα</span>
                                    </div>

                                    <!-- Room Type Badge -->
                                    <div class="position-absolute bottom-0 start-0 m-2">
                                        <span class="badge bg-dark">
                                            <?php echo Text::_('COM_ROOMSHARE_ROOM_TYPE_' . strtoupper($item->room_type)); ?>
                                        </span>
                                    </div>
                                </div>

                                <!-- Card Body -->
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">
                                        <a href="<?php echo Route::_('index.php?option=com_roomshare&view=listing&id=' . $item->id); ?>" 
                                           class="text-decoration-none">
                                            <?php echo $this->escape($item->title); ?>
                                        </a>
                                    </h5>
                                    
                                    <p class="text-muted mb-2">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        <?php echo $this->escape($item->location); ?>
                                    </p>

                                    <p class="card-text flex-grow-1">
                                        <?php echo HTMLHelper::_('string.truncate', strip_tags($item->description), 120); ?>
                                    </p>

                                    <!-- Availability -->
                                    <div class="mb-3">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?php echo Text::_('COM_ROOMSHARE_AVAILABLE_FROM'); ?>: 
                                            <?php echo HTMLHelper::_('date', $item->available_from, Text::_('DATE_FORMAT_LC4')); ?>
                                            <?php if ($item->available_to): ?>
                                                - <?php echo HTMLHelper::_('date', $item->available_to, Text::_('DATE_FORMAT_LC4')); ?>
                                            <?php endif; ?>
                                        </small>
                                    </div>

                                    <!-- Member Info -->
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="member-info">
                                            <small class="text-muted">
                                                <i class="fas fa-user me-1"></i>
                                                <?php echo $this->escape($item->member_name); ?>
                                            </small>
                                        </div>
                                        <a href="<?php echo Route::_('index.php?option=com_roomshare&view=listing&id=' . $item->id); ?>" 
                                           class="btn btn-primary btn-sm">
                                            <?php echo Text::_('COM_ROOMSHARE_VIEW_DETAILS'); ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php echo $this->pagination->getListFooter(); ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Custom CSS -->
<style>
.hero-section {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
}

.stat-card {
    text-align: center;
    padding: 1rem;
}

.listing-card .card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.listing-card .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.search-filters {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: 1px solid #dee2e6;
}

.view-toggle .btn {
    border-radius: 0;
}

.view-toggle .btn:first-child {
    border-top-left-radius: 0.375rem;
    border-bottom-left-radius: 0.375rem;
}

.view-toggle .btn:last-child {
    border-top-right-radius: 0.375rem;
    border-bottom-right-radius: 0.375rem;
}

@media (max-width: 768px) {
    .hero-section .display-4 {
        font-size: 2rem;
    }
    
    .stat-card h3 {
        font-size: 1.5rem;
    }
}
</style>

<!-- JavaScript for View Toggle -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const gridView = document.getElementById('grid-view');
    const listView = document.getElementById('list-view');
    const container = document.getElementById('listings-container');

    gridView.addEventListener('click', function() {
        container.className = 'row';
        document.querySelectorAll('.listing-card').forEach(card => {
            card.className = 'col-lg-4 col-md-6 mb-4 listing-card';
        });
        gridView.classList.add('active');
        listView.classList.remove('active');
    });

    listView.addEventListener('click', function() {
        container.className = 'row';
        document.querySelectorAll('.listing-card').forEach(card => {
            card.className = 'col-12 mb-3 listing-card';
        });
        listView.classList.add('active');
        gridView.classList.remove('active');
    });
});
</script>