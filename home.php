<?php
	$result_banner1 = "SELECT *
						FROM ads_home_topo
						WHERE id = (SELECT MIN(id) FROM ads_home_topo)";
	$resultado_banner1 = mysqli_query($conn , $result_banner1);
	$row_banner1 = mysqli_fetch_assoc($resultado_banner1);
	
	$id_primeiro = $row_banner1['id']; 

	$result_banner = "SELECT * FROM ads_home_topo WHERE id != '$id_primeiro'";
	$resultado_banner = mysqli_query($conn , $result_banner);
	
	
?>  
<div id="carouselExample" class="carousel slide margem-top-banner">
  <div class="carousel-inner">
  
    <div class="carousel-item active">
      <img src="<?php echo "imgs-sistema/img-ads/ads-topo/".$row_banner1['foto']; ?>" class="d-block w-100" alt="...">
    </div>
	
<?php while($row_banner = mysqli_fetch_assoc($resultado_banner)){?>	
    <div class="carousel-item">
      <img src="<?php echo "imgs-sistema/img-ads/ads-topo/".$row_banner['foto']; ?>" class="d-block w-100" alt="...">
    </div>
<?php }?>	
	
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">anterior</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Proximo</span>
  </button>
</div>


 <div class="container marketing">
 
  <div class="container">
  
  <div class="d-flex justify-content-center"><h2>Categorias</h2></div>
		<?php 
		$result_categoria = "SELECT * FROM categorias_produtos";
		$resultado_categoria = mysqli_query($conn , $result_categoria);
		
		if(isset($_GET['cat'])){
			$cat = $_GET['cat'];	
		}else{
			$cat = 0;
		}
		?>
        <!-- Carrossel -->
        <div class="owl-carousel owl-theme">
		<?php while($row_categoria = mysqli_fetch_assoc($resultado_categoria)){?>
		<a href="?cat=<?php echo $row_categoria['id']; ?>" style="text-decoration:none;">
            <div class="card">
                <img class="desktop d-flex justify-content-center" src="img/icone-cat.png" alt="Imagem 1">
                <h3 class="titulo-cat"><?php echo $row_categoria['nome']; ?></h3>
            </div>
		</a>
		<?php }?>
        </div>
    </div>
 </div>
 
<?php 
$result_selec = "SELECT * FROM categorias_produtos WHERE id = '$cat'";
$resultado_selec = mysqli_query($conn , $result_selec);
$row_selec = mysqli_fetch_assoc($resultado_selec);



//Determina se a Loja Esta Ligada
$result_chave_mostra = "SELECT * FROM power_chave LIMIT 1";
$resultado_chave_mostra = mysqli_query($conn, $result_chave_mostra);
$row_chave_mostra = mysqli_fetch_assoc($resultado_chave_mostra);
?>

<?php if($row_chave_mostra['chave'] == 2){?>
<div id="produtos" class="container marketing divis">
	<div class="d-flex justify-content-center">
		<button type="submit" class="btn btn-danger"><h2>Loja Desativada, volte em breve!</h2></button>
	</div>
</div>
<?php }elseif($row_chave_mostra['chave'] == 1){?>
<div id="produtos" class="container marketing divis">
		 <div class="d-flex justify-content-center">
		 <h2>
		<?php
		if(isset($_POST['pesquisar'])){
			//busca no banco o termo pesquisado
			$pesquisar = $_POST['pesquisar'];
			$result_busca_home = "SELECT * FROM produtos WHERE nome LIKE '%".$pesquisar."%' LIMIT 30";
			$resultado_busca_home = mysqli_query($conn, $result_busca_home);
	
			$msg = "Produto Encontrado";
		}else{
			$msg = "Selecione a Categoria";
		}
			if(isset($row_selec)){
				echo $row_selec['nome'];	
			}else{
				echo "$msg";
			}

		?>
		 </h2>
		</div>
		<?php 
		if($cat == 0){
			//mostra todos os produtos
			$result_produto = "SELECT * FROM produtos";
			$resultado_produto = mysqli_query($conn , $result_produto);
		}else{
			$result_produto = "SELECT * FROM produtos WHERE categorias_produto_id = '$cat'";
			$resultado_produto = mysqli_query($conn , $result_produto);
		}
		?>
		<?php if(isset($_POST['pesquisar'])){?>
			<?php
			while($row_produto = mysqli_fetch_assoc($resultado_busca_home)){	
			?>
				<div class="card text-center">
					<img src="imagem_produto/<?php echo $row_produto['foto']; ?>" alt="Imagem 1">
					<h6><?php echo $row_produto['nome']; ?></h6>
					<h6><?php echo "R$ ". number_format($row_produto['preco'],2,",","."); ?></h6>
					<p><a href="add_carrinho.php?idProduto=<?php echo $row_produto['id']; ?>" class="btn btn-block btn-lg btn-success">FAZER PEDIDO</a></p>
				</div>
			<?php }?>
		<?php }else{ ?>
			<?php
			while($row_produto = mysqli_fetch_assoc($resultado_produto)){	
			?>
				<div class="card text-center">
					<img src="imagem_produto/<?php echo $row_produto['foto']; ?>" alt="Imagem 1">
					<h6><?php echo $row_produto['nome']; ?></h6>
					<h6><?php echo "R$ ". number_format($row_produto['preco'],2,",","."); ?></h6>
					<p><a href="add_carrinho.php?idProduto=<?php echo $row_produto['id']; ?>" class="btn btn-block btn-lg btn-success">FAZER PEDIDO</a></p>
				</div>
			<?php }?>
		<?php }?>
 </div>
 <?php }?>
 
<div class="clearfix"></div>

    <hr class="featurette-divider">

    <!-- /END THE FEATURETTES -->

  </div><!-- /.container -->