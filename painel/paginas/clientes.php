<?php 
require_once("verificar.php");
$pag = 'clientes';
$id_cliente = @$_SESSION['id'];
//verificar se ele tem a permissão de estar nessa página
if(@$clientes == 'ocultar'){
	echo "<script>window.location='index'</script>";
	exit();
}

?>



<div class="justify-content-between">
	<div class="left-content mt-2 mb-3">
		<a class="btn ripple btn-primary text-white <?php echo $inserir_clientes ?>" onclick="inserir()" type="button"><i class="fe fe-plus me-2"></i> Adicionar <?php echo ucfirst($pag); ?></a>

		<select class="form-select" name="inad" id="inad" onchange="$('#ina').val($('#inad').val()); buscar()" style="width:150px; display:inline-block; margin-left: 20px">
			<option value="">Todos</option>
			<option value="ina">Inadimplentes</option>
			
		</select>
		<input type="hidden" name="ina" id="ina">



		<div class="dropdown" style="display: inline-block;">                      
			<a href="#" aria-expanded="false" aria-haspopup="true" data-bs-toggle="dropdown" class="btn btn-danger dropdown" id="btn-deletar" style="display:none"><i class="fe fe-trash-2"></i> Deletar</a>
			<div  class="dropdown-menu tx-13">
				<div style="width: 240px; padding:15px 5px 0 10px;" class="dropdown-item-text">
					<p>Excluir Selecionados? <a href="#" onclick="deletarSel()"><span class="text-danger">Sim</span></a></p>
				</div>
			</div>
		</div>

		<select class="form-select" name="status" id="status_proc" style="display:inline-block; width:200px" onchange="buscar()">
			<option value="">Selecine um Status</option>
			<option value="Preparação">Em Preparação</option>
			<option value="Andamento">Em Andamento</option>
			<option value="Finalizado">Finalizado / Baixado</option>
			<option value="Cancelado">Cancelado</option>
			<option value="Arquivado">Arquivado</option>
		</select>

		
		<a style="position:absolute; right:40px;" href="rel/excel_clientes.php" type="button" class="btn btn-success ocultar_mobile_app <?php echo @$exportar_clientes ?>" target="_blank"><span class="fa fa-file-excel-o"></span> Exportar</a>
		

	</div>

</div>


<div class="row row-sm">
	<div class="col-lg-12">
		<div class="card custom-card">
			<div class="card-body" id="listar">

			</div>
		</div>
	</div>
</div>


<input type="hidden" id="ids">

