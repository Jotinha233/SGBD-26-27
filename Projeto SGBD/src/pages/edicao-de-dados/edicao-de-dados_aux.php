<?php
//---------------------
// Código Joao Cabral INICIO
//---------------------

//=========================
//GESTAO DE REGISTOS INICIO
//=========================

//Formulário de edição de pessoa
function form_editar_person($conn, $dados) {
    $id = (int)$dados['id'];
    $name = htmlspecialchars($dados['name'] ?? '', ENT_QUOTES, 'UTF-8');
    $birth_date = htmlspecialchars($dados['birth_date'] ?? '', ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($dados['email'] ?? '', ENT_QUOTES, 'UTF-8');
    $phone = htmlspecialchars($dados['phone'] ?? '', ENT_QUOTES, 'UTF-8');
    $tutor_atual = $dados['tutor_id'] ?? '';

    echo "<h3>Editar registo de pessoa</h3>";
    echo "<form method='POST' action='?'>";
    echo "Nome completo: <input type='text' name='person_name' value='$name'><br><br>";
    echo "Data de nascimento: <input type='text' name='birth_date' value='$birth_date' placeholder='AAAA-MM-DD'><br><br>";
    echo "Endereço de correio eletrónico: <input type='text' name='email' value='$email'><br><br>";
    echo "Telefone: <input type='text' name='phone' value='$phone'><br><br>";

    echo "Encarregado de educação: <select name='tutor_id'>";
    echo "<option value=''>Sem encarregado de educação</option>";

    $res_tutores = mysqli_query($conn, "SELECT id, name FROM person WHERE tutor_id IS NULL AND id != $id ORDER BY name ASC");
    if (!$res_tutores) {
        echo "</select><p style='color:red;'>Erro ao carregar tutores: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
    } else {
        while ($t = mysqli_fetch_assoc($res_tutores)) {
            $selected = ($t['id'] == $tutor_atual) ? "selected" : "";
            echo "<option value='{$t['id']}' $selected>" . htmlspecialchars($t['name'], ENT_QUOTES, 'UTF-8') . "</option>";
        }
        echo "</select><br><br>";
    }

    echo "<input type='hidden' name='id' value='$id'>";
    echo "<input type='hidden' name='tipo' value='person'>";
    echo "<input type='hidden' name='estado' value='atualizar'>";
    echo "<input type='submit' value='Guardar alterações'>";
    echo "</form>";
    echo "<br><a href='../gestao-de-registos/'>Cancelar</a>";
}

//Formulário edição de valores
function form_editar_valores($conn, $item_id, $item_name, $valores_atuais, $value_ids) {
    echo "<h3>Editar valores - " . htmlspecialchars($item_name, ENT_QUOTES, 'UTF-8') . "</h3>";
    echo "<form method='POST' action='?'>";

    $query_sub = "SELECT s.*, u.name AS uname 
                  FROM subitem s 
                  LEFT JOIN unit_type u ON s.unit_type_id = u.id 
                  WHERE s.item_id = $item_id AND s.state = 'active' 
                  ORDER BY s.form_field_order";
    $result_sub = mysqli_query($conn, $query_sub);

    if (!$result_sub) {
        echo "<p style='color:red;'>Erro ao carregar subitens: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
        echo "</form><br><a href='../gestao-de-registos/'>Cancelar</a>";
        return;
    }

    while ($sub = mysqli_fetch_assoc($result_sub)) {
        $sub_id = (int)$sub['id'];
        $fname = htmlspecialchars($sub['form_field_name'], ENT_QUOTES, 'UTF-8');
        $unit = $sub['uname'] ? " (" . htmlspecialchars($sub['uname'], ENT_QUOTES, 'UTF-8') . ")" : "";
        $asterisco = $sub['mandatory'] ? " *" : "";

        //valores guardados na BD para este subitem
        $vals = $valores_atuais[$sub_id] ?? [];
        $val_unico = $vals[0] ?? '';

        echo "<p>" . htmlspecialchars($sub['name'], ENT_QUOTES, 'UTF-8') . "$unit$asterisco:<br>";

        switch ($sub['value_type']) {
            case 'text':
                if ($sub['form_field_type'] === 'textbox' || $sub['form_field_type'] === 'text box') {
                    echo "<textarea name='$fname'>" . htmlspecialchars($val_unico, ENT_QUOTES, 'UTF-8') . "</textarea>";
                } else {
                    echo "<input type='text' name='$fname' value='" . htmlspecialchars($val_unico, ENT_QUOTES, 'UTF-8') . "'>";
                }
                break;
            case 'bool':
                $chk1 = ($val_unico === '1') ? 'checked' : '';
                $chk0 = ($val_unico === '0') ? 'checked' : '';
                echo "<input type='radio' name='$fname' value='1' $chk1> Sim ";
                echo "<input type='radio' name='$fname' value='0' $chk0> Não";
                break;
            case 'int':
            case 'double':
                echo "<input type='text' name='$fname' value='" . htmlspecialchars($val_unico, ENT_QUOTES, 'UTF-8') . "'>";
                break;
            case 'enum':
                $r_enum = mysqli_query($conn, "SELECT value FROM allowed_value WHERE subitem_id = $sub_id AND state = 'active'");
                if (!$r_enum) {
                    echo "<span style='color:red;'>Erro ao carregar opções: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</span>";
                } elseif ($sub['form_field_type'] === 'selectbox') {
                    echo "<select name='$fname'><option value=''>---</option>";
                    while ($v = mysqli_fetch_assoc($r_enum)) {
                        $sel = ($v['value'] === $val_unico) ? 'selected' : '';
                        $v_esc = htmlspecialchars($v['value'], ENT_QUOTES, 'UTF-8');
                        echo "<option value='$v_esc' $sel>$v_esc</option>";
                    }
                    echo "</select>";
                } elseif ($sub['form_field_type'] === 'checkbox') {
                    while ($v = mysqli_fetch_assoc($r_enum)) {
                        $chk = in_array($v['value'], $vals) ? 'checked' : '';
                        $v_esc = htmlspecialchars($v['value'], ENT_QUOTES, 'UTF-8');
                        echo "<input type='checkbox' name='{$fname}[]' value='$v_esc' $chk> $v_esc ";
                    }
                } else {
                    while ($v = mysqli_fetch_assoc($r_enum)) {
                        $chk = ($v['value'] === $val_unico) ? 'checked' : '';
                        $v_esc = htmlspecialchars($v['value'], ENT_QUOTES, 'UTF-8');
                        echo "<input type='radio' name='$fname' value='$v_esc' $chk> $v_esc ";
                    }
                }
                break;
        }
        echo "</p>";
    }

    //passar IDs originais da tabela
    foreach ($value_ids as $idx => $vid) {
        $num = $idx + 1;
        echo "<input type='hidden' name='value$num' value='$vid'>";
    }
    echo "<input type='hidden' name='item_id' value='$item_id'>";
    echo "<input type='hidden' name='tipo' value='valores'>";
    echo "<input type='hidden' name='estado' value='atualizar'>";
    echo "<input type='submit' value='Guardar alterações'>";
    echo "</form>";
    echo "<br><a href='../gestao-de-registos/'>Cancelar</a>";
}

//======================
//GESTAO DE REGISTOS FIM
//======================

//======================
//GESTAO DE ITENS INICIO
//======================

// Formulário edição de item
function form_editar_item($conn, $dados) {
    $id = (int)$dados['id'];
    $nome = htmlspecialchars($dados['name'] ?? '', ENT_QUOTES, 'UTF-8');
    $tipo_atual = (int)($dados['item_type_id'] ?? 0);

    echo "<h3>Gestão de itens - edição</h3>";
    echo "<form method='POST' action='?'>";

    echo "Nome: <input type='text' name='nome' maxlength='30' value='$nome'><br><br>";

    echo "Tipo:<br>";
    $tipos = mysqli_query($conn, "SELECT id, name FROM item_type ORDER BY id");
    if (!$tipos) {
        echo "<p style='color:red;'>Erro ao carregar tipos: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
    } else {
        while ($t = mysqli_fetch_assoc($tipos)) {
            $checked = ((int)$t['id'] === $tipo_atual) ? "checked" : "";
            echo "<input type='radio' name='item_type_id' value='{$t['id']}' $checked> " . htmlspecialchars($t['name'], ENT_QUOTES, 'UTF-8') . "<br>";
        }
    }

    echo "<input type='hidden' name='id' value='$id'>";
    echo "<input type='hidden' name='tipo' value='item'>";
    echo "<input type='hidden' name='estado' value='atualizar'>";
    echo "<br><input type='submit' value='Guardar alterações'>";
    echo "</form>";
    echo "<br><a href='../gestao-de-itens/'>Cancelar</a>";
}

//===================
//GESTAO DE ITENS FIM
//===================

//=========================
//GESTAO DE UNIDADES INICIO
//=========================

// Formulário edição de unidade
function form_editar_unidade($conn, $dados) {
    $id = (int)$dados['id'];
    $nome = htmlspecialchars($dados['name'] ?? '', ENT_QUOTES, 'UTF-8');

    echo "<h3>Gestão de unidades - edição</h3>";
    echo "<form method='POST' action='?'>";
    echo "<label>Nome: </label><input type='text' name='unit_name' maxlength='45' value='$nome'><br><br>";
    echo "<input type='hidden' name='id' value='$id'>";
    echo "<input type='hidden' name='tipo' value='unidade'>";
    echo "<input type='hidden' name='estado' value='atualizar'>";
    echo "<input type='submit' value='Guardar alterações'>";
    echo "</form>";
    echo "<br><a href='../gestao-de-unidades/'>Cancelar</a>";
}

//======================
//GESTAO DE UNIDADES FIM
//======================

//=========================
//GESTAO DE SUBITENS INICIO
//=========================

function form_editar_subitem($conn, $dados) {
    $id          = (int)$dados['id'];
    $nome        = htmlspecialchars($dados['name'] ?? '', ENT_QUOTES, 'UTF-8');
    $valor_atual = (string)($dados['value_type'] ?? '');
    $item_atual  = (int)($dados['item_id'] ?? 0);
    $campo_atual = (string)($dados['form_field_type'] ?? '');
    $ordem       = htmlspecialchars((string)($dados['form_field_order'] ?? ''), ENT_QUOTES, 'UTF-8');
    $tamanho     = htmlspecialchars((string)($dados['form_field_size'] ?? ''), ENT_QUOTES, 'UTF-8');
    $unid_atual  = (string)($dados['unit_type_id'] ?? '');
    $obrig_atual = (string)($dados['mandatory'] ?? '0');

    $tiposValor = get_enum_values($conn, 'subitem', 'value_type');
    $tiposCampo = get_enum_values($conn, 'subitem', 'form_field_type');

    echo "<h3>Gestão de subitens - edição</h3>";
    echo "<form method='POST' action='?'>";

    echo "Subitem: <input type='text' name='nome' value='$nome'><br><br>";

    echo "Tipo de valor:<br>";
    foreach ($tiposValor as $v) {
        $v_esc = htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
        $chk = ($v === $valor_atual) ? "checked" : "";
        echo "<input type='radio' name='value_type' value='$v_esc' $chk> $v_esc<br>";
    }

    echo "<br>Item: <select name='item'>";
    $res_itens = mysqli_query($conn, "SELECT id, name FROM item ORDER BY name");
    if (!$res_itens) {
        echo "</select><p style='color:red;'>Erro ao carregar itens: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
    } else {
        while ($it = mysqli_fetch_assoc($res_itens)) {
            $sel = ((int)$it['id'] === $item_atual) ? "selected" : "";
            echo "<option value='{$it['id']}' $sel>" . htmlspecialchars($it['name'], ENT_QUOTES, 'UTF-8') . "</option>";
        }
        echo "</select><br><br>";
    }

    echo "Tipo do campo do formulário:<br>";
    foreach ($tiposCampo as $c) {
        $c_esc = htmlspecialchars($c, ENT_QUOTES, 'UTF-8');
        $chk = ($c === $campo_atual) ? "checked" : "";
        echo "<input type='radio' name='form_field_type' value='$c_esc' $chk> $c_esc<br>";
    }

    echo "<br>Ordem do campo no formulário: <input type='text' name='ordem' value='$ordem'><br><br>";
    echo "Tamanho do campo no formulário (obrigatório para text e textbox): <input type='text' name='tamanho' value='$tamanho'><br><br>";

    echo "Tipo de unidade: <select name='unidade'><option value=''></option>";
    $res_unid = mysqli_query($conn, "SELECT id, name FROM unit_type ORDER BY name");
    if (!$res_unid) {
        echo "</select><p style='color:red;'>Erro ao carregar unidades: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
    } else {
        while ($u = mysqli_fetch_assoc($res_unid)) {
            $sel = ((string)$u['id'] === $unid_atual) ? "selected" : "";
            echo "<option value='{$u['id']}' $sel>" . htmlspecialchars($u['name'], ENT_QUOTES, 'UTF-8') . "</option>";
        }
        echo "</select><br><br>";
    }

    $chk1 = ($obrig_atual === '1') ? "checked" : "";
    $chk0 = ($obrig_atual === '0') ? "checked" : "";
    echo "Obrigatório:<br>";
    echo "<input type='radio' name='obrigatorio' value='1' $chk1> sim<br>";
    echo "<input type='radio' name='obrigatorio' value='0' $chk0> não<br>";

    echo "<input type='hidden' name='id' value='$id'>";
    echo "<input type='hidden' name='tipo' value='subitem'>";
    echo "<input type='hidden' name='estado' value='atualizar'>";
    echo "<br><input type='submit' value='Guardar alterações'>";
    echo "</form>";
    echo "<br><a href='../gestao-de-subitens/'>Cancelar</a>";
}

//======================
//GESTAO DE SUBITENS FIM
//======================

//===================================
//GESTAO DE VALORES PERMITIDOS INICIO
//===================================

function form_editar_valor_permitido($conn, $dados) {
    global $clientsideval;
    $id    = (int)$dados['id'];
    $valor = htmlspecialchars($dados['value'] ?? '', ENT_QUOTES, 'UTF-8');
    $max   = !empty($clientsideval) ? " maxlength='128'" : "";

    echo "<h3>Gestão de valores permitidos - edição</h3>";
    echo "<form method='POST' action='?'>";
    echo "<label>Valor: </label><input type='text' name='allowed_value' maxlength='128' value='$valor'><br><br>";
    echo "<input type='hidden' name='id' value='$id'>";
    echo "<input type='hidden' name='tipo' value='valor_permitido'>";
    echo "<input type='hidden' name='estado' value='atualizar'>";
    echo "<input type='submit' value='Guardar alterações'>";
    echo "</form>";
    echo "<br><a href='../gestao-de-valores-permitidos/'>Cancelar</a>";
}

//================================
//GESTAO DE VALORES PERMITIDOS FIM
//================================

//------------------
// Código Joao Cabral FIM
//------------------
?>