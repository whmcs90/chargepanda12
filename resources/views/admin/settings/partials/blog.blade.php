<!-- Page Heading -->
<h3 class="sub-settings mt-0">Blog Settings</h3>

<!-- Number of Posts per Page -->
<div class="row mb-3">
    <label for="settings[blog][posts_count]" class="col-sm-2 control-label">Number of Posts per Page</label>
    <div class="col-sm-4">
        <input type="number" class="form-control" id="settings[blog][posts_count]" name="settings[blog][posts_count]" placeholder="8" value="{{ old('settings.blog.posts_count', setting('blog.posts_count', 8)) }}" min="1">
        <div class="small">Set the number of posts to display per page.</div>
    </div>
</div>

<!-- Featured Image on Single Post -->
<div class="row mb-3">
    <label for="settings[blog][post_featured_image ]" class="col-sm-2 control-label">Show Featured Image on Single Post</label>
    <div class="col-sm-4">
        <select class="form-control" id="settings[blog][post_featured_image]" name="settings[blog][post_featured_image]">
            <option value="1" @selected(old('settings.blog.post_featured_image', setting('blog.post_featured_image', 1)) == 1)>Yes</option>
            <option value="0" @selected(old('settings.blog.post_featured_image', setting('blog.post_featured_image', 1)) == 0)>No</option>
        </select>
        <div class="small">Enable to show the featured image on single post pages.</div>
    </div>
</div>

<!-- Featured Image in Listing -->
<div class="row mb-3">
    <label for="settings[blog][listing_featured_image]" class="col-sm-2 control-label">Show Featured Image in Listing</label>
    <div class="col-sm-4">
        <select class="form-control" id="settings[blog][listing_featured_image]" name="settings[blog][listing_featured_image]">
            <option value="1" @selected(old('settings.blog.listing_featured_image', setting('blog.featured_image', 1)) == 1)>Yes</option>
            <option value="0" @selected(old('settings.blog.listing_featured_image', setting('blog.listing_featured_image', 1)) == 0)>No</option>
        </select>
        <div class="small">Enable to show the featured image in listing.</div>
    </div>
</div>

<!-- Allow Users to Comment on Posts -->
<div class="row mb-3">
    <label for="settings[blog][comments]" class="col-sm-2 control-label">Comments on Posts</label>
    <div class="col-sm-4">
        <select class="form-control" id="settings[blog][comments]" name="settings[blog][comments]">
            <option value="1" @selected(old('settings.blog.comments', setting('blog.comments', 1)) == 1)>Yes</option>
            <option value="0" @selected(old('settings.blog.comments', setting('blog.comments', 1)) == 0)>No</option>
        </select>
        <div class="small">Enable to allow users to comment on blog posts.</div>
    </div>
</div>

<!-- Level of Nested Comments -->
<div class="row mb-3">
    <label for="settings[blog][nested_comments_level]" class="col-sm-2 control-label">Comments Nested Level</label>
    <div class="col-sm-4">
        <input type="number" class="form-control" id="settings[blog][nested_comments_level]" name="settings[blog][nested_comments_level]" placeholder="3" value="{{ old('settings.blog.nested_comments_level', setting('blog.nested_comments_level', 3)) }}" min="1">
        <div class="small">Set the maximum depth for nested comments.</div>
    </div>
</div>

<!-- Comment Default Status -->
<div class="row mb-3">
    <label for="settings[blog][comments_default_status]" class="col-sm-2 control-label">Comment Default Status</label>
    <div class="col-sm-4">
        <select class="form-control" id="settings[blog][comments_default_status]" name="settings[blog][comments_default_status]">
            <option value="approved" @selected(old('settings.blog.comments_default_status', setting('blog.comments_default_status')) == 'approved')>Approved</option>
            <option value="pending" @selected(old('settings.blog.comments_default_status', setting('blog.comments_default_status')) == 'pending')>Pending</option>
            <option value="rejected" @selected(old('settings.blog.comments_default_status', setting('blog.comments_default_status')) == 'rejected')>Rejected</option>
        </select>
        <div class="small">Set the default status for new comments.</div>
    </div>
</div>
