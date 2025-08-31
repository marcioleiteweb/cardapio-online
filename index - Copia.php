<?php
	session_start();
	
	include_once("admin/conexao/conexao.php");	
?>


<?php
	if(isset($_SESSION['usuarioIdSite'])){
		$cliente = $_SESSION['usuarioIdSite'];
	}else{
		$cliente = "0";
	}
	$result_produto_carrinho = "SELECT * FROM carrinho WHERE id_cliente = '$cliente'";
	$resultado_produto_carrinho = mysqli_query($conn , $result_produto_carrinho);
	
	
	$result_produto_carrinho_unico = "SELECT * FROM carrinho WHERE id_cliente = '$cliente' LIMIT 1";
	$resultado_produto_carrinho_unico = mysqli_query($conn , $result_produto_carrinho_unico);
	$row_produto_carrinho_unico = mysqli_fetch_assoc($resultado_produto_carrinho_unico);
	
	if(isset($row_produto_carrinho_unico)){
		$id_carrinho = $row_produto_carrinho_unico['id'];
	}else{
		$id_carrinho = 0;
	}
	
	
	if(isset($_SESSION['usuarioNomeSite'])){
		$login_ok = $_SESSION['usuarioNomeSite'];
	}else{
		$login_ok = "nao logado";
	}

?>
<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.108.0">
    <title>Cardapio</title>
	<link href="css/bootstrap.css" rel="stylesheet">
	
	   <!-- Inclua o CSS do Owl Carousel -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <!-- Custom styles for this template -->
    <link href="css/carousel.css" rel="stylesheet">
    <link href="css/estilo.css" rel="stylesheet">
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .cart-icon {
            font-size: 24px;
            color: #000;
            position: relative;
        }
        .cart-icon .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: red;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 15px;
			font-weight:600;
        }
    </style>
  </head>
  <body>
  
    <div id="cookie-notification" class="CookieMessage" style="display: none;">
        <div class="CookieMessage-content"> 
          <p>Este site utiliza cookies de navegação para a melhor experiência do usuário. <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModalTermos">Saiba mais</a></p>
          <p><a id="cookie-notification-close" class="CookieMessage-button" href="#">Aceitar</a></p>          
        </div>
    </div>
    <script>
        if (!localStorage.getItem("cookiesAccepted")) { 
        var cookieMessage = document.getElementById('cookie-notification');  
        var closeCookie = document.getElementById('cookie-notification-close');
        
        cookieMessage.style.display = 'block';  
        closeCookie.addEventListener("click", function(e) {  
          e.preventDefault();
          localStorage.setItem("cookiesAccepted", true);
          
          cookieMessage.style.display = 'none';
        });
      }
      
    </script>
    
