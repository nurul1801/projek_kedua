<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php include "header3.php"; ?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
        <h1><marquee>KRITIK DAN SARAN</marquee></h1>


            <?php 

            if(@$_GET['pesan']=="hapusBerhasil"){

            ?>
                    <div class="alert alert-success">
                    Data Berhasil Dihapus!
                    </div>
            <?php

            }

            ?>


        <table  class="table table-bordered table-hover" id="data-table">
        <thead>
            
        </thead> 
        <tbody>
        <?php

        include "../koneksi.php";
        $sql=$koneksi->query("select * from saran");

        while($row= $sql->fetch_assoc()){
        ?>

            <table  class="table table-bordered table-hover" id="data-table">
        <thead>
            <tr>
                <th>nama</th><th>alamat</th><th>email</th><th>kritik</th><th>saran</th>
            </tr> 
                 <tr>
                <td><?php echo $row['nama']?></td>
                <td><?php echo $row['alamat']?></td>
                <td><?php echo $row['email']?></td>
                <td><?php echo $row['kritik']?></td>
                <td><?php echo $row['saran']?></td>
                
            
            </tr>        
            </tr>

        <?php    
        }
        ?>
        </tbody>
        </table>
        </div>
    </div>
</div>


