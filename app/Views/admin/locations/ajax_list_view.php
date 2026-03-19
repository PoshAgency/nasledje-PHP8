<?php if(isset($data) AND is_array($data) AND count($data) > 0) { ?>
    <?php
    // echo '<pre>';
    // print_r($data);
    // die();        
    ?>
    <style>
        th, td {
            color: #333;
            text-align: left;
        }
    </style>
    <table style="font-size: 12px;width: 100%;">
        <tr>
            <th>Naziv</th>
            <th>Adresa</th>
            <th>Telefon</th>
            <th>Map URL</th>
            <th>Valute</th>
            <th>Slanje</th>
            <th>Primanje</th>
            <th>Intra</th>
        </tr>
        <?php foreach ($data as $key => $single) { ?>
        <tr data-key="<?php echo $key; ?>">
            <td><?php echo isset($single['title']) ? $single['title'] : 'NO TITLE'; ?></td>
            <td><?php echo isset($single['address']) ? $single['address'] : 'NO ADDRESS'; ?></td>
            <td><?php echo isset($single['phone']) ? $single['phone'] : 'NO PHONE'; ?></td>
            <td><?php echo isset($single['maps_url']) ? $single['maps_url'] : 'NO MAPS_URL'; ?></td>
            <td><?php echo isset($single['currencies']) ? $single['currencies'] : 'NO CURRENCIES'; ?></td>
            <td><?php echo isset($single['slanje_novca']) ? $single['slanje_novca'] : 'NO SLANJE_NOVCA'; ?></td>
            <td><?php echo isset($single['platni_promet']) ? $single['platni_promet'] : 'NO PLATNI_PROMET'; ?></td>
            <td><?php echo isset($single['intra']) ? $single['intra'] : 'NO INTRA'; ?></td>
            <td><?php echo isset($single['updated']) ? $single['updated'] : 'X'; ?></td>
            <td><?php echo isset($single['saved']) ? $single['saved'] : '<span style="color: red">X</span>'; ?></td>
        </tr>        
        <?php } ?>
        <tr>
            <td colspan="9">
                <div class="flex aic jcr">
                    <p class="mr-3"><span style="color: red">X</span> Lokacija pod tim nazivom vec postoji u bazi</p>
                    <p><span style="color: green">✔</span> Lokacija upisana u bazu</p>
                </div>
            </td>
        </tr>
    </table>
<?php } ?>
