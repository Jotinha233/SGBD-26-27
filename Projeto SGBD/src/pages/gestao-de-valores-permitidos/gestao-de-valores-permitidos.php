<link rel="stylesheet" href="/css/students/student-ManuelDoria.css">
<script src="/javascript/students/student-ManuelDoria.js"></script>
<?php
//---------------------
// Código Manuel Dória INICIO
//---------------------

//para usar o voltar_atras()
require_once __DIR__ . '/../../config/common.php';

$estados = array('active' => 'ativo', 'inactive' => 'inativo');

//estado vem do form (POST) ou do link (GET)
$estado = $_POST['estado'] ?? ($_GET['estado'] ?? '');

if ($estado == '') {
    //estado inicial-tabela
    $sql = "SELECT DISTINCT item.id, item.name
            FROM item
            JOIN subitem ON subitem.item_id = item.id
            WHERE subitem.value_type = 'enum'
            ORDER BY item.name";
    $res_itens = mysqli_query($conn, $sql);

    if (!$res_itens) {
        echo "<p class='erro'>Erro: " . mysqli_error($conn) . "</p>";
    } else if (mysqli_num_rows($res_itens) == 0) {
        echo "<p class='erro'>Não há subitems especificados cujo tipo de valor seja enum. Especificar primeiro novo(s) item(s) e depois voltar a esta opção.</p>";
    } else {
        echo "<table border='1'>";
        echo "<tr><th>item</th><th>id</th><th>subitem</th><th>id</th><th>valores permitidos</th><th>estado</th><th>ação</th></tr>";

        while ($item = mysqli_fetch_assoc($res_itens)) {
            $id_item = (int)$item['id'];

            //passo 1: subitens do item e valores de cada um
            $sql_sub = "SELECT id, name FROM subitem WHERE item_id = $id_item AND value_type = 'enum' ORDER BY name";
            $res_sub = mysqli_query($conn, $sql_sub);
            if (!$res_sub) {
                echo "<tr><td colspan='7'>Erro: " . mysqli_error($conn) . "</td></tr>";
                continue;
            }

            $subitens = array();
            $linhas_item = 0;
            while ($sub = mysqli_fetch_assoc($res_sub)) {
                $id_sub = (int)$sub['id'];
                $sql_val = "SELECT id, value, state FROM allowed_value WHERE subitem_id = $id_sub ORDER BY id";
                $res_val = mysqli_query($conn, $sql_val);
                $valores = array();
                if (!$res_val) {
                    //erro numa linha da tabela
                    echo "<tr><td colspan='7'>Erro: " . mysqli_error($conn) . "</td></tr>";
                } else {
                    while ($v = mysqli_fetch_assoc($res_val)) {
                        $valores[] = $v;
                    }
                }
                $sub['valores'] = $valores;
                $subitens[] = $sub;
                $linhas_item = $linhas_item + max(1, count($valores));
            }

            //passo 2: escrever as linhas
            $primeira_do_item = true;
            foreach ($subitens as $sub) {
                $n = max(1, count($sub['valores']));
                $link = "<a href='?estado=introducao&subitem=" . $sub['id'] . "'>[" . htmlspecialchars($sub['name']) . "]</a>";

                if (count($sub['valores']) == 0) {
                    echo "<tr>";
                    if ($primeira_do_item) {
                        echo "<td rowspan='$linhas_item'>" . htmlspecialchars($item['name']) . "</td>";
                        $primeira_do_item = false;
                    }
                    echo "<td>" . $sub['id'] . "</td><td class='celula'>$link</td><td colspan='4'>Não há valores permitidos definidos</td></tr>";
                } else {
                    $primeira_do_sub = true;
                    foreach ($sub['valores'] as $v) {
                        echo "<tr>";
                        if ($primeira_do_item) {
                            echo "<td rowspan='$linhas_item'>" . htmlspecialchars($item['name']) . "</td>";
                            $primeira_do_item = false;
                        }
                        if ($primeira_do_sub) {
                            echo "<td rowspan='$n'>" . $sub['id'] . "</td><td rowspan='$n' class='celula'>$link</td>";
                            $primeira_do_sub = false;
                        }
                        $estado_acao = ($v['state'] == 'active') ? 'desativar' : 'ativar';
                        $acao = "<a href='../edicao-de-dados/?estado=$estado_acao&tipo=valor_permitido&id=" . $v['id'] . "'>[$estado_acao]</a>";
                        echo "<td>" . $v['id'] . "</td><td>" . htmlspecialchars($v['value']) . "</td><td>" . $estados[$v['state']] . "</td><td><a href='../edicao-de-dados/?estado=editar&tipo=valor_permitido&id=" . $v['id'] . "'>[editar]</a> $acao <a href='../edicao-de-dados/?estado=apagar&tipo=valor_permitido&id=" . $v['id'] . "'>[apagar]</a></td></tr>";
                    }
                }
            }
        }
        echo "</table>";
    }

} else if ($estado == 'introducao') {
    //estado introdução: guardar o subitem e mostrar o formulário
    $id_sub = (int)($_GET['subitem'] ?? 0);
    //confirma o subitem e busca o nome dele e do item
    $sql = "SELECT subitem.name AS subitem_nome, item.name AS item_nome
            FROM subitem
            JOIN item ON subitem.item_id = item.id
            WHERE subitem.id = $id_sub AND subitem.value_type = 'enum'";
    $res = mysqli_query($conn, $sql);

    if (!$res) {
        echo "<p class='erro'>Erro: " . mysqli_error($conn) . "</p>";
        echo voltar_atras();
    } else if (mysqli_num_rows($res) == 0) {
        echo "<p class='erro'>Subitem inválido.</p>";
        echo voltar_atras();
    } else {
        $_SESSION['subitem_id'] = $id_sub;
        $linha = mysqli_fetch_assoc($res);
        echo "<h3>Gestão de valores permitidos - introdução</h3>";
        //mostra o subitem escolhido
        echo "<p>Subitem: <strong>" . htmlspecialchars($linha['subitem_nome']) . "</strong> (" . htmlspecialchars($linha['item_nome']) . ")</p>";
        //validação js e limite de letras, se estiver ligada
        $js = "";
        $max = "";
        if ($clientsideval) {
            $js = " onsubmit='return validar_campo(this.allowed_value, 128)'";
            $max = " maxlength='128'";
        }
        echo "<form method='post' action=''" . $js . ">";
        echo "<label>Valor: </label><input type='text' name='allowed_value'" . $max . ">";
        echo "<input type='hidden' name='estado' value='inserir'>";
        echo "<input type='submit' value='Inserir valor permitido'>";
        echo "</form>";
        //ligação real para a tabela (o history.back() podia voltar ao formulário já submetido)
        echo "<p><a href='?'>Voltar atrás</a></p>";
    }

} else if ($estado == 'inserir') {
    //estado inserir: validar e gravar
    echo "<h3>Gestão de valores permitidos - inserção</h3>";
    $valor = trim($_POST['allowed_value'] ?? '');

    if (!isset($_SESSION['subitem_id'])) {
        echo "<p class='erro'>Nenhum subitem escolhido.</p>";
        echo voltar_atras();
    } else if ($valor == "") {
        echo "<p class='erro'>O campo Valor é obrigatório.</p>";
        echo voltar_atras();
    } else if (mb_strlen($valor) > 128) {
        echo "<p class='erro'>O Valor não pode ter mais de 128 caracteres.</p>";
        echo voltar_atras();
    } else {
        $valor_seguro = mysqli_real_escape_string($conn, $valor);
        $id_sub = (int)$_SESSION['subitem_id'];
        //ver se o subitem já tem este valor
        $sql_rep = "SELECT id FROM allowed_value WHERE subitem_id = $id_sub AND value = '$valor_seguro'";
        $res_rep = mysqli_query($conn, $sql_rep);
        if (!$res_rep) {
            echo "<p class='erro'>Erro: " . mysqli_error($conn) . "</p>";
            echo voltar_atras();
        } else if (mysqli_num_rows($res_rep) > 0) {
            echo "<p class='erro'>Este subitem já tem o valor " . htmlspecialchars($valor) . ".</p>";
            echo voltar_atras();
        } else {
            //não existe, insere
            $sql = "INSERT INTO allowed_value (value, state, subitem_id) VALUES ('$valor_seguro', 'active', $id_sub)";
            $res = mysqli_query($conn, $sql);
            if (!$res) {
                echo "<p class='erro'>Erro: " . mysqli_error($conn) . "</p>";
                echo voltar_atras();
            } else {
                echo "<p class='sucesso'>Inseriu os dados de novo valor permitido com sucesso.</p>";
                echo "<p>Clique em Continuar para avançar</p>";
                echo "<p><a href='?'>Continuar</a></p>";
                echo "<p><a href='?estado=introducao&subitem=" . $id_sub . "'>Voltar atrás</a></p>";
            }
        }
    }
}

//------------------
// Código Manuel Dória FIM
//------------------
?>