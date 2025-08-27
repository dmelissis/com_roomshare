<?php
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;

// Load Bootstrap
HTMLHelper::_('bootstrap.framework');

// Try to load admin CSS if exists, otherwise skip
try {
    $wa = $this->document->getWebAssetManager();
    if ($wa->assetExists('style', 'com_roomshare.admin')) {
        $wa->useStyle('com_roomshare.admin');
    }
} catch (Exception $e) {
    // CSS not found, continue without it
}
?>

<div class="roomshare-dashboard">
    <style>
    .roomshare-dashboard .card { 
        border-radius: 10px; 
        box-shadow: 0 2px 10px rgba(0,0,0,0.08); 
        transition: all 0.3s ease; 
    }
    .roomshare-dashboard .card:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 4px 20px rgba(0,0,0,0.12); 
    }
    .roomshare-dashboard .card.bg-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
        border: none;
        box-shadow: 0 4px 20px rgba(0, 123, 255, 0.3);
    }
    .roomshare-dashboard .card.border-success { border-left: 4px solid #28a745 !important; }
    .roomshare-dashboard .card.border-warning { border-left: 4px solid #ffc107 !important; }
    .roomshare-dashboard .card.border-info { border-left: 4px solid #17a2b8 !important; }
    .roomshare-dashboard .card.border-secondary { border-left: 4px solid #6c757d !important; }
    </style>
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h2 class="card-title mb-1">
                                <i class="fas fa-home me-2"></i>
                                <?php echo Text::_('COM_ROOMSHARE_DASHBOARD_WELCOME'); ?>
                            </h2>
                            <p class="card-text mb-0">
                                <?php echo Text::_('COM_ROOMSHARE_DASHBOARD_SUBTITLE'); ?>
                            </p>
                        </div>
                        <div class="col-auto">
                            <div class="text-center">
                                <div class="display-6 fw-bold"><?php echo $this->statistics['total_listings']; ?></div>
                                <small><?php echo Text::_('COM_ROOMSHARE_TOTAL_LISTINGS'); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <!-- Available Listings -->
        <div class="col-md-3 mb-3">
            <div class="card border-success">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title text-success mb-0"><?php echo $this->statistics['available_listings']; ?></h5>
                            <small class="text-muted"><?php echo Text::_('COM_ROOMSHARE_AVAILABLE_LISTINGS'); ?></small>
                        </div>
                        <div class="text-success">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Listings -->
        <div class="col-md-3 mb-3">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title text-warning mb-0"><?php echo $this->statistics['pending_listings']; ?></h5>
                            <small class="text-muted"><?php echo Text::_('COM_ROOMSHARE_PENDING_LISTINGS'); ?></small>
                        </div>
                        <div class="text-warning">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rented Listings -->
        <div class="col-md-3 mb-3">
            <div class="card border-info">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title text-info mb-0"><?php echo $this->statistics['rented_listings']; ?></h5>
                            <small class="text-muted"><?php echo Text::_('COM_ROOMSHARE_RENTED_LISTINGS'); ?></small>
                        </div>
                        <div class="text-info">
                            <i class="fas fa-key fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Members -->
        <div class="col-md-3 mb-3">
            <div class="card border-secondary">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title text-secondary mb-0"><?php echo $this->statistics['total_members']; ?></h5>
                            <small class="text-muted"><?php echo Text::_('COM_ROOMSHARE_TOTAL_MEMBERS'); ?></small>
                        </div>
                        <div class="text-secondary">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <!-- Recent Listings -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>
                        <?php echo Text::_('COM_ROOMSHARE_RECENT_LISTINGS'); ?>
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($this->recentListings)) : ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-sm">
                                <thead>
                                    <tr>
                                        <th><?php echo Text::_('COM_ROOMSHARE_TITLE'); ?></th>
                                        <th><?php echo Text::_('COM_ROOMSHARE_LOCATION'); ?></th>
                                        <th><?php echo Text::_('COM_ROOMSHARE_PRICE'); ?></th>
                                        <th><?php echo Text::_('COM_ROOMSHARE_STATUS'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($this->recentListings as $listing) : ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($listing->title); ?></strong>
                                            </td>
                                            <td>
                                                <small class="text-muted"><?php echo htmlspecialchars($listing->location); ?></small>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">€<?php echo number_format($listing->price, 0); ?></span>
                                            </td>
                                            <td>
                                                <?php
                                                $statusClass = match($listing->status) {
                                                    'available' => 'success',
                                                    'pending' => 'warning',
                                                    'rented' => 'info',
                                                    default => 'secondary'
                                                };
                                                ?>
                                                <span class="badge bg-<?php echo $statusClass; ?>">
                                                    <?php echo Text::_('COM_ROOMSHARE_STATUS_' . strtoupper($listing->status)); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else : ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p><?php echo Text::_('COM_ROOMSHARE_NO_LISTINGS_YET'); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Members -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-plus me-2"></i>
                        <?php echo Text::_('COM_ROOMSHARE_RECENT_MEMBERS'); ?>
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($this->recentMembers)) : ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-sm">
                                <thead>
                                    <tr>
                                        <th><?php echo Text::_('COM_ROOMSHARE_NAME'); ?></th>
                                        <th><?php echo Text::_('COM_ROOMSHARE_OCCUPATION'); ?></th>
                                        <th><?php echo Text::_('COM_ROOMSHARE_STATUS'); ?></th>
                                        <th><?php echo Text::_('COM_ROOMSHARE_VERIFIED'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($this->recentMembers as $member) : ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($member->full_name); ?></strong>
                                            </td>
                                            <td>
                                                <small class="text-muted"><?php echo htmlspecialchars($member->occupation ?: '-'); ?></small>
                                            </td>
                                            <td>
                                                <?php
                                                $statusClass = match($member->status) {
                                                    'active' => 'success',
                                                    'inactive' => 'warning',
                                                    'suspended' => 'danger',
                                                    default => 'secondary'
                                                };
                                                ?>
                                                <span class="badge bg-<?php echo $statusClass; ?>">
                                                    <?php echo Text::_('COM_ROOMSHARE_MEMBER_STATUS_' . strtoupper($member->status)); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($member->verified) : ?>
                                                    <i class="fas fa-check-circle text-success" title="<?php echo Text::_('COM_ROOMSHARE_VERIFIED'); ?>"></i>
                                                <?php else : ?>
                                                    <i class="fas fa-times-circle text-muted" title="<?php echo Text::_('COM_ROOMSHARE_NOT_VERIFIED'); ?>"></i>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else : ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-user-slash fa-3x mb-3"></i>
                            <p><?php echo Text::_('COM_ROOMSHARE_NO_MEMBERS_YET'); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt me-2"></i>
                        <?php echo Text::_('COM_ROOMSHARE_QUICK_ACTIONS'); ?>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <a href="<?php echo Route::_('index.php?option=com_roomshare&view=listings'); ?>" class="btn btn-outline-primary btn-lg w-100">
                                <i class="fas fa-plus-circle mb-2 d-block"></i>
                                <?php echo Text::_('COM_ROOMSHARE_MANAGE_LISTINGS'); ?>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?php echo Route::_('index.php?option=com_roomshare&view=members'); ?>" class="btn btn-outline-success btn-lg w-100">
                                <i class="fas fa-users mb-2 d-block"></i>
                                <?php echo Text::_('COM_ROOMSHARE_MANAGE_MEMBERS'); ?>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="#" class="btn btn-outline-info btn-lg w-100">
                                <i class="fas fa-chart-bar mb-2 d-block"></i>
                                <?php echo Text::_('COM_ROOMSHARE_VIEW_REPORTS'); ?>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?php echo Route::_('index.php?option=com_config&view=component&component=com_roomshare'); ?>" class="btn btn-outline-warning btn-lg w-100">
                                <i class="fas fa-cog mb-2 d-block"></i>
                                <?php echo Text::_('COM_ROOMSHARE_SETTINGS'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>