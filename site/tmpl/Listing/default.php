<?php
// FILE: site/tmpl/listing/default.php
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

HTMLHelper::_('bootstrap.framework');

$item = $this->item;
$related = $this->getModel()->getRelatedListings();
?>

<div class="roomshare-listing">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?php echo Route::_('index.php'); ?>"><?php echo Text::_('COM_ROOMSHARE_HOME'); ?></a>
            </li>
            <li class="breadcrumb-item">
                <a href="<?php echo Route::_('index.php?option=com_roomshare&view=listings'); ?>">
                    <?php echo Text::_('COM_ROOMSHARE_LISTINGS'); ?>
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                <?php echo $this->escape($item->title); ?>
            </li>
        </ol>
    </nav>

    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Listing Header -->
                <div class="listing-header mb-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1 class="h2 mb-2"><?php echo $this->escape($item->title); ?></h1>
                            <p class="text-muted mb-0">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                <?php echo $this->escape($item->location); ?>
                            </p>
                        </div>
                        <div class="text-end">
                            <div class="price-tag">
                                <span class="h3 text-primary fw-bold">€<?php echo number_format($item->price); ?></span>
                                <small class="text-muted">/μήνα</small>
                            </div>
                            <div class="room-type-badge">
                                <span class="badge bg-secondary">
                                    <?php echo Text::_('COM_ROOMSHARE_ROOM_TYPE_' . strtoupper($item->room_type)); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Image Gallery -->
                <div class="listing-gallery mb-4">
                    <div class="main-image">
                        <img src="<?php echo Uri::root(); ?>media/com_roomshare/images/room-placeholder.jpg" 
                             class="img-fluid rounded" alt="<?php echo $this->escape($item->title); ?>"
                             style="width: 100%; height: 400px; object-fit: cover;">
                    </div>
                </div>

                <!-- Description -->
                <div class="listing-description mb-4">
                    <h3 class="h4 mb-3"><?php echo Text::_('COM_ROOMSHARE_DESCRIPTION'); ?></h3>
                    <div class="content">
                        <?php echo nl2br($this->escape($item->description)); ?>
                    </div>
                </div>

                <!-- Amenities -->
                <?php if (!empty($item->amenities)): ?>
                <div class="listing-amenities mb-4">
                    <h3 class="h4 mb-3"><?php echo Text::_('COM_ROOMSHARE_AMENITIES'); ?></h3>
                    <div class="amenities-list">
                        <?php 
                        $amenities = explode(',', $item->amenities);
                        foreach ($amenities as $amenity): 
                            $amenity = trim($amenity);
                            if (!empty($amenity)):
                        ?>
                            <span class="badge bg-light text-dark me-2 mb-2">
                                <i class="fas fa-check text-success me-1"></i>
                                <?php echo $this->escape($amenity); ?>
                            </span>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Availability -->
                <div class="listing-availability mb-4">
                    <h3 class="h4 mb-3"><?php echo Text::_('COM_ROOMSHARE_AVAILABILITY'); ?></h3>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="availability-item">
                                <strong><?php echo Text::_('COM_ROOMSHARE_AVAILABLE_FROM'); ?>:</strong>
                                <span class="text-success">
                                    <?php echo HTMLHelper::_('date', $item->available_from, Text::_('DATE_FORMAT_LC2')); ?>
                                </span>
                            </div>
                        </div>
                        <?php if ($item->available_to): ?>
                        <div class="col-md-6">
                            <div class="availability-item">
                                <strong><?php echo Text::_('COM_ROOMSHARE_AVAILABLE_TO'); ?>:</strong>
                                <span class="text-warning">
                                    <?php echo HTMLHelper::_('date', $item->available_to, Text::_('DATE_FORMAT_LC2')); ?>
                                </span>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Contact Card -->
                <div class="card contact-card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-user me-2"></i>
                            <?php echo Text::_('COM_ROOMSHARE_CONTACT_OWNER'); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="member-profile text-center mb-3">
                            <?php if ($item->member_photo): ?>
                                <img src="<?php echo Uri::root() . 'images/roomshare/profiles/' . $item->member_photo; ?>" 
                                     class="rounded-circle mb-2" alt="<?php echo $this->escape($item->member_name); ?>"
                                     style="width: 80px; height: 80px; object-fit: cover;">
                            <?php else: ?>
                                <div class="avatar-placeholder rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                                     style="width: 80px; height: 80px; background-color: #e9ecef;">
                                    <i class="fas fa-user fa-2x text-muted"></i>
                                </div>
                            <?php endif; ?>
                            
                            <h6 class="mb-1">
                                <?php echo $this->escape($item->member_name); ?>
                                <?php if ($item->member_verified): ?>
                                    <i class="fas fa-check-circle text-success ms-1" title="<?php echo Text::_('COM_ROOMSHARE_VERIFIED_MEMBER'); ?>"></i>
                                <?php endif; ?>
                            </h6>
                            
                            <?php if ($item->member_age): ?>
                                <small class="text-muted"><?php echo $item->member_age; ?> <?php echo Text::_('COM_ROOMSHARE_YEARS_OLD'); ?></small>
                            <?php endif; ?>
                        </div>

                        <?php if ($item->member_occupation): ?>
                        <div class="member-info mb-3">
                            <small class="text-muted d-block">
                                <i class="fas fa-briefcase me-1"></i>
                                <?php echo $this->escape($item->member_occupation); ?>
                            </small>
                        </div>
                        <?php endif; ?>

                        <?php if ($item->member_bio): ?>
                        <div class="member-bio mb-3">
                            <small class="text-muted">
                                <?php echo HTMLHelper::_('string.truncate', strip_tags($item->member_bio), 150); ?>
                            </small>
                        </div>
                        <?php endif; ?>

                        <!-- Contact Actions -->
                        <div class="contact-actions">
                            <button type="button" class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#contactModal">
                                <i class="fas fa-envelope me-2"></i>
                                <?php echo Text::_('COM_ROOMSHARE_SEND_MESSAGE'); ?>
                            </button>
                            
                            <?php if ($item->member_phone): ?>
                            <a href="tel:<?php echo $item->member_phone; ?>" class="btn btn-outline-primary w-100">
                                <i class="fas fa-phone me-2"></i>
                                <?php echo Text::_('COM_ROOMSHARE_CALL_NOW'); ?>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="card quick-stats mb-4">
                    <div class="card-body">
                        <h6 class="card-title"><?php echo Text::_('COM_ROOMSHARE_QUICK_INFO'); ?></h6>
                        <ul class="list-unstyled mb-0">
                            <li class="d-flex justify-content-between py-1">
                                <span><?php echo Text::_('COM_ROOMSHARE_ROOM_TYPE'); ?>:</span>
                                <strong><?php echo Text::_('COM_ROOMSHARE_ROOM_TYPE_' . strtoupper($item->room_type)); ?></strong>
                            </li>
                            <li class="d-flex justify-content-between py-1">
                                <span><?php echo Text::_('COM_ROOMSHARE_PRICE'); ?>:</span>
                                <strong>€<?php echo number_format($item->price); ?>/μήνα</strong>
                            </li>
                            <li class="d-flex justify-content-between py-1">
                                <span><?php echo Text::_('COM_ROOMSHARE_LOCATION'); ?>:</span>
                                <strong><?php echo $this->escape($item->location); ?></strong>
                            </li>
                            <li class="d-flex justify-content-between py-1">
                                <span><?php echo Text::_('COM_ROOMSHARE_POSTED'); ?>:</span>
                                <strong><?php echo HTMLHelper::_('date', $item->created, 'd/m/Y'); ?></strong>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Share Buttons -->
                <div class="card share-card">
                    <div class="card-body">
                        <h6 class="card-title"><?php echo Text::_('COM_ROOMSHARE_SHARE_LISTING'); ?></h6>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm flex-fill" onclick="shareOnFacebook()">
                                <i class="fab fa-facebook-f"></i>
                            </button>
                            <button type="button" class="btn btn-outline-info btn-sm flex-fill" onclick="shareOnTwitter()">
                                <i class="fab fa-twitter"></i>
                            </button>
                            <button type="button" class="btn btn-outline-success btn-sm flex-fill" onclick="shareOnWhatsApp()">
                                <i class="fab fa-whatsapp"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill" onclick="copyLink()">
                                <i class="fas fa-link"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Listings -->
        <?php if (!empty($related)): ?>
        <div class="related-listings mt-5">
            <h3 class="h4 mb-4"><?php echo Text::_('COM_ROOMSHARE_RELATED_LISTINGS'); ?></h3>
            <div class="row">
                <?php foreach ($related as $relatedItem): ?>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100">
                        <img src="<?php echo Uri::root(); ?>media/com_roomshare/images/room-placeholder.jpg" 
                             class="card-img-top" alt="<?php echo $this->escape($relatedItem->title); ?>"
                             style="height: 150px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="card-title">
                                <a href="<?php echo Route::_('index.php?option=com_roomshare&view=listing&id=' . $relatedItem->id); ?>" 
                                   class="text-decoration-none">
                                    <?php echo HTMLHelper::_('string.truncate', $relatedItem->title, 40); ?>
                                </a>
                            </h6>
                            <p class="text-muted small mb-1">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                <?php echo $this->escape($relatedItem->location); ?>
                            </p>
                            <p class="text-primary fw-bold mb-0">€<?php echo number_format($relatedItem->price); ?>/μήνα</p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Contact Modal -->
