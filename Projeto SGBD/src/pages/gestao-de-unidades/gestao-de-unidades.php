<link rel="stylesheet" href="/css/students/student-ManuelDoria.css">
<script src="/javascript/students/student-ManuelDoria.js"></script>
<?php
//---------------------
// Código Manuel Dória INICIO
//---------------------

//para usar o voltar_atras()
require_once __DIR__ . '/../../config/common.php';

if (!isset($_POST['estado'])) {
    //estado inicial: tabela + formulário
    //por ordem alfabética
    $sql = "SELECT id, name FROM unit_type ORDER BY name";
    $res = mysqli_query($conn, $sql);
    if (!$res) {
        echo "<p class='erro'>Erro: " . mysqli_error($conn) . "</p>";
    } else {
        echo "<table border='1'>";
        echo "<tr><th>id</th><th>unidade</th><th>subitem</th><th>ação</th></tr>";
        while ($linha = mysqli_fetch_assoc($res)) {
            $id_unidade = (int)$linha['id'];
            $sql2 = "SELECT subitem.name AS subitem_nome, item.name AS item_nome
                     FROM subitem
                     JOIN item ON subitem.item_id = item.id
                     WHERE subitem.unit_type_id = $id_unidade";
            $res2 = mysqli_query($conn, $sql2);
            $lista = array();
            if (!$res2) {
                //erro fica na célula
                $lista[] = "Erro: " . mysqli_error($conn);
            } else {
                while ($s = mysqli_fetch_assoc($res2)) {
                    $lista[] = htmlspecialchars($s['subitem_nome']) . " (" . htmlspecialchars($s['item_nome']) . ")";
                }
            }
            //sem subitens mostra -
            if (count($lista) == 0) {
                $lista[] = "-";
            }
            echo "<tr><td>" . $linha['id'] . "</td><td>" . htmlspecialchars($linha['name']) . "</td><td>" . implode(", ", $lista) . "</td><td><a href='../edicao-de-dados/?estado=editar&tipo=unidade&id=$id_unidade'>[editar]</a> <a href='../edicao-de-dados/?estado=apagar&tipo=unidade&id=$id_unidade'>[apagar]</a></td></tr>";
        }
        echo "</table>";
    }
    echo "<h3>Gestão de unidades - introdução</h3>";
    //validação js e limite de letras, se estiver ligada
    $js = "";
    $max = "";
    if ($clientsideval) {
        $js = " onsubmit='return validar_campo(this.unit_name, 45)'";
        $max = " maxlength='45'";
    }
    echo "<form method='post' action=''" . $js . ">";
    echo "<label>Nome: </label><input type='text' name='unit_name'" . $max . ">";
    echo "<input type='hidden' name='estado' value='inserir'>";
    echo "<input type='submit' value='Inserir tipo de unidade'>";
    echo "</form>";
} else if ($_POST['estado'] == 'inserir') {
    //estado inserir: validar e gravar
    echo "<h3>Gestão de unidades - inserção</h3>";
    $nome = trim($_POST['unit_name'] ?? '');
    if ($nome == "") {
        echo "<p class='erro'>O campo Nome é obrigatório.</p>";
        echo voltar_atras();
    } else if (mb_strlen($nome) > 45) {
        echo "<p class='erro'>O Nome não pode ter mais de 45 caracteres.</p>";
        echo voltar_atras();
    } else {
        $nome_seguro = mysqli_real_escape_string($conn, $nome);
        //ver se a unidade já existe
        $sql_rep = "SELECT id FROM unit_type WHERE name = '$nome_seguro'";
        $res_rep = mysqli_query($conn, $sql_rep);
        if (!$res_rep) {
            echo "<p class='erro'>Erro: " . mysqli_error($conn) . "</p>";
            echo voltar_atras();
        } else if (mysqli_num_rows($res_rep) > 0) {
            echo "<p class='erro'>Já existe uma unidade com o nome " . htmlspecialchars($nome) . ".</p>";
            echo voltar_atras();
        } else {
            //não existe, insere
            $sql = "INSERT INTO unit_type (name) VALUES ('$nome_seguro')";
            $res = mysqli_query($conn, $sql);
            if (!$res) {
                echo "<p class='erro'>Erro: " . mysqli_error($conn) . "</p>";
                echo voltar_atras();
            } else {
                echo "<p class='sucesso'>Inseriu os dados de novo tipo de unidade com sucesso.</p>";
                echo "<p>Clique em Continuar para avançar</p>";
                echo "<p><a href=''>Continuar</a></p>";
                echo "<p><a href=''>Voltar atrás</a></p>";
            }
        }
    }
}

//------------------
// Código Manuel Dória FIM
//------------------
?>