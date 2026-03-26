<?php 
@session_start();
require_once("../../verificar.php");
$mostrar_registros = @$_SESSION['registros'];
$id_usuario = @$_SESSION['id'];
$nivel_usuario = @$_SESSION['nivel'];



$inad = @$_POST['p1'];
$status_filtro = isset($_POST['p2']) && trim($_POST['p2']) != '' ? '%'.$_POST['p2'].'%' : '';



$tabela = 'clientes';
require_once("../../../conexao.php");

$inserir_clientes = '';
$editar_clientes = '';
$excluir_clientes = '';
$arquivos_clientes = '';
$contas_clientes = '';
$whatsapp_clientes = '';
$detalhes_clientes = '';
$copiar_clientes = '';
$senha_clientes = '';
$exportar_clientes = '';
if(@$_SESSION['nivel'] != 'Administrador' and @$_SESSION['nivel'] != 'Escritório'){
	require_once("../../verificar_permissoes.php");
}else{
	$mostrar_registros = 'Sim';
}



// Modifique a consulta principal para:
    if($mostrar_registros == 'Não'){
        if($status_filtro != '') {
            $query = $pdo->query("SELECT c.* FROM clientes c 
                                WHERE (c.usuario = '$id_usuario' OR c.visto_por = 'Todos')
                                AND EXISTS (
                                    SELECT 1 FROM processos p 
                                    WHERE p.cliente = c.id 
                                    AND p.status LIKE '$status_filtro'
                                )
                                ORDER BY c.id DESC");
        } else {
            $query = $pdo->query("SELECT * from clientes where usuario = '$id_usuario' or visto_por = 'Todos' order by id desc");
        }
    } else {
        if($status_filtro != '') {
            $query = $pdo->query("SELECT c.* FROM clientes c 
                                WHERE EXISTS (
                                    SELECT 1 FROM processos p 
                                    WHERE p.cliente = c.id 
                                    AND p.status LIKE '$status_filtro'
                                )
                                ORDER BY c.id DESC");
        } else {
            $query = $pdo->query("SELECT * from clientes order by id desc");
        }
    }


$res = $query->fetchAll(PDO::FETCH_ASSOC);
$linhas = @count($res);
if($linhas > 0){
echo <<<HTML

	<table class="table text-nowrap border-bottom dt-responsive" id="tabela">
	<thead> 
	<tr class="bg-primary"> 
	<th align="center" width="5%" class="text-center">Selecionar</th>
	<th>Nome</th>		
	<th >Telefone</th>
	<th >Tipo Pessoa</th>
    <th>Status Processo</th> <!-- Nova coluna -->
	<th>Indicado Por</th>	
	<th >Data Cadastro</th>	
	<th>Ações</th>
	</tr> 
	</thead> 
	<tbody>	
HTML;


for($i = 0; $i < $linhas; $i++) {
    // Dados básicos
    $id = $res[$i]['id'] ?? '';
    $nome = $res[$i]['nome'] ?? '';
    $telefone = $res[$i]['telefone'] ?? '';
    $email = $res[$i]['email'] ?? '';    
    $endereco = $res[$i]['endereco'] ?? '';
    $tipo_pessoa = $res[$i]['tipo_pessoa'] ?? '';
    $cpf = $res[$i]['cpf'] ?? '';

    // Endereço
    $numero = $res[$i]['numero'] ?? '';
    $bairro = $res[$i]['bairro'] ?? '';
    $cidade = $res[$i]['cidade'] ?? '';
    $estado = $res[$i]['estado'] ?? '';
    $cep = $res[$i]['cep'] ?? '';
    $profissao = $res[$i]['profissao'] ?? '';
    $nacionalidade = $res[$i]['nacionalidade'] ?? '';
    $estado_civil = $res[$i]['estado_civil'] ?? '';
    $indicacao = $res[$i]['indicacao'] ?? '';
    $usuario = $res[$i]['usuario'] ?? '';

    // Documentos pessoais
    $rg = $res[$i]['rg'] ?? '';
    $complemento = $res[$i]['complemento'] ?? '';
    $genitor = $res[$i]['genitor'] ?? '';
    $genitora = $res[$i]['genitora'] ?? '';
    
    // Datas e outros
    $data_cad = $res[$i]['data_cad'] ?? '';
    $data_nasc = $res[$i]['data_nasc'] ?? '';
    $visto_por = $res[$i]['visto_por'] ?? '';
    $resumo_fatos = $res[$i]['resumo_fatos'] ?? '';
    $indicacoes = $res[$i]['indicacoes'] ?? '';
    $ativo = $res[$i]['ativo'] ?? '';
    $marketing = $res[$i]['marketing'] ?? '';

    // Documentos e informações profissionais
    $documentos = $res[$i]['documentos'] ?? '';
    $senha_meu_inss = $res[$i]['senha_meu_inss'] ?? '';
    $ppp_empresas = $res[$i]['ppp_empresas'] ?? '';
    $ltcat_empresas = $res[$i]['ltcat_empresas'] ?? '';
    $ctps_numero = $res[$i]['ctps_numero'] ?? '';
    $outros_detalhes = $res[$i]['outros_detalhes'] ?? '';

    // Histórico de trabalho
    $trabalhando_atualmente = $res[$i]['trabalhando_atualmente'] ?? '';
    $ultimo_trabalho_data = $res[$i]['ultimo_trabalho_data'] ?? '';
    $admissao_data = $res[$i]['admissao_data'] ?? '';
    $demissao_data = $res[$i]['demissao_data'] ?? '';
    $registrado_carteira = $res[$i]['registrado_carteira'] ?? '';
    $registro_carteira_data = $res[$i]['registro_carteira_data'] ?? '';
    $motivo_nao_registro = $res[$i]['motivo_nao_registro'] ?? '';
    $funcao_exercida = $res[$i]['funcao_exercida'] ?? '';
    $ultimo_salario = $res[$i]['ultimo_salario'] ?? '';
    $teve_ajuste_salarial = $res[$i]['teve_ajuste_salarial'] ?? '';
    $tipo_demissao = $res[$i]['tipo_demissao'] ?? '';
    
    // Benefícios e processos
    $beneficios_recebidos = $res[$i]['beneficios_recebidos'] ?? '';
    $beneficios_solicitados = $res[$i]['beneficios_solicitados'] ?? '';
    $processos_inss = $res[$i]['processos_inss'] ?? '';
    $tipo_aposentadoria = $res[$i]['tipo_aposentadoria'] ?? '';
    $tipo_revisao = $res[$i]['tipo_revisao'] ?? '';
    $outros_direitos = $res[$i]['outros_direitos'] ?? '';

    // Trabalho rural
    $trabalho_rural_periodo = $res[$i]['trabalho_rural_periodo'] ?? '';
    $trabalho_rural_local = $res[$i]['trabalho_rural_local'] ?? '';
    $trabalho_rural_proprietario = $res[$i]['trabalho_rural_proprietario'] ?? '';
    $trabalho_rural_familiares = $res[$i]['trabalho_rural_familiares'] ?? '';
    $trabalho_rural_tamanho_terras = $res[$i]['trabalho_rural_tamanho_terras'] ?? '';
    $trabalho_rural_utilizacao = $res[$i]['trabalho_rural_utilizacao'] ?? '';
    $trabalho_rural_plantio_criacao = $res[$i]['trabalho_rural_plantio_criacao'] ?? '';
    $trabalho_rural_empregados = $res[$i]['trabalho_rural_empregados'] ?? '';
    $trabalho_rural_maquinario = $res[$i]['trabalho_rural_maquinario'] ?? '';
    $trabalho_rural_cooperativa = $res[$i]['trabalho_rural_cooperativa'] ?? '';
    $trabalho_rural_parentes_aposentados = $res[$i]['trabalho_rural_parentes_aposentados'] ?? '';
    $trabalho_rural_testemunhas = $res[$i]['trabalho_rural_testemunhas'] ?? '';

    // Trabalho especial e outras informações
    $trabalho_especial_agentes = $res[$i]['trabalho_especial_agentes'] ?? '';
    $trabalho_especial_empresas = $res[$i]['trabalho_especial_empresas'] ?? '';
	$colega_aposentado = $res[$i]['colega_aposentado'] ?? '';
    $trabalho_especial_colega_aposentado = $res[$i]['trabalho_especial_colega_aposentado'] ?? '';
	$testemunha_aposentadoria = $res[$i]['testemunha_aposentadoria'] ?? '';
    $trabalho_especial_testemunha = $res[$i]['trabalho_especial_testemunha'] ?? '';
	$doenca_trabalho = $res[$i]['doenca_trabalho'] ?? '';
    $trabalho_especial_doenca = $res[$i]['trabalho_especial_doenca'] ?? '';
	$sem_registro = $res[$i]['sem_registro'] ?? '';
    $trabalho_sem_registro = $res[$i]['trabalho_sem_registro'] ?? '';
	$cont_individual = $res[$i]['cont_individual'] ?? '';
    $contribuinte_individual = $res[$i]['contribuinte_individual'] ?? '';
	$serv_militar = $res[$i]['serv_militar'] ?? '';
    $servico_militar = $res[$i]['servico_militar'] ?? '';
    $foto = $res[$i]['foto'] ?? '';


        
    // Definindo os status e cores
$status_cores = [
    'Preparação' => 'bg-warning',
    'Andamento' => 'bg-info',
    'Finalizado' => 'bg-success',
    'Cancelado' => 'bg-danger',
    'Arquivado' => 'bg-secondary',
    'Não há processo' => 'bg-light text-dark border' // Cor para quando não há processo
];

// Consulta para obter os status dos processos
$query_processos = $pdo->query("SELECT status FROM processos WHERE cliente = '$id' " . 
                              ($status_filtro != '' ? "AND status LIKE '$status_filtro'" : "") . 
                              " ORDER BY FIELD(status, 'Preparação', 'Andamento', 'Finalizado', 'Cancelado', 'Arquivado')");

$status_processos = array();
while($sp = $query_processos->fetch(PDO::FETCH_ASSOC)) {
    $status = $sp['status'];
    $badge_class = $status_cores[$status] ?? 'bg-light text-dark';
    $status_processos[$status] = "<span class='badge {$badge_class}'>{$status}</span>";
}

// Remove duplicados mantendo a ordem
$status_processos = array_unique($status_processos);

if(!empty($status_processos)) {
    $status_processo = implode(" ", $status_processos);
} else {
    // Usa a cor específica para "Não há processo"
    $badge_class = $status_cores['Não há processo'];
    $status_processo = "<span class='badge {$badge_class}'>Não há processo</span>";
}

	
	if ($marketing == 'Não') {
			$ocultar_mark = 'ocultar';
		} else {
			$ocultar_mark = '';
		}

	if($ativo == 'Sim'){
	$icone = 'fa-check-square';
	$titulo_link = 'Desativar Usuário';
	$acao = 'Não';
	$classe_ativo = '';
	}else{
		$icone = 'fa-square-o';
		$titulo_link = 'Ativar Usuário';
		$acao = 'Sim';
		$classe_ativo = '#c4c4c4';
	}

	if($visto_por == 'Somente Eu' and $usuario != $id_usuario and $nivel_usuario != 'Administrador'){
		continue;
	}


	$data_cadF = implode('/', array_reverse(@explode('-', $data_cad)));
	$data_nascF = implode('/', array_reverse(@explode('-', $data_nasc)));

	$tel_whatsF = '55'.preg_replace('/[ ()-]+/' , '' , $telefone);

	$ultimos_cpf = substr($cpf, -10);
	$cpfF = str_replace($ultimos_cpf, '**********', $cpf);

	$ultimos_email = substr($email, -13);
	$emailF = str_replace($ultimos_email, '*************', $email);

	$ultimos_tel = substr($telefone, -5);
	$telefoneF = str_replace($ultimos_tel, '*****', $telefone);


	$ultimos_nome = substr($nome, -13);
	$nomeF = str_replace($ultimos_nome, '*****', $nome);


	//verificar inadimplemencia
	$query2 = $pdo->query("SELECT * from receber where vencimento < curDate() and pago != 'Sim' and cliente = '$id'");
	$res2 = $query2->fetchAll(PDO::FETCH_ASSOC);
	$linhas2 = @count($res2);
	if($linhas2 > 0){
		$classe_inad = 'text-danger';
	}else{
		$classe_inad = '';
		if($inad == 'ina'){
			continue;
		}
	}

	if($tipo_pessoa == 'Física'){
		$texto = $nome.', '.$nacionalidade.', '.$estado_civil.', '.$profissao.', nascido(a) em '.$data_nascF.', inscrito(a) no CPF sob o nº '.$cpf.', sob identidade nº '.$rg.', filho de '.$genitor.' e '.$genitora.', residente e domiciliado(a) a '.$endereco.', '.$numero.', bairro '.$bairro.', município '.$cidade.' - '.$estado.' - CEP: '.$cep.' - email: '.$email.' - telefone: '.$telefone;
	}else{
		$texto = $nome.', pessoa jurídica de direito privado, inscrita no CNPJ sob o n°'.$cpf.', situada à/ao '.$endereco.', '.$numero.', bairro '.$bairro.', município '.$cidade.' - '.$estado.' - CEP: '.$cep.' - email: '.$email.' - telefone: '.$telefone;
	}
    /* echo "Valor da foto: " . $foto . "<br>";
    echo "Caminho completo: " . 'images/perfil/cliente/' . $foto . "<br>"; */

echo <<<HTML
<input type="text" id="resumo_fatos_{$id}" value="{$resumo_fatos}" style="display:none">

<tr>
<td align="center">
<div class="custom-checkbox custom-control">
<input type="checkbox" class="custom-control-input" id="seletor-{$id}" onchange="selecionar('{$id}')">
<label for="seletor-{$id}" class="custom-control-label mt-1 text-dark"></label>
</div>
</td>
<td class="{$classe_inad}" style="color:{$classe_ativo}">{$nomeF}</td>

<td style="color:{$classe_ativo}">{$telefoneF}</td>


<td style="color:{$classe_ativo}"><span class="badge bg-primary me-1 my-2 p-1"><big>{$tipo_pessoa}</big></span></td>
<td><span class="badge {$badge_class}">{$status_processo}</span></td>
<td style="color:{$classe_ativo}">{$indicacao}</td>
<td style="color:{$classe_ativo}">{$data_cadF}</td>
<td>
	<!-- <a class="btn btn-primary btn-sm {$editar_clientes}" href="#" onclick="editar('{$id}','{$nome}','{$email}','{$telefone}','{$endereco}','{$cpf}','{$tipo_pessoa}','{$data_nasc}','{$numero}','{$bairro}','{$cidade}','{$estado}','{$cep}','{$rg}','{$complemento}','{$genitor}','{$genitora}','{$profissao}','{$estado_civil}','{$nacionalidade}','{$indicacao}','{$visto_por}')" title="Editar Dados"><i class="fa fa-edit"></i></a> -->

	<a class="btn btn-primary btn-sm {$editar_clientes}" href="#" 
   onclick="editar(
       '{$id}',
       '{$nome}',
       '{$email}',
       '{$telefone}',
       '{$endereco}',
       '{$cpf}',
       '{$tipo_pessoa}',
       '{$data_nasc}',
       '{$numero}',
       '{$bairro}',
       '{$cidade}',
       '{$estado}',
       '{$cep}',
       '{$rg}',
       '{$complemento}',
       '{$genitor}',
       '{$genitora}',
       '{$profissao}',
       '{$estado_civil}',
       '{$nacionalidade}',
       '{$indicacao}',
       '{$visto_por}',
       
       '{$documentos}',
       '{$senha_meu_inss}',
       '{$ppp_empresas}',
       '{$ltcat_empresas}',
       '{$ctps_numero}',
       '{$outros_detalhes}',
       '{$trabalhando_atualmente}',
       '{$ultimo_trabalho_data}',
       '{$admissao_data}',
       '{$demissao_data}',
       '{$registrado_carteira}',
       '{$registro_carteira_data}',
       '{$motivo_nao_registro}',
       '{$funcao_exercida}',
       '{$ultimo_salario}',
       '{$teve_ajuste_salarial}',
       '{$tipo_demissao}',
       '{$beneficios_recebidos}',
       '{$beneficios_solicitados}',
       '{$processos_inss}',
       '{$tipo_aposentadoria}',
       '{$tipo_revisao}',
       '{$outros_direitos}',

	   '{$trabalho_rural_periodo}',
	   '{$trabalho_rural_local}',
	   '{$trabalho_rural_proprietario}',
	   '{$trabalho_rural_familiares}',
	   '{$trabalho_rural_tamanho_terras}',
	   '{$trabalho_rural_utilizacao}',
	   '{$trabalho_rural_plantio_criacao}',
	   '{$trabalho_rural_empregados}',
	   '{$trabalho_rural_maquinario}',
	   '{$trabalho_rural_cooperativa}',
	   '{$trabalho_rural_parentes_aposentados}',
	   '{$trabalho_rural_testemunhas}',

	   '{$trabalho_especial_agentes}',
	   '{$trabalho_especial_empresas}',
	   '{$colega_aposentado}',
	   '{$trabalho_especial_colega_aposentado}',
	   '{$testemunha_aposentadoria}',
	   '{$trabalho_especial_testemunha}',
	   '{$doenca_trabalho}',
	   '{$trabalho_especial_doenca}',
	   '{$sem_registro}',
	   '{$trabalho_sem_registro}',
	   '{$cont_individual}',
	   '{$contribuinte_individual}',
	   '{$serv_militar}',
	   '{$servico_militar}',
	   '{$foto}'


   )" 
   title="Editar Dados">
   <i class="fa fa-edit"></i>
</a>

	<div class="dropdown" style="display: inline-block;">                      
                        <a class="btn btn-danger btn-sm {$excluir_clientes}" href="#" aria-expanded="false" aria-haspopup="true" data-bs-toggle="dropdown" class="dropdown"><i class="fa fa-trash"></i> </a>
                        <div  class="dropdown-menu tx-13">
                        <div class="dropdown-item-text botao_excluir">
                        <p>Confirmar Exclusão? <a href="#" onclick="excluir('{$id}')"><span class="text-danger">Sim</span></a></p>
                        </div>
                        </div>
                        </div>

<a class="btn btn-primary btn-sm {$detalhes_clientes}" href="#" onclick="mostrar('{$id}','{$nome}','{$email}','{$telefone}','{$endereco}', '{$data_cadF}','{$cpf}','{$tipo_pessoa}','{$data_nascF}','{$numero}','{$bairro}','{$cidade}','{$estado}','{$cep}','{$rg}','{$complemento}','{$genitor}','{$genitora}','{$profissao}','{$estado_civil}','{$nacionalidade}','{$indicacao}','{$visto_por}','{$indicacoes}','{$foto}')" title="Mostrar Dados"><i class="fa fa-info-circle"></i></a>


<a class="btn btn-info btn-sm {$arquivos_clientes}" href="#" onclick="arquivo('{$id}', '{$nome}')" title="Inserir / Ver Arquivos"><i class="fa fa-file-o "></i></a>

<a class="btn btn-success btn-sm {$contas_clientes}" href="#" onclick="mostrarContas('{$nome}','{$id}')" title="Mostrar Contas"><i class="fa fa-money "></i></a>

<a class="btn btn-success btn-sm {$whatsapp_clientes}" class="" href="http://api.whatsapp.com/send?1=pt_BR&phone={$tel_whatsF}" title="Whatsapp" target="_blank"><i class="fa fa-whatsapp " ></i></a>


<a class="btn btn-primary btn-sm {$copiar_clientes}" class=""  href="#" onclick="copiar('{$texto}')" title="Copiar Dados Cliente Contrato" ><i class="fa fa-clone " ></i></a>


<big><a class="btn btn-success btn-sm" href="#" onclick="ativar('{$id}', '{$acao}')" title="{$titulo_link}"><i class="fa {$icone} "></i></a></big>


		<a href="#" class="btn btn-secondary btn-sm" onclick="contratos('{$nome}','{$id}')" title="Ver Contratos Assinados"><i class="fa fa-file-pdf-o"></i></a>


<big><a class="btn btn-danger-light btn-sm {$ocultar_mark}" href="#" onclick="excluirMarketing('{$id}')" title="Remover do Marketing Whatsapp"><i class="fa fa-close text-danger"></i></a></big>

<form   method="POST" action="rel/entrevista_cliente_class.php" target="_blank" style="display:inline-block">
					<input type="hidden" name="id" value="{$id}">
					<big><button class="btn btn-danger btn-sm" title="PDF do Detalhamento"><i class="fa fa-file-pdf-o "></i></button></big>
					</form>

<div class="dropdown" style="display: inline-block;">                      
                        <a title="Redefinir Senha para 123" class="btn btn-danger btn-sm {$senha_clientes}" href="#" aria-expanded="false" aria-haspopup="true" data-bs-toggle="dropdown" class="dropdown"><i class="fa fa-lock"></i> </a>
                        <div  class="dropdown-menu tx-13">
                        <div class="dropdown-item-text botao_excluir">
                        <p>Redefinir a Senha para 123? <a href="#" onclick="redefinir('{$id}')"><span class="text-danger">Sim</span></a></p>
                        </div>
                        </div>
                        </div>

<a class="btn btn-primary btn-sm" href="#" onclick="abrirModalProcesso('{$id}', '{$nome}')" title="Novo Processo"><i class="fa fa-plus"></i></a>

</td>
</tr>
HTML;

}

}else{
	echo 'Não possui nenhum cadastro!';
}


echo <<<HTML
</tbody>
<small><div align="center" id="mensagem-excluir"></div></small>
</table>
HTML;
?>
<!-- MODAL PROCESSO -->

<div class="modal fade" id="modalProcesso" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
	<div class="modal-dialog modal-lg" >
		<div class="modal-content" >
			<div class="modal-header bg-primary text-white">
				<h4 class="modal-title" id="exampleModalLabel"><span id="titulo_inserir"></span></h4>
				
                <button onclick="fecharModal()" id="btn-fechar_processo" aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"><span class="text-white" aria-hidden="true">&times;</span></button>
			</div>
			<form id="form_processos">
				<div class="modal-body">
					
					<nav style="margin-bottom: 20px">
						<div class="nav nav-tabs" id="nav-tab" role="tablist">
							<button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Dados Processo</button>
							<button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Parte Contrária</button>
							<button class="nav-link" id="nav-obs-tab" data-bs-toggle="tab" data-bs-target="#nav-obs" type="button" role="tab" aria-controls="nav-obs" aria-selected="false">Observações</button>

						</div>
					</nav>

					<div class="tab-content" id="nav-tabContent">

						<div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">

							<div class="row">
								<div class="col-md-5 mb-2">							
									<label>Cliente</label>
									<div id="nome" class="form-control" style="background-color: #f8f9fa; padding: 6px 12px;">
										
									</div>
                                    <input type="hidden" id="cliente" name="cliente">
								</div>

								<!-- <div class="col-md-1 mb-2" style="margin-top: 26px; padding: 0px;">							
									<button type="button" class="btn btn-primary" href="" data-bs-toggle="modal" data-bs-target="#modalCliente"><i class="fa fa-plus "></i></button>				
								</div> -->

								<div class="col-md-4 mb-2" >							
									<label>Tipo Ação</label>
									<select class="sel2" name="tipo_acao" id="tipo_acao" style="width:100%">
										<?php 
										$query = $pdo->query("SELECT * from tipos_servicos order by nome asc");
										$res = $query->fetchAll(PDO::FETCH_ASSOC);
										$linhas = @count($res);
										if($linhas > 0){
											for($i=0; $i<$linhas; $i++){ ?>
												<option value="<?php echo $res[$i]['id'] ?>"><?php echo $res[$i]['nome'] ?></option>
											<?php } } ?>
										</select>							
									</div>

									<div class="col-md-3 mb-2" >							
										<label>Valor Causa</label>
										<input type="text" class="form-control" id="valor" name="valor" placeholder="Valor da Causa">							
									</div>






								</div>


								<div class="row">

									<div class="col-md-3 mb-2" >							
										<label>Número do Processo</label>
										<input type="text" class="form-control" id="numero_processo" name="numero_processo" placeholder="Número Processo" >							
									</div>	

									<div class="col-md-3 mb-2 ">							
										<label>Status</label>
											<select class="form-select" name="status" id="status" required="">												
												<option value="Preparação">Em Preparação</option>
												<option value="Andamento">Em Andamento</option>
												<option value="Finalizado">Finalizado / Baixado</option>
												<option value="Cancelado">Cancelado</option>
												<option value="Arquivado">Arquivado</option>
											</select>				
									</div>					

									<div class="col-md-3 mb-2 ">							
										<label>Segredo Justiça</label>
											<select class="form-select" name="segredo_justica" id="segredo_justica" >	
												<option value="Não">Não</option>
												<option value="Sim">Sim</option>
												
											</select>				
									</div>		

										<div class="col-md-3 mb-2 ">							
										<label>Justiça Gratuita</label>
											<select class="form-select" name="justica_gratuita" id="justica_gratuita" >	
												<option value="Sim">Sim</option>
												<option value="Não">Não</option>
												
											</select>				
									</div>

										



									</div>							



									<div class="row">

										<div class="col-md-5 mb-2 ">							
											<label>Orgão Julgador</label>
											<input type="text" class="form-control" id="orgao_julgador" name="orgao_julgador" placeholder="" >							
										</div>

										<div class="col-md-3 mb-2 ">							
											<label>Data Abertura</label>
											<input type="date" class="form-control" id="data_abertura" name="data_abertura" placeholder="" value="<?php echo $data_atual ?>">							
										</div>

										<div class="col-md-4 mb-2 ">							
											<label>Advogado 1</label>
											<select name="advogado1" id="advogado1" class="sel2" style="width:100%; height:35px; " >
												<option value="0">Selecionar Advogado</option>
												<?php 								
												$query = $pdo->query("SELECT * from usuarios where nivel = 'Advogado' and (ativo = 'Sim' or nivel = 'Administrador') and (visto_por = 'Sim' or visto_por = 'Não' and usuario_lanc = '$id_usuario')  order by id asc");
												$res = $query->fetchAll(PDO::FETCH_ASSOC);
												$linhas = @count($res);
												if($linhas > 0){
													for($i=0; $i<$linhas; $i++){
														echo '<option value="'.$res[$i]['id'].'">'.$res[$i]['nome'].'</option>';
													}
												}
												?>	
											</select>								
										</div>									


									</div>	



										<div class="row">

										<div class="col-md-4 mb-2 ">							
											<label>Advogado 2</label>
											<select name="advogado2" id="advogado2" class="sel2" style="width:100%; height:35px; " >
												<option value="0">Selecionar Advogado</option>
												<?php 								
												$query = $pdo->query("SELECT * from usuarios where nivel = 'Advogado'and (ativo = 'Sim' or nivel = 'Administrador') and (visto_por = 'Sim' or visto_por = 'Não' and usuario_lanc = '$id_usuario') order by id asc");
												$res = $query->fetchAll(PDO::FETCH_ASSOC);
												$linhas = @count($res);
												if($linhas > 0){
													for($i=0; $i<$linhas; $i++){
														echo '<option value="'.$res[$i]['id'].'">'.$res[$i]['nome'].'</option>';
													}
												}
												?>	
											</select>								
										</div>		

										<div class="col-md-4 mb-2 ">							
											<label>Advogado 3</label>
											<select name="advogado3" id="advogado3" class="sel2" style="width:100%; height:35px; " >
												<option value="0">Selecionar Advogado</option>
												<?php 								
												$query = $pdo->query("SELECT * from usuarios where nivel = 'Advogado' and (ativo = 'Sim' or nivel = 'Administrador') and (visto_por = 'Sim' or visto_por = 'Não' and usuario_lanc = '$id_usuario') order by id asc");
												$res = $query->fetchAll(PDO::FETCH_ASSOC);
												$linhas = @count($res);
												if($linhas > 0){
													for($i=0; $i<$linhas; $i++){
														echo '<option value="'.$res[$i]['id'].'">'.$res[$i]['nome'].'</option>';
													}
												}
												?>	
											</select>								
										</div>		

										<div class="col-md-4 mb-2 ">							
											<label>Advogado 4</label>
											<select name="advogado4" id="advogado4" class="sel2" style="width:100%; height:35px; " >
												<option value="0">Selecionar Advogado</option>
												<?php 								
												$query = $pdo->query("SELECT * from usuarios where nivel = 'Advogado' and (ativo = 'Sim' or nivel = 'Administrador') and (visto_por = 'Sim' or visto_por = 'Não' and usuario_lanc = '$id_usuario') order by id asc");
												$res = $query->fetchAll(PDO::FETCH_ASSOC);
												$linhas = @count($res);
												if($linhas > 0){
													for($i=0; $i<$linhas; $i++){
														echo '<option value="'.$res[$i]['id'].'">'.$res[$i]['nome'].'</option>';
													}
												}
												?>	
											</select>								
										</div>		

									</div>	



										<div class="row">

										<div class="col-md-4 mb-2 ">							
											<label>Jurisdição</label>
											<input type="text" class="form-control" id="jurisdicao" name="jurisdicao" placeholder="" >							
										</div>

										<div class="col-md-4 mb-2 ">							
											<label>Vara</label>
											<input type="text" class="form-control" id="vara" name="vara" placeholder="" >							
										</div>

										<div class="col-md-4 mb-2 ">							
											<label>Comarca</label>
											<input type="text" class="form-control" id="comarca" name="comarca" placeholder="" >							
										</div>									


									</div>	


								


								</div>

								<div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab" >

								

									<div class="row">
										<div class="col-md-5">							
											<label>Nome</label>
											<input type="text" class="form-control" id="nome_contraria" name="nome_contraria" placeholder="Nome Parte Contrária" >					
										</div>
										<div class="col-md-3">							
											<label>CPF ou CNPJ</label>
											<input type="text" class="form-control" id="cpf_contraria" name="cpf_contraria" placeholder="CPF Contrária" onkeyup="verMasc()">					
										</div>
										<div class="col-md-4">							
											<label>RG ou Outro Documento</label>
											<input type="text" class="form-control" id="rg_contraria" name="rg_contraria" placeholder="RG parte Contrária" >					
										</div>
									</div>	


									
									<div class="row">
										<div class="col-md-4">							
											<label>Telefone</label>
											<input type="text" class="form-control" id="telefone_contraria" name="telefone_contraria" placeholder="Tel Parte Contrária" >					
										</div>
											<div class="col-md-4 mb-2">							
												<label>Estado Civil</label>
												<select class="form-select" id="estado_civil_contraria" name="estado_civil_contraria">
												<option value="Solteiro(a)">Solteiro(a)</option>
												<option value="Casado(a)">Casado(a)</option>
												<option value="Divorciado(a)">Divorciado(a)</option>
												<option value="Viúvo(a)">Viúvo(a)</option>
												</select>							
											</div>
										<div class="col-md-4">							
											<label>Advogado(a)</label>
											<input type="text" class="form-control" id="advogado_contraria" name="advogado_contraria" placeholder="Nome do Advogado" >					
										</div>
									</div>	


									<div class="row">
										<div class="col-md-12">	
											<label>Endereço</label>
											<input type="text" class="form-control" id="endereco_contraria" name="endereco_contraria" placeholder="Endereço parte Contrária" >	
										</div>
									</div>							


								</div>








								<div class="tab-pane fade" id="nav-obs" role="tabpanel" aria-labelledby="nav-obs-tab" >	

									<div class="row">
										<div class="col-md-12">	
											<label>Observações</label>
											<textarea class="textarea_menor text_area_mobile" id="area" name="obs" ></textarea>
										</div>
									</div>							


								</div>





							</div>



							<input type="hidden" class="form-control" id="id" name="id">					

							<br>
							<small><div id="mensagem" align="center"></div></small>
						</div>
						<div class="modal-footer">       
							<button type="submit" id="btn_salvar_processo" class="btn btn-primary">Salvar</button>
						</div>
					</form>
				</div>
			</div>
		</div>

        <script src="//js.nicedit.com/nicEdit-latest.js" type="text/javascript"></script>
        <script type="text/javascript">bkLib.onDomLoaded(nicEditors.allTextAreas);</script>


        <script type="text/javascript">
			
            function fecharModal(){
				$('#modalProcesso').show('');
			}



			$("#form_processos").submit(function(event) {
                    event.preventDefault();
                    var formData = new FormData(this);

                    // Mostra mensagem de carregamento e desabilita botão
                    $('#mensagem').html('<span class="text-info">Salvando...</span>');
                    $('#btn_salvar_processo').prop('disabled', true);

                    $.ajax({
                        url: 'paginas/processos/salvar.php', // Corrigido o caminho
                        type: 'POST',
                        data: formData,
                        success: function(mensagem) {
                            if (mensagem.trim() == "Salvo com Sucesso") {
                                $('#mensagem').html('<span class="text-success">'+mensagem+'</span>');
                                // Fecha o modal após 1 segundo
                                setTimeout(function() {
                                    $('#modalProcesso').modal('hide');
                                    // Limpa o formulário ou recarrega a página se necessário
                                    // location.reload();
                                }, 1000);
                            } else {
                                $('#mensagem').html('<span class="text-danger">'+mensagem+'</span>');
                            }
                            $('#btn_salvar_processo').prop('disabled', false);
                        },
                        error: function() {
                            $('#mensagem').html('<span class="text-danger">Erro ao enviar formulário</span>');
                            $('#btn_salvar_processo').prop('disabled', false);
                        },
                        cache: false,
                        contentType: false,
                        processData: false
                    });
                });

                function abrirModalProcesso(idCliente, nomeCliente) {
                // Preenche o campo do cliente
                document.getElementById('nome').innerHTML = nomeCliente;
                
                // Você pode também adicionar um campo hidden para armazenar o ID do cliente
                // se precisar dele no formulário:
                document.getElementById('cliente').value = idCliente;
                
                // Abre a modal
                var modal = new bootstrap.Modal(document.getElementById('modalProcesso'));
                modal.show();
            }

			


				

		</script>

<script type="text/javascript">

$(document).ready( function () {
    verMasc();
});

function verMasc(){
    var cpf = $('#cpf_contraria').val();
    
    if(cpf.length >= 15){
        $('#cpf_contraria').mask('00.000.000/0000-00');
    }else{
        $('#cpf_contraria').mask('000.000.000-000');
    }
}

</script>



<script type="text/javascript">
function processoApi(){
    $("#campo_erro").html('');
    $("#listar_mov_api").html('');
    var numero = $('#numero-api').val();
    var acao = 'consulta';	
            $.ajax({
                url: 'paginas/processos/listar_processos_banco.php',
                method: 'POST',
                data: {numero, acao},
                dataType: "text",

                success:function(result){
                    var split = result.split('!');
                    if(split[0].trim() == 'Erro'){							
                        $("#campo_erro").addClass('bg-warning');
                        $("#campo_erro").html(result);
                        $("#listar_mov_api").html('');
                    }else{
                        $("#listar_mov_api").html(result);
                        $("#campo_erro").removeClass('bg-warning');
                        $("#campo_erro").html('');
                    }
                    
                }
            });
}
</script>

<script type="text/javascript">
	$(document).ready( function () {	
	var ordenar = "<?=$filtrar_colunas?>";
	
	if(ordenar.trim() === 'true'){
		 $('#tabela').DataTable({
    		"language" : {
            //"url" : '//cdn.datatables.net/plug-ins/1.13.2/i18n/pt-BR.json'
	        },
	        "ordering": true,
			"stateSave": true
	    });	
	}else{
		
		$('#tabela').DataTable({
    		"language" : {
            //"url" : '//cdn.datatables.net/plug-ins/1.13.2/i18n/pt-BR.json'
	        },
	        "ordering": false,
			"stateSave": true
	    });	
	}
   


} );
</script>

<script type="text/javascript">
function editar(id, nome, email, telefone, endereco, cpf, tipo_pessoa, data_nasc, numero, bairro, cidade, estado, cep, rg, complemento, genitor, genitora, profissao, estado_civil, nacionalidade, indicacao, visto_por,
                documentos, senha_meu_inss, ppp_empresas, ltcat_empresas, ctps_numero, outros_detalhes,
                trabalhando_atualmente, ultimo_trabalho_data, admissao_data, demissao_data, registrado_carteira, registro_carteira_data, motivo_nao_registro, funcao_exercida, ultimo_salario, teve_ajuste_salarial, tipo_demissao,
                beneficios_recebidos, beneficios_solicitados, processos_inss, tipo_aposentadoria, tipo_revisao, outros_direitos, trabalho_rural_periodo, trabalho_rural_local, trabalho_rural_proprietario, trabalho_rural_familiares,
                trabalho_rural_tamanho_terras, trabalho_rural_utilizacao, trabalho_rural_plantio_criacao,
                trabalho_rural_empregados, trabalho_rural_maquinario, trabalho_rural_cooperativa,
                trabalho_rural_parentes_aposentados, trabalho_rural_testemunhas, trabalho_especial_agentes, trabalho_especial_empresas, colega_aposentado, trabalho_especial_colega_aposentado,
                testemunha_aposentadoria, trabalho_especial_testemunha, doenca_trabalho, trabalho_especial_doenca, sem_registro, trabalho_sem_registro, cont_individual,
                contribuinte_individual, serv_militar, servico_militar, foto) {
    
    $('#mensagem').text('');
    $('#titulo_inserir').text('Editar Registro');

    var resumo_fatos = $('#resumo_fatos_'+id).val();
    $('#resumo_fatos').val(resumo_fatos);



    // Dados básicos
    $('#id').val(id);
    
    $('#nome').val(nome);
    $('#email').val(email);
    $('#telefone').val(telefone);
    $('#endereco').val(endereco);    	
    $('#cpf').val(cpf);
    $('#tipo_pessoa').val(tipo_pessoa).change();
    $('#data_nasc').val(data_nasc);

    // Endereço
    $('#numero').val(numero);
    $('#bairro').val(bairro);
    $('#cidade').val(cidade);
    $('#estado').val(estado).change();
    $('#cep').val(cep);

    // Documentos pessoais
    $('#rg').val(rg);
    $('#complemento').val(complemento);
    $('#genitor').val(genitor);
    $('#genitora').val(genitora);

    // Informações profissionais
    $('#profissao').val(profissao);
    $('#nacionalidade').val(nacionalidade);
    $('#estado_civil').val(estado_civil).change();
	$('#indicacao').val(indicacao);
    $('#visto_por').val(visto_por).change();
    
    //$('#target-cli').attr('src','images/perfil/cliente/' + foto);

    if(foto && foto !== '' && foto !== 'sem-foto.jpg') {
        $('#target-cli').attr('src', 'images/perfil/cliente/' + foto);
        
    } else {
        $('#target-cli').attr('src', 'images/perfil/cliente/sem-foto.jpg');
        
    } 
    
    

    // Documentos trazidos (checkboxes)
    // Limpa todos os checkboxes primeiro
    $('[name="documentos[]"]').prop('checked', false);
    
    // Marca os checkboxes se houver documentos
    if(documentos && documentos !== '') {
        try {
            var docsArray = documentos.split(', ');
            docsArray.forEach(function(doc) {
                $('[name="documentos[]"][value="' + doc.trim() + '"]').prop('checked', true);
            });
        } catch(e) {
            console.error("Erro ao processar documentos:", e);
        }
    }
    
    $('#senha_meu_inss').val(senha_meu_inss);
    $('#ppp_empresas').val(ppp_empresas);
    $('#ltcat_empresas').val(ltcat_empresas);
    $('#ctps_numero').val(ctps_numero);
    $('#outros_detalhes').val(outros_detalhes);

    // Seção 1.1 - Histórico de Trabalho
    if(trabalhando_atualmente && trabalhando_atualmente !== '') {
        $('[name="trabalhando_atualmente"][value="' + trabalhando_atualmente + '"]').prop('checked', true);
    }
    
    $('#ultimo_trabalho_data').val(ultimo_trabalho_data);
    $('#admissao_data').val(admissao_data);
    $('#demissao_data').val(demissao_data);
    
    if(registrado_carteira && registrado_carteira !== '') {
        $('[name="registrado_carteira"][value="' + registrado_carteira + '"]').prop('checked', true);
    }
    
    $('#registro_carteira_data').val(registro_carteira_data);
    $('#motivo_nao_registro').val(motivo_nao_registro);
    $('#funcao_exercida').val(funcao_exercida);
    // Formatando o último salário para exibição (convertendo de "1.00" para "1,00")
    if (ultimo_salario) {
        ultimo_salario = parseFloat(ultimo_salario).toFixed(2).replace('.', ',');
    }
    
    $('#ultimo_salario').val(ultimo_salario);
    
    if(teve_ajuste_salarial && teve_ajuste_salarial !== '') {
        $('[name="teve_ajuste_salarial"][value="' + teve_ajuste_salarial + '"]').prop('checked', true);
    }
    
    if(tipo_demissao && tipo_demissao !== '') {
        $('[name="tipo_demissao"][value="' + tipo_demissao + '"]').prop('checked', true);
    }

    // Seção 1.2 - Benefícios recebidos (checkboxes)
    $('[name="beneficios_recebidos[]"]').prop('checked', false);
    if(beneficios_recebidos && beneficios_recebidos !== '') {
        try {
            var beneficiosArray = beneficios_recebidos.split(', ');
            beneficiosArray.forEach(function(beneficio) {
                $('[name="beneficios_recebidos[]"][value="' + beneficio.trim() + '"]').prop('checked', true);
            });
        } catch(e) {
            console.error("Erro ao processar benefícios recebidos:", e);
        }
    }

    // Seção 1.3 - Benefícios solicitados (checkboxes)
    $('[name="beneficios_solicitados[]"]').prop('checked', false);
    if(beneficios_solicitados && beneficios_solicitados !== '') {
        try {
            var solicitadosArray = beneficios_solicitados.split(', ');
            solicitadosArray.forEach(function(beneficio) {
                $('[name="beneficios_solicitados[]"][value="' + beneficio.trim() + '"]').prop('checked', true);
            });
        } catch(e) {
            console.error("Erro ao processar benefícios solicitados:", e);
        }
    }

    // Seção 1.4 - Processos contra o INSS (checkboxes)
    $('[name="processos_inss[]"]').prop('checked', false);
    if(processos_inss && processos_inss !== '') {
        try {
            var processosArray = processos_inss.split(', ');
            processosArray.forEach(function(processo) {
                $('[name="processos_inss[]"][value="' + processo.trim() + '"]').prop('checked', true);
            });
        } catch(e) {
            console.error("Erro ao processar processos INSS:", e);
        }
    }

    // Seção 1.5 - Direitos a reclamar
    $('#tipo_aposentadoria').val(tipo_aposentadoria);
    $('#tipo_revisao').val(tipo_revisao);
    $('#outros_direitos').val(outros_direitos);

	// Preencher campos de trabalho rural
	$('#trabalho_rural_periodo').val(trabalho_rural_periodo || '');
	$('#trabalho_rural_local').val(trabalho_rural_local || '');
	$('#trabalho_rural_proprietario').val(trabalho_rural_proprietario || '');
	$('#trabalho_rural_familiares').val(trabalho_rural_familiares || '');
	$('#trabalho_rural_tamanho_terras').val(trabalho_rural_tamanho_terras || '');
	$('#trabalho_rural_utilizacao').val(trabalho_rural_utilizacao || '');
	$('#trabalho_rural_plantio_criacao').val(trabalho_rural_plantio_criacao || '');
	$('#trabalho_rural_empregados').val(trabalho_rural_empregados || '');
	$('#trabalho_rural_maquinario').val(trabalho_rural_maquinario || '');
	$('#trabalho_rural_cooperativa').val(trabalho_rural_cooperativa || '');
	$('#trabalho_rural_parentes_aposentados').val(trabalho_rural_parentes_aposentados || '');
	$('#trabalho_rural_testemunhas').val(trabalho_rural_testemunhas || '');

	// Primeiro desmarca todos os checkboxes e limpa os inputs
	// Seção 3 - Trabalho Especial (chamada corrigida)
	


    preencherTrabalhoEspecial(trabalho_especial_agentes, trabalho_especial_empresas);
	function preencherTrabalhoEspecial(agentesStr, empresasStr) {
    // Limpar todos os campos primeiro
    $('[name="trabalho_especial_agentes[]"]').prop('checked', false);
    $('[name="trabalho_especial_empresas[]"]').val('');
    
    if (!agentesStr || !empresasStr) return;
    
    try {
        // Criar arrays de agentes e empresas
        const agentes = agentesStr.split(',').map(item => item.trim());
        const empresas = empresasStr.split(',').map(item => item.trim());
        
        // Criar um mapa de correspondência
        const mapaAgentes = {};
        
        // Assumindo que a ordem dos agentes e empresas corresponde
        for (let i = 0; i < Math.max(agentes.length, empresas.length); i++) {
            const agente = agentes[i] || '';
            const empresa = empresas[i] || '';
            
            if (agente) {
                mapaAgentes[agente] = empresa;
            }
        }
        
        // Para cada checkbox na página
        $('[name="trabalho_especial_agentes[]"]').each(function() {
            const agenteValue = $(this).val();
            
            if (mapaAgentes.hasOwnProperty(agenteValue)) {
                // Marcar o checkbox
                $(this).prop('checked', true);
                
                // Encontrar o campo de texto correspondente
                const inputId = $(this).attr('id').replace('agente_', '') + '_agente';
                $(`#${inputId}`).val(mapaAgentes[agenteValue]);
            }
        });
        
    } catch (e) {
        console.error('Erro ao processar agentes e empresas:', e);
    }
}

if(colega_aposentado && colega_aposentado !== '') {
        $('[name="colega_aposentado"][value="' + colega_aposentado + '"]').prop('checked', true);
    }

	if(testemunha_aposentadoria && testemunha_aposentadoria !== '') {
        $('[name="testemunha_aposentadoria"][value="' + testemunha_aposentadoria + '"]').prop('checked', true);
    }

	if(doenca_trabalho && doenca_trabalho !== '') {
        $('[name="doenca_trabalho"][value="' + doenca_trabalho + '"]').prop('checked', true);
    }

	if(sem_registro && sem_registro !== '') {
        $('[name="sem_registro"][value="' + sem_registro + '"]').prop('checked', true);
    }
	
	if(cont_individual && cont_individual !== '') {
        $('[name="cont_individual"][value="' + cont_individual + '"]').prop('checked', true);
    }

	if(serv_militar && serv_militar !== '') {
        $('[name="serv_militar"][value="' + serv_militar + '"]').prop('checked', true);
    }

    

	$('#trabalho_especial_colega_aposentado').val(trabalho_especial_colega_aposentado || '');
	$('#trabalho_especial_testemunha').val(trabalho_especial_testemunha || '');
	$('#trabalho_especial_doenca').val(trabalho_especial_doenca || '');
	$('#trabalho_sem_registro').val(trabalho_sem_registro || '');
	$('#contribuinte_individual').val(contribuinte_individual || '');
	$('#servico_militar').val(servico_militar || '');
    

	$(document).ready(function() {
    // Configuração dos pares radio-button → input
    const radioInputPairs = [
        { radioName: 'colega_aposentado', inputId: 'trabalho_especial_colega_aposentado' },
        { radioName: 'testemunha_aposentadoria', inputId: 'trabalho_especial_testemunha' },
        { radioName: 'doenca_trabalho', inputId: 'trabalho_especial_doenca' },
        { radioName: 'sem_registro', inputId: 'trabalho_sem_registro' },
        { radioName: 'cont_individual', inputId: 'contribuinte_individual' },
        { radioName: 'serv_militar', inputId: 'servico_militar' }
    ];

    // Função para habilitar/desabilitar inputs baseado nos radios
    function updateInputStates() {
        radioInputPairs.forEach(pair => {
            const isEnabled = $(`input[name="${pair.radioName}"]:checked`).val() === 'Sim';
            $(`#${pair.inputId}`).prop('disabled', !isEnabled);
            
            // Adiciona feedback visual (opcional)
            $(`#${pair.inputId}`).toggleClass('bg-white', isEnabled)
                                 .toggleClass('bg-light', !isEnabled);
        });
    }

    // Configura eventos de change para todos os radios
    radioInputPairs.forEach(pair => {
        $(`input[name="${pair.radioName}"]`).change(updateInputStates);
    });

    // Atualiza estados iniciais
    updateInputStates();
    
    // Se estiver em uma modal, adiciona este código na função que abre a modal:
 
});

    $('#modalForm').modal('show');
	setTimeout(function() {
        habilitarInputsAgentesEspeciais();
    }, 100);
	$('#modalForm').on('shown.bs.modal', function() {
        setTimeout(updateInputStates, 50);
    });
    
	
}

$('.money').mask('#.##0,00', {reverse: true});

new AutoNumeric('.money', {
    decimalCharacter: ',',
    digitGroupSeparator: '.',
    decimalPlaces: 2
});

function habilitarInputsAgentesEspeciais() {
    const agentes = [
        ['agente_frio', 'frio_agente'],
        ['agente_calor', 'calor_agente'],
        ['agente_ruido', 'ruido_agente'],
        ['agente_eletricidade', 'eletricidade_agente'],
        ['agente_quimicos', 'quimicos_agente'],
        ['agente_altura', 'altura_agente'],
        ['agente_biologicos', 'biologicos_agente'],
        ['agente_arma', 'arma_agente']
    ];

    agentes.forEach(([checkboxId, inputId]) => {
        const checkbox = document.getElementById(checkboxId);
        const input = document.getElementById(inputId);
        
        if(checkbox && input) { // Verifica se os elementos existem
            input.disabled = !checkbox.checked;
            
            // Adiciona classe visual para feedback
            if(checkbox.checked) {
                input.classList.remove('bg-light');
                input.classList.add('bg-white');
            } else {
                input.classList.remove('bg-white');
                input.classList.add('bg-light');
            }
        }
    });
}

// Mantenha o código existente de eventos de change
$(document).ready(function() {
    const agentes = [
		['agente_frio', 'frio_agente'],
        ['agente_calor', 'calor_agente'],
        ['agente_ruido', 'ruido_agente'],
        ['agente_eletricidade', 'eletricidade_agente'],
        ['agente_quimicos', 'quimicos_agente'],
        ['agente_altura', 'altura_agente'],
        ['agente_biologicos', 'biologicos_agente'],
        ['agente_arma', 'arma_agente']
    ];

    agentes.forEach(([checkboxId, inputId]) => {
        $(`#${checkboxId}`).change(function() {
            const input = $(`#${inputId}`);
            input.prop('disabled', !this.checked);
            if (!this.checked) {
                input.val('');
            }
            
            // Feedback visual
            if(this.checked) {
                input.removeClass('bg-light').addClass('bg-white');
            } else {
                input.removeClass('bg-white').addClass('bg-light');
            }
        });
    });
});


	function mostrar(id, nome, email, telefone, endereco, data, cpf, tipo_pessoa, data_nasc, numero, bairro, cidade, estado, cep, rg, complemento, genitor, genitora, profissao, estado_civil, nacionalidade, indicacao, visto_por, indicacoes, foto){

		if(indicacoes == ""){
			indicacoes = 0;
		}

		var resumo_fatos = $('#resumo_fatos_'+id).val();
		
		    	
    	$('#titulo_dados').text(nome);
    	$('#email_dados').text(email);
    	$('#telefone_dados').text(telefone);
    	$('#endereco_dados').text(endereco);
    	$('#cpf_dados').text(cpf);
    	$('#data_dados').text(data);
    	$('#pessoa_dados').text(tipo_pessoa);
    	$('#data_nasc_dados').text(data_nasc);

    	$('#numero_dados').text(numero);
    	$('#bairro_dados').text(bairro);
    	$('#cidade_dados').text(cidade);
    	$('#estado_dados').text(estado);
    	$('#cep_dados').text(cep);

    	$('#indicacao_dados').text(indicacao);

    	$('#profissao_dados').text(profissao);
    	$('#nacionalidade_dados').text(nacionalidade);
    	$('#estado_civil_dados').text(estado_civil);
    	$('#visto_por_dados').text(visto_por);

    	$('#rg_dados').text(rg);
    	$('#complemento_dados').text(complemento);
    	$('#genitor_dados').text(genitor);
    	$('#genitora_dados').text(genitora);
    	$('#resumo_fatos_dados').text(resumo_fatos);
    	$('#indicacoes_dados').text(indicacoes);
        if(foto && foto !== '' && foto !== 'sem-foto.jpg') {
        $('#foto_cli').attr('src', 'images/perfil/cliente/' + foto);
        
    } else {
        $('#foto_cli').attr('src', 'images/perfil/cliente/sem-foto.jpg');
        
    } 
    	
    	$('#modalDados').modal('show');
	}

	function limparCampos(){
    // Dados básicos
    $('#id').val('');
    $('#nome').val('');
    $('#email').val('');
    $('#telefone').val('');
    $('#endereco').val('');
    $('#cpf').val('');
    $('#tipo_pessoa').val('Física').change();
    $('#data_nasc').val('');
    $('#visto_por').val('Todos').change();
    

    // Documentos pessoais
    $('#rg').val('');
    $('#complemento').val('');
    $('#genitor').val('');
    $('#genitora').val('');

    // Endereço
    $('#numero').val('');
    $('#bairro').val('');
    $('#cidade').val('');
    $('#estado').val('').change();
    $('#cep').val('');

    // Informações profissionais
    $('#indicacao').val('');
    $('#profissao').val('');
    $('#nacionalidade').val('');
    $('#estado_civil').val('Solteiro(a)').change();
	$('#resumo_fatos').val('');

    // Documentos trazidos
    $('[name="documentos[]"]').prop('checked', false);
    $('#senha_meu_inss').val('');
    $('#ppp_empresas').val('');
    $('#ltcat_empresas').val('');
    $('#ctps_numero').val('');
    $('#outros_detalhes').val('');

    // Seção 1.1 - Histórico de Trabalho
    $('[name="trabalhando_atualmente"]').prop('checked', false);
    $('#ultimo_trabalho_data').val('');
    $('#admissao_data').val('');
    $('#demissao_data').val('');
    $('[name="registrado_carteira"]').prop('checked', false);
    $('#registro_carteira_data').val('');
    $('#motivo_nao_registro').val('');
    $('#funcao_exercida').val('');
    $('#ultimo_salario').val('');
    $('[name="teve_ajuste_salarial"]').prop('checked', false);
    $('[name="tipo_demissao"]').prop('checked', false);

    // Seção 1.2 - Benefícios recebidos
    $('[name="beneficios_recebidos[]"]').prop('checked', false);

    // Seção 1.3 - Benefícios solicitados
    $('[name="beneficios_solicitados[]"]').prop('checked', false);

    // Seção 1.4 - Processos contra o INSS
    $('[name="processos_inss[]"]').prop('checked', false);

    // Seção 1.5 - Direitos a reclamar
    $('#tipo_aposentadoria').val('');
    $('#tipo_revisao').val('');
    $('#outros_direitos').val('');

	// Preencher campos de trabalho rural
	$('#trabalho_rural_periodo').val('');
	$('#trabalho_rural_local').val('');
	$('#trabalho_rural_proprietario').val('');
	$('#trabalho_rural_familiares').val('');
	$('#trabalho_rural_tamanho_terras').val('');
	$('#trabalho_rural_utilizacao').val('');
	$('#trabalho_rural_plantio_criacao').val('');
	$('#trabalho_rural_empregados').val('');
	$('#trabalho_rural_maquinario').val('');
	$('#trabalho_rural_cooperativa').val('');
	$('#trabalho_rural_parentes_aposentados').val('');
	$('#trabalho_rural_testemunhas').val('');

	// Seção 3
	$('[name="trabalho_especial_agentes[]"]').prop('checked', false);
	$('[name="trabalho_especial_empresas[]"]').val('');
	$('[name="colega_aposentado"]').prop('checked', false);
	$('#trabalho_especial_colega_aposentado').val('');
	$('[name="testemunha_aposentadoria"]').prop('checked', false);
	$('#trabalho_especial_testemunha').val('');
	$('[name="doenca_trabalho"]').prop('checked', false);
	$('#trabalho_especial_doenca').val('');
	$('[name="sem_registro"]').prop('checked', false);
	$('#trabalho_sem_registro').val('');
	$('[name="cont_individual"]').prop('checked', false);
	$('#contribuinte_individual').val('');
	$('[name="serv_militar"]').prop('checked', false);
	$('#servico_militar').val('');
    $('#foto').val('');
    $('#target-cli').attr("src", "images/perfil/cliente/sem-foto.jpg");

	

    // Outros controles
    $('#ids').val('');
    $('#btn-deletar').hide();	
}

	function selecionar(id){

		var ids = $('#ids').val();

		if($('#seletor-'+id).is(":checked") == true){
			var novo_id = ids + id + '-';
			$('#ids').val(novo_id);
		}else{
			var retirar = ids.replace(id + '-', '');
			$('#ids').val(retirar);
		}

		var ids_final = $('#ids').val();
		if(ids_final == ""){
			$('#btn-deletar').hide();
		}else{
			$('#btn-deletar').show();
		}
	}

	function deletarSel(){
		var ids = $('#ids').val();
		var id = ids.split("-");
		
		for(i=0; i<id.length-1; i++){
			excluirMultiplos(id[i]);			
		}

		setTimeout(() => {
		  	listar();	
		}, 1000);

		limparCampos();
	}

	function arquivo(id, nome){
	    $('#id-arquivo').val(id);    
	    $('#nome-arquivo').text(nome);
	    $('#modalArquivos').modal('show');
	    $('#mensagem-arquivo').text(''); 
	    $('#arquivo_conta').val('');
	    listarArquivos();   
	}	



	function mostrarContas(nome, id){
		    	
    	$('#titulo_contas').text(nome); 
    	$('#id_contas').val(id); 	
    	    	
    	$('#modalContas').modal('show');
    	listarDebitos(id);
    	
	}


	function listarDebitos(id){

		 $.ajax({
        url: 'paginas/' + pag + "/listar_debitos.php",
        method: 'POST',
        data: {id},
        dataType: "html",

        success:function(result){
            $("#listar_debitos").html(result);           
        }
    });
	}


	async function copiar(texto){
		await navigator.clipboard.writeText(texto);
	    alert('Texto copiado : '+texto);
	}


		function redefinir(id){

		 $.ajax({
        url: 'paginas/' + pag + "/redefinir_senha.php",
        method: 'POST',
        data: {id},
        dataType: "html",

        success:function(result){
        	alert('Senha redefinida para 123');
            listar();         
        }
    });
	}

                                                



	
function excluirMarketing(id) {
    //$('#mensagem-excluir').text('Excluindo...')

    $('body').removeClass('timer-alert');
    Swal.fire({
        title: "Excluir do Marketing?",
        text: "Ele não receberá mais mensagens!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33', // Cor do botão de confirmação (vermelho)
        cancelButtonColor: '#3085d6', // Cor do botão de cancelamento (azul)
        confirmButtonText: "Sim, Excluir!",
        cancelButtonText: "Cancelar",
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {


            $.ajax({
                url: 'paginas/' + pag + "/excluir_marketing.php",
                method: 'POST',
                data: { id },
                dataType: "html",

                success: function (mensagem) {
                    if (mensagem.trim() == "Excluído com Sucesso") {

                        // Ação de exclusão aqui
                        Swal.fire({
                            title: 'Excluido com Sucesso!',
                            text: 'Fecharei em 1 segundo.',
                            icon: "success",
                            timer: 1000
                        })
                        //excluido();
                        listar();
                        limparCampos();


                    } else {
                        $('#mensagem-excluir').addClass('text-danger')
                        $('#mensagem-excluir').text(mensagem)
                    }
                }
            });

        }
    });


};


</script>



	<script type="text/javascript">
		function contratos(nome, id) {

		$('#titulo_contratos').text(nome);
		$('#id_contratos').val(id);

		$('#modalContratos').modal('show');
		listarContratos(id);

	}
	</script>


	<script type="text/javascript">
		function listarContratos(id) {

		$.ajax({
			url: 'paginas/' + pag + "/listar_contratos.php",
			method: 'POST',
			data: {
				id
			},
			dataType: "html",

			success: function(result) {
				$("#listar_contratos").html(result);
			}
		});
	}
	</script>

	
<script>
$(document).ready(function() {
    // Mapeamento de checkboxes e inputs
    const agentes = [
        ['agente_frio', 'frio_agente'],
        ['agente_calor', 'calor_agente'],
        ['agente_ruido', 'ruido_agente'],
        ['agente_eletricidade', 'eletricidade_agente'],
        ['agente_quimicos', 'quimicos_agente'],
        ['agente_altura', 'altura_agente'],
        ['agente_biologicos', 'biologicos_agente'],
        ['agente_arma', 'arma_agente']
    ];

    // Função para atualizar o estado dos inputs
    function atualizarInputs() {
        agentes.forEach(([checkboxId, inputId]) => {
            const checkbox = document.getElementById(checkboxId);
            const input = document.getElementById(inputId);
            
            // Habilita/desabilita com base no estado do checkbox
            input.disabled = !checkbox.checked;
            
            // Limpa o valor se desmarcado
            if (!checkbox.checked) {
                input.value = '';
            }
        });
    }

    // Adiciona evento de change a todos os checkboxes
    agentes.forEach(([checkboxId]) => {
        $(`#${checkboxId}`).change(atualizarInputs);
    });

    // Executa a função ao carregar a página (para edição)
    atualizarInputs();
});
</script>