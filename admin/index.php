<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php include "header.php"; ?>
<div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
					<div class="jumbotron">

						<h2><marque>SELAMAT DATANG DI WELLNESS LIFESTYLE </marque></h2>
						<p>Temukan Harmoni di Setiap Langkah Anda</p>
						<p>Panduan holistik untuk kesehatan mental, nutrisi seimbang, dan kedamaian batin.</p>
						<img src="gambar10.jpg" alt="Berisi Keterangan Gambar" width="1300" height="600" />
				</div>
      		</div>
		</div>
</div><!-- Akhir Jumbotron -->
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

		  <script src="bootstrap/js/jquery.min.js"></script>
	<script src="bootstrap/js/bootstrap.min.js"></script>
	<script src="bootstrap/js/dataTables.bootstrap.min.js"></script>
	<script src="bootstrap/js/jquery.dataTables.js"></script>
	<script src="bootstrap/js/scripts.js"></script>
	</body>

