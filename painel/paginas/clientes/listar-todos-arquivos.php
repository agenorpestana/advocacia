<?php
require_once("../../../conexao.php");
require_once("../../verificar.php");

$id = $_POST['id'];
$tipo = $_POST['tipo'] ?? 'todos'; // 'cliente', 'processo' ou 'todos'

echo <<<HTML
<small>
HTML;

// Consulta unificada
$query = $pdo->prepare("SELECT * FROM arquivos 
                       WHERE id_reg = :id 
                       
                       ORDER BY id DESC");
                       
if($tipo == '') {
    $query->execute([':id' => $id, ':tipo' => 'todos', ':registro' => '']);
} else {
    $registro = ($tipo == 'cliente') ? 'Cliente' : 'Processo';
    $query->execute([':id' => $id, ':tipo' => '', ':registro' => $registro]);
}

$res = $query->fetchAll(PDO::FETCH_ASSOC);
$total_reg = count($res);

if($total_reg > 0) {
    echo <<<HTML
    <table class="table table-hover" id="tabela_arquivos">
        <thead> 
            <tr>                 
                <th>Tipo</th>
                <th>Nome</th>
                <th class="esc">Data</th>                
                <th>Arquivo</th>                
                <th>Excluir</th>
            </tr> 
        </thead> 
        <tbody> 
HTML;

    foreach($res as $arquivo) {
        $id_arq = $arquivo['id'];
        $nome = $arquivo['nome'];
        $data_cad = $arquivo['data_cad'];
        $arquivo_nome = $arquivo['arquivo'];
        $tipo = $arquivo['registro'];
        
        // Determinar ícone
        $ext = strtolower(pathinfo($arquivo_nome, PATHINFO_EXTENSION));
        $icones = [
            'pdf' => 'pdf.png',
            'rar' => 'rar.png', 'zip' => 'rar.png',
            'doc' => 'word.png', 'docx' => 'word.png',
            'xlsx' => 'excel.png', 'xlsm' => 'excel.png', 'xls' => 'excel.png',
            'xml' => 'xml.png'
        ];
        $tumb_arquivo = $icones[$ext] ?? $arquivo_nome;

        $data_cadF = implode('/', array_reverse(explode('-', $data_cad)));

        echo <<<HTML
        <tr>                    
            <td>{$tipo}</td>
            <td>{$nome}</td>
            <td class="esc">{$data_cadF}</td>                
            <td><a href="images/arquivos/{$arquivo_nome}" target="_blank"><img src="images/arquivos/{$tumb_arquivo}" width="18px" height="18px"></a></td>
            <td>
                <div class="dropdown" style="display: inline-block;">                      
                    <a href="#" aria-expanded="false" aria-haspopup="true" data-bs-toggle="dropdown" class="dropdown">
                        <i class="fe fe-trash-2 text-danger"></i>
                    </a>
                    <div class="dropdown-menu tx-13">
                        <div style="width: 240px; padding:15px 5px 0 10px;" class="dropdown-item-text">
                            <p>Confirmar Exclusão? <a href="#" onclick="excluirArquivo('{$id_arq}', '{$nome}')">
                                <span class="text-danger">Sim</span>
                            </a></p>
                        </div>
                    </div>
                </div>
            </td>  
        </tr> 
HTML;
    }

    echo <<<HTML
        </tbody> 
    </table>
</small>
HTML;
} else {
    echo 'Não possui nenhum arquivo cadastrado!';
}
?>