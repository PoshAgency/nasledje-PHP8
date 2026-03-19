<ol class="dd-list">
<?php
if(isset($tree_table) AND count($tree_table) > 0){
    foreach ($tree_table as $data_key => $single) {
?>

											<li class="dd-item dd3-item" data-id="<?php echo isset($single['id']) ? $single['id'] : 0; ?>">
												<div class="dd-handle dd3-handle">&nbsp;</div>
												<div class="dd3-content">
													<div class="dd3-flex">
                                                        <span class="only_title">
                                                            <?php echo isset($single['title']) ? $single['title'] : '--no-data--'; ?>
                                                        </span>
                                                        <div class="nestable-buttons">
                                                            <span class="item-status <?php echo isset($single['style_status']) ? 'bg-'.$single['style_status'] : 'bg-info'; ?>"
                                                            title="<?php if(isset($single['status'])){
                                                                            switch($single['status']) {
                                                                                case 0:
                                                                                    echo 'Draft';
                                                                                    break;
                                                                                case 1:
                                                                                    echo 'Inactive';
                                                                                    break;
                                                                                case 2:
                                                                                    echo 'Active';
                                                                                    break;
                                                                            }
                                                                        }else{
                                                                            echo 'Active';
                                                                        }; ?>"></span>
                                                            <button class="btn btn-xs white-bg black no-border edit_button" data-id="<?php echo isset($single['id']) ? $single['id'] : 0; ?>">Edit</button>
                                                            <button class="btn btn-xs red-bg no-border remove_button" data-id="<?php echo isset($single['id']) ? $single['id'] : 0; ?>">×</button>
                                                        </div>
                                                    </div>
												</div>
<?php
if(count($single['childern']) > 0)
{
	//var_dump($single['childern']);
	$data['tree_table'] = $single['childern'];
    echo view('admin/menu/menu_items_view', $data);
}
?>
											</li>
<?php
}
}
?>
										</ol>