<header>
  <nav class="navbar navbar-expand-md navbar-light fixed-top bg-branco-sombra bg-light">
    <div class="container">
      <a class="navbar-brand" href="./"><img src="img/logo-locu.png" width="190"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
	<div class="search-container espaco-lateral">
        <form action="./" method="POST" class="search-form">
            <input type="text" name="pesquisar" placeholder="Procure Aqui" required>
            <button type="submit">Pesquisar</button>
        </form>
	</div>
	  
        <ul class="navbar-nav me-auto mb-2 mb-md-0">
		  
        </ul>
       <div class="cart-container espaco-lateral">
            <a href="#" class="cart-icon" id="cart-icon">
                <img src="img/icon-cart.png" alt="Carrinho de Compras">
				<?php
					// Consulta para contar o número de linhas da tabela
					$sql = "SELECT COUNT(*) AS total FROM carrinho WHERE id_cliente = '$cliente'";
					$result = $conn->query($sql);

					// Verifica se a consulta retornou resultados
					if ($result->num_rows > 0) {
						// Obtém a contagem de linhas
						$row = $result->fetch_assoc();
						$linhas = $row["total"];
					} else {
						$linhas = "0";
					}
				?>
                <span class="cart-count"><?php echo "$linhas";?></span>
            </a>
        </div>
		
		
		
	<div class="cart-sidebar" id="cart-sidebar">
        <div class="cart-header">
            <h2>Seu Carrinho</h2>
            <button id="close-cart">&times;</button>
        </div>
        <div class="cart-items">
		
		                     
		<?php while($row_produto_carrinho = mysqli_fetch_assoc($resultado_produto_carrinho)){?>
			<tr>
				<td class="align-middle"><?php echo $row_produto_carrinho['nome_produto']; ?></td>
				<td class="align-middle"><b>R$ <?php echo number_format($row_produto_carrinho['preco_produto'],2,",","."); ?></b></td>
				<td class="align-middle"><a href="remove_carrinho&id=<?php echo $row_produto_carrinho['id']; ?>" class="btn btn-sm btn-danger">X</a></td>
				<br>
			</tr>
		<?php }?>
        </div>
		
		

		<div class="d-flex justify-content-between mb-3">
			<h6></h6>					
			<?php 
			$result_produto_carrinho2 = "SELECT SUM(preco_produto) AS total_preco FROM carrinho WHERE id_cliente = '$cliente'";
			$resultado_produto_carrinho2 = mysqli_query($conn , $result_produto_carrinho2);
			$row_produto_carrinho2 = mysqli_fetch_assoc($resultado_produto_carrinho2);
			
			$total = $row_produto_carrinho2['total_preco'];
			
			//echo "R$ ". number_format($total,2,",",".");
			$frete = 45.50;
			$total_compra = ($total);
			?>
			<div class="d-flex justify-content-between mt-2">
				<h5>Total</h5><br>
				<h5>R$ <?php echo number_format($total_compra,2,",",".");?></h5>
			</div>
		</div>
		
		
		<form class="mb-30" action="admin/administrativo/processa/cadastra/add_pedido.php" method="POST">
			<div class="input-group">
					<input type="hidden" id="valor_total" name="valor_total" value="<?php echo "$total_compra";?>" />
					<input type="hidden" id="id_cliente" name="id_cliente" value="<?php echo "$cliente";?>" />
					<input type="hidden" id="id_carrinho" name="id_carrinho" value="<?php echo $id_carrinho;?>" />
				<div class="input-group-append">
				<button type="submit" name="carro" class="btn btn-block btn-primary font-weight-bold my-3 py-3">Criar Pedido</button>
				</div>
			</div>
		</form>

    </div>
		  <?php if($cliente != 0){?>
			  <a href="#" data-bs-toggle="modal" data-bs-target="#perfil" class="btn btn-outline-success mx-2">
			  Perfil
			  </a>
			 <p>	
			  <b><?php echo "$login_ok"; ?></b>
			</p>
			<a href="admin/sair_site.php" target="_self" class="btn btn-warning mx-2">
			Sair
		  </a>
		  <?php }else{?>
			  <a href="" data-bs-toggle="modal" data-bs-target="#conta" class="btn btn-outline-success mx-2">
			  Cadastro
			  </a>
			   <a href="" data-bs-toggle="modal" data-bs-target="#login" class="btn btn-outline-success mx-2">
			  Login
			  </a>
		  <?php }?>
		
