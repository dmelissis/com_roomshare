<?php
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;

$wa = $this->document->getWebAssetManager();
$wa->useScript('table.columns');

$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn  = $this->escape($this->state->get('list.direction'));
?>

<div class="roomshare-members">
    <form action="<?php echo Route::_('index.php?option=com_roomshare&view=members'); ?>" method="post" name="adminForm" id="adminForm">
        
        <!-- Search & Filters -->
        <div class="row">
            <div class="col-md-12">
                <div id="j-main-container" class="j-main-container">
                    
                    <!-- Search Tools - Simplified -->
                    <div class="js-stools clearfix mb-3">
                        <div class="clearfix">
                            <div class="js-stools-container-bar">
                                <div class="btn-toolbar" role="toolbar">
                                    <div class="btn-group me-2">
                                        <div class="input-group">
                                            <input type="text" name="filter[search]" placeholder="<?php echo Text::_('JSEARCH_FILTER'); ?>" 
                                                   value="<?php echo $this->escape($this->state->get('filter.search')); ?>" class="form-control">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search"></i>
                                            </button>
                                            <button type="button" class="btn btn-secondary" onclick="document.getElementById('adminForm').filter_search.value='';this.form.submit();">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (empty($this->items)) : ?>
                        <!-- Empty State -->
                        <div class="card shadow-sm">
                            <div class="card-body text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-users fa-4x mb-4 text-primary"></i>
                                    <h4 class="mb-3"><?php echo Text::_('COM_ROOMSHARE_NO_MEMBERS_FOUND'); ?></h4>
                                    <p class="mb-4"><?php echo Text::_('COM_ROOMSHARE_NO_MEMBERS_FOUND_DESC'); ?></p>
                                    <a href="<?php echo Route::_('index.php?option=com_roomshare&task=member.add'); ?>" class="btn btn-primary btn-lg">
                                        <i class="fas fa-user-plus me-2"></i>
                                        <?php echo Text::_('COM_ROOMSHARE_ADD_FIRST_MEMBER'); ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php else : ?>
                        
                        <!-- Stats Cards Row -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white shadow-sm">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h4 class="mb-0"><?php echo count($this->items); ?></h4>
                                                <small><?php echo Text::_('COM_ROOMSHARE_TOTAL_MEMBERS'); ?></small>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-users fa-2x opacity-75"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white shadow-sm">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <?php 
                                                $verified = array_filter($this->items, function($item) { return $item->verified; });
                                                ?>
                                                <h4 class="mb-0"><?php echo count($verified); ?></h4>
                                                <small><?php echo Text::_('COM_ROOMSHARE_VERIFIED_MEMBERS'); ?></small>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-shield-check fa-2x opacity-75"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white shadow-sm">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <?php 
                                                $active = array_filter($this->items, function($item) { return $item->status == 'active'; });
                                                ?>
                                                <h4 class="mb-0"><?php echo count($active); ?></h4>
                                                <small><?php echo Text::_('COM_ROOMSHARE_ACTIVE_MEMBERS'); ?></small>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-user-check fa-2x opacity-75"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-dark shadow-sm">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <?php 
                                                $avgRating = 0;
                                                $ratedMembers = array_filter($this->items, function($item) { return $item->rating > 0; });
                                                if (count($ratedMembers) > 0) {
                                                    $avgRating = array_sum(array_column($ratedMembers, 'rating')) / count($ratedMembers);
                                                }
                                                ?>
                                                <h4 class="mb-0"><?php echo number_format($avgRating, 1); ?></h4>
                                                <small><?php echo Text::_('COM_ROOMSHARE_AVERAGE_RATING'); ?></small>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-star fa-2x opacity-75"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Results Table -->
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-users me-2 text-primary"></i>
                                        <?php echo Text::_('COM_ROOMSHARE_MEMBERS_LIST'); ?>
                                    </h5>
                                    <span class="badge bg-primary"><?php echo count($this->items); ?> <?php echo Text::_('COM_ROOMSHARE_MEMBERS'); ?></span>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" id="memberList">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="w-1 text-center">
                                                <?php echo HTMLHelper::_('grid.checkall'); ?>
                                            </th>
                                            <th scope="col" class="w-1 text-center">
                                                <i class="fas fa-shield-check" title="<?php echo Text::_('COM_ROOMSHARE_VERIFIED'); ?>"></i>
                                            </th>
                                            <th scope="col" class="w-20">
                                                <?php echo HTMLHelper::_('searchtools.sort', 'COM_ROOMSHARE_FULL_NAME', 'a.full_name', $listDirn, $listOrder); ?>
                                            </th>
                                            <th scope="col" class="w-15">
                                                <?php echo Text::_('COM_ROOMSHARE_EMAIL'); ?>
                                            </th>
                                            <th scope="col" class="w-15">
                                                <?php echo HTMLHelper::_('searchtools.sort', 'COM_ROOMSHARE_USERNAME', 'u.username', $listDirn, $listOrder); ?>
                                            </th>
                                            <th scope="col" class="w-10">
                                                <?php echo HTMLHelper::_('searchtools.sort', 'COM_ROOMSHARE_PHONE', 'a.phone', $listDirn, $listOrder); ?>
                                            </th>
                                            <th scope="col" class="w-5 text-center">
                                                <?php echo HTMLHelper::_('searchtools.sort', 'COM_ROOMSHARE_AGE', 'a.age', $listDirn, $listOrder); ?>
                                            </th>
                                            <th scope="col" class="w-10">
                                                <?php echo HTMLHelper::_('searchtools.sort', 'COM_ROOMSHARE_OCCUPATION', 'a.occupation', $listDirn, $listOrder); ?>
                                            </th>
                                            <th scope="col" class="w-10 text-center">
                                                <?php echo HTMLHelper::_('searchtools.sort', 'COM_ROOMSHARE_RATING', 'a.rating', $listDirn, $listOrder); ?>
                                            </th>
                                            <th scope="col" class="w-10">
                                                <?php echo HTMLHelper::_('searchtools.sort', 'COM_ROOMSHARE_STATUS', 'a.status', $listDirn, $listOrder); ?>
                                            </th>
                                            <th scope="col" class="w-5 text-center">
                                                <?php echo HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($this->items as $i => $item) :
                                            $canEdit = true; // Simplified for now
                                        ?>
                                            <tr class="row<?php echo $i % 2; ?> member-row" data-member-id="<?php echo $item->id; ?>">
                                                <!-- Checkbox -->
                                                <td class="text-center">
                                                    <?php echo HTMLHelper::_('grid.id', $i, $item->id, false, 'cid', 'cb', $item->full_name); ?>
                                                </td>
                                                
                                                <!-- Verification Status -->
                                                <td class="text-center">
                                                    <?php if ($item->verified) : ?>
                                                        <span class="badge bg-success rounded-pill" title="<?php echo Text::_('COM_ROOMSHARE_VERIFIED'); ?>">
                                                            <i class="fas fa-check-circle"></i>
                                                        </span>
                                                    <?php else : ?>
                                                        <span class="badge bg-warning rounded-pill" title="<?php echo Text::_('COM_ROOMSHARE_NOT_VERIFIED'); ?>">
                                                            <i class="fas fa-clock"></i>
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                
                                                <!-- ✅ FIXED: Full Name Display -->
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="member-avatar me-3">
                                                            <?php if (!empty($item->profile_image)) : ?>
                                                                <img src="<?php echo $this->escape($item->profile_image); ?>" 
                                                                     alt="<?php echo $this->escape($item->full_name); ?>" 
                                                                     class="rounded-circle avatar-sm">
                                                            <?php else : ?>
                                                                <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center">
                                                                    <?php echo strtoupper(substr($item->full_name ?: 'U', 0, 1)); ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div>
                                                            <?php if ($canEdit) : ?>
                                                                <a href="<?php echo Route::_('index.php?option=com_roomshare&task=member.edit&id=' . $item->id); ?>" 
                                                                   class="fw-bold text-decoration-none member-name">
                                                                    <?php echo $this->escape($item->full_name ?: 'Unnamed Member'); ?>
                                                                </a>
                                                            <?php else : ?>
                                                                <span class="fw-bold"><?php echo $this->escape($item->full_name ?: 'Unnamed Member'); ?></span>
                                                            <?php endif; ?>
                                                            
                                                            <?php if ($item->verified) : ?>
                                                                <i class="fas fa-certificate text-primary ms-1" title="<?php echo Text::_('COM_ROOMSHARE_VERIFIED_MEMBER'); ?>"></i>
                                                            <?php endif; ?>
                                                            
                                                            <?php if (!empty($item->bio)) : ?>
                                                                <div class="small text-muted mt-1">
                                                                    <?php echo $this->escape(mb_substr($item->bio, 0, 50) . (mb_strlen($item->bio) > 50 ? '...' : '')); ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                
                                                <!-- ✅ FIXED: Email Display -->
                                                <td class="small">
                                                    <?php if (!empty($item->email)) : ?>
                                                        <a href="mailto:<?php echo $this->escape($item->email); ?>" 
                                                           class="text-decoration-none">
                                                            <i class="fas fa-envelope me-1"></i>
                                                            <?php echo $this->escape($item->email); ?>
                                                        </a>
                                                    <?php elseif (!empty($item->user_email)) : ?>
                                                        <a href="mailto:<?php echo $this->escape($item->user_email); ?>" 
                                                           class="text-decoration-none text-muted">
                                                            <i class="fas fa-envelope me-1"></i>
                                                            <?php echo $this->escape($item->user_email); ?>
                                                        </a>
                                                    <?php else : ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                
                                                <!-- Username -->
                                                <td class="small text-muted">
                                                    <i class="fas fa-user me-1"></i>
                                                    <?php echo $this->escape($item->username ?? 'N/A'); ?>
                                                </td>
                                                
                                                <!-- Phone -->
                                                <td class="small">
                                                    <?php if (!empty($item->phone)) : ?>
                                                        <a href="tel:<?php echo $this->escape($item->phone); ?>" 
                                                           class="text-decoration-none">
                                                            <i class="fas fa-phone me-1"></i>
                                                            <?php echo $this->escape($item->phone); ?>
                                                        </a>
                                                    <?php else : ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                
                                                <!-- Age -->
                                                <td class="text-center">
                                                    <?php if ($item->age) : ?>
                                                        <span class="badge bg-info rounded-pill">
                                                            <?php echo $item->age; ?>
                                                        </span>
                                                    <?php else : ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                
                                                <!-- Occupation -->
                                                <td class="small">
                                                    <?php if (!empty($item->occupation)) : ?>
                                                        <i class="fas fa-briefcase me-1 text-muted"></i>
                                                        <?php echo $this->escape($item->occupation); ?>
                                                    <?php else : ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                
                                                <!-- Rating -->
                                                <td class="text-center">
                                                    <?php if ($item->rating > 0) : ?>
                                                        <div class="rating-display">
                                                            <div class="d-flex align-items-center justify-content-center">
                                                                <span class="me-1 fw-bold"><?php echo number_format($item->rating, 1); ?></span>
                                                                <div class="text-warning">
                                                                    <?php
                                                                    $fullStars = floor($item->rating);
                                                                    $halfStar = ($item->rating - $fullStars) >= 0.5;
                                                                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                                                    
                                                                    for ($j = 0; $j < $fullStars; $j++) {
                                                                        echo '<i class="fas fa-star"></i>';
                                                                    }
                                                                    if ($halfStar) {
                                                                        echo '<i class="fas fa-star-half-alt"></i>';
                                                                    }
                                                                    for ($j = 0; $j < $emptyStars; $j++) {
                                                                        echo '<i class="far fa-star"></i>';
                                                                    }
                                                                    ?>
                                                                </div>
                                                            </div>
                                                            <small class="text-muted d-block">
                                                                (<?php echo $item->total_reviews; ?> <?php echo Text::_('COM_ROOMSHARE_REVIEWS'); ?>)
                                                            </small>
                                                        </div>
                                                    <?php else : ?>
                                                        <span class="text-muted small"><?php echo Text::_('COM_ROOMSHARE_NO_RATING'); ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                
                                                <!-- Status -->
                                                <td>
                                                    <?php 
                                                    switch($item->status) {
                                                        case 'active':
                                                            $statusClass = 'success';
                                                            $statusIcon = 'check-circle';
                                                            break;
                                                        case 'inactive':
                                                            $statusClass = 'warning';
                                                            $statusIcon = 'pause-circle';
                                                            break;
                                                        case 'suspended':
                                                            $statusClass = 'danger';
                                                            $statusIcon = 'ban';
                                                            break;
                                                        default:
                                                            $statusClass = 'secondary';
                                                            $statusIcon = 'question-circle';
                                                    }
                                                    ?>
                                                    <span class="badge bg-<?php echo $statusClass; ?> rounded-pill">
                                                        <i class="fas fa-<?php echo $statusIcon; ?> me-1"></i>
                                                        <?php echo Text::_('COM_ROOMSHARE_MEMBER_STATUS_' . strtoupper($item->status)); ?>
                                                    </span>
                                                </td>
                                                
                                                <!-- ID -->
                                                <td class="text-center small text-muted">
                                                    <code>#<?php echo $item->id; ?></code>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Table Footer with Pagination -->
                            <div class="card-footer bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <?php echo Text::sprintf('COM_ROOMSHARE_SHOWING_MEMBERS', count($this->items)); ?>
                                    </small>
                                    <?php echo $this->pagination->getListFooter(); ?>
                                </div>
                            </div>
                        </div>
                        
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Hidden Fields -->
        <input type="hidden" name="task" value="">
        <input type="hidden" name="boxchecked" value="0">
        <input type="hidden" name="filter_order" value="<?php echo $listOrder; ?>">
        <input type="hidden" name="filter_order_Dir" value="<?php echo $listDirn; ?>">
        <?php echo HTMLHelper::_('form.token'); ?>
    </form>
