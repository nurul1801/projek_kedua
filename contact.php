<?php include "header.php"; ?>
		
		<!-- Awal Page -->
		<div class="container">
		<!-- Awal baris -->
		<div class="row">
			<div class="col-md-12"><!-- Awal Kolom Pertama -->
			<div class="panel panel-default">
				<div class="panel-body">
				<h2 style="text-muted"><span class="glyphicon glyphicon-list"></span> Contact</h2>
				<?php 

					if(@$_GET['pesan']=="inputBerhasil"){

					?>
									<div class="alert alert-success">
									Terima kasih, pesan anda sudah terkirim!
									</div>
					<?php

					}

					?>
					<form action="proses-komentar.php" method="post">
						<table class="table table-hover">
							<tr>
								<td>Nama Lengkap
								<input type="text" name="nama" class="form-control input-md" placeholder="Isikan nama anda dengan lengkap" required>
								</td>
							</tr>
							<tr>
								<td>Alamat Email
								<input type="email" name="email" class="form-control input-md" placeholder="Isikan alamat email yang masih aktif" required>
								</td>
							</tr>
							<tr>
								<td>Alamat Lengkap
								<input type="text" name="alamat lengkap" class="form-control input-md" placeholder="Isikan alamat lengkap anda" required>
								</td>
							</tr>
							<tr>
								<td>No Hp
								<input type="number" name="No Hp" class="form-control input-md" placeholder="Isikan no Hp yang masih aktif" required>
								</td>
							</tr>
							<tr>
								<td>Pilih Metode Pembayaran
									<select class="form-control" name="destination">
										<option value="Membership Starter">BRI</option>
										<option value="Membership Silver">ALFAMART</option>
										<option value="Membership Gold">DANA</option>
										<option value="Membership Platinum">COD</option>
										<option value="Other">Other</option>
									</select>									
								</td>
							<tr>
								<td>Pesan
								<textarea name="pesan" class="form-control input-md" required> </textarea>
								</td>
							</tr>
							<tr>
								<td>
								<input type="submit" value="Kirim" class="btn btn-success "> <input type="reset" value="Batal" class="btn btn-danger">
								</td>
							</tr>
						</table>
					</form>
				</div>
     
<!-- FOOTER -->
		 <footer>
			<div class="container text-center">
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.448167644829!2d98.50250827381419!3d3.7119636494376125!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3036d50073745207%3A0x6f489c3bb24647f4!2sKarang%20rejo!5e0!3m2!1sid!2sid!4v1749023811968!5m2!1sid!2sid" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="col-md-6 float-md-end mb-3 crop-img" width="300" height="300"></iframe>
			<br>
			<br>
			<br>
			<br>
			<br>
			  <p>&copy; NurulHasanah</p>
			  <p><strong>Alamat:</strong> Karang Rejo,Stabat,Langkat</p>
			  <p>
				<strong>Email:</strong> wellneslifestyle.com |
				<strong>Telp:</strong> 0812-3985-7834
			  </p>
			</div>
		  </footer>
	</div><!-- Akhir FOOTER -->
		
	<script src="bootstrap/js/jquery.min.js"></script>
	<script src="bootstrap/js/bootstrap.min.js"></script>
	<script src="bootstrap/js/dataTables.bootstrap.min.js"></script>
	<script src="bootstrap/js/jquery.dataTables.js"></script>
	<script src="bootstrap/js/scripts.js"></script>
	</body>
