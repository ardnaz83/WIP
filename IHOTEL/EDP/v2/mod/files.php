<div class="row">
  <a  href="?p=files&corridor_ap">Corridor AP</a>
  <a  href="?p=files&ip_address">LAN</a>
</div>
<div class="docs-section">
<?php
if ($_GET['p']=='files'){
  if (isset($_GET['corridor_ap'])){
  ?>
<p><strong>Corridor Ceiling AP </strong></p>
  <div class="">
    <table id="example" class="hover compact" style="width:100%">
      <thead>
        <tr>
           <td>No</td>
           <td>Level</td>
           <td>AP Name</td>
           <td>Range</td>
           <td>Remarks</td>
        </tr>
      </thead>
      <tbody>
        <?php
        $feed = 'https://docs.google.com/spreadsheets/d/e/2PACX-1vRi1e9b-nbtzIpj_Eb4Jy5PuP7YkBvb2WxVu-A5K76iTdj28_y9FasCO4Kw0ypUGQ/pub?gid=1705186234&single=true&output=csv';
        // variabel ini akan digunakan untuk melooping data
          $keys = array();
          $newArray = array();
          //fungsi untuk mengkonversi csv ke array asosiatif
          function csvToArray($file, $delimiter) {
            if (($handle = fopen($file, 'r')) !== FALSE) {
               $i = 0; 
               while (($lineArray = fgetcsv($handle, 4000, $delimiter, '"')) !== FALSE) {
                for ($j = 0; $j < count($lineArray); $j++) {
                  $arr[$i][$j] = $lineArray[$j]; 
                }
                $i++; 
               }
               fclose($handle); 
            }
            return $arr;
          }
          // menjalankan fungsi dan memasukan data ke variabel $data 
          $data = csvToArray($feed, ',');
          $count = count($data) - 1;
          //row pertama digunakan untuk nama/header
          $labels = array_shift($data);  
          //membuat nama-nama key dari header
          foreach ($labels as $label) {
            $keys[] = $label;
          }
           //menggabungkan key dan value
          for ($j = 0; $j < $count; $j++) {
            $d = array_combine($keys, $data[$j]);
            $newArray[$j] = $d;
          }
          //include('data.php'); 
           $no = 1;
        ?>
        <!-- $newArray adalah variabel yang didapatkan dari data.php  -->
        <?php foreach ($newArray as $value) {
          ?>
          <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $value["Level"]; ?></td>
            <td><?php echo $value["Access_Point"]; ?></td>
            <td><?php echo $value["Range"]; ?></td>
            <td><?php echo $value["Remarks"]; ?></td>
          </tr>
          <?php
        }
        ?>
      </tbody>
    </table>
  </div>
  <?php
}
elseif (isset($_GET['ip_address'])){
  ?>
<p><strong>LAN IP Address</strong></p>
  <div class="">
    <table id="example" class="hover compact" style="width:100%">
      <thead>
        <tr>
           <td>No</td>
           <td>Level</td>
           <td>Location</td>
           <td>Host</td>
           <td>IP Address</td>
           <td>Route</td>
           <td>Remarks</td>
        </tr>
      </thead>
      <tbody>
        <?php
        $feed = 'https://docs.google.com/spreadsheets/d/e/2PACX-1vRi1e9b-nbtzIpj_Eb4Jy5PuP7YkBvb2WxVu-A5K76iTdj28_y9FasCO4Kw0ypUGQ/pub?gid=2133417926&single=true&output=csv';

        // variabel ini akan digunakan untuk melooping data
          $keys = array();
          $newArray = array();

          //fungsi untuk mengkonversi csv ke array asosiatif
          function csvToArray($file, $delimiter) {
            if (($handle = fopen($file, 'r')) !== FALSE) {
               $i = 0; 
               while (($lineArray = fgetcsv($handle, 4000, $delimiter, '"')) !== FALSE) {
                for ($j = 0; $j < count($lineArray); $j++) {
                  $arr[$i][$j] = $lineArray[$j]; 
                }
                $i++; 
               }
               fclose($handle); 
            }
            return $arr;
          }
          // menjalankan fungsi dan memasukan data ke variabel $data 
          $data = csvToArray($feed, ',');
          $count = count($data) - 1;
          //row pertama digunakan untuk nama/header
          $labels = array_shift($data);  
          //membuat nama-nama key dari header
          foreach ($labels as $label) {
            $keys[] = $label;
          }
           //menggabungkan key dan value
          for ($j = 0; $j < $count; $j++) {
            $d = array_combine($keys, $data[$j]);
            $newArray[$j] = $d;
          }
          //include('data.php'); 
           $no = 1;
        ?>
        <!-- $newArray adalah variabel yang didapatkan dari data.php  -->
        <?php foreach ($newArray as $value) {
          ?>
          <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $value["Level"]; ?></td>
            <td><?php echo $value["Location"]; ?></td>
            <td><?php echo $value["Host"]; ?></td>
            <td><?php echo $value["IP_Address"]; ?></td>
            <td><?php echo $value["Route"]; ?></td>
            <td><?php echo $value["Remarks"]; ?></td>
          </tr>
          <?php
        }
        ?>
      </tbody>
    </table>
  </div>
  <?php
}
}
?>
</div>