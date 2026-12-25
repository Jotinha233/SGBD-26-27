<link rel="stylesheet" href="/css/students/student-GonçaloMacedo.css">
<script src="/javascript/students/student-GonçaloMacedo.js" defer></script>
<?php
//---------------------
// Código Gonçalo Macedo 2185325
//---------------------

require_once __DIR__ . '/../../config/common.php';

$estados = ['active' => 'ativo', 'inactive' => 'inativo'];

//Inserir
if (isset($_POST['estado']) && $_POST['estado'] == 'inserir') {
    echo "<h3>Gestão de itens - inserção</h3><br>";
 
    $nome = trim($_POST['nome'] ?? '');
    $tipo = $_POST['tipo'] ?? '';
    $state = $_POST['state'] ?? '';

    $erros = [];

    if ($nome == '') { $erros[] = "O Nome é obrigatório."; }

    if ($tipo == '') {
        $erros[] = "O Tipo é obrigatório.";
    } elseif (!ctype_digit($tipo) or mysqli_num_rows(mysqli_query($conn, "SELECT id FROM item_type WHERE id = $tipo")) == 0) {
        $erros[] = "O Tipo escolhido é inválido.";
    }

    if ($state == '') {
        $erros[] = "O Estado é obrigatório.";
    } elseif (!isset($estados[$state])) {
        $erros[] = "O Estado escolhido é inválido.";
    }
 
    if ($erros) {
        foreach ($erros as $erro) {
            echo "<p id='erro'>$erro</p>";
        }
        echo voltar_atras();
    } else {
        $nome = mysqli_real_escape_string($conn, $nome);
        $sql = "INSERT INTO item (name, item_type_id, state) VALUES ('$nome', $tipo, '$state')";
 
        try {
            mysqli_query($conn, $sql);
            echo "<p id='sucesso'>Inseriu os dados de novo item com sucesso.</p>";
            echo "<p>Clique em <a href=''>Continuar</a> para avançar</p>";
        } catch (mysqli_sql_exception $e) {
            echo "<p>Erro ao inserir os dados.</p>";
            echo voltar_atras();
        }

    }
}
else //Tabela e formulário
{
    if (mysqli_num_rows(mysqli_query($conn, "SELECT id FROM item")) == 0) {
        echo "<p>Não há itens</p>";
    } else {
        echo "<table border>";
        echo "<tr><th>tipo de item</th><th>id</th><th>nome do item</th><th>estado</th><th>ação</th></tr>";
    
        $tipos = mysqli_query($conn, "SELECT id, name FROM item_type ORDER BY name");
        while ($tipo = mysqli_fetch_assoc($tipos)) {
    
            $itens = mysqli_query($conn, "SELECT id, name, state FROM item WHERE item_type_id = " . $tipo['id'] . " ORDER BY name");
            $numItens = mysqli_num_rows($itens);
    
            //Tipo sem itens
            if ($numItens == 0) {
                echo "<tr><td>" . $tipo['name'] . "</td><td colspan=4>Não existem itens para este tipo de item</td></tr>";
                continue;
            }
    
            //num_rows guarda o tipo de item e coloca já o numero de rows
            $item_rows = "<td rowspan=$numItens>" .$tipo['name']. "</td>";

            while ($item = mysqli_fetch_assoc($itens)) {
                $estado_acao = ($item['state'] == 'active') ? 'desativar' : 'ativar';
                $acao = "<a href='../edicao-de-dados/?estado=$estado_acao&tipo=item&id=" . $item['id'] . "'>[$estado_acao]</a>";

                echo "<tr>$item_rows<td>" .$item['id']. "</td>  <td>" .$item['name']. "</td>  <td>" .$estados[$item['state']]. "</td>  <td><a href='../edicao-de-dados/?estado=editar&tipo=item&id=" . $item['id'] . "'>[editar]</a> $acao <a href='../edicao-de-dados/?estado=apagar&tipo=item&id=" . $item['id'] . "'>[apagar]</a></td></tr>";                $item_rows = '';
            }
        }
        echo "</table>";
    }
 
    //Formulário
    echo "<h3>Gestão de itens - introdução</h3>";
    echo "<form method='post'>";
    
    echo "<label class='obrigatorio'>Nome </label>: <input type='text' name='nome' maxlength='30' id='nome'><br><br>";
    
    echo "<label class='obrigatorio'>Tipo </label>:<br>";
    $tipos = mysqli_query($conn, "SELECT id, name FROM item_type ORDER BY id");
    while ($tipo = mysqli_fetch_assoc($tipos)) {
        echo "<label class='opcao'><input type='radio' name='tipo' value='" . $tipo['id'] . "'> <span>" . $tipo['name'] . "</span></label><br>";
    }
    
    echo "<br><label class='obrigatorio'>Estado </label>:<br>";
    foreach ($estados as $valor => $texto) {
        echo "<label class='opcao'><input type='radio' name='state' value='$valor'> <span>$texto</span></label><br>";
    }

    
    echo "<input type='hidden' name='estado' value='inserir'>";
    echo "<br><input type='submit' value='Inserir item'>";
    echo "</form>";
}
//------------------
// Código Alunos FIM
//------------------
?>