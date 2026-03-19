<div id="overlay" class="overlay" style="display: none;">
    <div class="popup p-0 delete-popup">
        <span class="close_page close py-3">×</span>
        <div class="popup-header">
            <p class="f-18 text-center">Are you sure you want to delete this item?</p>
        </div>
        <div class="popup-body pt-5">
            <div class="py2 text-center">
                <a href="javascript:;" class="btn red-bg white mr-4 close delete_item" data-delete-id="0" data-delete-table="no" title="Delete">Delete</a>
                <a href="javascript:;" class="btn btn-border white-bg black close" title="Cancel">Cancel</a>
            </div>
        </div>
    </div>
    <div class="popup p-0 approve-popup">
        <span class="close_page close py-3">×</span>
        <div class="popup-header">
            <p class="f-18 text-center">Are you sure you want to update status?</p>
        </div>
        <div class="popup-body pt-5">
            <div class="py2 text-center">
                <a href="javascript:;" class="btn red-bg white mr-4 close approve_item" data-approve-id="0" data-approve-status="0" data-approve-table="no" title="Approve">YES</a>
                <a href="javascript:;" class="btn btn-border white-bg black close" title="Cancel">NO</a>
            </div>
        </div>
    </div>
    <div class="popup p-0 select-page-popup" style="max-width: 500px;">
        <span class="close_page close py-3">×</span>
        <div class="popup-header">
            <p class="f-18 text-center">Select page</p>
        </div>
        <div class="popup-body px-3 py-1">
            <div class="py-2 pages_list">
                <a href="javascript:;" class="btn red-bg white mr-4 close choose_page" data-title="" data-url="" title="Approve">Approve</a>
            </div>
        </div>
    </div>
    <div class="popup p-0 blog-category-popup" style="max-width: 500px">
        <span class="close_page close py-3">×</span>
        <div class="popup-header">
            <p class="f-18 text-center semibold category-title">Tags</p>
        </div>
        <div class="popup-body p-5">
            <form action="admin/blog/add_category" id="category-form" method="POST">
                <div class="input-container mb-0" id="category_title_container">
                    <input type="text" name="title" id="category_title" maxlength="255" class="line-input f-16 bold black red make_slug" data-slug_target="#category_slug" placeholder="Enter" value="" />
                </div>
                <div class="input-container flex aic" id="category_slug_container">
                    <p style="font-size: 12px;white-space: nowrap;margin-right: 15px;color: #999">URL PART</p>
                    <input type="text" name="slug" id="category_slug" class="line-input" value="" style="border: none">
                </div>
                <?php if(isset($languages)){ ?>
                <div class="input-container" id="category_container" style="text-transform: capitalize">
                    <select name="language" id="category_language" class="line-select f-14" style="text-transform: capitalize">
                        <option value="" style="text-transform: capitalize">Select language</option>
                            <?php foreach($languages as $single){ ?>
                                <option value="<?php echo $single['id']; ?>" style="text-transform: capitalize"><?php echo $single['title']; ?></option>
                            <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <div class="flex aic jcc">
                    <button type="submit" class="btn black-bg white">ADD TAG</button>
                </div>
            </form>
        </div>
    </div>
    <div class="popup p-0 csv-upload-popup" style="max-width: 90vw;min-width: 500px;width: 100%;">
        <span class="close_page close py-3" onclick="window.location.reload();">×</span>
        <div class="popup-header">
            <p class="f-18 text-center semibold category-title">UPLOAD LOCATIONS LIST</p>
        </div>
        <div class="popup-body p-5 text-center">
            <form action="admin/locations/csv_upload" id="csv_upload-form" method="POST">
                <label>CSV FILE</label>
                <div class="input-container mb-2" id="csv_upload_container">
                    <input type="file" name="csv_file" id="csv_file" class="no-border px-0 mt-2 mb-4 mx-auto" accept="csv" style="opacity: 0;position: absolute;top: 0;left: 0;right: 0;bottom: 0;z-index: 0;width: 100%;height: 100%;" />
                    <button type="button" onclick="$('#csv_file').click();" style="position: relative;margin-top: 30px;margin-bottom: 40px;z-index: 1;" class="btn btn-border white-bg black">BROWSE CSV FILE</button>
                </div>
                <div class="flex aic jcc">
                    <button type="submit" class="btn black-bg white px-5">UPLOAD</button>
                </div>
            </form>
            <div class="csv_list" style="max-height: 80vh;overflow-y: auto;padding: 10px;"></div>
        </div>
    </div>
    <div class="popup p-0 jets-types-popup" style="max-width: 500px">
        <span class="close_page close py-3">×</span>
        <div class="popup-header">
            <p class="f-18 text-center semibold category-title">Jet Types</p>
        </div>
        <div class="popup-body p-5">
            <form action="admin/jets/add_type" id="jets-types-form" method="POST">
                <div class="input-container mb-5" id="jets_types_title_container">
                    <input type="text" name="title" id="jets_types_title" maxlength="255" class="line-input f-16 bold black red make_slug" data-slug_target="#types_slug" placeholder="Enter" value="" />
                </div>
                <!-- <div class="input-container flex aic" id="category_slug_container">
                    <p style="font-size: 12px;white-space: nowrap;margin-right: 15px;color: #999">URL PART</p>
                    <input type="hidden" name="slug" id="category_slug" class="line-input" value="" style="border: none">
                </div> -->
                <input type="hidden" name="slug" id="types_slug" class="line-input" value="" style="border: none">
                <?php if(isset($languages)){ ?>
                <div class="input-container" id="jets_types_container" style="text-transform: capitalize">
                    <select name="language" id="jets_types_language" class="line-select f-14" style="text-transform: capitalize">
                        <option value="" style="text-transform: capitalize">Select language</option>
                            <?php foreach($languages as $single){ ?>
                                <option value="<?php echo $single['id']; ?>" style="text-transform: capitalize"><?php echo $single['title']; ?></option>
                            <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <div class="flex aic jcc">
                    <button type="submit" class="btn black-bg white">ADD TYPE</button>
                </div>
            </form>
        </div>
    </div>
    <div class="popup p-0 project-tags-popup" style="max-width: 500px">
        <span class="close_page close py-3">×</span>
        <div class="popup-header">
            <p class="f-18 text-center semibold category-title">Project category</p>
        </div>
        <div class="popup-body p-5">
            <form action="admin/projects/add_category" id="tags-form" method="POST">
                <div class="input-container mb-0" id="category_title_container">
                    <input type="text" name="title" id="category_title" maxlength="255" class="line-input f-16 bold black red make_slug" data-slug_target="#tags_slug" placeholder="Enter" value="" />
                </div>
                <div class="input-container flex aic" id="category_slug_container">
                    <p style="font-size: 12px;white-space: nowrap;margin-right: 15px;color: #999">URL PART</p>
                    <input type="text" name="slug" id="tags_slug" class="line-input" value="" style="border: none">
                </div>
                <?php if(isset($languages)){ ?>
                <div class="input-container" id="category_container" style="text-transform: capitalize">
                    <select name="language" id="category_language" class="line-select f-14" style="text-transform: capitalize">
                        <option value="" style="text-transform: capitalize">Select language</option>
                            <?php foreach($languages as $single){ ?>
                                <option value="<?php echo $single['id']; ?>" style="text-transform: capitalize"><?php echo $single['title']; ?></option>
                            <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <div class="flex aic jcc">
                    <button type="submit" class="btn black-bg white">ADD CATEGORY</button>
                </div>
            </form>
        </div>
    </div>

</div>
<div class="msg-popup">
    <span class="close_popup" style="display: none;">×</span>
    <p class="m-0">Message</p>
</div>