    <!-- START THE FEATURETTES -->
<div class="container marketing">
    <hr class="featurette-divider">

    <div class="row featurette">
	 <div class="col-md-5">
		  <div class="bd-placeholder-img bd-placeholder-img-lg featurette-image img-fluid mx-auto" width="500" height="500" style="background-image: url('img/banner/banner-locucao3.jpg'); height: 100vh; background-size: cover;">
		  </div>
      </div>
      <div class="col-md-7">
        <h2 class="featurette-heading fw-normal lh-1">Contato</h2>
        <p class="lead">
		Aqui estão nossos Pricipais meios de contato, só clicar e conversar.
		</p>
		<?php while($row_quem_somos_contato = mysqli_fetch_assoc($resultado_quem_somos_contato)){?>
		<ol class="list-group list-group-numbered">
		  <li class="list-group-item d-flex justify-content-between align-items-start">
			<div class="ms-2 me-auto">
			  <div class="fw-bold">Facebook</div>
			</div>
			<span class="badge bg-light rounded-pill"><a href="<?php echo $row_quem_somos_contato['facebook']; ?>"><img src="img/ico-face.png" width="30"></a></span>
		  </li>
		  <li class="list-group-item d-flex justify-content-between align-items-start">
			<div class="ms-2 me-auto">
			  <div class="fw-bold">Instagram</div>
			</div>
			<span class="badge bg-light rounded-pill"><a href="<?php echo $row_quem_somos_contato['instagram']; ?>"><img src="img/ico-insta.png" width="30"></a></span>
		  </li>
		  <li class="list-group-item d-flex justify-content-between align-items-start">
			<div class="ms-2 me-auto">
			  <div class="fw-bold">WhatsApp</div>
			</div>
			<span class="badge bg-light rounded-pill"><a href="https://api.whatsapp.com/send?phone=55<?php echo $row_quem_somos_contato['whatsapp']; ?>"><img src="img/ico-whats.png" width="30"></a></span>
		  </li>
		</ol>
		<?php }?>
		
      </div>
     
    </div>

    <hr class="featurette-divider">
</div>