<?php
	include_once("../../../conexao/conexao.php");
	
	$status_loja = mysqli_real_escape_string($conn, $_POST['status_loja']);
	
	
	$result_chave_loja = "UPDATE power_chave SET chave = '$status_loja'";
	$resultado_chave_loja = mysqli_query($conn, $result_chave_loja);	
?>
<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<meta charset="utf-8">
	</head>

	<body> <?php
		if(mysqli_affected_rows($conn) != 0){
			echo "
				<META HTTP-EQUIV=REFRESH CONTENT = '0;URL=../../../administrativo.php'>
				<script type=\"text/javascript\">
					alert(\"alterado com Sucesso.\");
				</script>
			";	
		}else{
			echo "
				<META HTTP-EQUIV=REFRESH CONTENT = '0;URL=../../../administrativo.php'>
				<script type=\"text/javascript\">
					alert(\"não foi alterado.\");
				</script>
			";	
		}?>
	</body>
</html>
<?php $conn->close(); ?>