<?php 
require_once("data_formatada.php");

if($token_rel != 'A5030'){
    echo '<script>window.location="../../"</script>';
    exit();
}

// Consulta o cliente
$query = $pdo->query("SELECT * FROM clientes WHERE id = '$id'");
$cliente = $query->fetch(PDO::FETCH_ASSOC);

if(!$cliente){
    echo 'Cliente não encontrado!';
    exit();
}

// Formata datas
function formatDate($date) {
    return $date ? implode('/', array_reverse(explode('-', $date))) : '';
}

$data_nascF = formatDate($cliente['data_nasc']);
$ultimo_trabalho_dataF = formatDate($cliente['ultimo_trabalho_data']);
$admissao_dataF = formatDate($cliente['admissao_data']);
$demissao_dataF = formatDate($cliente['demissao_data']);
$registro_carteira_dataF = formatDate($cliente['registro_carteira_data']);

// Processa campos de múltipla seleção
$documentos_trouxe = $cliente['documentos'] ? explode(',', $cliente['documentos']) : [];
?>

<!DOCTYPE html>
<html>
<head>
<style>
@import url('https://fonts.cdnfonts.com/css/tw-cen-mt-condensed');
@page { margin: 145px 20px 25px 20px; }
#header { position: fixed; left: 0px; top: -110px; bottom: 100px; right: 0px; height: 35px; text-align: center; padding-bottom: 100px; }
#footer { position: fixed; left: 0px; bottom: -60px; right: 0px; height: 80px; }
body {font-family: 'Tw Cen MT', sans-serif; font-size: 10px;}
.marca{ position:fixed; left:50; top:100; width:80%; opacity:8%; }
table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
th, td { padding: 5px; }
.section-title { background-color: #f2f0f0; font-weight: bold; padding: 5px; border: 1px solid #000; }
.field-label { font-weight: bold; }
.checked-box { display: inline-block; width: 12px; height: 12px; border: 1px solid #000; text-align: center; line-height: 12px; margin-right: 5px; }
.checked { background-color: #000; color: white; }
</style>
</head>

<body>
<?php if($marca_dagua == 'Sim'){ ?>
<img class="marca" src="<?php echo $url_sistema ?>img/logo.jpg">	
<?php } ?>

<div id="header">
    <div style="border-style: solid; font-size: 10px; height: 50px;">
        <table style="width: 100%; border: 0px solid #ccc;">
            <tr>
                <td style="width: 20%; text-align: left;">
                    <img style="margin-top: 5px; margin-left: 7px;" src="<?php echo $url_sistema ?>img/logo.jpg" width="130px">
                </td>
                <td style="width: 70%; text-align: right; font-size: 9px;padding-right: 1px;">
                    <b><big>FICHA DE ENTREVISTA PREVIDENCIÁRIA/OUTROS</big></b><br>
                    <b>CLIENTE: </b><?php echo mb_strtoupper($cliente['nome']) ?><br>
                    <?php echo mb_strtoupper(date('d/m/Y')) ?>
                </td>
                <td style="width: 10%; text-align: right;">
                    <?php if(!empty($cliente['foto'])) { ?>
                        <img src="<?php echo $url_sistema ?>painel/images/perfil/cliente/<?php echo $cliente['foto'] ?>" height="45" style="margin-right: 10px;">
                    <?php } else { ?>
                        <img src="<?php echo $url_sistema ?>painel/images/perfil/cliente/sem-foto.jpg" height="45" style="margin-right: 10px;">
                    <?php } ?>
                </td>
            </tr>		
        </table>
    </div>
</div>

<!-- Dados Básicos do Cliente -->
<table>
    <tr class="section-title">
        <td colspan="4">DADOS PESSOAIS</td>
    </tr>
    <tr>
        <td style="width: 20%"><span class="field-label">Nome:</span></td>
        <td><?php echo $cliente['nome'] ?></td>
        <td style="width: 18%"><span class="field-label">Data:</span></td>
        <td style="width: 32%"><?php echo date('d/m/Y') ?></td>
    </tr>
    <tr>
        <!-- <td><span class="field-label">Nome:</span></td>
        <td><?php echo $cliente['nome'] ?></td> -->
        <td><span class="field-label">Nacionalidade:</span></td>
        <td><?php echo $cliente['nacionalidade'] ?></td>
    </tr>
    <tr>
        <td><span class="field-label">RG:</span></td>
        <td><?php echo $cliente['rg'] ?></td>
        <td><span class="field-label">CPF:</span></td>
        <td><?php echo $cliente['cpf'] ?></td>
    </tr>
    <tr>
        <td><span class="field-label">Data Nasc.:</span></td>
        <td><?php echo $data_nascF ?></td>
        <td><span class="field-label">Profissão:</span></td>
        <td><?php echo $cliente['profissao'] ?></td>
    </tr>
    <tr>
        <td><span class="field-label">Nome da Mãe:</span></td>
        <td><?php echo $cliente['genitora'] ?></td>
        <td><span class="field-label">Telefone:</span></td>
        <td><?php echo $cliente['telefone'] ?></td>
    </tr>
    <tr>
        <td><span class="field-label">Endereço:</span></td>
        <td colspan="3">
            <?php echo $cliente['endereco'] ?>, <?php echo $cliente['numero'] ?> - 
            <?php echo $cliente['complemento'] ?><br>
            <?php echo $cliente['bairro'] ?> - <?php echo $cliente['cidade'] ?>/<?php echo $cliente['estado'] ?> - CEP: <?php echo $cliente['cep'] ?>
        </td>
    </tr>
</table>


<?php 
// Verifica se o campo documentos existe e não está vazio
$documentos_trouxe = isset($cliente['documentos']) && !empty($cliente['documentos']) ? 
                     explode(',', $cliente['documentos']) : [];

if(!empty($documentos_trouxe)) { 
?>
<table>
    <tr class="section-title">
        <td>DOCUMENTOS QUE O CLIENTE/VOCÊ TROUXE</td>
    </tr>
    <tr>
        <td>
            <?php 
            // Debug: Verifique o conteúdo de $documentos_trouxe
            // echo "<!-- Documentos trouxe: " . print_r($documentos_trouxe, true) . " -->";
            
            // Mapeamento completo de documentos com tratamento de espaços
            $todos_documentos = [
                'RG' => 'RG',
                'CPF' => 'CPF',
                'CNIS' => 'CNIS',
                'Senha Meu INSS' => 'Senha Meu INSS',
                'Comprovante Residencia' => 'Comprovante de Residência',
                'Comprovante de Residencia' => 'Comprovante de Residência', // Alternativo
                'Documentos Rurais' => 'Documentos Rurais',
                'INSS' => 'INSS - Senha do meu INSS? '.($cliente['senha_meu_inss'] ?? ''),
                'PPP' => 'PPP - De quais Empresas? '.($cliente['ppp_empresas'] ?? ''),
                'LTCAT' => 'LTCAT - de quais Empresas? '.($cliente['ltcat_empresas'] ?? ''),
                'CTC' => 'CTC',
                'Certificado Reservista' => 'Certificado de Reservista',
                'CTPS' => 'CTPS nº '.($cliente['ctps_numero'] ?? ''),
                'Outros' => 'Outros: '.($cliente['outros_detalhes'] ?? ''),
                'Laudos/Relatorio, Exames e/ou Receita' => 'Laudos/Relatório, Exames e/ou Receita'
            ];
            
            
            // Processamento robusto dos documentos marcados
            $documentos_exibidos = [];
            
            foreach($documentos_trouxe as $doc) {
                $doc = trim($doc); // Remove espaços extras
                
                // Verifica se o documento existe no mapeamento
                if(isset($todos_documentos[$doc])) {
                    $documentos_exibidos[] = $todos_documentos[$doc];
                }
                // Caso alternativo para documentos com nomes diferentes
                elseif($doc === 'Comprovante de Residéncia') {
                    $documentos_exibidos[] = 'Comprovante de Residência';
                }
                // Adiciona o documento mesmo se não estiver no mapeamento
                else {
                    $documentos_exibidos[] = $doc;
                }
            }
            
            // Remove duplicatas (caso existam)
            $documentos_exibidos = array_unique($documentos_exibidos);
            
            // Exibe todos os documentos marcados
            foreach($documentos_exibidos as $doc) {
                echo '<span class="checked-box checked">✓</span> ' . htmlspecialchars($doc) . ' &nbsp; ';
            }
            ?>
        </td>
    </tr>
</table>
<?php } ?>


<!-- Benefícios -->

<?php 
 { 
?>

<!-- 1 - HISTÓRICO DE PEDIDOS ADMINISTRATIVOS E JUDICIAIS -->
<table>
    <tr class="section-title">
        <td colspan="2">1 - HISTÓRICO DE PEDIDOS ADMINISTRATIVOS E JUDICIAIS</td>
    </tr>
    
    <!-- 1.2 - Benefícios recebidos (APENAS OS MARCADOS) -->
    <?php 
    $beneficios_recebidos = isset($cliente['beneficios_recebidos']) && !empty($cliente['beneficios_recebidos']) ? 
                           explode(',', $cliente['beneficios_recebidos']) : [];
    $beneficios_recebidos = array_map('trim', $beneficios_recebidos);
    
    if(!empty($beneficios_recebidos)) { 
    ?>
    <tr>
        <td colspan="2">
            <span class="field-label">1.2 - Você recebe algum desses Benefícios?</span><br>
            <?php
            foreach($beneficios_recebidos as $beneficio) {
                if(!empty($beneficio)) {
                    echo '<span class="checked-box checked">✓</span> '.htmlspecialchars($beneficio).'<br>';
                }
            }
            ?>
        </td>
    </tr>
    <?php } ?>
    
    <!-- 1.3 - Benefícios solicitados (APENAS OS MARCADOS) -->
    <?php 
    $beneficios_solicitados = isset($cliente['beneficios_solicitados']) && !empty($cliente['beneficios_solicitados']) ? 
                             explode(',', $cliente['beneficios_solicitados']) : [];
    $beneficios_solicitados = array_map('trim', $beneficios_solicitados);
    
    if(!empty($beneficios_solicitados)) { 
    ?>
    <tr>
        <td colspan="2">
            <span class="field-label">1.3 - Qual desses Benefícios você já pediu no INSS?</span><br>
            <?php
            foreach($beneficios_solicitados as $beneficio) {
                if(!empty($beneficio)) {
                    echo '<span class="checked-box checked">✓</span> '.htmlspecialchars($beneficio).'<br>';
                }
            }
            ?>
        </td>
    </tr>
    <?php } ?>
    
    <!-- 1.4 - Processos contra o INSS (APENAS OS MARCADOS) -->
    <?php 
    $processos_inss = isset($cliente['processos_inss']) && !empty($cliente['processos_inss']) ? 
                      explode(',', $cliente['processos_inss']) : [];
    $processos_inss = array_map('trim', $processos_inss);
    
    if(!empty($processos_inss)) { 
    ?>
    <tr>
        <td colspan="2">
            <span class="field-label">1.4 - Você já entrou com algum processo na Justiça contra o INSS?</span><br>
            <?php
            foreach($processos_inss as $processo) {
                if(!empty($processo)) {
                    echo '<span class="checked-box checked">✓</span> '.htmlspecialchars($processo).'<br>';
                }
            }
            ?>
        </td>
    </tr>
    <?php } ?>
    
    <!-- 1.5 - Direitos a reclamar -->
    <?php 
    $tipo_aposentadoria = $cliente['tipo_aposentadoria'] ?? '';
    $tipo_revisao = $cliente['tipo_revisao'] ?? '';
    $outros_direitos = $cliente['outros_direitos'] ?? '';
    
    if(!empty($tipo_aposentadoria) || !empty($tipo_revisao) || !empty($outros_direitos)) { 
    ?>
    <tr>
        <td colspan="2">
            <span class="field-label">1.5 - Quais Direitos Pretende Reclamar?</span><br>
            
            <?php if(!empty($tipo_aposentadoria)) { ?>
            <span class="field-label">Concessão de Benefícios - TIPO:</span> 
            <?php echo htmlspecialchars($tipo_aposentadoria) ?><br>
            <?php } ?>
            
            <?php if(!empty($tipo_revisao)) { ?>
            <span class="field-label">Revisão de Benefícios - TIPO:</span> 
            <?php echo htmlspecialchars($tipo_revisao) ?><br>
            <?php } ?>
            
            <?php if(!empty($outros_direitos)) { ?>
            <span class="field-label">Outros Tipos:</span> 
            <?php echo htmlspecialchars($outros_direitos) ?>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
</table>


<?php } ?>




<!-- SEÇÃO 3 -->
<!-- 3 - HISTÓRICO DE TRABALHO ESPECIAL - SOLUÇÃO COMPLETA E CORRIGIDA -->
<?php 
// Processamento dos agentes insalubres
$agentes_marcados = isset($cliente['trabalho_especial_agentes']) && !empty($cliente['trabalho_especial_agentes']) ? 
                    explode(',', $cliente['trabalho_especial_agentes']) : [];

$empresas_associadas = isset($cliente['trabalho_especial_empresas']) && !empty($cliente['trabalho_especial_empresas']) ? 
                       explode(',', $cliente['trabalho_especial_empresas']) : [];

// Verifica se há dados para exibir
$exibir_secao = !empty($agentes_marcados) || 
                isset($cliente['colega_aposentado']) || 
                isset($cliente['testemunha_aposentadoria']) || 
                isset($cliente['doenca_trabalho']);

if($exibir_secao) { 
?>


<!-- 4 - HISTÓRICO DE TRABALHO CONTRIBUINTE INDIVIDUAL/FACULTATIVO E OUTROS -->
<?php 
// Verifica se há dados para exibir na seção 4
$exibir_secao4 = !empty($cliente['sem_registro']) || 
                !empty($cliente['trabalho_sem_registro']) || 
                !empty($cliente['cont_individual']) || 
                !empty($cliente['contribuinte_individual']) || 
                !empty($cliente['serv_militar']) || 
                !empty($cliente['servico_militar']);

if($exibir_secao4) { 
?>
<table>
    
    <tr class="section-title">
        <td colspan="2">2 - Histórico de Trabalho Contribuinte Individual/Facultativo e Outros</td>
    </tr>
    <tr>
        <td colspan="2">
            <span class="field-label">2.1 - Você está trabalhando no momento?</span>
            <span class="checked-box <?php echo $cliente['trabalhando_atualmente'] == 'Sim' ? 'checked' : '' ?>">
                <?php echo $cliente['trabalhando_atualmente'] == 'Sim' ? '✓' : '' ?>
            </span> Sim
            <span class="checked-box <?php echo $cliente['trabalhando_atualmente'] == 'Não' ? 'checked' : '' ?>">
                <?php echo $cliente['trabalhando_atualmente'] == 'Não' ? '✓' : '' ?>
            </span> Não
            <span class="field-label">Quando foi seu último trabalho?</span> <?php echo $ultimo_trabalho_dataF ?>
        </td>
    </tr>
    <tr>
        <td style="width: 50%">
            <span class="field-label">Período de Vínculo - Admissão:</span> <?php echo $admissao_dataF ?>
        </td>
        <td style="width: 50%">
            <span class="field-label">Período de Vínculo - Demissão:</span> <?php echo $demissao_dataF ?>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <span class="field-label">Foi registrado em carteira?</span>
            <span class="checked-box <?php echo $cliente['registrado_carteira'] == 'Sim' ? 'checked' : '' ?>">
                <?php echo $cliente['registrado_carteira'] == 'Sim' ? '✓' : '' ?>
            </span> Sim
            <span class="checked-box <?php echo $cliente['registrado_carteira'] == 'Não' ? 'checked' : '' ?>">
                <?php echo $cliente['registrado_carteira'] == 'Não' ? '✓' : '' ?>
            </span> Não
            <span class="field-label">Data do Registro:</span> <?php echo $registro_carteira_dataF ?>
        </td>
    </tr>
    <?php if($cliente['registrado_carteira'] == 'Não' && $cliente['motivo_nao_registro']) { ?>
    <tr>
        <td colspan="2">
            <span class="field-label">Se não registrava, explique os motivos:</span><br>
            <?php echo $cliente['motivo_nao_registro'] ?>
        </td>
    </tr>
    <?php } ?>
    <tr>
        <td>
            <span class="field-label">Função exercida:</span> <?php echo $cliente['funcao_exercida'] ?>
        </td>
        <td>
            <span class="field-label">Último salário:</span> R$ <?php echo number_format($cliente['ultimo_salario'], 2, ',', '.') ?>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <span class="field-label">Teve alteração salarial durante o período contratual?</span>
            <span class="checked-box <?php echo $cliente['teve_ajuste_salarial'] == 'Sim' ? 'checked' : '' ?>">
                <?php echo $cliente['teve_ajuste_salarial'] == 'Sim' ? '✓' : '' ?>
            </span> Sim
            <span class="checked-box <?php echo $cliente['teve_ajuste_salarial'] == 'Não' ? 'checked' : '' ?>">
                <?php echo $cliente['teve_ajuste_salarial'] == 'Não' ? '✓' : '' ?>
            </span> Não
            <span class="field-label">Tipo de dispensa:</span> <?php echo $cliente['tipo_demissao'] ?>
        </td>
    </tr>
    
    <!-- 4.1 - Trabalho sem registro -->
    <?php if(!empty($cliente['sem_registro'])) { ?>
    <tr>
        <td colspan="2">
            <span class="field-label">2.2 - Você já trabalhou sem registro na carteira?</span>
            <span class="checked-box <?php echo $cliente['sem_registro'] == 'Sim' ? 'checked' : '' ?>">
                <?php echo $cliente['sem_registro'] == 'Sim' ? '✓' : '' ?>
            </span> Sim
            <span class="checked-box <?php echo $cliente['sem_registro'] == 'Não' ? 'checked' : '' ?>">
                <?php echo $cliente['sem_registro'] == 'Não' ? '✓' : '' ?>
            </span> Não
            <?php if(!empty($cliente['trabalho_sem_registro'])) { ?>
            <br>Quando e onde: <?php echo htmlspecialchars($cliente['trabalho_sem_registro']) ?>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
    
    <!-- 4.2 - Contribuinte individual -->
    <?php if(!empty($cliente['cont_individual'])) { ?>
    <tr>
        <td colspan="2">
            <span class="field-label">2.3 - Você já recolheu o INSS como contribuinte individual (autônomo ou facultativo)?</span>
            <span class="checked-box <?php echo $cliente['cont_individual'] == 'Sim' ? 'checked' : '' ?>">
                <?php echo $cliente['cont_individual'] == 'Sim' ? '✓' : '' ?>
            </span> Sim
            <span class="checked-box <?php echo $cliente['cont_individual'] == 'Não' ? 'checked' : '' ?>">
                <?php echo $cliente['cont_individual'] == 'Não' ? '✓' : '' ?>
            </span> Não
            <?php if(!empty($cliente['contribuinte_individual'])) { ?>
            <br>Quando e com o que trabalhava: <?php echo htmlspecialchars($cliente['contribuinte_individual']) ?>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
    
    <!-- 4.3 - Serviço militar -->
    <?php if(!empty($cliente['serv_militar'])) { ?>
    <tr>
        <td colspan="2">
            <span class="field-label">2.4 - Você já prestou serviço militar?</span>
            <span class="checked-box <?php echo $cliente['serv_militar'] == 'Sim' ? 'checked' : '' ?>">
                <?php echo $cliente['serv_militar'] == 'Sim' ? '✓' : '' ?>
            </span> Sim
            <span class="checked-box <?php echo $cliente['serv_militar'] == 'Não' ? 'checked' : '' ?>">
                <?php echo $cliente['serv_militar'] == 'Não' ? '✓' : '' ?>
            </span> Não
            <?php if(!empty($cliente['servico_militar'])) { ?>
            <br>Quando: <?php echo htmlspecialchars($cliente['servico_militar']) ?>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
</table>
<?php } ?>

<!-- Trabalho Rural - APENAS SE HOUVER DADOS -->
<?php if($cliente['trabalho_rural_periodo'] || $cliente['trabalho_rural_local'] || $cliente['trabalho_rural_proprietario']) { ?>
<table>
    <tr class="section-title">
        <td colspan="2">3 - HISTÓRICO DE TRABALHO RURAL</td>
    </tr>
    <?php if($cliente['trabalho_rural_periodo']) { ?>
    <tr>
        <td style="width: 50%"><span class="field-label">3.1 - Quando você trabalhou no meio rural?</span></td>
        <td style="width: 50%"><?php echo $cliente['trabalho_rural_periodo'] ?></td>
    </tr>
    <?php } ?>
    <?php if($cliente['trabalho_rural_local']) { ?>
    <tr>
        <td><span class="field-label">3.2 - Onde era a propriedade rural?</span></td>
        <td><?php echo $cliente['trabalho_rural_local'] ?></td>
    </tr>
    <?php } ?>
    <?php if($cliente['trabalho_rural_proprietario']) { ?>
    <tr>
        <td><span class="field-label">3.3 - De quem era a propriedade rural?</span></td>
        <td><?php echo $cliente['trabalho_rural_proprietario'] ?></td>
    </tr>
    <?php } ?>

    <?php if($cliente['trabalho_rural_familiares']) { ?>
    <tr>
        <td><span class="field-label">3.4 - Quantas pessoas da sua família trabalhavam nesta propriedade rural?</span></td>
        <td><?php echo $cliente['trabalho_rural_familiares'] ?></td>
    </tr>
    <?php } ?>

    <?php if($cliente['trabalho_rural_tamanho_terras']) { ?>
    <tr>
        <td><span class="field-label">3.5 - Qual era o tamanho das terras?</span></td>
        <td><?php echo $cliente['trabalho_rural_tamanho_terras'] ?></td>
    </tr>
    <?php } ?>

    <?php if($cliente['trabalho_rural_utilizacao']) { ?>
    <tr>
        <td><span class="field-label">3.5.1 - Quanto deste espaço era utilizado para plantio ou criação de animais?</span></td>
        <td><?php echo $cliente['trabalho_rural_utilizacao'] ?></td>
    </tr>
    <?php } ?>

    <?php if($cliente['trabalho_rural_plantio_criacao']) { ?>
    <tr>
        <td><span class="field-label">3.6 - O que era plantado e/ou criado na propriedade rural?</span></td>
        <td><?php echo $cliente['trabalho_rural_plantio_criacao'] ?></td>
    </tr>
    <?php } ?>

    <?php if($cliente['trabalho_rural_empregados']) { ?>
    <tr>
        <td><span class="field-label">3.7 - Quantos empregados tinha na propriedade rural?</span></td>
        <td><?php echo $cliente['trabalho_rural_empregados'] ?></td>
    </tr>
    <?php } ?>

    <?php if($cliente['trabalho_rural_maquinario']) { ?>
    <tr>
        <td><span class="field-label">3.8 - Qual era o maquinário utilizado na propriedade rural?</span></td>
        <td><?php echo $cliente['trabalho_rural_maquinario'] ?></td>
    </tr>
    <?php } ?>

    <?php if($cliente['trabalho_rural_cooperativa']) { ?>
    <tr>
        <td><span class="field-label">3.9 - Alguém da sua família pertencia a alguma cooperativa? Qual?</span></td>
        <td><?php echo $cliente['trabalho_rural_cooperativa'] ?></td>
    </tr>
    <?php } ?>

    <?php if($cliente['trabalho_rural_parentes_aposentados']) { ?>
    <tr>
        <td><span class="field-label">3.10 - Tem parentes que usaram o tempo rural para se aposentar? Quem?</span></td>
        <td><?php echo $cliente['trabalho_rural_parentes_aposentados'] ?></td>
    </tr>
    <?php } ?>

    <?php if($cliente['trabalho_rural_testemunhas']) { ?>
    <tr>
        <td><span class="field-label">3.11 - Você já tem testemunhas que não são seus parentes para comprovar o período rural? Qual o nome delas?</span></td>
        <td><?php echo $cliente['trabalho_rural_testemunhas'] ?></td>
    </tr>
    <?php } ?>

</table>
<?php } ?>

<table>
    <tr class="section-title">
        <td colspan="2">4 - HISTÓRICO DE TRABALHO ESPECIAL</td>
    </tr>
    
    <!-- 3.1 - Agentes Insalubres - VERSÃO CORRIGIDA -->
    <?php if(!empty($agentes_marcados)) { ?>
    <tr>
        <td colspan="2">
            <span class="field-label">4.1 - Agentes insalubres que você trabalha ou já trabalhou:</span>
        </td>
    </tr>
    <?php
    // Lista completa de agentes para referência
    $todos_agentes = [
        'Muito Frio' => 'Muito Frio',
        'Muito Calor' => 'Muito Calor',
        'Muito Ruído' => 'Muito Ruído',
        'Eletricidade' => 'Eletricidade',
        'Agentes Químicos' => 'Agentes Químicos',
        'Trabalho em Altura' => 'Trabalho em Altura',
        'Agentes Biológicos' => 'Agentes Biológicos',
        'Com Porte de Arma de Fogo' => 'Com Porte de Arma de Fogo'
    ];
    
    // Processa cada agente marcado
    foreach($agentes_marcados as $index => $agente) {
        $agente = trim($agente);
        $empresa = isset($empresas_associadas[$index]) ? trim($empresas_associadas[$index]) : '';
        
        // Verifica se o agente existe na lista de referência
        if(array_key_exists($agente, $todos_agentes)) {
    ?>
    <tr>
        <td style="width: 30%; vertical-align: top;">
            <span class="checked-box checked">✓</span> <?php echo htmlspecialchars($agente) ?>
        </td>
        <td style="width: 70%;">
            <?php if(!empty($empresa)) { ?>
            Nome da empresa: <?php echo htmlspecialchars($empresa) ?>
            <?php } ?>
        </td>
    </tr>
    <?php
        }
    }
    ?>
    <?php } ?>
    
    <!-- 3.2 - Colega Aposentado -->
    <?php if(isset($cliente['colega_aposentado'])) { ?>
    <tr>
        <td colspan="2">
            <span class="field-label">4.2 - Conhece alguém que trabalhou na mesma empresa e conseguiu Aposentadoria Especial?</span>
            <span class="checked-box <?php echo $cliente['colega_aposentado'] == 'Sim' ? 'checked' : '' ?>">
                <?php echo $cliente['colega_aposentado'] == 'Sim' ? '✓' : '' ?>
            </span> Sim
            <span class="checked-box <?php echo $cliente['colega_aposentado'] == 'Não' ? 'checked' : '' ?>">
                <?php echo $cliente['colega_aposentado'] == 'Não' ? '✓' : '' ?>
            </span> Não
            <?php if(!empty($cliente['trabalho_especial_colega_aposentado'])) { ?>
            <br>Nome do colega: <?php echo htmlspecialchars($cliente['trabalho_especial_colega_aposentado']) ?>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
    
    <!-- 3.3 - Testemunha Aposentadoria -->
    <?php if(isset($cliente['testemunha_aposentadoria'])) { ?>
    <tr>
        <td colspan="2">
            <span class="field-label">4.3 - Já foi testemunha em processo de Aposentadoria Especial?</span>
            <span class="checked-box <?php echo $cliente['testemunha_aposentadoria'] == 'Sim' ? 'checked' : '' ?>">
                <?php echo $cliente['testemunha_aposentadoria'] == 'Sim' ? '✓' : '' ?>
            </span> Sim
            <span class="checked-box <?php echo $cliente['testemunha_aposentadoria'] == 'Não' ? 'checked' : '' ?>">
                <?php echo $cliente['testemunha_aposentadoria'] == 'Não' ? '✓' : '' ?>
            </span> Não
            <?php if(!empty($cliente['trabalho_especial_testemunha'])) { ?>
            <br>Nome do colega: <?php echo htmlspecialchars($cliente['trabalho_especial_testemunha']) ?>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
    
    <!-- 3.4 - Doença do Trabalho -->
    <?php if(isset($cliente['doenca_trabalho'])) { ?>
    <tr>
        <td colspan="2">
            <span class="field-label">4.4 - Já teve doença por causa do trabalho?</span>
            <span class="checked-box <?php echo $cliente['doenca_trabalho'] == 'Sim' ? 'checked' : '' ?>">
                <?php echo $cliente['doenca_trabalho'] == 'Sim' ? '✓' : '' ?>
            </span> Sim
            <span class="checked-box <?php echo $cliente['doenca_trabalho'] == 'Não' ? 'checked' : '' ?>">
                <?php echo $cliente['doenca_trabalho'] == 'Não' ? '✓' : '' ?>
            </span> Não
            <?php if(!empty($cliente['trabalho_especial_doenca'])) { ?>
            <br>Nome da doença: <?php echo htmlspecialchars($cliente['trabalho_especial_doenca']) ?>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
</table>
<?php } ?>

<!-- Observações e Assinatura -->
<?php if($cliente['resumo_fatos']) { ?>
<table>
    <tr class="section-title">
        <td>OBSERVAÇÕES GERAIS E/OU COMPLEMENTARES</td>
    </tr>
    <tr>
        <td><?php echo nl2br($cliente['resumo_fatos']) ?></td>
    </tr>
</table>
<?php } ?>

<table>
    <tr>
        <td style="height: 50px; vertical-align: bottom; text-align: center;">
            Assinatura do Reclamante: _________________________________________
        </td>
    </tr>
</table>

<div id="footer">
    <hr style="margin-bottom: 0;">
    <table style="width:100%;">
        <tr>
            <td style="width:50%; font-size: 10px; text-align: left;">
                <?php echo $nome_sistema ?> Telefone: <?php echo $telefone_sistema ?>
            </td>
            <td style="width:50%; font-size: 10px; text-align: right;">
                Endereço: <?php echo $endereco_sistema ?>
            </td>
        </tr>
    </table>
</div>

</body>
</html>