</div>

<!-- Custom Styling -->
<style>
.roomshare-members .card {
    border: none;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.roomshare-members .card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.roomshare-members .table th {
    background: #343a40 !important;
    color: white !important;
    border: none !important;
    font-weight: 600;
    padding: 1rem 0.75rem;
    font-size: 0.85rem;
}

.roomshare-members .table td {
    vertical-align: middle;
    border-top: 1px solid #e9ecef;
    padding: 1rem 0.75rem;
}

.roomshare-members .table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
    cursor: pointer;
}

.roomshare-members .badge {
    font-size: 0.75rem;
    padding: 0.4rem 0.8rem;
    font-weight: 500;
}

.roomshare-members .avatar-sm {
    width: 40px;
    height: 40px;
    object-fit: cover;
}

.roomshare-members .avatar-placeholder {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: bold;
    font-size: 1rem;
}

.roomshare-members .member-name {
    color: #2c3e50;
    transition: color 0.3s ease;
}

.roomshare-members .member-name:hover {
    color: #3498db;
}

.roomshare-members .fa-star {
    font-size: 0.8rem;
}

.roomshare-members .rating-display .fa-star {
    margin: 0 1px;
}

.roomshare-members .fas, .roomshare-members .far {
    width: 1rem;
    text-align: center;
}