<!-- Modal Perfil -->
<div class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-primary text-white">
				<h4 class="modal-title" id="exampleModalLabel"><span id="titulo_inserir"></span></h4>
				<button id="btn-fechar" aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"><span class="text-white" aria-hidden="true">&times;</span></button>
			</div>
			<form id="form" enctype="multipart/form-data">
				<div class="modal-body">

					<nav style="margin-bottom: 20px">
						<div class="nav nav-tabs" id="nav-tab" role="tablist">
							<button class="nav-link active" id="nav-home2-tab" data-bs-toggle="tab" data-bs-target="#nav-home2" type="button" role="tab" aria-controls="nav-home2" aria-selected="true">Dados Cliente</button>
							<button class="nav-link" id="nav-profile2-tab" data-bs-toggle="tab" data-bs-target="#nav-profile2" type="button" role="tab" aria-controls="nav-profile2" aria-selected="false">Documentos</button>
							<button class="nav-link" id="nav-obs2-tab" data-bs-toggle="tab" data-bs-target="#nav-obs2" type="button" role="tab" aria-controls="nav-obs2" aria-selected="false">Histórico de Pedidos</button>
							<button class="nav-link" id="nav-individual2-tab" data-bs-toggle="tab" data-bs-target="#nav-individual2" type="button" role="tab" aria-controls="nav-individual2" aria-selected="false">Histórico de Trabalho</button>
							<button class="nav-link" id="nav-rural2-tab" data-bs-toggle="tab" data-bs-target="#nav-rural2" type="button" role="tab" aria-controls="nav-rural2" aria-selected="false">Histórico Rural</button>							
							<button class="nav-link" id="nav-especial2-tab" data-bs-toggle="tab" data-bs-target="#nav-especial2" type="button" role="tab" aria-controls="nav-especial2" aria-selected="false">Trabalhos Especiais</button>
						</div>
					</nav>

					<div class="tab-content" id="nav-tabContent">

						<div class="tab-pane fade show active" id="nav-home2" role="tabpanel" aria-labelledby="nav-home2-tab">

							<div class="row">
							<div class="col-md-1 mb-2" style="display:none">  <!-- Escondemos o input original -->
							<label>Foto</label>
							<input type="file" class="form-control" id="foto" name="foto" accept="image/*" onchange="carregarImgCliente()">
						</div>

						<div class="col-md-2 mb-2 text-center">  <!-- Centraliza a imagem -->
							
								<img src="images/perfil/cliente/<?php echo @$foto ?>" 
									width="100px" 
									id="target-cli" 
									style="border-radius: 50%; border: 2px solid #ddd; cursor:pointer"
									onclick="document.getElementById('foto').click()">
								
							
						</div>
								<div class="col-md-4 mb-2 col-6">							
									<label>Nome</label>
									<input type="text" class="form-control" id="nome" name="nome" placeholder="Seu Nome" required>							
								</div>

								<div class="col-md-3 col-6">							
									<label>Telefone</label>
									<input type="text" class="form-control" id="telefone" name="telefone" placeholder="Seu Telefone">							
								</div>		

								<div class="col-md-3 mb-2">							
									<label>Nascimento</label>
									<input type="date" class="form-control" id="data_nasc" name="data_nasc" placeholder="" >							
								</div>
							</div>

							<div class="row">
								<div class="col-md-2 mb-2 col-6">							
									<label>Pessoa</label>
									<select name="tipo_pessoa" id="tipo_pessoa" class="form-select" onchange="mudarPessoa()">
										<option value="Física">Física</option>
										<option value="Jurídica">Jurídica</option>
									</select>							
								</div>		

								<div class="col-md-3 mb-2 col-6">							
									<label>CPF / CNPJ</label>
									<input type="text" class="form-control" id="cpf" name="cpf" placeholder="CPF/CNPJ" >							
								</div>

								<div class="col-md-3">							
									<label>RG</label>
									<input type="text" class="form-control" id="rg" name="rg" placeholder="RG" >							
								</div>
								
								<div class="col-md-4">							
									<label>Email</label>
									<input type="email" class="form-control" id="email" name="email" placeholder="Email" >							
								</div>
							</div>

							<div class="row">
								<div class="col-md-2 mb-2">							
									<label>CEP</label>
									<input type="text" class="form-control" id="cep" name="cep" placeholder="CEP" onblur="pesquisacep(this.value);">							
								</div>

								<div class="col-md-5 mb-2">							
									<label>Rua</label>
									<input type="text" class="form-control" id="endereco" name="endereco" placeholder="Rua" >							
								</div>

								<div class="col-md-2 mb-2">							
									<label>Número</label>
									<input type="text" class="form-control" id="numero" name="numero" placeholder="Número" >							
								</div>

								<div class="col-md-3 mb-2">							
									<label>Complemento</label>
									<input type="text" class="form-control" id="complemento" name="complemento" placeholder="Se houver" >							
								</div>
							</div>

							<div class="row">
								<div class="col-md-4 mb-2">							
									<label>Bairro</label>
									<input type="text" class="form-control" id="bairro" name="bairro" placeholder="Bairro" >							
								</div>

								<div class="col-md-5 mb-2">							
									<label>Cidade</label>
									<input type="text" class="form-control" id="cidade" name="cidade" placeholder="Cidade" >							
								</div>

								<div class="col-md-3 mb-2">							
									<label>Estado</label>
									<select class="form-select" id="estado" name="estado">
									<option value="">Selecionar</option>
									<option value="AC">Acre</option>
									<option value="AL">Alagoas</option>
									<option value="AP">Amapá</option>
									<option value="AM">Amazonas</option>
									<option value="BA">Bahia</option>
									<option value="CE">Ceará</option>
									<option value="DF">Distrito Federal</option>
									<option value="ES">Espírito Santo</option>
									<option value="GO">Goiás</option>
									<option value="MA">Maranhão</option>
									<option value="MT">Mato Grosso</option>
									<option value="MS">Mato Grosso do Sul</option>
									<option value="MG">Minas Gerais</option>
									<option value="PA">Pará</option>
									<option value="PB">Paraíba</option>
									<option value="PR">Paraná</option>
									<option value="PE">Pernambuco</option>
									<option value="PI">Piauí</option>
									<option value="RJ">Rio de Janeiro</option>
									<option value="RN">Rio Grande do Norte</option>
									<option value="RS">Rio Grande do Sul</option>
									<option value="RO">Rondônia</option>
									<option value="RR">Roraima</option>
									<option value="SC">Santa Catarina</option>
									<option value="SP">São Paulo</option>
									<option value="SE">Sergipe</option>
									<option value="TO">Tocantins</option>
									<option value="EX">Estrangeiro</option>
								</select>												
							</div>
						</div>

						<div class="row">
							<div class="col-md-5 mb-2">							
								<label>Profissão</label>
								<input type="text" class="form-control" id="profissao" name="profissao" placeholder="Profissão" >							
							</div>

							<div class="col-md-4 mb-2">							
								<label>Nacionalidade</label>
								<input type="text" class="form-control" id="nacionalidade" name="nacionalidade" placeholder="Nacionalidade" >							
							</div>

							<div class="col-md-3 mb-2">							
								<label>Estado Civil</label>
								<select class="form-select" id="estado_civil" name="estado_civil">
								<option value="Solteiro(a)">Solteiro(a)</option>
								<option value="Casado(a)">Casado(a)</option>
								<option value="Divorciado(a)">Divorciado(a)</option>
								<option value="Viúvo(a)">Viúvo(a)</option>
								</select>							
							</div>
						</div>

						<div class="row">
							<div class="col-md-6 mb-2">							
								<label>Genitor</label>
								<input type="text" class="form-control" id="genitor" name="genitor" placeholder="Nome do Pai" >							
							</div>

							<div class="col-md-6 mb-2">							
								<label>Genitora</label>
								<input type="text" class="form-control" id="genitora" name="genitora" placeholder="Nome da mãe" >							
							</div>
						</div>

						<div class="row">
							<div class="col-md-6 mb-2">							
								<label>Indicador Por</label>
								<input class="form-control" 
									list="GFGOptions" id="indicacao" name="indicacao" 
									placeholder="Indicado Por" >
								<datalist id="GFGOptions">
								<?php 	

								$query = $pdo->query("SELECT * from usuarios order by nome asc");	
									$res = $query->fetchAll(PDO::FETCH_ASSOC);
									$linhas = @count($res);
									if($linhas > 0){
										for($i=0; $i<$linhas; $i++){
											echo '<option value="'.$res[$i]['nome'].' - (Profissional)"></option>';
										}
									}

									$query = $pdo->query("SELECT * from clientes order by nome asc");	
									$res = $query->fetchAll(PDO::FETCH_ASSOC);
									$linhas = @count($res);
									if($linhas > 0){
										for($i=0; $i<$linhas; $i++){
											echo '<option value="'.$res[$i]['nome'].' - (Cliente)"></option>';
										}
									}

									$query = $pdo->query("SELECT * from fornecedores order by nome asc");	
									$res = $query->fetchAll(PDO::FETCH_ASSOC);
									$linhas = @count($res);
									if($linhas > 0){
										for($i=0; $i<$linhas; $i++){
											echo '<option value="'.$res[$i]['nome'].' - (Fornecedor)"></option>';
										}
									}

									
									?>	
								</datalist>													
							</div>

							<div class="col-md-3 mb-2">							
								<label>Visto Por</label>
								<select class="form-select" id="visto_por" name="visto_por">
								<option value="Todos">Todo Escritório</option>
								<option value="Somente Eu">Somente Eu</option>							
								</select>							
							</div>

							
						</div>
	

					</div>

				<!-- Nova seção para documentos trazidos -->
				<div class="tab-pane fade" id="nav-profile2" role="tabpanel" aria-labelledby="nav-profile2-tab" >
					<div class="row mt-3">
						<div class="col-md-12">
							<!-- <h4 style="text-align: center;">ENTREVISTA</h4> -->
							<h5>Documentos que o cliente trouxe:</h5>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="checkbox" id="doc_rg" name="documentos[]" value="RG">
								<label class="form-check-label" for="doc_rg">RG</label>
							</div>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="checkbox" id="doc_cpf" name="documentos[]" value="CPF">
								<label class="form-check-label" for="doc_cpf">CPF</label>
							</div>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="checkbox" id="doc_cnis" name="documentos[]" value="CNIS">
								<label class="form-check-label" for="doc_cnis">CNIS</label>
							</div>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="checkbox" id="doc_senha_meu_inss" name="documentos[]" value="INSS">
								<label class="form-check-label" for="doc_senha_meu_inss">Senha Meu INSS</label>
								<input type="text" class="form-control form-control-sm d-inline-block ms-2" style="width: 200px;" id="senha_meu_inss" name="senha_meu_inss" placeholder="Senha do meu INSS?">
							</div>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="checkbox" id="doc_comprovante_residencia" name="documentos[]" value="Comprovante de Residencia">
								<label class="form-check-label" for="doc_comprovante_residencia">Comprovante de Residência</label>
							</div>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="checkbox" id="doc_documentos_rurais" name="documentos[]" value="Documentos Rurais">
								<label class="form-check-label" for="doc_documentos_rurais">Documentos Rurais</label>
							</div>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="checkbox" id="doc_ppp" name="documentos[]" value="PPP">
								<label class="form-check-label" for="doc_ppp">PPP</label>
								<input type="text" class="form-control form-control-sm d-inline-block ms-2" style="width: 200px;" id="ppp_empresas" name="ppp_empresas" placeholder="De quais Empresas?">
							</div>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="checkbox" id="doc_laudos" name="documentos[]" value="Laudos/Relatório, Exames e/ou Receita">
								<label class="form-check-label" for="doc_laudos">Laudos/Relatório, Exames e/ou Receita</label>
							</div>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="checkbox" id="doc_ltcat" name="documentos[]" value="LTCAT">
								<label class="form-check-label" for="doc_ltcat">LTCAT</label>
								<input type="text" class="form-control form-control-sm d-inline-block ms-2" style="width: 200px;" id="ltcat_empresas" name="ltcat_empresas" placeholder="De quais Empresas?">
							</div>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="checkbox" id="doc_ctc" name="documentos[]" value="CTC">
								<label class="form-check-label" for="doc_ctc">CTC</label>
							</div>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="checkbox" id="doc_certificado_reservista" name="documentos[]" value="Certificado de Reservista">
								<label class="form-check-label" for="doc_certificado_reservista">Certificado de Reservista</label>
							</div>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="checkbox" id="doc_ctps" name="documentos[]" value="CTPS">
								<label class="form-check-label" for="doc_ctps">CTPS nº</label>
								<input type="text" class="form-control form-control-sm d-inline-block ms-2" style="width: 150px;" id="ctps_numero" name="ctps_numero" placeholder="004.993.645-03">
							</div>
							<div class="form-check form-check-inline mt-2">
								<input class="form-check-input" type="checkbox" id="doc_outros" name="documentos[]" value="Outros">
								<label class="form-check-label" for="doc_outros">Outros</label>
								<input type="text" class="form-control form-control-sm d-inline-block ms-2" style="width: 350px;" id="outros_detalhes" name="outros_detalhes" placeholder="Quais?">
							</div>
						</div>
					</div>
				</div>

				<!-- Seção 1 - Histórico de Pedidos Administrativos e Judiciais -->
				 		<div class="tab-pane fade" id="nav-obs2" role="tabpanel" aria-labelledby="nav-obs2-tab" >
							<div class="row mt-4">
								<div class="col-md-12">
									<h5>1 - Histórico de Pedidos Administrativos e Judiciais</h5>
									
									
									
									<!-- 1.1 - Benefícios recebidos -->
									<div class="row mt-3">
										<div class="card-header">1.1 - Você recebe algum desses Benefícios?</div>
										<div class="card-body">
										<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="beneficios_recebidos[]" id="beneficio_pensao_morte" value="Pensão Por Morte">
												<label class="form-check-label" for="beneficio_pensao_morte">Pensão Por Morte</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="beneficios_recebidos[]" id="beneficio_auxilio_doenca" value="Auxilio Doença">
												<label class="form-check-label" for="beneficio_auxilio_doenca">Auxilio Doença</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="beneficios_recebidos[]" id="beneficio_amparo_idoso" value="Amparo Assistencial/Idoso">
												<label class="form-check-label" for="beneficio_amparo_idoso">Amparo Assistencial/Idoso</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="beneficios_recebidos[]" id="beneficio_amparo_deficiente" value="Amparo Assistencial/Deficiente">
												<label class="form-check-label" for="beneficio_amparo_deficiente">Amparo Assistencial/Deficiente</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="beneficios_recebidos[]" id="beneficio_auxilio_acidente" value="Auxilio Acidente">
												<label class="form-check-label" for="beneficio_auxilio_acidente">Auxilio Acidente</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="beneficios_recebidos[]" id="beneficio_nenhum" value="Não recebo nenhum Benefício">
												<label class="form-check-label" for="beneficio_nenhum">Não recebo nenhum Benefício</label>
											</div>
										</div>
									</div>
									
									<!-- 1.3 - Benefícios já solicitados -->
									<div class="row mt-3">
										<div class="card-header">1.2 - Qual desses Benefícios você já pediu no INSS?</div>
										<div class="card-body; col-md-12">
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="beneficios_solicitados[]" id="solicitado_aposentadoria" value="Aposentadoria">
												<label class="form-check-label" for="solicitado_aposentadoria">Aposentadoria</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="beneficios_solicitados[]" id="solicitado_pensao_morte" value="Pensão Por Morte">
												<label class="form-check-label" for="solicitado_pensao_morte">Pensão Por Morte</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="beneficios_solicitados[]" id="solicitado_auxilio_doenca" value="Auxilio Doença">
												<label class="form-check-label" for="solicitado_auxilio_doenca">Auxilio Doença</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="beneficios_solicitados[]" id="solicitado_amparo_idoso" value="Amparo Assistencial/Idoso">
												<label class="form-check-label" for="solicitado_amparo_idoso">Amparo Assistencial/Idoso</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="beneficios_solicitados[]" id="solicitado_amparo_deficiente" value="Amparo Assistencial/Deficiente">
												<label class="form-check-label" for="solicitado_amparo_deficiente">Amparo Assistencial/Deficiente</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="beneficios_solicitados[]" id="solicitado_auxilio_acidente" value="Auxilio Acidente">
												<label class="form-check-label" for="solicitado_auxilio_acidente">Auxilio Acidente</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="beneficios_solicitados[]" id="solicitado_nunca" value="Nunca pedi estes Benefício">
												<label class="form-check-label" for="solicitado_nunca">Nunca pedi estes Benefício</label>
											</div>
										</div>
									</div>
									
									<!-- 1.4 - Processos contra o INSS -->
									<div class="row mt-3">
										<div class="card-header">1.3 - Você já entrou com algum processo na Justiça contra o INSS?</div>
										<div class="card-body">
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="processos_inss[]" id="processo_aposentadoria" value="Aposentadoria">
												<label class="form-check-label" for="processo_aposentadoria">Aposentadoria</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="processos_inss[]" id="processo_pensao_morte" value="Pensão Por Morte">
												<label class="form-check-label" for="processo_pensao_morte">Pensão Por Morte</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="processos_inss[]" id="processo_auxilio_doenca" value="Auxilio Doença">
												<label class="form-check-label" for="processo_auxilio_doenca">Auxilio Doença</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="processos_inss[]" id="processo_amparo_idoso" value="Amparo Assistencial/Idoso">
												<label class="form-check-label" for="processo_amparo_idoso">Amparo Assistencial/Idoso</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="processos_inss[]" id="processo_amparo_deficiente" value="Amparo Assistencial/Deficiente">
												<label class="form-check-label" for="processo_amparo_deficiente">Amparo Assistencial/Deficiente</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="processos_inss[]" id="processo_auxilio_acidente" value="Auxilio Acidente">
												<label class="form-check-label" for="processo_auxilio_acidente">Auxilio Acidente</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="checkbox" name="processos_inss[]" id="processo_nunca" value="Nunca entrei com processo contra o INSS">
												<label class="form-check-label" for="processo_nunca">Nunca entrei com processo contra o INSS</label>
											</div>
										</div>
									</div>
						
									<!-- 1.5 - Direitos a reclamar -->
									<div class="card mb-3">
										<div class="card-header">1.4 - Quais Direitos Pretende Reclamar?</div>
										<div class="card-body">
											<div class="row">
												<div class="col-md-6">
													<label>Concessão de Benefícios - TIPO:</label>
													<input type="text" class="form-control" id="tipo_aposentadoria" name="tipo_aposentadoria" placeholder="Ex: Aposentadoria por idade Urbana">
												</div>
												<div class="col-md-6">
													<label>Revisão de Benefícios - TIPO:</label>
													<input type="text" class="form-control" id="tipo_revisao" name="tipo_revisao" placeholder="Ex: Aposentadoria Híbrida">
												</div>
											</div>
											<div class="row mt-3">
												<div class="col-md-12">
													<label>Outros Tipos:</label>
													<textarea class="form-control" id="outros_direitos" name="outros_direitos"></textarea>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>

				<!-- 3 - HISTÓRICO DE TRABALHO RURAL -->
				<div class="tab-pane fade show" id="nav-rural2" role="tabpanel" aria-labelledby="nav-rural2-tab">
				<div class="row mt-4">
					<div class="col-md-12">
						<h5>3 - Histórico de Trabalho Rural</h5>
						
						<div class="card mb-3">
							<div class="card-header">3.1 - Quando você trabalhou no meio rural?</div>
							<div class="card-body">
								<input type="text" class="form-control" id="trabalho_rural_periodo" name="trabalho_rural_periodo" placeholder="Ex: 1980 a 1995">
							</div>
						</div>
						
						<div class="card mb-3">
							<div class="card-header">3.2 - Onde era a propriedade rural?</div>
							<div class="card-body">
								<input type="text" class="form-control" id="trabalho_rural_local" name="trabalho_rural_local" placeholder="Cidade/Estado">
							</div>
						</div>
						
						<div class="card mb-3">
							<div class="card-header">3.3 - De quem era a propriedade rural?</div>
							<div class="card-body">
								<input type="text" class="form-control" id="trabalho_rural_proprietario" name="trabalho_rural_proprietario" placeholder="Nome do proprietário">
							</div>
						</div>
						
						<div class="card mb-3">
							<div class="card-header">3.4 - Quantas pessoas da sua família trabalhavam nesta propriedade rural?</div>
							<div class="card-body">
								<input type="number" class="form-control" id="trabalho_rural_familiares" name="trabalho_rural_familiares" placeholder="Número de familiares">
							</div>
						</div>
						
						<div class="card mb-3">
							<div class="card-header">3.5 - Qual era o tamanho das terras? Quanto deste espaço era utilizado para plantio ou criação de animais?</div>
							<div class="card-body">
								<input type="text" class="form-control" id="trabalho_rural_tamanho_terras" name="trabalho_rural_tamanho_terras" placeholder="Tamanho em hectares">
								<textarea class="form-control mt-2" id="trabalho_rural_utilizacao" name="trabalho_rural_utilizacao" placeholder="Descrição da utilização"></textarea>
							</div>
						</div>
						
						<div class="card mb-3">
							<div class="card-header">3.6 - O que era plantado e/ou criado na propriedade rural?</div>
							<div class="card-body">
								<textarea class="form-control" id="trabalho_rural_plantio_criacao" name="trabalho_rural_plantio_criacao"></textarea>
							</div>
						</div>
						
						<div class="card mb-3">
							<div class="card-header">3.7 - Quantos empregados tinha na propriedade rural?</div>
							<div class="card-body">
								<input type="number" class="form-control" id="trabalho_rural_empregados" name="trabalho_rural_empregados">
							</div>
						</div>
						
						<div class="card mb-3">
							<div class="card-header">3.8 - Qual era o maquinário utilizado na propriedade rural?</div>
							<div class="card-body">
								<textarea class="form-control" id="trabalho_rural_maquinario" name="trabalho_rural_maquinario"></textarea>
							</div>
						</div>
						
						<div class="card mb-3">
							<div class="card-header">3.9 - Alguém da sua família pertencia a alguma cooperativa? Qual?</div>
							<div class="card-body">
								<input type="text" class="form-control" id="trabalho_rural_cooperativa" name="trabalho_rural_cooperativa" placeholder="Nome da cooperativa">
							</div>
						</div>
						
						<div class="card mb-3">
							<div class="card-header">3.10 - Tem parentes que usaram o tempo rural para se aposentar? Quem?</div>
							<div class="card-body">
								<textarea class="form-control" id="trabalho_rural_parentes_aposentados" name="trabalho_rural_parentes_aposentados"></textarea>
							</div>
						</div>
						
						<div class="card mb-3">
							<div class="card-header">3.11 - Você já tem testemunhas que não são seus parentes para comprovar o período rural? Qual o nome delas?</div>
							<div class="card-body">
								<textarea class="form-control" id="trabalho_rural_testemunhas" name="trabalho_rural_testemunhas"></textarea>
							</div>
						</div>
					</div>
				</div>
				</div>
				<!-- 3 - HISTÓRICO DE TRABALHO ESPECIAL -->
				<div class="tab-pane fade show" id="nav-especial2" role="tabpanel" aria-labelledby="nav-especial2-tab">
				<div class="row mt-4">
					<div class="col-md-12">
						<h5>4 - Histórico de Trabalho Especial</h5>
						
						<div class="card mb-3">
							<div class="card-header">4.1 - Selecione com qual desses agentes insalubres você trabalha ou já trabalhou. Do lado escreva o nome da empresa que você estava em contato com este agente.</div>
							<div class="card-body">

								
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="trabalho_especial_agentes[]" id="agente_frio" value="Muito Frio">
									<label class="form-check-label" for="agente_frio">Muito Frio</label>
									<input type="text" class="form-control mt-1" id="frio_agente" name="trabalho_especial_empresas[]" placeholder="Nome da empresa">
								</div>
								<div class="form-check mt-2">
									<input class="form-check-input" type="checkbox" name="trabalho_especial_agentes[]" id="agente_calor" value="Muito Calor">
									<label class="form-check-label" for="agente_calor">Muito Calor</label>
									<input type="text" class="form-control mt-1" id="calor_agente" name="trabalho_especial_empresas[]" placeholder="Nome da empresa">
								</div>
								<div class="form-check mt-2">
									<input class="form-check-input" type="checkbox" name="trabalho_especial_agentes[]" id="agente_ruido" value="Muito Ruído">
									<label class="form-check-label" for="agente_ruido">Muito Ruído</label>
									<input type="text" class="form-control mt-1" id="ruido_agente" name="trabalho_especial_empresas[]" placeholder="Nome da empresa">
								</div>
								<div class="form-check mt-2">
									<input class="form-check-input" type="checkbox" name="trabalho_especial_agentes[]" id="agente_eletricidade" value="Eletricidade">
									<label class="form-check-label" for="agente_eletricidade">Eletricidade</label>
									<input type="text" class="form-control mt-1" id="eletricidade_agente" name="trabalho_especial_empresas[]" placeholder="Nome da empresa">
								</div>
								<div class="form-check mt-2">
									<input class="form-check-input" type="checkbox" name="trabalho_especial_agentes[]" id="agente_quimicos" value="Agentes Químicos">
									<label class="form-check-label" for="agente_quimicos">Agentes Químicos</label>
									<input type="text" class="form-control mt-1" id="quimicos_agente" name="trabalho_especial_empresas[]" placeholder="Nome da empresa">
								</div>
								<div class="form-check mt-2">
									<input class="form-check-input" type="checkbox" name="trabalho_especial_agentes[]" id="agente_altura" value="Trabalho em Altura">
									<label class="form-check-label" for="agente_altura">Trabalho em Altura</label>
									<input type="text" class="form-control mt-1" id="altura_agente" name="trabalho_especial_empresas[]" placeholder="Nome da empresa">
								</div>
								<div class="form-check mt-2">
									<input class="form-check-input" type="checkbox" name="trabalho_especial_agentes[]" id="agente_biologicos" value="Agentes Biológicos">
									<label class="form-check-label" for="agente_biologicos">Agentes Biológicos</label>
									<input type="text" class="form-control mt-1" id="biologicos_agente" name="trabalho_especial_empresas[]" placeholder="Nome da empresa">
								</div>
								<div class="form-check mt-2">
									<input class="form-check-input" type="checkbox" name="trabalho_especial_agentes[]" id="agente_arma" value="Com Porte de Arma de Fogo">
									<label class="form-check-label" for="agente_arma">Com Porte de Arma de Fogo</label>
									<input type="text" class="form-control mt-1" id="arma_agente" name="trabalho_especial_empresas[]" placeholder="Nome da empresa">
								</div>
							</div>
						</div>
						
						<div class="card mb-3">
							<div class="card-header">4.2 - Conhece alguém que trabalhou na mesma empresa que você e conseguiu uma Aposentadoria Especial?</div>
							<div class="card-body">
								<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="colega_aposentado" id="colega_aposentado_sim" value="Sim">
									<label class="form-check-label" for="colega_aposentado_sim">Sim</label>
								</div>
								<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="colega_aposentado" id="colega_aposentado_nao" value="Não">
									<label class="form-check-label" for="colega_aposentado_nao">Não</label>
								</div>
								<input type="text" class="form-control mt-2" id="trabalho_especial_colega_aposentado" name="trabalho_especial_colega_aposentado" placeholder="Nome do colega">
							</div>
						</div>
						
						<div class="card mb-3">
							<div class="card-header">4.3 - Você já foi testemunha de algum colega em um processo de Aposentadoria Especial?</div>
							<div class="card-body">
								<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="testemunha_aposentadoria" id="testemunha_aposentadoria_sim" value="Sim">
									<label class="form-check-label" for="testemunha_aposentadoria_sim">Sim</label>
								</div>
								<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="testemunha_aposentadoria" id="testemunha_aposentadoria_nao" value="Não">
									<label class="form-check-label" for="testemunha_aposentadoria_nao">Não</label>
								</div>
								<input type="text" class="form-control mt-2" id="trabalho_especial_testemunha" name="trabalho_especial_testemunha" placeholder="Nome do colega">
							</div>
						</div>
						
						<div class="card mb-3">
							<div class="card-header">4.4 - Você já teve alguma doença por causa do trabalho?</div>
							<div class="card-body">
								<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="doenca_trabalho" id="doenca_trabalho_sim" value="Sim">
									<label class="form-check-label" for="doenca_trabalho_sim">Sim</label>
								</div>
								<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="doenca_trabalho" id="doenca_trabalho_nao" value="Não">
									<label class="form-check-label" for="doenca_trabalho_nao">Não</label>
								</div>
								<input type="text" class="form-control mt-2" id="trabalho_especial_doenca" name="trabalho_especial_doenca" placeholder="Nome da doença">
							</div>
						</div>
					</div>
				</div>
				</div>
				<!-- 4 - HISTÓRICO DE TRABALHO CONTRIBUINTE INDIVIDUAL/FACULTATIVO -->



				<div class="tab-pane fade show" id="nav-individual2" role="tabpanel" aria-labelledby="nav-individual2-tab">
						<div class="row mt-4">
							<div class="col-md-12">
								<h5>2 - Histórico de Trabalho Contribuinte Individual/Facultativo e Outros</h5>

								<!-- 1.1 - Situação trabalhista -->
						<div class="card mb-3">
									<div class="card-header">2.1 - Você está trabalhando no momento?</div>
									<div class="card-body">
										<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="trabalhando_atualmente" id="trabalhando_sim" value="Sim">
											<label class="form-check-label" for="trabalhando_sim">Sim</label>
										</div>
										<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="trabalhando_atualmente" id="trabalhando_nao" value="Não">
											<label class="form-check-label" for="trabalhando_nao">Não</label>
										</div>
										
										<div class="row mt-3">
											<div class="col-md-6">
												<label>Quando foi seu último trabalho?</label>
												<input type="date" class="form-control" id="ultimo_trabalho_data" name="ultimo_trabalho_data">
											</div>
										</div>
										
										<div class="row mt-3">
											<div class="col-md-6">
												<label>Período de Vínculo - Admissão:</label>
												<input type="date" class="form-control" id="admissao_data" name="admissao_data">
											</div>
											<div class="col-md-6">
												<label>Período de Vínculo - Demissão:</label>
												<input type="date" class="form-control" id="demissao_data" name="demissao_data">
											</div>
										</div>
										
										<div class="row mt-3">
											<div class="col-md-12">
												<label>Foi registrado em carteira?</label>
												<div class="form-check form-check-inline">
													<input class="form-check-input" type="radio" name="registrado_carteira" id="registrado_sim" value="Sim">
													<label class="form-check-label" for="registrado_sim">Sim</label>
												</div>
												<div class="form-check form-check-inline">
													<input class="form-check-input" type="radio" name="registrado_carteira" id="registrado_nao" value="Não">
													<label class="form-check-label" for="registrado_nao">Não</label>
												</div>
											</div>
										</div>
										
										<div class="row mt-3">
											<div class="col-md-6">
												<label>Data do Registro:</label>
												<input type="date" class="form-control" id="registro_carteira_data" name="registro_carteira_data">
											</div>
										</div>
										
										<div class="row mt-3">
											<div class="col-md-12">
												<label>Se não registrava, explique os motivos:</label>
												<textarea class="form-control" id="motivo_nao_registro" name="motivo_nao_registro"></textarea>
											</div>
										</div>
										
										<div class="row mt-3">
											<div class="col-md-6">
												<label>Função exercida:</label>
												<input type="text" class="form-control" id="funcao_exercida" name="funcao_exercida">
											</div>
											<div class="col-md-6">
												<label>Último salário:</label>
												<input type="text" class="form-control money" id="ultimo_salario" name="ultimo_salario">
												
											</div>
										</div>
										
										<div class="row mt-3">
											<div class="col-md-12">
												<label>Teve alteração salarial durante o período contratual?</label>
												<div class="form-check form-check-inline">
													<input class="form-check-input" type="radio" name="teve_ajuste_salarial" id="ajuste_sim" value="Sim">
													<label class="form-check-label" for="ajuste_sim">Sim</label>
												</div>
												<div class="form-check form-check-inline">
													<input class="form-check-input" type="radio" name="teve_ajuste_salarial" id="ajuste_nao" value="Não">
													<label class="form-check-label" for="ajuste_nao">Não</label>
												</div>
											</div>
										</div>
										
										<div class="row mt-3">
											<div class="col-md-12">
												<label>Tipo de dispensa:</label>
												<div class="form-check">
													<input class="form-check-input" type="radio" name="tipo_demissao" id="demissao_justa_causa" value="Justa Causa">
													<label class="form-check-label" for="demissao_justa_causa">Justa Causa</label>
												</div>
												<div class="form-check">
													<input class="form-check-input" type="radio" name="tipo_demissao" id="demissao_sem_justa_causa" value="Sem Justa Causa">
													<label class="form-check-label" for="demissao_sem_justa_causa">Sem Justa Causa</label>
												</div>
												<div class="form-check">
													<input class="form-check-input" type="radio" name="tipo_demissao" id="demissao_outros" value="Outros Motivos">
													<label class="form-check-label" for="demissao_outros">Outros Motivos</label>
												</div>
											</div>
										</div>
									</div>
								</div>
								
								<div class="card mb-3">
									<div class="card-header">2.2 - Já trabalhou sem registro na carteira?</div>
									<div class="card-body">
										<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="sem_registro" id="sem_registro_sim" value="Sim">
											<label class="form-check-label" for="sem_registro_sim">Sim</label>
										</div>
										<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="sem_registro" id="sem_registro_nao" value="Não">
											<label class="form-check-label" for="sem_registro_nao">Não</label>
										</div>
										<textarea class="form-control mt-2" id="trabalho_sem_registro" name="trabalho_sem_registro" placeholder="Quando e onde?" enabled></textarea>
									</div>
								</div>
								
								<div class="card mb-3">
									<div class="card-header">2.3 - Você já recolheu o INSS como contribuinte individual (autônomo ou facultativo)?</div>
									<div class="card-body">
										<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="cont_individual" id="cont_individual_sim" value="Sim">
											<label class="form-check-label" for="cont_individual_sim">Sim</label>
										</div>
										<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="cont_individual" id="cont_individual_nao" value="Não">
											<label class="form-check-label" for="cont_individual_nao">Não</label>
										</div>
										<textarea class="form-control mt-2" id="contribuinte_individual" name="contribuinte_individual" placeholder="Quando e com o que trabalhava?"></textarea>
									</div>
								</div>
								
								<div class="card mb-3">
									<div class="card-header">2.4 - Já prestou serviço militar?</div>
									<div class="card-body">
										<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="serv_militar" id="serv_militar_sim" value="Sim">
											<label class="form-check-label" for="serv_militar_sim">Sim</label>
										</div>
										<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="serv_militar" id="serv_militar_nao" value="Não">
											<label class="form-check-label" for="serv_militar_nao">Não</label>
										</div>
										<input type="text" class="form-control mt-2" id="servico_militar" name="servico_militar" placeholder="Quando?">
									</div>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12 mb-2">							
								<label>Resumo dos Fatos</label>
								<textarea type="text" class="form-control" id="resumo_fatos" name="resumo_fatos"></textarea>						
							</div>
						</div>

						</div>
					</div>

						<input type="hidden" class="form-control" id="id" name="id">					

						<br>
						<small><div id="mensagem" align="center"></div></small>
					</div>
					<div class="modal-footer">       
						<button type="submit" id="btn_salvar" class="btn btn-primary">Salvar</button>
					</div>
				</form>
			</div>
	</div>
