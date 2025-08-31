<?php	
	session_start();
	include_once("admin/conexao/conexao.php");
	
	$id = $_GET['idProduto'];
	//mostra todos os produtos
	$result_produto_select = "SELECT * FROM produtos WHERE id = '$id'";
	$resultado_produto_select = mysqli_query($conn , $result_produto_select);
	$row_produto_select = mysqli_fetch_assoc($resultado_produto_select);
	
	$id_produto = $row_produto_select['id'];
	$nome_produto = $row_produto_select['nome'];
	$preco_produto = $row_produto_select['preco'];
	$foto_produto = $row_produto_select['foto'];
	
	
	if(isset($_SESSION['usuarioIdSite'])){
		$id_cliente = $_SESSION['usuarioIdSite'];
	}
	

	if(isset($id_cliente)){
	$result_carrinho = "INSERT INTO carrinho (nome_produto, preco_produto, foto_produto ,id_produto, id_cliente) VALUES ('$nome_produto', '$preco_produto' ,'$foto_produto','$id_produto', '$id_cliente')";
	$resultado_carrinho = mysqli_query($conn, $result_carrinho);
	
	}else{
		echo "<META HTTP-EQUIV=REFRESH CONTENT = '0;URL=./'>";
			$_SESSION['msgErroAddCard'] = "Para adicionar o produto, antes faça seu login ou cadastro.";
			$_SESSION['corAlert'] = "danger";
	}

	if(mysqli_affected_rows($conn) != 0){
		echo "<META HTTP-EQUIV=REFRESH CONTENT = '0;URL=./'>";
		$_SESSION['msgErroAddCard'] = "Add no carrinho com sucesso!";
		$_SESSION['corAlert'] = "success";	
	}	
?>
<?php $conn->close(); ?>