.roomshare-members .btn {
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.roomshare-members .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.roomshare-members .opacity-75 {
    opacity: 0.75;
}

.roomshare-members code {
    color: #6c757d;
    background: #f8f9fa;
    padding: 0.2rem 0.4rem;
    border-radius: 4px;
    font-size: 0.8rem;
}

@media (max-width: 768px) {
    .roomshare-members .table-responsive {
        font-size: 0.8rem;
    }
    
    .roomshare-members .avatar-sm,
    .roomshare-members .avatar-placeholder {
        width: 30px;
        height: 30px;
        font-size: 0.8rem;
    }
}
</style>

<!-- Enhanced Interactivity -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Row click to edit
    document.querySelectorAll('.member-row').forEach(row => {
        row.addEventListener('click', function(e) {
            // Don't trigger on checkbox or button clicks
            if (e.target.type !== 'checkbox' && !e.target.closest('a')) {
                const memberId = this.dataset.memberId;
                if (memberId) {
                    window.location.href = 'index.php?option=com_roomshare&task=member.edit&id=' + memberId;
                }
            }
        });
    });
    
    // Enhanced search functionality
    const searchInput = document.querySelector('input[name="filter[search]"]');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                // Auto-submit search after typing stops for 1 second
                if (this.value.length > 2 || this.value.length === 0) {
                    this.form.submit();
                }
            }, 1000);
        });
    }
});
</script>