</div>






<!-- Modal Dados -->
<div class="modal fade" id="modalDados" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-primary text-white">
				<h4 class="modal-title" id="exampleModalLabel"><span id="titulo_dados"></span></h4>
				<button id="btn-fechar-dados" aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"><span class="text-white" aria-hidden="true">&times;</span></button>
			</div>

			<div class="modal-body">


				<div class="row">


					<div class="col-md-6">
						<div class="tile">
							<div class="table-responsive">
								<table id="" class="text-left table table-bordered">
									<tr>
										<td class="bg-warning alert-warning">Telefone</td>
										<td><span id="telefone_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning">Email</td>
										<td><span id="email_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">Pessoa</td>
										<td><span id="pessoa_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">CPF / CNPJ</td>
										<td><span id="cpf_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">RG</td>
										<td><span id="rg_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">Data Cadastro</td>
										<td><span id="data_dados"></span></td>
									</tr>


									<tr>
										<td class="bg-warning alert-warning w_150">Data Nascimento</td>
										<td><span id="data_nasc_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">Genitor</td>
										<td><span id="genitor_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">Genitora</td>
										<td><span id="genitora_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">Endereço</td>
										<td><span id="endereco_dados"></span> <span id="numero_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">Complemento</td>
										<td><span id="complemento_dados"></span> </td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">Bairro</td>
										<td><span id="bairro_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">Cidade</td>
										<td><span id="cidade_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">Estado</td>
										<td><span id="estado_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">CEP</td>
										<td><span id="cep_dados"></span></td>
									</tr>


									<tr>
										<td class="bg-warning alert-warning w_150">Profissão</td>
										<td><span id="profissao_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">Nacionalidade</td>
										<td><span id="nacionalidade_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">Estado Civil</td>
										<td><span id="estado_civil_dados"></span></td>
									</tr>

										<tr>
										<td class="bg-warning alert-warning w_150">Indicado Por</td>
										<td><span id="indicacao_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">Visto Por</td>
										<td><span id="visto_por_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">Indicações Feitas</td>
										<td><span id="indicacoes_dados"></span></td>
									</tr>

									<tr>
										<td class="bg-warning alert-warning w_150">Resumo dos Fatos</td>
										<td><span id="resumo_fatos_dados"></span></td>
									</tr>




								</table>
							</div>
						</div>
					</div>
					<div class="col-md-6">
							<div class="tile">
								<div class="table-responsive">
									<table id="" class="text-left table table-bordered">
									
										<tr>
											<td align="center"><img src="" id="foto_cli" width="200px"></td>
										</tr>      
										
									</table>
								</div>
							</div>
						</div>
				




				</div>





			</div>

		</div>
	</div>
