<?php 
$tabela = 'clientes';
require_once("../../../conexao.php");

@session_start();

$advogado = filter_var(@$_POST['advogado'], @FILTER_SANITIZE_STRING);
if($advogado == ""){
	$id_usuario = @$_SESSION['id'];
}else{
	$id_usuario = $advogado;
}


filter_var(@$_POST['usuario'], @FILTER_SANITIZE_STRING);
$nome = filter_var($_POST['nome'], @FILTER_SANITIZE_STRING);
$email = filter_var($_POST['email'], @FILTER_SANITIZE_STRING);
$telefone = filter_var($_POST['telefone'], @FILTER_SANITIZE_STRING);
$endereco = filter_var($_POST['endereco'], @FILTER_SANITIZE_STRING);
$data_nasc = filter_var($_POST['data_nasc'], @FILTER_SANITIZE_STRING);
$cpf = filter_var($_POST['cpf'], @FILTER_SANITIZE_STRING);
$tipo_pessoa = filter_var($_POST['tipo_pessoa'], @FILTER_SANITIZE_STRING);
$numero = filter_var($_POST['numero'], @FILTER_SANITIZE_STRING);
$bairro = filter_var($_POST['bairro'], @FILTER_SANITIZE_STRING);
$cidade = filter_var($_POST['cidade'], @FILTER_SANITIZE_STRING);
$estado = filter_var($_POST['estado'], @FILTER_SANITIZE_STRING);
$cep = filter_var($_POST['cep'], @FILTER_SANITIZE_STRING);
$id = filter_var(@$_POST['id'], @FILTER_SANITIZE_STRING);

$rg = filter_var($_POST['rg'], @FILTER_SANITIZE_STRING);
$complemento = filter_var($_POST['complemento'], @FILTER_SANITIZE_STRING);
$genitor = filter_var($_POST['genitor'], @FILTER_SANITIZE_STRING);
$genitora = filter_var($_POST['genitora'], @FILTER_SANITIZE_STRING);

$profissao = filter_var($_POST['profissao'], @FILTER_SANITIZE_STRING);
$nacionalidade = filter_var($_POST['nacionalidade'], @FILTER_SANITIZE_STRING);
$estado_civil = filter_var(@$_POST['estado_civil'], @FILTER_SANITIZE_STRING);
$indicacao = filter_var(@$_POST['indicacao'], @FILTER_SANITIZE_STRING);
$visto_por = filter_var(@$_POST['visto_por'], @FILTER_SANITIZE_STRING);

$senha = filter_var(@$_POST['senha'], @FILTER_SANITIZE_STRING);
$conf_senha = filter_var(@$_POST['conf_senha'], @FILTER_SANITIZE_STRING);
$resumo_fatos = filter_var(@$_POST['resumo_fatos'], @FILTER_SANITIZE_STRING);

// Novas variáveis para os documentos
$documentos = isset($_POST['documentos']) ? implode(', ', $_POST['documentos']) : '';
$senha_meu_inss = $_POST['senha_meu_inss'] ?? '';
$ppp_empresas = $_POST['ppp_empresas'] ?? '';
$ltcat_empresas = $_POST['ltcat_empresas'] ?? '';
$ctps_numero = $_POST['ctps_numero'] ?? '';
$outros_detalhes = $_POST['outros_detalhes'] ?? '';

// Seção 1.1 - Histórico de Trabalho
$trabalhando_atualmente = $_POST['trabalhando_atualmente'] ?? null;
$ultimo_trabalho_data = $_POST['ultimo_trabalho_data'] ?? null;
$admissao_data = $_POST['admissao_data'] ?? null;
$demissao_data = $_POST['demissao_data'] ?? null;
$registrado_carteira = $_POST['registrado_carteira'] ?? null;
$registro_carteira_data = $_POST['registro_carteira_data'] ?? null;
$motivo_nao_registro = $_POST['motivo_nao_registro'] ?? null;
$funcao_exercida = $_POST['funcao_exercida'] ?? null;
$ultimo_salario = $_POST['ultimo_salario'] ?? '0';
// Remove todos os pontos (separadores de milhar) e substitui vírgula por ponto (decimal)
$ultimo_salario = str_replace('.', '', $ultimo_salario);
$ultimo_salario = str_replace(',', '.', $ultimo_salario);
$ultimo_salario = (float) $ultimo_salario;
//$ultimo_salario = str_replace(['.', ','], ['', '.'], $_POST['ultimo_salario'] ?? '0');
$teve_ajuste_salarial = $_POST['teve_ajuste_salarial'] ?? null;
$tipo_demissao = $_POST['tipo_demissao'] ?? null;

