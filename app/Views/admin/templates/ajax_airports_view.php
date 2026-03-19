<ul>
<?php
$c=0;
foreach($airports as $single){
$c++;
?>
    <li data-ident="<?php echo (isset($single['ident']) AND $single['ident'] != '') ? $single['ident'] : ''; ?>" data-municipality="<?php echo (isset($single['municipality']) AND $single['municipality'] != '') ? $single['municipality'] : ''; ?>" data-iata_code="<?php echo (isset($single['iata_code']) AND $single['iata_code'] != '') ? $single['iata_code'] : ''; ?>" onclick="select_airport(this)">
        <b><mark><?php echo (isset($single['ident']) AND $single['ident'] != '') ? $single['ident'] : ''; ?></mark></b>: <b><?php echo (isset($single['iata_code']) AND $single['iata_code'] != '') ? $single['iata_code'] . ', ' : ''; ?></b> <?php echo (isset($single['municipality']) AND $single['municipality'] != '') ? $single['municipality'] : ''; ?><br><?php echo (isset($single['name']) AND $single['name'] != '') ? $single['name'] : ''; ?>
    </li>
<?php } ?>
</ul>