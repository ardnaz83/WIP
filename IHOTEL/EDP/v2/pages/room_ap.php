<?php
$query = mysqli_query($conn, "SELECT * FROM user where username = '$_SESSION[username]'") or die ('Error '.mysqli_error($conn));
	$data = mysqli_fetch_assoc($query);
if ($_SESSION['level']!=1){
?>
<div class="docs-section">
	<h6 class="docs-header">Access Point</h6>
	<div class="row">
		<?php
		if ($_GET['p']=='room_ap'){
			if (isset($_GET['detail'])){
				if (isset($_GET['id'])){
					$ap_id = $_GET['id'];
					$query = mysqli_query($conn, "SELECT * FROM room_ap WHERE ap_id = $ap_id ") or die('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array($query);
					?>
					<div class="nine columns ">
						<form method="post" action="">
							<label for="">AP Name : <?php echo $data['ap_name'];?> </label>
							<label for="">Mac Address     : <?php echo $data['mac_address'];?></label>
							<label for="">Model   : <?php echo $data['model'];?> </label>
							<label for="">Satus   : <?php echo $data['status'];?> </label>
							<label for="">Checked   : <?php echo $data['check_date'];?> </label>
							<textarea class="u-full-width" name="remarks" readonly="" style="border: none; height: 120px;"><?php echo $data['remarks']; ?></textarea>
						</form><hr><a href="?p=room_ap" >Close</a>
					</div>
					<?php
				}
			}
			?>
			<div class="twelve columns ">
				<?php
				if (isset($_GET['deleted'])){
					?>
					<b class="fa fa-info-circle"></b><i> Data Deleted successfully!</i>
					<?php
				} 
				?>
				<table id="example" class="hover" style="width:100%">
					<thead>
						<tr>
							<th># No</th>
							<th>AP Name</th>
							<th>MAC Address</th>
							<th>Status</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$query = mysqli_query($conn, "SELECT * FROM room_ap order by ap_name ASC;")or die(mysql_error());
						$no = 1;
						while ($data = mysqli_fetch_array($query)){
							?>
							<tr>
								<td ><?php echo $no++; ?></td>
								<td>
									<a href="?p=room_ap&detail&id=<?php echo $data['ap_id']; ?>"><?php echo $data['ap_name']; ?></a>
								</td>
								<td><?php echo $data['mac_address']; ?></td>
								<td><?php echo $data['status']; ?></td>
							</tr>
							<?php
						}
						?>
					</tbody>
				</table>
			</div>
			<?php
		}
		?>
	</div>
</div>
<?php
}
else {
	include 'mod/room_ap.php';
}
?>