// Seção 1.2 - Benefícios recebidos
$beneficios_recebidos = isset($_POST['beneficios_recebidos']) ? implode(', ', $_POST['beneficios_recebidos']) : '';

// Seção 1.3 - Benefícios solicitados
$beneficios_solicitados = isset($_POST['beneficios_solicitados']) ? implode(', ', $_POST['beneficios_solicitados']) : '';

// Seção 1.4 - Processos contra o INSS
$processos_inss = isset($_POST['processos_inss']) ? implode(', ', $_POST['processos_inss']) : '';

// Seção 1.5 - Direitos a reclamar
$tipo_aposentadoria = $_POST['tipo_aposentadoria'] ?? null;
$tipo_revisao = $_POST['tipo_revisao'] ?? null;
$outros_direitos = $_POST['outros_direitos'] ?? null;

// Seção 2 - Histórico de Trabalho Rural
$trabalho_rural_periodo = filter_var($_POST['trabalho_rural_periodo'] ?? '', FILTER_SANITIZE_STRING);
$trabalho_rural_local = filter_var($_POST['trabalho_rural_local'] ?? '', FILTER_SANITIZE_STRING);
$trabalho_rural_proprietario = filter_var($_POST['trabalho_rural_proprietario'] ?? '', FILTER_SANITIZE_STRING);
$trabalho_rural_familiares = filter_var($_POST['trabalho_rural_familiares'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
$trabalho_rural_tamanho_terras = filter_var($_POST['trabalho_rural_tamanho_terras'] ?? '', FILTER_SANITIZE_STRING);
$trabalho_rural_utilizacao = filter_var($_POST['trabalho_rural_utilizacao'] ?? '', FILTER_SANITIZE_STRING);
$trabalho_rural_plantio_criacao = filter_var($_POST['trabalho_rural_plantio_criacao'] ?? '', FILTER_SANITIZE_STRING);
$trabalho_rural_empregados = filter_var($_POST['trabalho_rural_empregados'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
$trabalho_rural_maquinario = filter_var($_POST['trabalho_rural_maquinario'] ?? '', FILTER_SANITIZE_STRING);
$trabalho_rural_cooperativa = filter_var($_POST['trabalho_rural_cooperativa'] ?? '', FILTER_SANITIZE_STRING);
$trabalho_rural_parentes_aposentados = filter_var($_POST['trabalho_rural_parentes_aposentados'] ?? '', FILTER_SANITIZE_STRING);
$trabalho_rural_testemunhas = filter_var($_POST['trabalho_rural_testemunhas'] ?? '', FILTER_SANITIZE_STRING);

// Seção 3 - Histórico de Trabalho Especial
$trabalho_especial_agentes = isset($_POST['trabalho_especial_agentes']) ? implode(', ', $_POST['trabalho_especial_agentes']) : '';
$trabalho_especial_empresas = isset($_POST['trabalho_especial_empresas']) ? implode(', ', $_POST['trabalho_especial_empresas']) : '';
$colega_aposentado = filter_var($_POST['colega_aposentado'] ?? '', FILTER_SANITIZE_STRING);
$trabalho_especial_colega_aposentado = filter_var($_POST['trabalho_especial_colega_aposentado'] ?? '', FILTER_SANITIZE_STRING);
$testemunha_aposentadoria = filter_var($_POST['testemunha_aposentadoria'] ?? '', FILTER_SANITIZE_STRING);
$trabalho_especial_testemunha = filter_var($_POST['trabalho_especial_testemunha'] ?? '', FILTER_SANITIZE_STRING);
$doenca_trabalho = filter_var($_POST['doenca_trabalho'] ?? '', FILTER_SANITIZE_STRING);
$trabalho_especial_doenca = filter_var($_POST['trabalho_especial_doenca'] ?? '', FILTER_SANITIZE_STRING);


// Seção 4 - Histórico de Contribuinte Individual
$sem_registro = filter_var($_POST['sem_registro'] ?? '', FILTER_SANITIZE_STRING);
$trabalho_sem_registro = filter_var($_POST['trabalho_sem_registro'] ?? '', FILTER_SANITIZE_STRING);
$cont_individual = filter_var($_POST['cont_individual'] ?? '', FILTER_SANITIZE_STRING);
$contribuinte_individual = filter_var($_POST['contribuinte_individual'] ?? '', FILTER_SANITIZE_STRING);
$serv_militar = filter_var($_POST['serv_militar'] ?? '', FILTER_SANITIZE_STRING);
$servico_militar = filter_var($_POST['servico_militar'] ?? '', FILTER_SANITIZE_STRING);
$foto = filter_var($_POST['foto'] ?? '', FILTER_SANITIZE_STRING);

if($senha != $conf_senha){
	echo 'As senhas não coincidem!!';
	exit();
}






$senha_crip = password_hash($senha, PASSWORD_DEFAULT);

$sql_editar_senha = '';
if($senha == ""){
	$senha = '123';
	$senha_crip = password_hash($senha, PASSWORD_DEFAULT);
}else{
	$sql_editar_senha = " ,senha = '$senha_crip'";
}


if($tipo_pessoa == 'Física' and $cpf != ""){
	require_once("../../validar_cpf.php");
}

$sql_usuario_lanc = '';
if($visto_por != 'Todos'){
	$sql_usuario_lanc = " , usuario = '$id_usuario'";
}

//validacao email
if($email != ""){
	$query = $pdo->prepare("SELECT * from $tabela where email = :email");
	$query->bindValue(":email", "$email");
	$query->execute();
	$res = $query->fetchAll(PDO::FETCH_ASSOC);
	$id_reg = @$res[0]['id'];
	if(@count($res) > 0 and $id != $id_reg){
		echo 'Email já Cadastrado!';
		exit();
	}
}



//validacao telefone
if($telefone != ""){
	$query = $pdo->prepare("SELECT * from $tabela where telefone = :telefone");
	$query->bindValue(":telefone", "$telefone");
	$query->execute();
	$res = $query->fetchAll(PDO::FETCH_ASSOC);
	$id_reg = @$res[0]['id'];
	if(@count($res) > 0 and $id != $id_reg){
		echo 'Telefone já Cadastrado!';
		exit();
	}
}


if($data_nasc == ""){
	$nasc = '';	
}else{
	$nasc = " ,data_nasc = '$data_nasc'";
	
}

// Por estas:
$u_dia_trab = $ultimo_trabalho_data ? ", ultimo_trabalho_data = '$ultimo_trabalho_data'" : "";
$adm_data = $admissao_data ? ", admissao_data = '$admissao_data'" : "";
$dem_data = $demissao_data ? ", demissao_data = '$demissao_data'" : "";
$reg_cart_data = $registro_carteira_data ? ", registro_carteira_data = '$registro_carteira_data'" : "";

$separar_indicacao = explode(" - ", $indicacao);
$indicacao_nome = @$separar_indicacao[0]; 
$indicacao_tabela = @$separar_indicacao[1]; 


if($indicacao_tabela == '(Cliente)'){
	$tabela_indicacao = 'clientes';	
}

if($indicacao_tabela == '(Fornecedor)'){
	$tabela_indicacao = 'fornecedores';	
}

if($indicacao_tabela == '(Profissional)'){
	$tabela_indicacao = 'usuarios';	
}

if($id == ""){

if($indicacao_tabela != ""){
	$query = $pdo->query("SELECT * from $tabela_indicacao where nome = '$indicacao_nome'");
	$res = $query->fetchAll(PDO::FETCH_ASSOC);
	$indicacoes = @$res[0]['indicacoes'];
	$total_indicacoes = $indicacoes + 1;
	$pdo->query("UPDATE $tabela_indicacao SET indicacoes = '$total_indicacoes' where nome = '$indicacao_nome'");
}


if($advogado != ""){
	$visto_por = 'Somente Eu';
}

//validar troca da foto
$query = $pdo->query("SELECT * FROM $tabela where id = '$id'");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$total_reg = @count($res);
if($total_reg > 0){
	$foto = $res[0]['foto'];
}else{
	$foto = 'sem-foto.jpg';
}



//SCRIPT PARA SUBIR FOTO NO SERVIDOR
$nome_img = date('d-m-Y H:i:s') .'-'.@$_FILES['foto']['name'];
$nome_img = preg_replace('/[ :]+/' , '-' , $nome_img);

$caminho = '../../images/perfil/cliente/' .$nome_img;

$imagem_temp = @$_FILES['foto']['tmp_name']; 

if(@$_FILES['foto']['name'] != ""){
	$ext = pathinfo($nome_img, PATHINFO_EXTENSION);   
	if($ext == 'png' or $ext == 'jpg' or $ext == 'jpeg' or $ext == 'gif' or $ext == 'webp' or $ext == 'PNG' or $ext == 'JPG' or $ext == 'JPEG' or $ext == 'GIF' or $ext == 'WEBP'){ 
	
			//EXCLUO A FOTO ANTERIOR
            if($foto != "sem-foto.jpg" && file_exists('../../images/perfil/cliente/'.$foto)){
                @unlink('../../images/perfil/cliente/'.$foto);
            }

			$foto = $nome_img;
		
			//pegar o tamanho da imagem
			list($largura, $altura) = getimagesize($imagem_temp);
		 	if($largura > 1400){
		 		$image = @imagecreatefromjpeg($imagem_temp);
		        // Reduza a qualidade para 20% ajuste conforme necessário
		        imagejpeg($image, $caminho, 20);
		        imagedestroy($image);
		 	}else{
		 		move_uploaded_file($imagem_temp, $caminho);
		 	}
	}else{
		echo 'Extensão de Imagem não permitida!';
		exit();
	}
}

/* $query = $pdo->prepare("INSERT INTO $tabela SET nome = :nome, email = :email, telefone = :telefone, data_cad = curDate(), endereco = :endereco, cpf = :cpf, tipo_pessoa = :tipo_pessoa $nasc, usuario = '$id_usuario', numero = :numero, bairro = :bairro, cidade = :cidade, estado = :estado, cep = :cep, rg = :rg, complemento = :complemento, genitor = :genitor, genitora = :genitora, profissao = :profissao, nacionalidade = :nacionalidade, estado_civil = :estado_civil, indicacao = :indicacao, visto_por = :visto_por, senha = '$senha_crip', resumo_fatos = :resumo_fatos"); */

$query = $pdo->prepare("INSERT INTO $tabela SET 
    nome = :nome, 
    email = :email, 
    telefone = :telefone, 
    data_cad = curDate(), 
    endereco = :endereco, 
    cpf = :cpf, 
    tipo_pessoa = :tipo_pessoa 
    $nasc, 
    usuario = '$id_usuario', 
    numero = :numero, 
    bairro = :bairro, 
    cidade = :cidade, 
    estado = :estado, 
    cep = :cep, 
    rg = :rg, 
    complemento = :complemento, 
    genitor = :genitor, 
    genitora = :genitora, 
    profissao = :profissao, 
    nacionalidade = :nacionalidade, 
    estado_civil = :estado_civil, 
    indicacao = :indicacao, 
    visto_por = :visto_por, 
    senha = '$senha_crip', 
    resumo_fatos = :resumo_fatos,
    documentos = :documentos,
    senha_meu_inss = :senha_meu_inss,
    ppp_empresas = :ppp_empresas,
    ltcat_empresas = :ltcat_empresas,
    ctps_numero = :ctps_numero,
    outros_detalhes = :outros_detalhes,
    trabalhando_atualmente = :trabalhando_atualmente,
    ultimo_trabalho_data = :ultimo_trabalho_data,
    admissao_data = :admissao_data,
    demissao_data = :demissao_data,
    registrado_carteira = :registrado_carteira,
    registro_carteira_data = :registro_carteira_data,
    motivo_nao_registro = :motivo_nao_registro,
    funcao_exercida = :funcao_exercida,
    ultimo_salario = :ultimo_salario,
    teve_ajuste_salarial = :teve_ajuste_salarial,
    tipo_demissao = :tipo_demissao,
    beneficios_recebidos = :beneficios_recebidos,
    beneficios_solicitados = :beneficios_solicitados,
    processos_inss = :processos_inss,
    tipo_aposentadoria = :tipo_aposentadoria,
    tipo_revisao = :tipo_revisao,
    outros_direitos = :outros_direitos,
	trabalho_rural_periodo = :trabalho_rural_periodo,
	trabalho_rural_local = :trabalho_rural_local,
	trabalho_rural_proprietario = :trabalho_rural_proprietario,
	trabalho_rural_familiares = :trabalho_rural_familiares,
	trabalho_rural_tamanho_terras = :trabalho_rural_tamanho_terras,
	trabalho_rural_utilizacao = :trabalho_rural_utilizacao,
	trabalho_rural_plantio_criacao = :trabalho_rural_plantio_criacao,
	trabalho_rural_empregados = :trabalho_rural_empregados,
	trabalho_rural_maquinario = :trabalho_rural_maquinario,
	trabalho_rural_cooperativa = :trabalho_rural_cooperativa,
	trabalho_rural_parentes_aposentados = :trabalho_rural_parentes_aposentados,
	trabalho_rural_testemunhas = :trabalho_rural_testemunhas,
	trabalho_especial_agentes = :trabalho_especial_agentes,
    trabalho_especial_empresas = :trabalho_especial_empresas,
	colega_aposentado = :colega_aposentado,
    trabalho_especial_colega_aposentado = :trabalho_especial_colega_aposentado,
	testemunha_aposentadoria = :testemunha_aposentadoria,
    trabalho_especial_testemunha = :trabalho_especial_testemunha,
	doenca_trabalho = :doenca_trabalho,
    trabalho_especial_doenca = :trabalho_especial_doenca,
	sem_registro = :sem_registro,
    trabalho_sem_registro = :trabalho_sem_registro,
	cont_individual = :cont_individual,
    contribuinte_individual = :contribuinte_individual,
	serv_militar = :serv_militar,
    servico_militar = :servico_militar,
    foto = :foto
	",);

$link_acesso = $url_sistema.'acesso';
//enviar whatsapp
if($api_whatsapp != 'Não' and $telefone != ''){

	$telefone_envio = '55'.preg_replace('/[ ()-]+/' , '' , $telefone);
	$mensagem_whatsapp = '*'.$nome_sistema.'*%0A';
	$mensagem_whatsapp .= '🤩 _Olá '.$nome.' Você foi Cadastrado no Sistema!!_ %0A%0A';
	$mensagem_whatsapp .= 'Você pode fazer o acesso usando seu CPF no link abaixo e a senha '.$senha.', esta senha você pode trocar dentro do painel! %0A';
	$mensagem_whatsapp .= $link_acesso.'%0A';	

	require('../../apis/texto.php');
}

//enviar email
if($email != ''){
	$url_logo = $url_sistema.'img/logo.png';
	$destinatario = $email;
	$assunto = utf8_decode('Cadastrado no sistema '. $nome_sistema);
	$mensagem_email = 'Olá '.$nome.' você foi cadastrado no sistema <br>';
	$mensagem_email .= 'Você pode fazer o acesso usando seu <b>CPF</b> no link abaixo <br><br>';
	$mensagem_email .= '<a href="'.$link_acesso.'">'.$link_acesso. '</a><br><br>';
	$mensagem_email .= "<img src='".$url_logo."' width='200px'> ";
}


require('../../apis/disparar_email.php');
	
}else{

$query = $pdo->query("SELECT * from $tabela where id = '$id'");	
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$indicacao_antiga = @$res[0]['indicacao'];


if($indicacao_tabela != "" and $indicacao_antiga != $indicacao){
	$query = $pdo->query("SELECT * from $tabela_indicacao where nome = '$indicacao_nome'");
	$res = $query->fetchAll(PDO::FETCH_ASSOC);
	$indicacoes = @$res[0]['indicacoes'];
	$total_indicacoes = $indicacoes + 1;
	$pdo->query("UPDATE $tabela_indicacao SET indicacoes = '$total_indicacoes' where nome = '$indicacao_nome'");	
}

//validar troca da foto
$query = $pdo->query("SELECT * FROM $tabela where id = '$id'");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$total_reg = @count($res);
if($total_reg > 0){
	$foto = $res[0]['foto'];
}else{
	$foto = 'sem-foto.jpg';
}

//SCRIPT PARA SUBIR FOTO NO SERVIDOR
$nome_img = date('d-m-Y H:i:s') .'-'.@$_FILES['foto']['name'];
$nome_img = preg_replace('/[ :]+/' , '-' , $nome_img);

$caminho = '../../images/perfil/cliente/' .$nome_img;

$imagem_temp = @$_FILES['foto']['tmp_name']; 

if(@$_FILES['foto']['name'] != ""){
	$ext = pathinfo($nome_img, PATHINFO_EXTENSION);   
	if($ext == 'png' or $ext == 'jpg' or $ext == 'jpeg' or $ext == 'gif' or $ext == 'webp' or $ext == 'PNG' or $ext == 'JPG' or $ext == 'JPEG' or $ext == 'GIF' or $ext == 'WEBP'){ 
	
			//EXCLUO A FOTO ANTERIOR
            if($foto != "sem-foto.jpg" && file_exists('../../images/perfil/cliente/'.$foto)){
                @unlink('../../images/perfil/cliente/'.$foto);
            }

			$foto = $nome_img;
		
			//pegar o tamanho da imagem
			list($largura, $altura) = getimagesize($imagem_temp);
		 	if($largura > 1400){
		 		$image = @imagecreatefromjpeg($imagem_temp);
		        // Reduza a qualidade para 20% ajuste conforme necessário
		        imagejpeg($image, $caminho, 20);
		        imagedestroy($image);
		 	}else{
		 		move_uploaded_file($imagem_temp, $caminho);
		 	}
	}else{
		echo 'Extensão de Imagem não permitida!';
		exit();
	}
}

/* $query = $pdo->prepare("UPDATE $tabela SET nome = :nome, email = :email, telefone = :telefone, endereco = :endereco, cpf = :cpf, tipo_pessoa = :tipo_pessoa $nasc , numero = :numero, bairro = :bairro, cidade = :cidade, estado = :estado, cep = :cep, rg = :rg, complemento = :complemento, genitor = :genitor, genitora = :genitora, profissao = :profissao, nacionalidade = :nacionalidade, estado_civil = :estado_civil, indicacao = :indicacao, visto_por = :visto_por $sql_usuario_lanc $sql_editar_senha, resumo_fatos = :resumo_fatos where id = '$id'"); */

$query = $pdo->prepare("UPDATE $tabela SET 
    nome = :nome, 
    email = :email, 
    telefone = :telefone, 
    endereco = :endereco, 
    cpf = :cpf, 
    tipo_pessoa = :tipo_pessoa 
    $nasc, 
    numero = :numero, 
    bairro = :bairro, 
    cidade = :cidade, 
    estado = :estado, 
    cep = :cep, 
    rg = :rg, 
    complemento = :complemento, 
    genitor = :genitor, 
    genitora = :genitora, 
    profissao = :profissao, 
    nacionalidade = :nacionalidade, 
    estado_civil = :estado_civil, 
    indicacao = :indicacao, 
    visto_por = :visto_por 
    $sql_usuario_lanc 
    $sql_editar_senha, 
    resumo_fatos = :resumo_fatos,
    documentos = :documentos,
    senha_meu_inss = :senha_meu_inss,
    ppp_empresas = :ppp_empresas,
    ltcat_empresas = :ltcat_empresas,
    ctps_numero = :ctps_numero,
    outros_detalhes = :outros_detalhes,
    trabalhando_atualmente = :trabalhando_atualmente,
    ultimo_trabalho_data = :ultimo_trabalho_data,
    admissao_data = :admissao_data,
    demissao_data = :demissao_data,
    registrado_carteira = :registrado_carteira,
    registro_carteira_data = :registro_carteira_data,
    motivo_nao_registro = :motivo_nao_registro,
    funcao_exercida = :funcao_exercida,
    ultimo_salario = :ultimo_salario,
    teve_ajuste_salarial = :teve_ajuste_salarial,
    tipo_demissao = :tipo_demissao,
    beneficios_recebidos = :beneficios_recebidos,
    beneficios_solicitados = :beneficios_solicitados,
    processos_inss = :processos_inss,
    tipo_aposentadoria = :tipo_aposentadoria,
    tipo_revisao = :tipo_revisao,
    outros_direitos = :outros_direitos,
	trabalho_rural_periodo = :trabalho_rural_periodo,
	trabalho_rural_local = :trabalho_rural_local,
	trabalho_rural_proprietario = :trabalho_rural_proprietario,
	trabalho_rural_familiares = :trabalho_rural_familiares,
	trabalho_rural_tamanho_terras = :trabalho_rural_tamanho_terras,
	trabalho_rural_utilizacao = :trabalho_rural_utilizacao,
	trabalho_rural_plantio_criacao = :trabalho_rural_plantio_criacao,
	trabalho_rural_empregados = :trabalho_rural_empregados,
	trabalho_rural_maquinario = :trabalho_rural_maquinario,
	trabalho_rural_cooperativa = :trabalho_rural_cooperativa,
	trabalho_rural_parentes_aposentados = :trabalho_rural_parentes_aposentados,
	trabalho_rural_testemunhas = :trabalho_rural_testemunhas,
	trabalho_especial_agentes = :trabalho_especial_agentes,
    trabalho_especial_empresas = :trabalho_especial_empresas,
	colega_aposentado = :colega_aposentado,
    trabalho_especial_colega_aposentado = :trabalho_especial_colega_aposentado,
	testemunha_aposentadoria = :testemunha_aposentadoria,
    trabalho_especial_testemunha = :trabalho_especial_testemunha,
	doenca_trabalho = :doenca_trabalho,
    trabalho_especial_doenca = :trabalho_especial_doenca,
	sem_registro = :sem_registro,
    trabalho_sem_registro = :trabalho_sem_registro,
	cont_individual = :cont_individual,
    contribuinte_individual = :contribuinte_individual,
	serv_militar = :serv_militar,
    servico_militar = :servico_militar,
    foto = :foto
    where id = '$id'");

}
$query->bindValue(":nome", "$nome");
$query->bindValue(":email", "$email");
$query->bindValue(":telefone", "$telefone");
$query->bindValue(":endereco", "$endereco");
$query->bindValue(":cpf", "$cpf");
$query->bindValue(":tipo_pessoa", "$tipo_pessoa");
$query->bindValue(":numero", "$numero");
$query->bindValue(":bairro", "$bairro");
$query->bindValue(":cidade", "$cidade");
$query->bindValue(":estado", "$estado");
$query->bindValue(":cep", "$cep");
$query->bindValue(":rg", "$rg");
$query->bindValue(":complemento", "$complemento");
$query->bindValue(":genitor", "$genitor");
$query->bindValue(":genitora", "$genitora");
$query->bindValue(":profissao", "$profissao");
$query->bindValue(":estado_civil", "$estado_civil");
$query->bindValue(":nacionalidade", "$nacionalidade");
$query->bindValue(":indicacao", "$indicacao");
$query->bindValue(":visto_por", "$visto_por");
$query->bindValue(":resumo_fatos", "$resumo_fatos");
$query->bindValue(":documentos", $documentos);
$query->bindValue(":senha_meu_inss", $senha_meu_inss);
$query->bindValue(":ppp_empresas", $ppp_empresas);
$query->bindValue(":ltcat_empresas", $ltcat_empresas);
$query->bindValue(":ctps_numero", $ctps_numero);
$query->bindValue(":outros_detalhes", $outros_detalhes);
// Seção 1.1 - Histórico de Trabalho
$query->bindValue(":trabalhando_atualmente", $trabalhando_atualmente);
$query->bindValue(":ultimo_trabalho_data", $ultimo_trabalho_data ? $ultimo_trabalho_data : null, PDO::PARAM_STR);
$query->bindValue(":admissao_data", $admissao_data ? $admissao_data : null, PDO::PARAM_STR);
$query->bindValue(":demissao_data", $demissao_data ? $demissao_data : null, PDO::PARAM_STR);
$query->bindValue(":registrado_carteira", $registrado_carteira);
$query->bindValue(":registro_carteira_data", $registro_carteira_data ? $registro_carteira_data : null, PDO::PARAM_STR);
$query->bindValue(":motivo_nao_registro", $motivo_nao_registro);
$query->bindValue(":funcao_exercida", $funcao_exercida);
$query->bindValue(":ultimo_salario", $ultimo_salario);
$query->bindValue(":teve_ajuste_salarial", $teve_ajuste_salarial);
$query->bindValue(":tipo_demissao", $tipo_demissao);

// Seção 1.2 - Benefícios recebidos
$query->bindValue(":beneficios_recebidos", $beneficios_recebidos);

// Seção 1.3 - Benefícios solicitados
$query->bindValue(":beneficios_solicitados", $beneficios_solicitados);

// Seção 1.4 - Processos contra o INSS
$query->bindValue(":processos_inss", $processos_inss);

// Seção 1.5 - Direitos a reclamar
$query->bindValue(":tipo_aposentadoria", $tipo_aposentadoria);
$query->bindValue(":tipo_revisao", $tipo_revisao);
$query->bindValue(":outros_direitos", $outros_direitos);
$query->bindValue(":trabalho_rural_periodo", $trabalho_rural_periodo);
$query->bindValue(":trabalho_rural_local", $trabalho_rural_local);
$query->bindValue(":trabalho_rural_proprietario", $trabalho_rural_proprietario);
$query->bindValue(":trabalho_rural_familiares", $trabalho_rural_familiares);
$query->bindValue(":trabalho_rural_tamanho_terras", $trabalho_rural_tamanho_terras);
$query->bindValue(":trabalho_rural_utilizacao", $trabalho_rural_utilizacao);
$query->bindValue(":trabalho_rural_plantio_criacao", $trabalho_rural_plantio_criacao);
$query->bindValue(":trabalho_rural_empregados", $trabalho_rural_empregados);
$query->bindValue(":trabalho_rural_maquinario", $trabalho_rural_maquinario);
$query->bindValue(":trabalho_rural_cooperativa", $trabalho_rural_cooperativa);
$query->bindValue(":trabalho_rural_parentes_aposentados", $trabalho_rural_parentes_aposentados);
$query->bindValue(":trabalho_rural_testemunhas", $trabalho_rural_testemunhas);
$query->bindValue(":trabalho_especial_agentes", $trabalho_especial_agentes);
$query->bindValue(":trabalho_especial_empresas", $trabalho_especial_empresas);
$query->bindValue(":colega_aposentado", $colega_aposentado);
$query->bindValue(":trabalho_especial_colega_aposentado", $trabalho_especial_colega_aposentado);
$query->bindValue(":testemunha_aposentadoria", $testemunha_aposentadoria);
$query->bindValue(":trabalho_especial_testemunha", $trabalho_especial_testemunha);
$query->bindValue(":doenca_trabalho", $doenca_trabalho);
$query->bindValue(":trabalho_especial_doenca", $trabalho_especial_doenca);
$query->bindValue(":sem_registro", $sem_registro);
$query->bindValue(":trabalho_sem_registro", $trabalho_sem_registro);
$query->bindValue(":cont_individual", $cont_individual);
$query->bindValue(":contribuinte_individual", $contribuinte_individual);
$query->bindValue(":serv_militar", $serv_militar);
$query->bindValue(":servico_militar", $servico_militar);
$query->bindValue(":foto", $foto);
$query->execute();

echo 'Salvo com Sucesso';


 ?>