<!-- Modal -->
<div class="modal fade" id="conta" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Cadastro</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
	  				
		 <div class="container theme-showcase" role="main">
			<div class="page-header">
			</div>

			<form class="form-horizontal" method="POST" action="admin/administrativo/processa/cadastra/adm_proc_cad_membro.php" enctype="multipart/form-data">
				<div class="form-group">
					<label class="col-sm-2 control-label">Nome</label>
					<div class="col-sm-10">
						<input type="text" name="nome" required class="form-control" id="inputEmail3" placeholder="Nome Completo">
					</div>
				</div>
				
				<div class="form-group">
					<label class="col-sm-2 control-label">E-mail</label>
					<div class="col-sm-10">
						<input type="email" name="email" required class="form-control" id="inputEmail3" placeholder="Coloque aqui seu melhor email">
					</div>
				</div>
				
				<div class="form-group">
					<label class="col-sm-2 control-label">Senha</label>
					<div class="col-sm-10">
						<input type="password" name="senha" required class="form-control" id="inputPassword3" placeholder="Senha">
					</div>
				</div>
				
				<div class="form-group">
					<label class="col-sm-2 control-label">Celular</label>
					<div class="col-sm-10">
						<input type="numbe" id="celular" name="celular" class="form-control" maxlength="14" id="inputEmail3" placeholder="Celular">
					</div>
				</div>
				
				<div class="form-group">
					<label class="col-sm-2 control-label">Data de Nascimento</label>
					<div class="col-sm-10">
						  <input type="date" class="form-control">
					</div>
				</div>
				
				
				<div class="form-group">
					<label class="col-sm-2 control-label">Rua</label>
					<div class="col-sm-10">
						<input type="text" name="rua" required class="form-control" id="inputEmail3" placeholder="Rua">
					</div>
				</div>
				
				<div class="form-group">
					<label class="col-sm-2 control-label">Bairro</label>
					<div class="col-sm-10">
						<input type="text" name="bairro" required class="form-control" id="inputEmail3" placeholder="Bairro">
					</div>
				</div>

				<div class="form-group">
					<label class="col-sm-2 control-label">Cidade</label>
					<div class="col-sm-10">
						<input type="text" name="cidade" required class="form-control" id="inputEmail3" placeholder="Cidade">
					</div>
				</div>
				
		<div class="form-group">
			<label class="col-sm-2 control-label">Estado</label>
			<div class="col-sm-10">		
				<select class="form-select" name="uf" aria-label="Default select example">
					<option selected value="AC">AC</option>	
					<option value="AL">AL</option>
					<option value="AP">AP</option>
					<option value="AM">AM</option>
					<option value="BA">BA</option>	
					<option value="CE">CE</option>	
					<option value="DF">DF</option>	
					<option value="ES">ES</option>	
					<option value="GO">GO</option>	
					<option value="MA">MA</option>
					<option value="MT">MT</option>
					<option value="MS">MS</option>
					<option value="MG">MG</option>
					<option value="PA">PA</option>	
					<option value="PB">PB</option>	
					<option value="PR">PR</option>
					<option value="PE">PE</option>
					<option value="PI">PI</option>	
					<option value="RJ">RJ</option>
					<option value="RN">RN</option>
					<option value="RS">RS</option>
					<option value="RO">RO</option>	
					<option value="RR">RR</option>	
					<option value="SC">SC</option>
					<option value="SP">SP</option>	
					<option value="SE">SE</option>	
					<option value="TO">TO</option>
				</select>
			</div>
		</div>
				
				
				<div class="form-group">
					<label class="col-sm-2 control-label">CEP</label>
					<div class="col-sm-10">
						<input type="numb" id="cep" name="cep" required class="form-control" maxlength="9" id="inputEmail3" placeholder="CEP">
					</div>
				</div>
				
				
				
				<div class="form-group">
				  <p>
				   <label class="radio-inline col-sm-4"><input type="radio" name="optradio" value="juridica" onclick="pessoa(this.value);">Pessoa Juridica</label>
					<label class="radio-inline col-sm-4"><input type="radio" name="optradio" value="fisica" onclick="pessoa(this.value);">Pessoa Fisica</label>
				  </p>
				  </div>

				<div id="juridica" style="display:none;">
				
				   <div class="form-group">
					<label class="control-label col-sm-2" for="txtCnpj">CNPJ: *</label>
					<div class="col-sm-3">
					  <input type="numbe" class="form-control cnpj" id="cnpj" name="cpf" maxlength="18" placeholder="CNPJ">
					</div>
				  </div>
				  </div>

				  <div id="fisica" style="display:none;">
				  
				   <div class="form-group">
					<label class="control-label col-sm-2" for="txtCPF">CPF: *</label>
					<div class="col-sm-3">
					  <input type="numbe" class="form-control cpf" id="cpf" name="cpf" maxlength="14" placeholder="CPF">
					</div>
					
				  </div>
				  </div>`


		<script id="rendered-js" >
		document.addEventListener('keydown', function(event) { //pega o evento de precionar uma tecla
		  if(event.keyCode != 46 && event.keyCode != 8){//verifica se a tecla precionada nao e um backspace e delete
			var i = document.getElementById("cpf").value.length; //aqui pega o tamanho do input
			if (i === 3 || i === 7) //aqui faz a divisoes colocando um ponto no terceiro e setimo indice
			  document.getElementById("cpf").value = document.getElementById("cpf").value + ".";
			else if (i === 11) //aqui faz a divisao colocando o tracinho no decimo primeiro indice
			  document.getElementById("cpf").value = document.getElementById("cpf").value + "-";
		  }
		});
		document.addEventListener('keydown', function(event) { //pega o evento de precionar uma tecla
		  if(event.keyCode != 46 && event.keyCode != 8){//verifica se a tecla precionada nao e um backspace e delete
			var i = document.getElementById("cnpj").value.length; //aqui pega o tamanho do input
			if (i === 2 || i === 6) //aqui faz a divisoes colocando um ponto no terceiro e setimo indice
			  document.getElementById("cnpj").value = document.getElementById("cnpj").value + ".";
			else if (i === 10) //aqui faz a divisao colocando o tracinho no decimo primeiro indice
			  document.getElementById("cnpj").value = document.getElementById("cnpj").value + "/";
			  else if (i === 15) //aqui faz a divisao colocando o tracinho no decimo primeiro indice
			  document.getElementById("cnpj").value = document.getElementById("cnpj").value + "-";
		  }
		});
		document.addEventListener('keydown', function(event) { //pega o evento de precionar uma tecla
		  if(event.keyCode != 46 && event.keyCode != 8){//verifica se a tecla precionada nao e um backspace e delete
			var i = document.getElementById("celular").value.length; //aqui pega o tamanho do input
			if (i === 0 || i === 0) //aqui faz a divisoes colocando um ponto no terceiro e setimo indice
			  document.getElementById("celular").value = document.getElementById("celular").value + "(";
			else if (i === 3) //aqui faz a divisao colocando o tracinho no decimo primeiro indice
			  document.getElementById("celular").value = document.getElementById("celular").value + ")";
			  else if (i === 9) //aqui faz a divisao colocando o tracinho no decimo primeiro indice
			  document.getElementById("celular").value = document.getElementById("celular").value + "-";
		  }
		});
		document.addEventListener('keydown', function(event) { //pega o evento de precionar uma tecla
		  if(event.keyCode != 46 && event.keyCode != 8){//verifica se a tecla precionada nao e um backspace e delete
			var i = document.getElementById("cep").value.length; //aqui pega o tamanho do input
			if (i ===5 || i === 5) //aqui faz a divisoes colocando um ponto no terceiro e setimo indice
			  document.getElementById("cep").value = document.getElementById("cep").value + "-";
		  }
		});
		</script>


			<script>
			function pessoa(tipo){
			  if(tipo=="fisica"){
			  document.getElementById("fisica").style.display = "inline";
			  document.getElementById("juridica").style.display = "none";
			  }else if(tipo=="juridica"){
			  document.getElementById("fisica").style.display = "none";
			  document.getElementById("juridica").style.display = "inline";

			  }

			}
		  </script>
				<input type="hidden" id="postId" name="cad_ext" value="1" />
				
				<div class="form-group">
					<div class="col-sm-offset-2 col-sm-10">
						<button type="submit" class="btn btn-success">Cadastrar</button>
					</div>
				</div>
			</form>
		</div>
      </div>
    </div>
  </div>
</div>


<!-- Modal -->
<div class="modal fade" id="login" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Login</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
	  
     <form class="form-signin" method="POST" action="admin/valida-site.php">
      <label for="inputEmail">Endereço de email</label>
      <input type="email" id="inputEmail" name="txt_usuario" class="form-control" placeholder="Seu email" required autofocus>
      <label for="inputPassword">Senha</label>
      <input type="password" name="txt_senha" id="inputPassword" class="form-control" placeholder="Senha" required>
      <div class="checkbox mb-3">
		<p class="text-center text-danger">
	  		<?php if(isset($_SESSION['loginErroSite'])){
				echo $_SESSION['loginErroSite'];
				unset ($_SESSION['loginErroSite']);
			}?>
		</p>
      </div>
      <button class="btn btn-lg btn-primary btn-block" type="submit">Login</button>
      <p class="mt-5 mb-3 text-muted"></p>
    </form>
	
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="perfil" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Meus Dados</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
		
		
		
    <!-- Checkout Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-lg-8">

			
			
<?php
	if(isset($_SESSION['usuarioIdSite'])){
		$id = $_SESSION['usuarioIdSite'];
	}else{
		$id = 0;	
	}
	//Buscar os dados sobre cliente segundo o id do cliente vindo do pedido
	$result_cliente = "SELECT * FROM cliente WHERE id = '$id' LIMIT 1";
	$resultado_cliente = mysqli_query($conn, $result_cliente);
	$row_cliente = mysqli_fetch_assoc($resultado_cliente);
?>

<?php if($id != 0){?>

<div class="container theme-showcase" role="main">
	<div class="page-header">
        <h1>Visualizar Perfil</h1>
	</div>

	<div class="row">
		<div class="pull-right" style="padding-bottom: 20px; ">
			<a href="editar_perfil">
				<button type="button" class="btn btn-sm btn-warning">
					Editar meu Perfil
				</button>
			</a>
		</div>
	</div>

	<dl class="dl-horizontal">
		<dt>Dados do Cliente:</dt>
		<dd></dd>
		<dt>Nome Completo: </dt>
		<dd><?php echo $row_cliente['nome']; ?></dd>
		<dt>Email: </dt>
		<dd><?php echo $row_cliente['email']; ?></dd>
		<dt>Senha Cadastrada: </dt>
		<dd><?php echo $row_cliente['senha_real']; ?></dd>
		<dt>WhatsApp: </dt>
		<dd><?php echo $row_cliente['celular']; ?></dd>
		<dt>CPF ou CNPJ: </dt>
		<dd><?php echo $row_cliente['cpf']; ?></dd>
		<dt>Dados de Evio:</dt>
		<dd></dd>
		<dt>Rua: </dt>
		<dd><?php echo $row_cliente['rua']; ?></dd>
		<dt>Bairro: </dt>
		<dd><?php echo $row_cliente['bairro']; ?></dd>
		<dt>Cidade: </dt>
		<dd><?php echo $row_cliente['cidade']; ?></dd>
		<dt>Estado: </dt>
		<dd><?php echo $row_cliente['uf']; ?></dd>
		<dt>CEP: </dt>
		<dd><?php echo $row_cliente['cep']; ?></dd>	
	</dl>
</div>


<?php
	$result_lista_compra = "SELECT * FROM pedido WHERE id_cliente = '$id'";
	$resultado_lista_compra = mysqli_query($conn , $result_lista_compra);
?>
<div class="container theme-showcase" role="main">
	<div class="page-header">
        <h1>Lista de Pedidos</h1>
	</div>
	<div class="row espaco">
		
	</div>
	<div class="row">
        <div class="col-md-12">
			<table class="table">
				<thead>
					<tr>
						<th class="text-center">Numero pedido</th>
						<th class="text-center">Status do Pedido</th>
						<th class="text-center">Valor Total</th>
						<th class="text-center">Acesso</th>
						
					</tr>
				</thead>
				<tbody>
					<?php while($row_lista_compra = mysqli_fetch_assoc($resultado_lista_compra)){?>
						<tr>
							<td class="text-center"><?php echo $row_lista_compra["id"]; ?></td>
							<td class="text-center"><?php echo $row_lista_compra["status_venda"]; ?></td>
							<td class="text-center">R$ <?php echo number_format($row_lista_compra["valor_total"],2,",",".");?></td>
							<td class="text-center">
							<a href="pedido&id=<?php echo $row_lista_compra["id"]; ?>" class="btn btn-sm btn-warning">Ver</a>
							</td>							
						</tr>
					<?php }?>
				</tbody>
			</table>
        </div>
	</div>
</div>
<?php }else{?>	


<div class="container theme-showcase" role="main">
	<div class="page-header">
        <h4>Perfil não existe, faça seu cadastro ou Login</h4>
	</div>

	<div class="row">
		<div class="pull-right" style="padding-bottom: 20px; ">
			<a href="cadastro">
				<button type="button" class="btn btn-sm btn-warning">
					cadastre-se
				</button>
			</a>
		</div>
	</div>

</div>

 
  <div class="col-lg-3">
 
     <form class="form-signin" method="POST" action="admin/valida-site.php">
      <h1 class="h3 mb-3 font-weight-normal">Faça login</h1>
      <label for="inputEmail">Endereço de email</label>
      <input type="email" id="inputEmail" name="txt_usuario" class="form-control" placeholder="Seu email" required autofocus>
      <label for="inputPassword">Senha</label>
      <input type="password" name="txt_senha" id="inputPassword" class="form-control" placeholder="Senha" required>
      <div class="checkbox mb-3">
		<p class="text-center text-danger">
	  		<?php if(isset($_SESSION['loginErroSite'])){
				echo $_SESSION['loginErroSite'];
				unset ($_SESSION['loginErroSite']);
			}?>
		</p>
      </div>
      <button class="btn btn-lg btn-primary btn-block" type="submit">Login</button>
      <p class="mt-5 mb-3 text-muted"></p>
    </form>
	</div>
<?php }?>
			
			</div>

            </div>
			
        </div>
    </div>
    <!-- Checkout End -->

		
		
		
		
      </div>
    </div>
  </div>
</div>
	  

	  
    </div>
	  

  </nav>

</header>


<main class="margem-topo-celular">  
<?php 
  //include_once("menu.php");
			$url = (isset($_GET['url'])) ? $_GET['url']:'';
			$explode = explode('/',$url);
			
			$paginas = array('home', 'remove_carrinho', 'editar_perfil', 'contato');
		
		if(isset($explode[0])&& $explode[0] == ''){
			include "home.php";
		}elseif($explode[0]!=''){
			if(isset($explode[0]) && in_array($explode[0],$paginas)){
			include $explode[0].".php";
		}else{
			include "home.php";
			}
		}
		

?>
  <!-- FOOTER -->
  
  <footer>
   <p class="float-end"><a href="#"><img src="img/bt-topo.png" width="40"></a></p>
    <p class="d-flex justify-content-center">&copy; 2024 Pedido Ja, Inc. &middot; feito por | <a href="https://marcioleitedev.x10.mx/">MLBN</a> &middot; <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModalTermos">Termos de Uso</a></p>
</footer>
  <?php //while($row_termos = mysqli_fetch_assoc($resultado_termos)){?>
	<!-- Modal -->
	<div class="modal fade" id="exampleModalTermos" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog">
		<div class="modal-content">
		  <div class="modal-header">
			<h5 class="modal-title" id="exampleModalLabel"><?php //echo $row_termos['titulo']; ?></h5>
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <div class="modal-body">
			<?php //echo $row_termos['texto']; ?>
		  </div>
		  <div class="modal-footer">
			<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Aceito</button>
		  </div>
		</div>
	  </div>
	</div>
  <?php //}?>
</main>
        <!-- Inclua o jQuery e o JS do Owl Carousel -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/bootstrap.js"></script>
	
	<script>
		document.getElementById('cart-icon').addEventListener('click', function(e) {
		e.preventDefault();
		document.getElementById('cart-sidebar').classList.add('active');
		});

		document.getElementById('close-cart').addEventListener('click', function() {
		document.getElementById('cart-sidebar').classList.remove('active');
		});	
	</script>
	
	    <script>
        $(document).ready(function(){
            $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 20,
                nav: true,
                autoplay: true,
                autoplayTimeout: 3000, // Tempo em milissegundos (3 segundos)
                autoplayHoverPause: true, // Para o autoplay ao passar o mouse
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    1000: {
                        items: 3
                    }
                }
            });
        });
    </script>

      
  </body>
</html>
