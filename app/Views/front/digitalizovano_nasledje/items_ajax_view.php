<?php
foreach($all_categories as $single) {
?>
<div class="col-lg-12 category-item" data-category-id="<?php echo $single['id']; ?>">
    <a href="digitalizovano_nasledje/kategorija/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>" class="mil-blog-card mil-blog-card-hori mil-more mil-mb-60">
        <div class="mil-cover-frame mil-up">
            <img src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ''; ?>" alt="cover">
        </div>
        <div class="mil-post-descr">
            <h4 class="mil-up mil-mb-30"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></h4>
            <p class="mil-post-text mil-up mil-mb-30"><?php echo (isset($single['description']) AND $single['description'] != '') ? $single['description'] : ''; ?></p>
            <div class="mil-link mil-dark mil-arrow-place mil-up">
                <span>Detaljnije</span>
            </div>
        </div>
    </a>
</div>
<?php 
}

if(empty($all_categories)) {
?>
<div class="col-lg-12">
    <div class="mil-center mil-p-60-60">
        <h4>Nema rezultata za izabrani tag</h4>
        <p>Pokušajte sa drugim tagom ili izaberite "SVE" da vidite sve kategorije.</p>
    </div>
</div>
<?php
}
?>

