<?php
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Layout\LayoutHelper;

$wa = $this->document->getWebAssetManager();
$wa->useScript('keepalive')
    ->useScript('form.validate');

$isNew = ($this->item->id == 0);
?>

<div class="roomshare-member-edit">
    <form action="<?php echo Route::_('index.php?option=com_roomshare&layout=edit&id=' . (int) $this->item->id); ?>" 
          method="post" name="adminForm" id="member-form" class="form-validate" enctype="multipart/form-data">
        
        <!-- Header Info -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card bg-light">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title mb-0">
                                    <i class="fas fa-<?php echo $isNew ? 'user-plus' : 'user-edit'; ?> me-2"></i>
                                    <?php echo $isNew ? Text::_('COM_ROOMSHARE_MEMBER_NEW') : Text::_('COM_ROOMSHARE_MEMBER_EDIT'); ?>
                                </h4>
                                <?php if (!$isNew) : ?>
                                    <small class="text-muted">
                                        <?php echo Text::sprintf('COM_ROOMSHARE_MEMBER_ID_INFO', $this->item->id); ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                            <div class="col-auto">
                                <?php if (!$isNew) : ?>
                                    <div class="d-flex gap-2">
                                        <?php if ($this->item->verified) : ?>
                                            <span class="badge bg-success fs-6">
                                                <i class="fas fa-check-circle me-1"></i>
                                                <?php echo Text::_('COM_ROOMSHARE_VERIFIED'); ?>
                                            </span>
                                        <?php else : ?>
                                            <span class="badge bg-warning fs-6">
                                                <i class="fas fa-clock me-1"></i>
                                                <?php echo Text::_('COM_ROOMSHARE_NOT_VERIFIED'); ?>
                                            </span>
                                        <?php endif; ?>
                                        
                                        <span class="badge bg-info fs-6">
                                            <?php echo Text::_('COM_ROOMSHARE_MEMBER_STATUS_' . strtoupper($this->item->status)); ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                
                <!-- Basic Details Card -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-user me-2"></i>
                            <?php echo Text::_('COM_ROOMSHARE_FIELDSET_MEMBER_DETAILS'); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        
                        <!-- User Selection (Only for new members) -->
                        <?php if ($isNew) : ?>
                            <div class="row">
                                <div class="col-12">
                                    <?php echo $this->form->renderField('user_id'); ?>
                                </div>
                            </div>
                        <?php else : ?>
                            <?php echo $this->form->renderField('user_id'); ?>
                        <?php endif; ?>
                        
                        <!-- Name and Email -->
                        <div class="row">
                            <div class="col-md-8">
                                <?php echo $this->form->renderField('full_name'); ?>
                            </div>
                            <div class="col-md-4">
                                <?php echo $this->form->renderField('age'); ?>
                            </div>
                        </div>
                        
                        <!-- Email and Phone -->
                        <div class="row">
                            <div class="col-md-6">
                                <?php echo $this->form->renderField('email'); ?>
                            </div>
                            <div class="col-md-6">
                                <?php echo $this->form->renderField('phone'); ?>
                            </div>
                        </div>
                        
                        <!-- Occupation -->
                        <div class="row">
                            <div class="col-12">
                                <?php echo $this->form->renderField('occupation'); ?>
                            </div>
                        </div>
                        
                        <!-- Bio -->
                        <?php echo $this->form->renderField('bio'); ?>
                        
                        <!-- Preferences -->
                        <?php echo $this->form->renderField('preferences'); ?>
                    </div>
                </div>

                <!-- Profile Image Card -->
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-image me-2"></i>
                            <?php echo Text::_('COM_ROOMSHARE_FIELDSET_PROFILE_IMAGE'); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php echo $this->form->renderField('profile_image'); ?>
                        
                        <!-- Current Profile Image Display -->
                        <?php if (!$isNew && !empty($this->item->profile_image)) : ?>
                            <div class="mt-3">
                                <label class="form-label"><?php echo Text::_('COM_ROOMSHARE_CURRENT_IMAGE'); ?></label>
                                <div class="border rounded p-2 text-center">
                                    <img src="<?php echo $this->escape($this->item->profile_image); ?>" 
                                         alt="<?php echo $this->escape($this->item->full_name); ?>" 
                                         class="img-thumbnail" 
                                         style="max-width: 200px; max-height: 200px;">
                                </div>
                                <small class="form-text text-muted mt-1">
                                    <?php echo Text::_('COM_ROOMSHARE_UPLOAD_NEW_TO_REPLACE'); ?>
                                </small>
                            </div>
                        <?php endif; ?>
                        
                        <small class="form-text text-muted">
                            <?php echo Text::_('COM_ROOMSHARE_FIELD_PROFILE_IMAGE_DESC'); ?>
                        </small>
                    </div>
                </div>

            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                
                <!-- Verification Card -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-shield-alt me-2"></i>
                            <?php echo Text::_('COM_ROOMSHARE_FIELDSET_VERIFICATION'); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php echo $this->form->renderField('verified'); ?>
                        <?php echo $this->form->renderField('status'); ?>
                        
                        <?php if (!$isNew) : ?>
                            <hr>
                            <div class="text-center">
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="sendVerificationEmail()">
                                    <i class="fas fa-envelope me-1"></i>
                                    <?php echo Text::_('COM_ROOMSHARE_SEND_VERIFICATION_EMAIL'); ?>
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Ratings Card -->
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-star me-2"></i>
                            <?php echo Text::_('COM_ROOMSHARE_FIELDSET_RATINGS'); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php echo $this->form->renderField('rating'); ?>
                        <?php echo $this->form->renderField('total_reviews'); ?>
                        
                        <?php if (!$isNew && $this->item->rating > 0) : ?>
                            <hr>
                            <div class="text-center">
                                <div class="h4 mb-1"><?php echo number_format($this->item->rating, 1); ?></div>
                                <div class="text-warning mb-2">
                                    <?php
                                    $fullStars = floor($this->item->rating);
                                    $halfStar = ($this->item->rating - $fullStars) >= 0.5;
                                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                    
                                    for ($i = 0; $i < $fullStars; $i++) {
                                        echo '<i class="fas fa-star"></i>';
                                    }
                                    if ($halfStar) {
                                        echo '<i class="fas fa-star-half-alt"></i>';
                                    }
                                    for ($i = 0; $i < $emptyStars; $i++) {
                                        echo '<i class="far fa-star"></i>';
                                    }
                                    ?>
                                </div>
                                <small class="text-muted">
                                    <?php echo Text::plural('COM_ROOMSHARE_N_REVIEWS', $this->item->total_reviews); ?>
                                </small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Publishing Info -->
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-calendar me-2"></i>
                            <?php echo Text::_('JGLOBAL_FIELDSET_PUBLISHING'); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!$isNew) : ?>
                            <div class="mb-3">
                                <label class="form-label"><?php echo Text::_('JGLOBAL_FIELD_CREATED_LABEL'); ?></label>
                                <div class="form-control-plaintext">
                                    <?php echo HTMLHelper::_('date', $this->item->created, Text::_('DATE_FORMAT_LC2')); ?>
                                </div>
                            </div>
                            
                            <?php if (!empty($this->item->modified) && $this->item->modified != '0000-00-00 00:00:00') : ?>
                                <div class="mb-3">
                                    <label class="form-label"><?php echo Text::_('JGLOBAL_FIELD_MODIFIED_LABEL'); ?></label>
                                    <div class="form-control-plaintext">
                                        <?php echo HTMLHelper::_('date', $this->item->modified, Text::_('DATE_FORMAT_LC2')); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php echo $this->form->renderField('id'); ?>
                    </div>
                </div>

                <!-- Member Stats (for existing members) -->
                <?php if (!$isNew) : ?>
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-pie me-2"></i>
                                <?php echo Text::_('COM_ROOMSHARE_MEMBER_STATS'); ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="border-end">
                                        <h6 class="text-muted mb-1"><?php echo Text::_('COM_ROOMSHARE_LISTINGS_CREATED'); ?></h6>
                                        <span class="h4 text-primary">0</span>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <h6 class="text-muted mb-1"><?php echo Text::_('COM_ROOMSHARE_CLAIMS_MADE'); ?></h6>
                                    <span class="h4 text-success">0</span>
                                </div>
                                <div class="col-12">
                                    <small class="text-muted">
                                        <?php echo Text::_('COM_ROOMSHARE_MEMBER_SINCE'); ?>: 
                                        <?php echo HTMLHelper::_('date', $this->item->created, Text::_('DATE_FORMAT_LC1')); ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>

        <!-- Hidden Fields -->
        <input type="hidden" name="task" value="">
        <?php echo HTMLHelper::_('form.token'); ?>
        
    </form>
