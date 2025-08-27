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

<div class="roomshare-listing-edit">
    <form action="<?php echo Route::_('index.php?option=com_roomshare&layout=edit&id=' . (int) $this->item->id); ?>" method="post" name="adminForm" id="listing-form" class="form-validate" enctype="multipart/form-data">
        
        <!-- Header Info -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card bg-light">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title mb-0">
                                    <i class="fas fa-<?php echo $isNew ? 'plus' : 'edit'; ?> me-2"></i>
                                    <?php echo $isNew ? Text::_('COM_ROOMSHARE_LISTING_NEW') : Text::_('COM_ROOMSHARE_LISTING_EDIT'); ?>
                                </h4>
                                <?php if (!$isNew) : ?>
                                    <small class="text-muted">
                                        <?php echo Text::sprintf('COM_ROOMSHARE_LISTING_ID_INFO', $this->item->id); ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                            <div class="col-auto">
                                <?php if (!$isNew) : ?>
                                    <span class="badge bg-info fs-6">
                                        <?php echo Text::_('COM_ROOMSHARE_STATUS_' . strtoupper($this->item->status)); ?>
                                    </span>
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
                            <i class="fas fa-info-circle me-2"></i>
                            <?php echo Text::_('COM_ROOMSHARE_FIELDSET_DETAILS'); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <?php echo $this->form->renderField('title'); ?>
                            </div>
                            <div class="col-md-4">
                                <?php echo $this->form->renderField('status'); ?>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-8">
                                <?php echo $this->form->renderField('location'); ?>
                            </div>
                            <div class="col-md-4">
                                <?php echo $this->form->renderField('price'); ?>
                            </div>
                        </div>
                        
                        <?php echo $this->form->renderField('description'); ?>
                    </div>
                </div>

                <!-- Room Details Card -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-home me-2"></i>
                            <?php echo Text::_('COM_ROOMSHARE_FIELDSET_ROOM_DETAILS'); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <?php echo $this->form->renderField('room_type'); ?>
                            </div>
                            <div class="col-md-6">
                                <!-- ✅ AVAILABILITY DATES - ΜΕ ΤΑ ΔΥΟ FIELDS! -->
                                <div class="row">
                                    <div class="col-6">
                                        <?php echo $this->form->renderField('available_from'); ?>
                                    </div>
                                    <div class="col-6">
                                        <?php echo $this->form->renderField('available_to'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php echo $this->form->renderField('amenities'); ?>
                        <?php echo $this->form->renderField('house_rules'); ?>
                        <?php echo $this->form->renderField('contact_info'); ?>
                    </div>
                </div>

                <!-- Images Card -->
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-images me-2"></i>
                            <?php echo Text::_('COM_ROOMSHARE_FIELDSET_IMAGES'); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php echo $this->form->renderField('images'); ?>
                        
                        <!-- Current Images Display -->
                        <?php if (!$isNew && !empty($this->item->images)) : ?>
                            <div class="mt-3">
                                <label class="form-label"><?php echo Text::_('COM_ROOMSHARE_CURRENT_IMAGES'); ?></label>
                                <div class="row">
                                    <?php
                                    $images = json_decode($this->item->images, true);
                                    if (is_array($images)) :
                                        foreach ($images as $index => $image) :
                                    ?>
                                        <div class="col-md-3 mb-2">
                                            <div class="border rounded p-2">
                                                <img src="<?php echo $this->escape($image); ?>" 
                                                     alt="Image <?php echo $index + 1; ?>" 
                                                     class="img-thumbnail w-100"
                                                     style="max-height: 100px; object-fit: cover;">
                                                <small class="d-block text-center mt-1">Image <?php echo $index + 1; ?></small>
                                            </div>
                                        </div>
                                    <?php
                                        endforeach;
                                    endif;
                                    ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <small class="form-text text-muted">
                            <?php echo Text::_('COM_ROOMSHARE_FIELD_IMAGES_HELP'); ?>
                        </small>
                    </div>
                </div>

                <!-- Additional Options -->
                <?php echo LayoutHelper::render('joomla.edit.params', $this); ?>

            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                
                <!-- Publishing Card -->
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-cog me-2"></i>
                            <?php echo Text::_('JGLOBAL_FIELDSET_PUBLISHING'); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php echo $this->form->renderField('published'); ?>
                        
                        <?php if (!$isNew) : ?>
                            <hr>
                            <?php echo $this->form->renderField('created'); ?>
                            <?php echo $this->form->renderField('created_by'); ?>
                            <?php echo $this->form->renderField('modified'); ?>
                            <?php echo $this->form->renderField('modified_by'); ?>
                            <?php echo $this->form->renderField('ordering'); ?>
                        <?php endif; ?>
                        
                        <?php echo $this->form->renderField('id'); ?>
                    </div>
                </div>

                <!-- Quick Stats (for existing listings) -->
                <?php if (!$isNew) : ?>
                    <div class="card">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-bar me-2"></i>
                                <?php echo Text::_('COM_ROOMSHARE_LISTING_STATS'); ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h6 class="text-muted mb-1"><?php echo Text::_('COM_ROOMSHARE_VIEWS'); ?></h6>
                                        <span class="h4 text-info">0</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h6 class="text-muted mb-1"><?php echo Text::_('COM_ROOMSHARE_INQUIRIES'); ?></h6>
                                    <span class="h4 text-success">0</span>
                                </div>
                            </div>
                            
                            <!-- Availability Display -->
                            <?php if (!empty($this->item->available_from) || !empty($this->item->available_to)) : ?>
                                <hr>
                                <h6 class="text-muted mb-2"><?php echo Text::_('COM_ROOMSHARE_AVAILABILITY_PERIOD'); ?></h6>
                                <?php if (!empty($this->item->available_from)) : ?>
                                    <small class="d-block">
                                        <i class="fas fa-calendar-plus text-success me-1"></i>
                                        <?php echo Text::_('COM_ROOMSHARE_FROM'); ?>: 
                                        <?php echo HTMLHelper::_('date', $this->item->available_from, Text::_('DATE_FORMAT_LC4')); ?>
                                    </small>
                                <?php endif; ?>
                                <?php if (!empty($this->item->available_to)) : ?>
                                    <small class="d-block">
                                        <i class="fas fa-calendar-minus text-warning me-1"></i>
                                        <?php echo Text::_('COM_ROOMSHARE_TO'); ?>: 
                                        <?php echo HTMLHelper::_('date', $this->item->available_to, Text::_('DATE_FORMAT_LC4')); ?>
                                    </small>
                                <?php endif; ?>
                            <?php endif; ?>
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

<!-- Enhanced Form Validation -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Enhanced availability dates validation
    const availableFrom = document.querySelector('[name="jform[available_from]"]');
    const availableTo = document.querySelector('[name="jform[available_to]"]');
    
    function validateDates() {
        if (availableFrom && availableTo && availableFrom.value && availableTo.value) {
            const fromDate = new Date(availableFrom.value);
            const toDate = new Date(availableTo.value);
            
            if (toDate < fromDate) {
                availableTo.classList.add('is-invalid');
                
                // Add/update error message
                let errorMsg = availableTo.parentNode.querySelector('.invalid-feedback');
                if (!errorMsg) {
                    errorMsg = document.createElement('div');
                    errorMsg.className = 'invalid-feedback';
                    availableTo.parentNode.appendChild(errorMsg);
                }
                errorMsg.textContent = 'Το "Διαθέσιμο έως" δεν μπορεί να είναι πριν από το "Διαθέσιμο από"';
                return false;
            } else {
                availableTo.classList.remove('is-invalid');
                const errorMsg = availableTo.parentNode.querySelector('.invalid-feedback');
                if (errorMsg) errorMsg.remove();
                return true;
            }
        }
        return true;
    }
    
    if (availableFrom) availableFrom.addEventListener('change', validateDates);
    if (availableTo) availableTo.addEventListener('change', validateDates);
    
    // Form submission validation
    const form = document.getElementById('listing-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!validateDates()) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
        });
    }
});
</script>