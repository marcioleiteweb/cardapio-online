<?php
	//Buscar todos os dados
	$result_chave = "SELECT * FROM power_loja";
	$resultado_chave = mysqli_query($conn, $result_chave);
?>
<div class="artigo-home">
    <div class="container">
        <div class="page-header">
            <h2 class="text-muted">Sobre a Plataforma</h2>
        </div>
		<div class="row featurette">
			<div class="col-md-8 col-md-push-4">
				<h2 class="featurette-heading">Loja MLBN</h2>
				<p>
				Bem vindo a sua loja de pedidos e catalogo online, aqui você poderá acompanhar e gerenciar pedidos e produtos.
				</p>
				<p>
					Temos 3 principais tipos de usuarios:
					<ul>
						<li>- Administrador</li>
						<li>- Editor</li>
						<li>- Clientes</li>
					<ul>
					
					<?php
					//Buscar todos os dados
					$result_chave_mostra = "SELECT * FROM power_chave LIMIT 1";
					$resultado_chave_mostra = mysqli_query($conn, $result_chave_mostra);
					$row_chave_mostra = mysqli_fetch_assoc($resultado_chave_mostra);
					?>
					<label class="col-sm-2 control-label"><b>Loja</b></label>
					<?php if($row_chave_mostra['chave'] == 2){?>
					<button type="submit" class="btn btn-danger">Desligada</button>
					<?php }elseif($row_chave_mostra['chave'] == 1){?>
					<button type="submit" class="btn btn-success">Ligada</button>
					<?php }?>
				</p>
				
			<form class="form-horizontal" id="adm_cad_central" method="POST" action="administrativo/processa/edita/power_loja.php" enctype="multipart/form-data">

				<div class="form-group">
					<label class="col-sm-2 control-label">Power Loja</label>
					<div class="col-sm-10">
						<select class="form-control" name="status_loja">
						<?php while($row_chave = mysqli_fetch_assoc($resultado_chave)){?>
								<option value="<?php echo $row_chave['id']?>"><?php echo $row_chave['nome']?></option>
						<?php }?>		
						</select>
					</div>
				</div>
				<input type="hidden" name="id" value="<?php echo $row_chave['id']; ?>">
				
				<div class="form-group">
					<div class="col-sm-offset-2 col-sm-10">
						<button type="submit" onclick="tinyMCE.triggerSave();" class="btn btn-warning">Alterar</button>
					</div>
				</div>
			</form>
				
			</div>
			<div class="col-md-4 col-md-pull-8">
				<img src="imagens/logo-empresta.png" class="logo-inicio img-fluid arredonda sombra">
			</div>
		</div>
        <hr class="featurette-divider">    
	</div>
</div>