</div>







<!-- Modal Arquivos -->
<div class="modal fade" id="modalArquivos" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-primary text-white">
				<h4 class="modal-title" id="tituloModal">Gestão de Arquivos - <span id="nome-arquivo"> </span></h4>
				<button id="btn-fechar-arquivos" aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"><span class="text-white" aria-hidden="true">&times;</span></button>
			</div>
			<form id="form-arquivos" method="post">
				<div class="modal-body">

					<div class="row">
						<div class="col-md-8">						
							<div class="form-group"> 
								<label>Arquivo</label> 
								<input class="form-control" type="file" name="arquivo_conta" onChange="carregarImgArquivos();" id="arquivo_conta">
							</div>	
						</div>
						<div class="col-md-4">	
							<div id="divImgArquivos">
								<img src="images/arquivos/sem-foto.png"  width="60px" id="target-arquivos">									
							</div>					
						</div>




					</div>

					<div class="row" >
						<div class="col-md-8">
							<input type="text" class="form-control" name="nome-arq"  id="nome-arq" placeholder="Nome do Arquivo * " required>
						</div>

						<div class="col-md-4">										 
							<button type="submit" class="btn btn-primary">Inserir</button>
						</div>
					</div>

					<hr>

					<small><div id="listar-arquivos"></div></small>

					<br>
					<small><div align="center" id="mensagem-arquivo"></div></small>

					<input type="hidden" class="form-control" name="id-arquivo"  id="id-arquivo">


				</div>
			</form>
		</div>
	</div>