<div class="modal fade" id="contactModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo Text::_('COM_ROOMSHARE_CONTACT_ABOUT'); ?> "<?php echo $this->escape($item->title); ?>"</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="contactForm">
                    <div class="mb-3">
                        <label for="contact_name" class="form-label"><?php echo Text::_('COM_ROOMSHARE_YOUR_NAME'); ?></label>
                        <input type="text" class="form-control" id="contact_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="contact_email" class="form-label"><?php echo Text::_('COM_ROOMSHARE_YOUR_EMAIL'); ?></label>
                        <input type="email" class="form-control" id="contact_email" required>
                    </div>
                    <div class="mb-3">
                        <label for="contact_phone" class="form-label"><?php echo Text::_('COM_ROOMSHARE_YOUR_PHONE'); ?></label>
                        <input type="tel" class="form-control" id="contact_phone">
                    </div>
                    <div class="mb-3">
                        <label for="contact_message" class="form-label"><?php echo Text::_('COM_ROOMSHARE_YOUR_MESSAGE'); ?></label>
                        <textarea class="form-control" id="contact_message" rows="4" required 
                                  placeholder="<?php echo Text::_('COM_ROOMSHARE_MESSAGE_PLACEHOLDER'); ?>"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <?php echo Text::_('COM_ROOMSHARE_CANCEL'); ?>
                </button>
                <button type="button" class="btn btn-primary" onclick="sendMessage()">
                    <i class="fas fa-paper-plane me-1"></i>
                    <?php echo Text::_('COM_ROOMSHARE_SEND_MESSAGE'); ?>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Custom JavaScript -->
