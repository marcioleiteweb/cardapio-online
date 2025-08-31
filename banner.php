<?php

	//Buscar os dados referente ao usuario situado neste id
	$result_banner_home_verifica = "SELECT * FROM banner_home LIMIT 1";
	$resultado_banner_home_verifica = mysqli_query($conn, $result_banner_home_verifica);
	$row_banner_home_verifica = mysqli_fetch_assoc($resultado_banner_home_verifica);
	
	$id_banner_primeiro = $row_banner_home_verifica['id'];
	
	//Buscar os dados referente ao usuario situado neste id
	$result_banner_home_primeiro = "SELECT * FROM banner_home LIMIT 1";
	$resultado_banner_home_primeiro = mysqli_query($conn, $result_banner_home_primeiro);
	
	//Buscar os dados referente ao usuario situado neste id
	$result_banner_home = "SELECT * FROM banner_home WHERE id != '$id_banner_primeiro'";
	$resultado_banner_home = mysqli_query($conn, $result_banner_home);	
?>
  <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
	<?php while($row_banner_home_primeiro = mysqli_fetch_assoc($resultado_banner_home_primeiro)){?>
      <div class="carousel-item active">
		<div class="bg-image" style="background-image: url('imgs-sistema/img-banner-home/<?php echo $row_banner_home_primeiro['link_foto_banner']; ?>'); height: 100vh; background-size: cover;">
		</div>
        <div class="container">
           <div class="carousel-caption bg-texto-banner">
            <h1><?php echo $row_banner_home_primeiro['nome_banner']; ?></h1>
            <p><?php echo $row_banner_home_primeiro['texto_banner']; ?></p>
          </div>
        </div>
      </div>
	<?php }?>
	<?php while($row_banner_home = mysqli_fetch_assoc($resultado_banner_home)){?>
      <div class="carousel-item">
        <div class="bg-image" style="background-image: url('imgs-sistema/img-banner-home/<?php echo $row_banner_home['link_foto_banner']; ?>'); height: 100vh; background-size: cover;">
		</div>
        <div class="container">
          <div class="carousel-caption bg-texto-banner">
            <h1><?php echo $row_banner_home['nome_banner']; ?></h1>
            <p><?php echo $row_banner_home['texto_banner']; ?></p>
          </div>
        </div>
      </div>
	  <?php }?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>