</div>







<!-- Modal Contas -->
<div class="modal fade" id="modalContas" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-primary text-white">
				<h4 class="modal-title" id="exampleModalLabel"><span id="titulo_contas"></span></h4>
				<button id="btn-fechar-contas" aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"><span class="text-white" aria-hidden="true">&times;</span></button>
			</div>
			
			<div class="modal-body">				
				<div id="listar_debitos" style="margin-top: 15px">

				</div>
				<input type="hidden" id="id_contas">
			</div>

		</div>
	</div>
</div>






<!-- Modal -->
<div class="modal fade" id="modalBaixar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog ">
		<div class="modal-content">
			<div class="modal-header bg-primary text-white">
				<h4 class="modal-title" id="tituloModal">Baixar Conta: <span id="descricao-baixar"> </span></h4>
				<button id="btn-fechar-baixar" aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"><span class="text-white" aria-hidden="true">&times;</span></button>
			</div>
			<form id="form-baixar" method="post">
				<div class="modal-body">

					<div class="row">
						<div class="col-md-6">
							<div class="mb-3">
								<label>Valor <small class="text-muted">(Total ou Parcial)</small></label>
								<input onkeyup="totalizar()" type="text" class="form-control" name="valor-baixar"  id="valor-baixar" required>
							</div>
						</div>


						<div class="col-md-6">
							<div class="form-group"> 
								<label>Forma PGTO</label> 
								<select class="form-select" name="saida-baixar" id="saida-baixar" required onchange="calcularTaxa()">	
									<?php 
									$query = $pdo->query("SELECT * FROM formas_pgto order by id asc");
									$res = $query->fetchAll(PDO::FETCH_ASSOC);
									for($i=0; $i < @count($res); $i++){
										foreach ($res[$i] as $key => $value){}

											?>	
										<option value="<?php echo $res[$i]['id'] ?>"><?php echo $res[$i]['nome'] ?></option>

									<?php } ?>

								</select>
							</div>
						</div>

					</div>	


					<div class="row">


						<div class="col-md-3">
							<div class="mb-3">
								<label>Multa em R$</label>
								<input onkeyup="totalizar()" type="text" class="form-control" name="valor-multa"  id="valor-multa" placeholder="Ex 15.00" value="0">
							</div>
						</div>

						<div class="col-md-3">
							<div class="mb-3">
								<label>Júros em R$</label>
								<input onkeyup="totalizar()" type="text" class="form-control" name="valor-juros"  id="valor-juros" placeholder="Ex 0.15" value="0">
							</div>
						</div>

						<div class="col-md-3">
							<div class="mb-3">
								<label >Desconto R$</label>
								<input onkeyup="totalizar()" type="text" class="form-control" name="valor-desconto"  id="valor-desconto" placeholder="Ex 15.00" value="0" >
							</div>
						</div>



						<div class="col-md-3">
							<div class="mb-3">
								<label >Taxa PGTO</label>
								<input onkeyup="totalizar()" type="text" class="form-control" name="valor-taxa"  id="valor-taxa" placeholder="" value="" >
							</div>
						</div>

					</div>


					<div class="row">

						<div class="col-md-6">
							<div class="mb-3">
								<label >Data da Baixa</label>
								<input type="date" class="form-control" name="data-baixar"  id="data-baixar" value="<?php echo date('Y-m-d') ?>" >
							</div>
						</div>


						<div class="col-md-6">
							<div class="mb-3">
								<label >SubTotal</label>
								<input type="text" class="form-control" name="subtotal"  id="subtotal" readonly>
							</div>	
						</div>
					</div>




					<small><div id="mensagem-baixar" align="center"></div></small>

					<input type="hidden" class="form-control" name="id-baixar"  id="id-baixar">


				</div>
				<div class="modal-footer">

					<button type="submit" class="btn btn-success">Baixar</button>
				</div>
			</form>
		</div>
	</div>