</div>

<!-- Enhanced JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Real-time validation feedback
    const form = document.getElementById('member-form');
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        field.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
    });
    
    // Phone number formatting
    const phoneField = form.querySelector('[name="jform[phone]"]');
    if (phoneField) {
        phoneField.addEventListener('input', function() {
            this.value = this.value.replace(/[^\d\+\-\(\)\s]/g, '');
        });
    }
    
    // Age validation
    const ageField = form.querySelector('[name="jform[age]"]');
    if (ageField) {
        ageField.addEventListener('blur', function() {
            const age = parseInt(this.value);
            if (age && (age < 18 || age > 120)) {
                this.classList.add('is-invalid');
                showFieldError(this, 'Η ηλικία πρέπει να είναι μεταξύ 18 και 120 ετών');
            } else {
                this.classList.remove('is-invalid');
                hideFieldError(this);
            }
        });
    }
    
    // Email validation
    const emailField = form.querySelector('[name="jform[email]"]');
    if (emailField) {
        emailField.addEventListener('blur', function() {
            if (this.value && !isValidEmail(this.value)) {
                this.classList.add('is-invalid');
                showFieldError(this, 'Παρακαλώ εισάγετε έγκυρη διεύθυνση email');
            } else {
                this.classList.remove('is-invalid');
                hideFieldError(this);
            }
        });
    }
    
    // Rating validation
    const ratingField = form.querySelector('[name="jform[rating]"]');
    if (ratingField) {
        ratingField.addEventListener('input', function() {
            const rating = parseFloat(this.value);
            if (rating < 0) this.value = 0;
            if (rating > 5) this.value = 5;
        });
    }
});

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function showFieldError(field, message) {
    hideFieldError(field);
    const feedback = document.createElement('div');
    feedback.className = 'invalid-feedback';
    feedback.textContent = message;
    field.parentNode.appendChild(feedback);
}

function hideFieldError(field) {
    const feedback = field.parentNode.querySelector('.invalid-feedback');
    if (feedback) {
        feedback.remove();
    }
}

function sendVerificationEmail() {
    // Placeholder for verification email functionality
    alert('Verification email functionality will be implemented soon!');
}
</script>

<!-- Custom Styling -->
<style>
.roomshare-member-edit .card {
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    border-radius: 10px;
}

.roomshare-member-edit .card-header {
    border-radius: 10px 10px 0 0 !important;
    border: none;
}

.roomshare-member-edit .form-control,
.roomshare-member-edit .form-select {
    border-radius: 8px;
    border: 1px solid #ddd;
    transition: all 0.3s ease;
}

.roomshare-member-edit .form-control:focus,
.roomshare-member-edit .form-select:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15);
}

.roomshare-member-edit .badge {
    font-size: 0.8rem;
    padding: 0.5rem 1rem;
}

.roomshare-member-edit .required label::after {
    content: " *";
    color: #dc3545;
}

.roomshare-member-edit .fa-star {
    font-size: 1.2rem;
}

.roomshare-member-edit .img-thumbnail {
    border: 2px solid #dee2e6;
    border-radius: 8px;
}
</style>