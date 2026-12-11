<?php
$query = mysqli_query($conn, "SELECT * FROM user where username = '$_SESSION[username]'") or die ('Error '.mysqli_error($conn));
	$data = mysqli_fetch_assoc($query);
if ($_SESSION['level']!=1){
?>
<div class="docs-section">
	<h6 class="docs-header">Guest Room LAN Cable </h6>
	<div class="row">
		<?php
		if ($_GET['p']=='room_lan'){
			if (isset($_GET['detail'])){
				if (isset($_GET['id'])){
					$lan_id = $_GET['id'];
					$query = mysqli_query ($conn, "SELECT * FROM room_lan WHERE lan_id = $lan_id ") or die ('Error : '.mysqli_error($conn));
					$data = mysqli_fetch_array($query);
					?>
					<div class="nine columns ">
						<form method="post" action="">
							<label for="">LAN Name : <?php echo $data['lan_name'];?> </label>
							<label for="">Status   : <?php echo $data['status'];?> </label>
							<label for="">Checked  : <?php echo $data['check_date'];?> </label>
							<label>Remarks</label>
							<textarea class="u-full-width" name="remarks" readonly="" style="border: none;"><?php echo $data['remarks']; ?></textarea>
							<a href="?p=room_lan" >Close</a>
						</form>
					</div>
					<?php
				}
			}
			?>
			<div class="twelve columns ">
				<table id="example" class="hover" style="width:100%">
					<thead>
						<tr>
							<th># No</th>
							<th>LAN Name</th>
							<th>Status</th>
							<th>Checked</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$query = mysqli_query($conn, "SELECT * FROM room_lan order by lan_name ASC;")or die(mysql_error());
						$no = 1;
						while ($data = mysqli_fetch_array($query)){
							?>
							<tr>
								<td><?php echo $no++; ?></td>
								<td>
									<a href="?p=room_lan&detail&id=<?php echo $data['lan_id']; ?>">LAN <?php echo $data['lan_name']; ?></a>
								</td>
								<td><?php echo $data['status']; ?></td>
								<td><?php echo $data['check_date']; ?></td>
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
	include 'mod/room_lan.php';
}
?>