</div>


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
								<div id="nomecliente" class="form-control" style="background-color: #f8f9fa; padding: 6px 12px;">
									<!-- Nome será inserido aqui via JavaScript -->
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



<!-- Modal Contratos -->
<div class="modal fade" id="modalContratos" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-primary text-white">
				<h4 class="modal-title" id="exampleModalLabel"><span id="titulo_contratos"></span></h4>
				<button id="btn-fechar-contratos" aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"><span
						class="text-white" aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div id="listar_contratos" style="margin-top: 15px">
				</div>
				<input type="hidden" id="id_contratos">
			</div>
		</div>
	</div>
</div>



 <form method="POST" action="rel/contrato_class.php" target="_blank">
<input type="hidden" id="texto_contrato" name="texto">
<input type="hidden" id="cabecalho_form" name="cabecalho_form">
<input type="hidden" id="cliente_form" name="cliente" >
<input type="hidden" id="modelo_form" name="modelo" >
<button type="submit" id="botao_form" style="display:none"></button>
</form>


<script type="text/javascript">var pag = "<?=$pag?>"</script>
<script src="js/ajax.js"></script>




        <script type="text/javascript">
			
            function fecharModal(){
				$('#modalProcesso').show('');
			}



			$("#form_processos").submit(function(event) {
                    event.preventDefault();
                    var formData = new FormData(this);

                    // Mostra mensagem de carregamento e desabilita botão
                    $('#mensagem').text('Salvando...')
    				$('#btn_salvar_processo').hide();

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
                                    location.reload();
									limparCampos();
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
				
                
                
                // Você pode também adicionar um campo hidden para armazenar o ID do cliente
                // se precisar dele no formulário:
                document.getElementById('cliente').value = idCliente;
                document.getElementById('nomecliente').innerHTML = nomeCliente;
                // Abre a modal
                var modal = new bootstrap.Modal(document.getElementById('modalProcesso'));
                modal.show();
            }

			function limparCampos(){
		$('#id').val('');
    	$('#cliente').val('').change();
    	$('#valor').val('');
    	$('#status').val('Preparação').change();
    	
    	$('#data_abertura').val('<?=$data_atual?>');    	
    	$('#numero_processo').val('');
    	$('#segredo').val('Não').change();
    	$('#justica_gratuita').val('Sim').change();
    	$('#orgao_julgador').val('');   	


    	$('#advogado1').val('0').change();
    	$('#advogado2').val('0').change();
    	$('#advogado3').val('0').change();
    	$('#advogado4').val('0').change();
    	

    	$('#jurisdicao').val('');
    	$('#vara').val('');
    	$('#comarca').val('');

    	$('#nome_contraria').val('');
    	$('#cpf_contraria').val('');
    	$('#rg_contraria').val('');
    	$('#telefone_contraria').val('');
    	$('#estado_civil_contraria').val('Solteiro(a)');
    	$('#advogado_contraria').val('');
    	$('#endereco_contraria').val('');

    	nicEditors.findEditor("area").setContent('');

    	$('#nav-home-tab').click();    	

    	
    	$('#btn-deletar').hide();	
	}

		</script>

<script type="text/javascript">
	function mudarPessoa(){
		var pessoa = $('#tipo_pessoa').val();
		if(pessoa == 'Física'){
			$('#cpf').mask('000.000.000-00');
			$('#cpf').attr("placeholder", "Insira CPF");
		}else{
			$('#cpf').mask('00.000.000/0000-00');
			$('#cpf').attr("placeholder", "Insira CNPJ");
		}
	}
</script>




<script type="text/javascript">
	$("#form-arquivos").submit(function () {
		event.preventDefault();
		var formData = new FormData(this);

		$.ajax({
			url: 'paginas/' + pag + "/arquivos.php",
			type: 'POST',
			data: formData,

			success: function (mensagem) {
				$('#mensagem-arquivo').text('');
				$('#mensagem-arquivo').removeClass()
				if (mensagem.trim() == "Inserido com Sucesso") {                    
						//$('#btn-fechar-arquivos').click();
						$('#nome-arq').val('');
						$('#arquivo_conta').val('');
						$('#target-arquivos').attr('src','images/arquivos/sem-foto.png');
						listarArquivos();
					} else {
						$('#mensagem-arquivo').addClass('text-danger')
						$('#mensagem-arquivo').text(mensagem)
					}

				},

				cache: false,
				contentType: false,
				processData: false,

			});

	});
</script>

<script type="text/javascript">
	function listarArquivos(){
		var id = $('#id-arquivo').val();	
		$.ajax({
			url: 'paginas/' + pag + "/listar-arquivos.php",
			method: 'POST',
			data: {id},
			dataType: "text",

			success:function(result){
				$("#listar-arquivos").html(result);
			}
		});
	}

</script>




<script type="text/javascript">
	function carregarImgArquivos() {
		var target = document.getElementById('target-arquivos');
		var file = document.querySelector("#arquivo_conta").files[0];

		var arquivo = file['name'];
		resultado = arquivo.split(".", 2);

		if(resultado[1] === 'pdf'){
			$('#target-arquivos').attr('src', "images/pdf.png");
			return;
		}

		if(resultado[1] === 'rar' || resultado[1] === 'zip'){
			$('#target-arquivos').attr('src', "images/rar.png");
			return;
		}

		if(resultado[1] === 'doc' || resultado[1] === 'docx' || resultado[1] === 'txt'){
			$('#target-arquivos').attr('src', "images/word.png");
			return;
		}


		if(resultado[1] === 'xlsx' || resultado[1] === 'xlsm' || resultado[1] === 'xls'){
			$('#target-arquivos').attr('src', "images/excel.png");
			return;
		}


		if(resultado[1] === 'xml'){
			$('#target-arquivos').attr('src', "images/xml.png");
			return;
		}



		var reader = new FileReader();

		reader.onloadend = function () {
			target.src = reader.result;
		};

		if (file) {
			reader.readAsDataURL(file);

		} else {
			target.src = "";
		}
	}
</script>


<script type="text/javascript">
	function totalizar(){
		valor = $('#valor-baixar').val();
		desconto = $('#valor-desconto').val();
		juros = $('#valor-juros').val();
		multa = $('#valor-multa').val();
		taxa = $('#valor-taxa').val();

		valor = valor.replace(",", ".");
		desconto = desconto.replace(",", ".");
		juros = juros.replace(",", ".");
		multa = multa.replace(",", ".");
		taxa = taxa.replace(",", ".");

		if(valor == ""){
			valor = 0;
		}

		if(desconto == ""){
			desconto = 0;
		}

		if(juros == ""){
			juros = 0;
		}

		if(multa == ""){
			multa = 0;
		}

		if(taxa == ""){
			taxa = 0;
		}

		subtotal = parseFloat(valor) + parseFloat(juros) + parseFloat(taxa) + parseFloat(multa) - parseFloat(desconto);


		console.log(subtotal)

		$('#subtotal').val(subtotal);

	}

	function calcularTaxa(){
		pgto = $('#saida-baixar').val();
		valor = $('#valor-baixar').val();
		$.ajax({
			url: 'paginas/receber/calcular_taxa.php',
			method: 'POST',
			data: {valor, pgto},
			dataType: "html",

			success:function(result){		           
				$('#valor-taxa').val(result);
				totalizar();
			}
		});


	}
</script>




<script type="text/javascript">
	$("#form-baixar").submit(function () {
		event.preventDefault();
		var formData = new FormData(this);

		var id_conta = $('#id_contas').val(); 	

		$.ajax({
			url: 'paginas/receber/baixar.php',
			type: 'POST',
			data: formData,

			success: function (mensagem) {						

				$('#mensagem-baixar').text('');
				$('#mensagem-baixar').removeClass()
				if (mensagem.trim() == "Baixado com Sucesso") {                    
					$('#btn-fechar-baixar').click();
					listarDebitos(id_conta);

				} else {
					$('#mensagem-baixar').addClass('text-danger')
					$('#mensagem-baixar').text(mensagem)
				}

			},

			cache: false,
			contentType: false,
			processData: false,

		});

	});
</script>





<script>
    
    function limpa_formulário_cep() {
            //Limpa valores do formulário de cep.
            document.getElementById('endereco').value=("");
            document.getElementById('bairro').value=("");
            document.getElementById('cidade').value=("");
            document.getElementById('estado').value=("");
            //document.getElementById('ibge').value=("");
    }

    function meu_callback(conteudo) {
        if (!("erro" in conteudo)) {
            //Atualiza os campos com os valores.
            document.getElementById('endereco').value=(conteudo.logradouro);
            document.getElementById('bairro').value=(conteudo.bairro);
            document.getElementById('cidade').value=(conteudo.localidade);
            document.getElementById('estado').value=(conteudo.uf);
            //document.getElementById('ibge').value=(conteudo.ibge);
        } //end if.
        else {
            //CEP não Encontrado.
            limpa_formulário_cep();
            alert("CEP não encontrado.");
        }
    }
        
    function pesquisacep(valor) {

        //Nova variável "cep" somente com dígitos.
        var cep = valor.replace(/\D/g, '');

        //Verifica se campo cep possui valor informado.
        if (cep != "") {

            //Expressão regular para validar o CEP.
            var validacep = /^[0-9]{8}$/;

            //Valida o formato do CEP.
            if(validacep.test(cep)) {

                //Preenche os campos com "..." enquanto consulta webservice.
                document.getElementById('endereco').value="...";
                document.getElementById('bairro').value="...";
                document.getElementById('cidade').value="...";
                document.getElementById('estado').value="...";
                //document.getElementById('ibge').value="...";

                //Cria um elemento javascript.
                var script = document.createElement('script');

                //Sincroniza com o callback.
                script.src = 'https://viacep.com.br/ws/'+ cep + '/json/?callback=meu_callback';

                //Insere script no documento e carrega o conteúdo.
                document.body.appendChild(script);

            } //end if.
            else {
                //cep é inválido.
                limpa_formulário_cep();
                alert("Formato de CEP inválido.");
            }
        } //end if.
        else {
            //cep sem valor, limpa formulário.
            limpa_formulário_cep();
        }
    };

    </script>



    <script type="text/javascript">
    	function buscar(){
    		var ina = $("#ina").val();
			var status = $("#status_proc").val();
    		listar(ina, status);
    	}
    </script>

	