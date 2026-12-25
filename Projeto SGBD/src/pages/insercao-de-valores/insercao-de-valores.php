<?php
echo '<link rel="stylesheet" href="/css/students/student-JoaoCabral.css">';
if (!empty($clientsideval)) {
    echo '<script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>';
    echo '<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.21.0/dist/jquery.validate.min.js" defer></script>';
    echo '<script src="/javascript/students/student-JoaoCabral.js" defer></script>';
}
//---------------------
// Código JOAO CABRAL INICIO
//---------------------
$estado = $_POST['estado'] ?? $_GET['estado'] ?? '';

if ($estado === '') {
    echo "<h3>Inserção de valores - criança - procurar</h3>";
    echo "<p>Introduza um dos nomes da criança a encontrar e/ou a data de nascimento dela</p>";
    echo "<form method='POST' action='?'>";
    echo "Nome: <input type='text' name='child_name'><br><br>";
    echo "Data de nascimento: <input type='text' name='birth_date' placeholder='AAAA-MM-DD'><br><br>";
    echo "<input type='hidden' name='estado' value='escolher_crianca'>";
    echo "<input type='submit' value='Submeter'>";
    echo "</form>";
} 
elseif ($estado === 'escolher_crianca') {
    echo "<h3>Inserção de valores - criança - escolher</h3>";

    $nome = trim($_POST['child_name'] ?? $_GET['child_name'] ?? '');
    $data = trim($_POST['birth_date'] ?? $_GET['birth_date'] ?? '');

    $_SESSION['pesquisa_child_name'] = $nome;
    $_SESSION['pesquisa_birth_date'] = $data;

    $query = "SELECT id, name, birth_date FROM person WHERE tutor_id IS NOT NULL";
    if ($nome !== '') $query .= " AND name LIKE '%" . mysqli_real_escape_string($conn, $nome) . "%'";
    if ($data !== '') $query .= " AND birth_date = '" . mysqli_real_escape_string($conn, $data) . "'";
    $query .= " ORDER BY name ASC";

    $result = mysqli_query($conn, $query);
    if (!$result) {
        echo "<p style='color:red;'>Erro ao procurar crianças: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
    } elseif (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<a href='?estado=escolher_item&crianca=" . (int)$row['id'] . "'>[" . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . "]</a> (" . htmlspecialchars($row['birth_date'], ENT_QUOTES, 'UTF-8') . ")<br>";
        }
    } else {
        echo "Nenhuma criança encontrada.<br>";
    }
    echo "<br><a href='?'>Voltar ao estado anterior</a>";
} 
elseif ($estado === 'escolher_item') {
    echo "<h3>Inserção de valores - escolher item</h3>";

    if (isset($_REQUEST['crianca'])) {
        $_SESSION['child_id'] = (int)$_REQUEST['crianca'];
    }

    $query = "SELECT DISTINCT t.id AS tid, t.name AS tname, i.id, i.name AS iname 
              FROM item_type t, item i, subitem s 
              WHERE t.id = i.item_type_id 
              AND i.id = s.item_id 
              AND i.state = 'active' 
              AND s.state = 'active'
              ORDER BY t.id, i.name";

    $result = mysqli_query($conn, $query);
    if (!$result) {
        echo "<p style='color:red;'>Erro ao carregar itens: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
    } elseif (mysqli_num_rows($result) > 0) {
        $current_type = '';
        echo "<ul>";
        while ($row = mysqli_fetch_assoc($result)) {
            if ($current_type !== $row['tname']) {
                if ($current_type !== '') {
                    echo "</ul></li>";
                }
                echo "<li>" . htmlspecialchars($row['tname'], ENT_QUOTES, 'UTF-8') . "<ul>";
                $current_type = $row['tname'];
            }
            echo "<li><a href='?estado=introducao&item=" . (int)$row['id'] . "'>[" . htmlspecialchars($row['iname'], ENT_QUOTES, 'UTF-8') . "]</a></li>";
        }
        echo "</ul></li></ul>";
    }

    $voltar_url = "?estado=escolher_crianca&child_name=" . urlencode($_SESSION['pesquisa_child_name'] ?? '') . "&birth_date=" . urlencode($_SESSION['pesquisa_birth_date'] ?? '');
    echo "<a href='" . htmlspecialchars($voltar_url, ENT_QUOTES, 'UTF-8') . "'>Voltar ao estado anterior</a>";
}
elseif ($estado === 'introducao') {
    $item_id = (int)($_REQUEST['item'] ?? 0);

    $r_item = mysqli_query($conn, "SELECT name, item_type_id FROM item WHERE id = $item_id");
    if (!$r_item) {
        echo "<p style='color:red;'>Erro ao carregar item: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
        return;
    }
    $item_data = mysqli_fetch_assoc($r_item);
    if (!$item_data) {
        echo "<p style='color:red;'>Item não encontrado.</p>";
        return;
    }

    $_SESSION['item_id'] = $item_id;
    $_SESSION['item_name'] = $item_data['name'];
    $_SESSION['item_type_id'] = (int)$item_data['item_type_id'];

    echo "<h3>Inserção de valores - " . htmlspecialchars($_SESSION['item_name'], ENT_QUOTES, 'UTF-8') . "</h3>";
    echo "<form method='POST' name='item_type_{$_SESSION['item_type_id']}_item_{$item_id}' action='?estado=validar&item=$item_id'>";

    $query_sub = "SELECT s.*, u.name AS uname 
                  FROM subitem s 
                  LEFT JOIN unit_type u ON s.unit_type_id = u.id 
                  WHERE s.item_id = $item_id AND s.state = 'active' 
                  ORDER BY s.form_field_order";
    $result_sub = mysqli_query($conn, $query_sub);
    if (!$result_sub) {
        echo "<p style='color:red;'>Erro ao carregar subitens: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
        echo "</form>";
        return;
    }

    while ($sub = mysqli_fetch_assoc($result_sub)) {
        $fname = htmlspecialchars($sub['form_field_name'], ENT_QUOTES, 'UTF-8');
        $unit = $sub['uname'] ? " (" . htmlspecialchars($sub['uname'], ENT_QUOTES, 'UTF-8') . ")" : "";
        $asterisco = $sub['mandatory'] ? " *" : "";
        $size_raw = trim((string)($sub['form_field_size'] ?? ''));

        echo "<p>" . htmlspecialchars($sub['name'], ENT_QUOTES, 'UTF-8') . "$unit$asterisco:<br>";

        switch ($sub['value_type']) {
            case 'text':
                if ($sub['form_field_type'] === 'textbox' || $sub['form_field_type'] === 'text box') {
                    $attrs = '';
                    if ($size_raw !== '' && strpos($size_raw, 'x') !== false) {
                        $dim = explode('x', $size_raw);
                        if (count($dim) === 2 && ctype_digit($dim[0]) && ctype_digit($dim[1])) {
                            $attrs = " cols='{$dim[0]}' rows='{$dim[1]}'";
                        }
                    }
                    echo "<textarea name='$fname'$attrs></textarea>";
                } else {
                    $attrs = (ctype_digit($size_raw) && (int)$size_raw > 0) ? " size='$size_raw' maxlength='$size_raw'" : "";
                    echo "<input type='text' name='$fname'$attrs>";
                }
                break;
            case 'bool':
                echo "<input type='radio' name='$fname' value='1'> Sim <input type='radio' name='$fname' value='0'> Não";
                break;
            case 'int':
            case 'double':
                $attrs = (ctype_digit($size_raw) && (int)$size_raw > 0) ? " size='$size_raw' maxlength='$size_raw'" : "";
                echo "<input type='text' name='$fname'$attrs>";
                break;
            case 'enum':
                $r_enum = mysqli_query($conn, "SELECT value FROM allowed_value WHERE subitem_id = " . (int)$sub['id'] . " AND state = 'active'");
                if (!$r_enum) {
                    echo "<span style='color:red;'>Erro ao carregar opções: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</span>";
                } elseif ($sub['form_field_type'] === 'selectbox') {
                    echo "<select name='$fname'><option value=''>---</option>";
                    while ($v = mysqli_fetch_assoc($r_enum)) {
                        $v_esc = htmlspecialchars($v['value'], ENT_QUOTES, 'UTF-8');
                        echo "<option value='$v_esc'>$v_esc</option>";
                    }
                    echo "</select>";
                } elseif ($sub['form_field_type'] === 'checkbox') {
                    while ($v = mysqli_fetch_assoc($r_enum)) {
                        $v_esc = htmlspecialchars($v['value'], ENT_QUOTES, 'UTF-8');
                        echo "<input type='checkbox' name='{$fname}[]' value='$v_esc'> $v_esc ";
                    }
                } else {
                    while ($v = mysqli_fetch_assoc($r_enum)) {
                        $v_esc = htmlspecialchars($v['value'], ENT_QUOTES, 'UTF-8');
                        echo "<input type='radio' name='$fname' value='$v_esc'> $v_esc ";
                    }
                }
                break;
        }
        echo "</p>";
    }

    echo "<input type='hidden' name='estado' value='validar'>";
    echo "<input type='submit' value='Submeter'>";
    echo "</form>";
    echo "<br><a href='?estado=escolher_item&crianca=" . (int)($_SESSION['child_id'] ?? 0) . "'>Voltar ao estado anterior</a>";
} 
elseif ($estado === 'validar') {
    $item_id = (int)($_GET['item'] ?? $_SESSION['item_id'] ?? 0);
    echo "<h3>Inserção de valores - " . htmlspecialchars($_SESSION['item_name'] ?? '', ENT_QUOTES, 'UTF-8') . " - validar</h3>";

    $r_sub = mysqli_query($conn, "SELECT name, form_field_name, mandatory FROM subitem WHERE item_id = $item_id AND state = 'active'");
    if (!$r_sub) {
        echo "<p style='color:red;'>Erro ao validar subitens: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        return;
    }

    $erros = [];
    $dados_validos = [];

    while ($sub = mysqli_fetch_assoc($r_sub)) {
        $fname = $sub['form_field_name'];
        $val = $_POST[$fname] ?? '';

        if ($sub['mandatory'] && (empty($val) && $val !== '0')) {
            $erros[] = "O campo " . htmlspecialchars($sub['name'], ENT_QUOTES, 'UTF-8') . " é obrigatório.";
        } elseif (!empty($val) || $val === '0') {
            $dados_validos[$sub['name']] = is_array($val) ? implode(", ", $val) : $val;
        }
    }

    if ($erros) {
        foreach ($erros as $erro) echo "<p style='color:red;'>$erro</p>";
        echo "<a href='javascript:history.back()'>Voltar atrás</a>";
    } else {
        echo "<p>Estamos prestes a inserir os dados abaixo na base de dados. Confirma que os dados estão corretos e pretende submeter os mesmos?</p><ul>";
        foreach ($dados_validos as $n => $v) echo "<li><strong>" . htmlspecialchars($n, ENT_QUOTES, 'UTF-8') . ":</strong> " . htmlspecialchars($v, ENT_QUOTES, 'UTF-8') . "</li>";
        echo "</ul>";

        echo "<form method='POST' action='?estado=inserir&item=$item_id'>";
        foreach ($_POST as $key => $val) {
            if ($key === 'estado' || $key === 'item') continue;
            $key_esc = htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
            if (is_array($val)) {
                foreach ($val as $arr_val) echo "<input type='hidden' name='{$key_esc}[]' value='" . htmlspecialchars($arr_val, ENT_QUOTES, 'UTF-8') . "'>";
            } else {
                echo "<input type='hidden' name='$key_esc' value='" . htmlspecialchars($val, ENT_QUOTES, 'UTF-8') . "'>";
            }
        }
        echo "<input type='hidden' name='estado' value='inserir'>";
        echo "<input type='submit' value='Submeter'>";
        echo "</form>";
        echo "<br><a href='javascript:history.back()'>Voltar atrás</a>";
    }
} 
elseif ($estado === 'inserir') {
    $child_id = (int)($_SESSION['child_id'] ?? 0);
    $data_atual = date("Y-m-d");
    $hora_atual = date("H:i:s");

    echo "<h3>Inserção de valores - " . htmlspecialchars($_SESSION['item_name'] ?? '', ENT_QUOTES, 'UTF-8') . " - inserção</h3>";

    mysqli_begin_transaction($conn);
    $ok = true;
    $erro_sql = '';

    try {
        foreach ($_POST as $fname => $val) {
            if ($fname === 'estado' || $fname === 'item' || $val === '') continue;

            // Extrair o ID do subitem diretamente do form_field_name (formato: xxx-id-nome)
            $partes = explode('-', $fname);
            if (!isset($partes[1]) || !ctype_digit($partes[1])) continue;
            $sub_id = (int)$partes[1];

            $valores = is_array($val) ? $val : [$val];
            foreach ($valores as $v) {
                if ($v === '') continue;
                $v_safe = mysqli_real_escape_string($conn, $v);
                $sql_ins = "INSERT INTO `value` (person_id, subitem_id, `value`, `date`, `time`) VALUES ($child_id, $sub_id, '$v_safe', '$data_atual', '$hora_atual')";
                if (!mysqli_query($conn, $sql_ins)) {
                    $ok = false;
                    $erro_sql = mysqli_error($conn);
                    break 2;
                }
            }
        }

        if ($ok) {
            mysqli_commit($conn);
            echo "<p>Inseriu o(s) valor(es) com sucesso.</p>";
            echo "<p>Clique em <a href='?'>Voltar</a> para voltar ao início da inserção de valores ou em <a href='?estado=escolher_item&crianca=$child_id'>Escolher item</a> se quiser continuar a inserir valores associados a esta criança.</p>";
        } else {
            mysqli_rollback($conn);
            echo "<p style='color:red;'>Erro ao inserir valores: " . htmlspecialchars($erro_sql, ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        }
    } catch (mysqli_sql_exception $e) {
        mysqli_rollback($conn);
        echo "<p style='color:red;'>Erro ao inserir valores: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<a href='javascript:history.back()'>Voltar atrás</a>";
    }
}

//------------------
// Código Joao Cabral FIM
//------------------
?>