<script>
function shareOnFacebook() {
    const url = encodeURIComponent(window.location.href);
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
}

function shareOnTwitter() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('<?php echo addslashes($item->title); ?>');
    window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank', 'width=600,height=400');
}

function shareOnWhatsApp() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('<?php echo addslashes($item->title); ?> - ' + url);
    window.open(`https://wa.me/?text=${text}`, '_blank');
}

function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(function() {
        alert('<?php echo Text::_('COM_ROOMSHARE_LINK_COPIED'); ?>');
    });
}

function sendMessage() {
    // This would normally send an AJAX request to handle the contact form
    // For now, we'll just show a success message
    alert('<?php echo Text::_('COM_ROOMSHARE_MESSAGE_SENT_SUCCESS'); ?>');
    document.getElementById('contactModal').querySelector('[data-bs-dismiss="modal"]').click();
}
</script>

<!-- Custom CSS -->
<style>
.listing-header {
    border-bottom: 1px solid #eee;
    padding-bottom: 1rem;
}

.price-tag {
    text-align: right;
}

.contact-card {
    position: sticky;
    top: 20px;
}

.amenities-list .badge {
    font-size: 0.85em;
}

.availability-item {
    background: #f8f9fa;
    padding: 0.5rem;
    border-radius: 0.375rem;
    margin-bottom: 0.5rem;
}

.member-profile img, .avatar-placeholder {
    border: 3px solid #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.share-card .btn {
    aspect-ratio: 1;
}

@media (max-width: 768px) {
    .contact-card {
        position: static;
    }
    
    .listing-header .d-flex {
        flex-direction: column;
    }
    
    .listing-header .text-end {
        text-align: left !important;
        margin-top: 1rem;
    }
}
</style>