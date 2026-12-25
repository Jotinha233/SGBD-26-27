<link rel="stylesheet" href="/css/students/student-GonçaloMacedo.css">
<script src="/javascript/students/student-GonçaloMacedo.js" defer></script>
<?php
//---------------------
// Código Gonçalo Macedo 2185325
//---------------------
require_once __DIR__ . '/../../config/common.php';

$tiposValor = get_enum_values($conn, 'subitem', 'value_type');
$tiposCampo = get_enum_values($conn, 'subitem', 'form_field_type');


// Estado de execução: inserir
if (isset($_POST['estado']) && $_POST['estado'] == 'inserir') {
    echo "<h3>Gestão de subitens - inserção</h3>";

    $nome = trim($_POST['nome'] ?? '');
    $valor = $_POST['value_type'] ?? '';
    $item = $_POST['item'] ?? '';
    $campo = $_POST['form_field_type'] ?? '';
    $ordem = trim($_POST['ordem'] ?? '');
    $tamanho = trim($_POST['tamanho'] ?? '');
    $unidade = $_POST['unidade'] ?? '';
    $obrigatorio = $_POST['obrigatorio'] ?? '';

    $erros = [];

    if ($nome == '') { $erros[] = "O Nome do subitem é obrigatório."; }

    if (!in_array($valor, $tiposValor)) { $erros[] = "O Tipo de valor é obrigatório"; }

    $itemNome = '';
    if (ctype_digit($item)) {//buscar o nome do item com o id que veio da escolha
        $res = mysqli_query($conn, "SELECT name FROM item WHERE id = $item");
        if (mysqli_num_rows($res) > 0) {
            $itemNome = mysqli_fetch_assoc($res)['name'];
        }
    }
    if ($itemNome == '') { $erros[] = "O Item é obrigatório e tem de ser um item válido."; }

    if (!in_array($campo, $tiposCampo)) { $erros[] = "O Tipo do campo do formulário é obrigatório"; }

    if ($ordem == '') { $erros[] = "A Ordem do campo no formulário é obrigatório.";
    } elseif (!ctype_digit($ordem) or $ordem < 1) { $erros[] = "A Ordem do campo no formulário tem de ser um número superior a 0."; }

    // Tamanho: obrigatório para text e textbox; textbox tem o formato aaxbb
    if ($tamanho == '' && ($campo == 'text' or $campo == 'textbox')) {
        $erros[] = "O campo Tamanho do campo no formulário é obrigatório para este tipo de campo.";
    } elseif ($tamanho != '' && $campo == 'textbox' && !preg_match('/^\d+x\d+$/', $tamanho)) {
        $erros[] = "O Tamanho do campo no formulário deve ter o formato aaxbb (colunas x linhas).";
    } elseif ($tamanho != '' && $campo != 'textbox' && !ctype_digit($tamanho)) {
        $erros[] = "O campo Tamanho do campo no formulário tem de ser um número.";
    }



    if ($obrigatorio != '0' && $obrigatorio != '1') { $erros[] = "O campo Obrigatório é obrigatório."; }

    
    if (count($erros) > 0) {
        foreach ($erros as $erro) {
            echo "<p id='erro'>$erro</p>";
        }
        echo voltar_atras();
    } else {
        $nomeSql = mysqli_real_escape_string($conn, $nome);
        $unidadeSql = ($unidade == '') ? "NULL" : $unidade;
        $tamanhoSql = ($tamanho == '') ? "NULL" : "'$tamanho'";

        try {
            mysqli_query($conn, "INSERT INTO subitem (name, item_id, value_type, form_field_name, form_field_type, unit_type_id, form_field_order, form_field_size, mandatory, state)
                VALUES ('$nomeSql', $item, '$valor', '', '$campo', $unidadeSql, $ordem, $tamanhoSql, $obrigatorio, 'active')");
            $id = mysqli_insert_id($conn);//agarrar o id do subitem que entrou

            //ter o nome do campo formulario
            $limpo = str_replace(' ', '_', preg_replace('/[^a-z0-9_ ]/i', '', $nome));
            $nomeCampo = mb_substr($itemNome, 0, 3) . "-" . $id . "-" . $limpo;
            mysqli_query($conn, "UPDATE subitem SET form_field_name = '" . mysqli_real_escape_string($conn, $nomeCampo) . "' WHERE id = $id");

            echo "<p id='sucesso'>Inseriu os dados de novo subitem com sucesso.</p>";
            echo "<p>Clique em <a href=''>Continuar</a> para avançar</p>";
        } catch (mysqli_sql_exception $e) {
            echo "<p id='erro'>Erro ao inserir os dados.</p>";
            echo voltar_atras();
        }
        
    }
}
else {
    // Tabela
    if (mysqli_num_rows(mysqli_query($conn, "SELECT id FROM subitem")) == 0) {
        echo "<p>Não há subitens especificados</p>";
    } else {
        echo "<table border>";
        echo "<tr><th>item</th><th>id</th><th>subitem</th><th>tipo de valor</th><th>nome do campo no formulário</th><th>tipo do campo no formulário</th><th>tipo de unidade</th><th>ordem do campo no formulário</th><th>tamanho do campo no formulário</th><th>obrigatório</th><th>estado</th><th>ação</th></tr>";

        $itens = mysqli_query($conn, "SELECT id, name FROM item ORDER BY name");
        while ($it = mysqli_fetch_assoc($itens)) {

            $subitens = mysqli_query($conn, "SELECT s.*, u.name AS unidade FROM subitem s LEFT JOIN unit_type u ON s.unit_type_id = u.id WHERE s.item_id = " . $it['id'] . " ORDER BY s.name");
            $numSubitens = mysqli_num_rows($subitens);

            // Item sem subitens
            if ($numSubitens == 0) {
                echo "<tr><td>" . $it['name'] . "</td><td colspan=11>este item não tem subitens</td></tr>";
                continue;
            }

            // Item com subitens: o nome do item só aparece na 1ª linha (com rowspan)
            $primeiraLinha = true;
            while ($s = mysqli_fetch_assoc($subitens)) {
                $estado_acao = ($s['state'] == 'active') ? 'desativar' : 'ativar';
                $acao = "<a href='../edicao-de-dados/?estado=$estado_acao&tipo=subitem&id=" . $s['id'] . "'>[$estado_acao]</a>";

                echo "<tr>";
                if ($primeiraLinha) {
                    echo "<td rowspan=$numSubitens>" . $it['name'] . "</td>";
                    $primeiraLinha = false;
                }
                echo "<td>" . $s['id'] . "</td>";
                echo "<td>" . $s['name'] . "</td>";
                echo "<td>" . $s['value_type'] . "</td>";
                echo "<td>" . $s['form_field_name'] . "</td>";
                echo "<td>" . $s['form_field_type'] . "</td>";
                echo "<td>" . ($s['unidade'] ?? '-') . "</td>";
                echo "<td>" . $s['form_field_order'] . "</td>";
                echo "<td>" . $s['form_field_size'] . "</td>";
                echo "<td>" . ($s['mandatory'] == 1 ? 'sim' : 'não') . "</td>";
                echo "<td>" . ($s['state'] == 'active' ? 'ativo' : 'inativo') . "</td>";
                echo "<td><a href='../edicao-de-dados/?estado=editar&tipo=subitem&id=" . $s['id'] . "'>[editar]</a> $acao <a href='../edicao-de-dados/?estado=apagar&tipo=subitem&id=" . $s['id'] . "'>[apagar]</a></td>";
                echo "</tr>";
            }
        }
        echo "</table>";
    }

    // Formulário
    echo "<h3>Gestão de subitems - introdução</h3>";
    echo "<h4> <label class='obrigatorio'> Componentes origatorios </label></h4><br>";
    echo "<form method='post'>";

    echo "<label class='obrigatorio'>Subitem </label>: <input type='text' name='nome' maxlength='30' id='nome'><br><br>";

    echo "<label class='obrigatorio'>Tipo de valor </label>:<br>";
    foreach ($tiposValor as $v) {
        echo "<label class='opcao'><input type='radio' name='value_type' value='$v'> <span>$v</span></label><br>";
    }

    echo "<br><label class='obrigatorio'>Item </label>: <select name='item'>";
    $itens = mysqli_query($conn, "SELECT id, name FROM item ORDER BY name");
    while ($it = mysqli_fetch_assoc($itens)) {
        echo "<option value='" . $it['id'] . "'>" . $it['name'] . "</option>";
    }
    echo "</select><br><br>";

    echo "<label class='obrigatorio'>Tipo do campo do formulário </label>:<br>";
    foreach ($tiposCampo as $c) {
        echo "<label class='opcao'><input type='radio' name='form_field_type' value='$c'> <span>$c</span></label><br>";
    }

    echo "<br><label class='obrigatorio'>Ordem do campo no formulário </label>: <input type='text' name='ordem' maxlength='30' id='nome'><br><br>";

    echo "Tamanho do campo no formulário (obrigatório para text e text box): <input type='text' name='tamanho' maxlength='30' id='nome'><br><br>";

    echo "Tipo de unidade: <select name='unidade' ><option value='' ></option>";
    $unidades = mysqli_query($conn, "SELECT id, name FROM unit_type ORDER BY name");
    while ($u = mysqli_fetch_assoc($unidades)) {
        echo "<option  value='" . $u['id'] . "' >" . $u['name'] . "</option>";
    }
    echo "</select><br><br>";

    echo "<label class='obrigatorio'>Obrigatório </label>:<br>";
    echo "<label class='opcao'><input type='radio' name='obrigatorio' value='1'> <span>sim</span></label><br>";
    echo "<label class='opcao'><input type='radio' name='obrigatorio' value='0'> <span>não</span></label><br>";

    echo "<input type='hidden' name='estado' value='inserir'>";
    echo "<br><input type='submit' value='Inserir subitem'>";
    echo "</form>";
}


//------------------
// Código Alunos FIM
//------------------
?>