    <!-- START THE FEATURETTES -->
<div class="container marketing">
    <hr class="featurette-divider">
<?php while($row_quem_somos_texto = mysqli_fetch_assoc($resultado_quem_somos_texto)){?>
    <div class="row featurette">
      <div class="col-md-7">
        <h2 class="featurette-heading fw-normal lh-1"><?php echo $row_quem_somos_texto['titulo']; ?></span></h2>
        <p class="lead"><?php echo $row_quem_somos_texto['texto']; ?></p>
      </div>
      <div class="col-md-5">
		  <div class="bd-placeholder-img bd-placeholder-img-lg featurette-image img-fluid mx-auto" width="500" height="500" style="background-image: url('imgs-sistema/img-quem-somos/<?php echo $row_quem_somos_texto['foto_principal']; ?>'); height: 100vh; background-size: cover;">
		  </div>
      </div>
    </div>
<?php }?>
    <hr class="featurette-divider">
</div>