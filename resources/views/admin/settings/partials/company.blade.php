<!-- Contact Details Heading -->
<h3 class="sub-settings mt-0">Contact Details</h3>

<!-- Address -->
<div class="mb-3 row">
    <label for="settings[contact][address]" class="col-sm-2 control-label">Address</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[contact][address]" name="settings[contact][address]" value="{{ old('settings.contact.address', setting('contact.address')) }}" placeholder="Enter your address">
    </div>
</div>

<!-- Phone Number -->
<div class="mb-3 row">
    <label for="settings[contact][phone]" class="col-sm-2 control-label">Phone Number</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[contact][phone]" name="settings[contact][phone]" value="{{ old('settings.contact.phone', setting('contact.phone')) }}" placeholder="Enter your phone number">
    </div>
</div>

<!-- Email -->
<div class="mb-3 row">
    <label for="settings[contact][email]" class="col-sm-2 control-label">Email</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[contact][email]" name="settings[contact][email]" value="{{ old('settings.contact.email', setting('contact.email')) }}" placeholder="Enter your email">
    </div>
</div>

<!-- Working Hours -->
<div class="mb-3 row">
    <label for="settings[contact][working_hours]" class="col-sm-2 control-label">Working Hours</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[contact][working_hours]" name="settings[contact][working_hours]" value="{{ old('settings.contact.working_hours', setting('contact.working_hours')) }}" placeholder="Enter your working hours">
    </div>
</div>

<!-- Social Links Heading -->
<h3 class="sub-settings mt-0">Social Links Details</h3>

<!-- Facebook -->
<div class="mb-3 row">
    <label for="settings[social][facebook]" class="col-sm-2 control-label">Facebook</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[social][facebook]" name="settings[social][facebook]" value="{{ old('settings.social.facebook', setting('social.facebook')) }}" placeholder="Enter your Facebook profile URL">
    </div>
</div>

<!-- Twitter -->
<div class="mb-3 row">
    <label for="settings[social][twitter]" class="col-sm-2 control-label">Twitter</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[social][twitter]" name="settings[social][twitter]" value="{{ old('settings.social.twitter', setting('social.twitter')) }}" placeholder="Enter your Twitter profile URL">
    </div>
</div>

<!-- Instagram -->
<div class="mb-3 row">
    <label for="settings[social][instagram]" class="col-sm-2 control-label">Instagram</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[social][instagram]" name="settings[social][instagram]" value="{{ old('settings.social.instagram', setting('social.instagram')) }}" placeholder="Enter your Instagram profile URL">
    </div>
</div>

<!-- LinkedIn -->
<div class="mb-3 row">
    <label for="settings[social][linkedin]" class="col-sm-2 control-label">LinkedIn</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[social][linkedin]" name="settings[social][linkedin]" value="{{ old('settings.social.linkedin', setting('social.linkedin')) }}" placeholder="Enter your LinkedIn profile URL">
    </div>
</div>

<!-- YouTube -->
<div class="mb-3 row">
    <label for="settings[social][youtube]" class="col-sm-2 control-label">YouTube</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[social][youtube]" name="settings[social][youtube]" value="{{ old('settings.social.youtube', setting('social.youtube')) }}" placeholder="Enter your YouTube channel URL">
    </div>
</div>

<!-- TikTok -->
<div class="mb-3 row">
    <label for="settings[social][tiktok]" class="col-sm-2 control-label">TikTok</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[social][tiktok]" name="settings[social][tiktok]" value="{{ old('settings.social.tiktok', setting('social.tiktok')) }}" placeholder="Enter your TikTok profile URL">
    </div>
</div>

<!-- Pinterest -->
<div class="mb-3 row">
    <label for="settings[social][pinterest]" class="col-sm-2 control-label">Pinterest</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[social][pinterest]" name="settings[social][pinterest]" value="{{ old('settings.social.pinterest', setting('social.pinterest')) }}" placeholder="Enter your Pinterest profile URL">
    </div>
</div>
