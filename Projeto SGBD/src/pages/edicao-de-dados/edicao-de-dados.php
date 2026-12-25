<?php
echo '<link rel="stylesheet" href="/css/students/student-JoaoCabral.css">';
if (!empty($clientsideval)) {
    echo '<script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>';
    echo '<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.21.0/dist/jquery.validate.min.js" defer></script>';
    echo '<script src="/javascript/students/student-JoaoCabral.js" defer></script>';
}
//---------------------
// Código Joao Cabral INICIO
//---------------------
require_once __DIR__ . '/../../config/common.php';
require_once __DIR__ . '/edicao-de-dados_aux.php';

function normalizar_ascii($str) {
    $mapa = [
        'á'=>'a','à'=>'a','ã'=>'a','â'=>'a','ä'=>'a','Á'=>'A','À'=>'A','Ã'=>'A','Â'=>'A','Ä'=>'A',
        'é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','É'=>'E','È'=>'E','Ê'=>'E','Ë'=>'E',
        'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i','Í'=>'I','Ì'=>'I','Î'=>'I','Ï'=>'I',
        'ó'=>'o','ò'=>'o','õ'=>'o','ô'=>'o','ö'=>'o','Ó'=>'O','Ò'=>'O','Õ'=>'O','Ô'=>'O','Ö'=>'O',
        'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u','Ú'=>'U','Ù'=>'U','Û'=>'U','Ü'=>'U',
        'ç'=>'c','Ç'=>'C'
    ];
    $str = strtr($str, $mapa);
    $res = '';
    for ($i = 0; $i < strlen($str); $i++) {
        $ch = $str[$i];
        if (ctype_alnum($ch) || $ch === '_') $res .= $ch;
        elseif ($ch === ' ') $res .= '_';
    }
    return $res;
}

$estado = $_POST['estado'] ?? $_GET['estado'] ?? '';
$tipo = $_POST['tipo'] ?? $_GET['tipo'] ?? '';

// Função auxiliar para recolher value1, value2, ... do GET ou POST
$value_ids = [];
foreach ($_REQUEST as $k => $v) {
    if (strpos($k, 'value') === 0 && is_numeric($v)) {
        $value_ids[] = (int)$v;
    }
}

if ($estado === 'editar') {
    if ($tipo === 'person') {
        $id = (int)($_GET['id'] ?? 0);
        $res = mysqli_query($conn, "SELECT * FROM person WHERE id = $id");
        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar registo: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } elseif ($dados = mysqli_fetch_assoc($res)) {
            form_editar_person($conn, $dados);
        } else {
            echo "<p>Registo não encontrado.</p>";
            echo "<p><a href='../gestao-de-registos/'>Voltar</a></p>";
        }

    } elseif ($tipo === 'item') {
        $id = (int)($_GET['id'] ?? 0);
        $res = mysqli_query($conn, "SELECT * FROM item WHERE id = $id");
        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar item: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } elseif ($dados = mysqli_fetch_assoc($res)) {
            form_editar_item($conn, $dados);
        } else {
            echo "<p>Item não encontrado.</p>";
            echo "<p><a href='../gestao-de-itens/'>Voltar</a></p>";
        }

    } elseif ($tipo === 'unidade') {
        $id = (int)($_GET['id'] ?? 0);
        $res = mysqli_query($conn, "SELECT * FROM unit_type WHERE id = $id");
        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar unidade: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } elseif ($dados = mysqli_fetch_assoc($res)) {
            form_editar_unidade($conn, $dados);
        } else {
            echo "<p>Unidade não encontrada.</p>";
            echo "<p><a href='../gestao-de-unidades/'>Voltar</a></p>";
        }

    } elseif ($tipo === 'subitem') {
        $id = (int)($_GET['id'] ?? 0);
        $res = mysqli_query($conn, "SELECT * FROM subitem WHERE id = $id");
        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar subitem: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } elseif ($dados = mysqli_fetch_assoc($res)) {
            form_editar_subitem($conn, $dados);
        } else {
            echo "<p>Subitem não encontrado.</p>";
            echo "<p><a href='../gestao-de-subitens/'>Voltar</a></p>";
        }
        
    } elseif ($tipo === 'valor_permitido') {
        $id = (int)($_GET['id'] ?? 0);
        $res = mysqli_query($conn, "SELECT * FROM allowed_value WHERE id = $id");
        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar valor permitido: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } elseif ($dados = mysqli_fetch_assoc($res)) {
            form_editar_valor_permitido($conn, $dados);
        } else {
            echo "<p>Valor permitido não encontrado.</p>";
            echo "<p><a href='../gestao-de-valores-permitidos/'>Voltar</a></p>";
        }

    } elseif (!empty($value_ids)) {
        $ids_str = implode(',', $value_ids);
        $query = "SELECT v.id, v.subitem_id, v.value, s.item_id, i.name AS item_name
                  FROM `value` v, subitem s, item i
                  WHERE v.subitem_id = s.id AND s.item_id = i.id
                  AND v.id IN ($ids_str)";
        $res = mysqli_query($conn, $query);

        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar valores: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } else {
            $valores_atuais = [];
            $item_id = 0;
            $item_name = '';
            while ($row = mysqli_fetch_assoc($res)) {
                $item_id = (int)$row['item_id'];
                $item_name = $row['item_name'];
                $valores_atuais[$row['subitem_id']][] = $row['value'];
            }

            if ($item_id > 0) {
                form_editar_valores($conn, $item_id, $item_name, $valores_atuais, $value_ids);
            } else {
                echo "<p>Valores não encontrados.</p>";
                echo "<p><a href='../gestao-de-registos/'>Voltar</a></p>";
            }
        }
    }
    return;
}

if ($estado === 'atualizar') {
    if ($tipo === 'person') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['person_name'] ?? '');
        $birth_date = trim($_POST['birth_date'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $tutor_id = $_POST['tutor_id'] ?? '';

        $erros = [];
        if ($name === '') $erros[] = "O campo Nome completo é obrigatório.";
        if ($birth_date === '') {
            $erros[] = "O campo Data de nascimento é obrigatório.";
        } else {
            $d = DateTime::createFromFormat('Y-m-d', $birth_date);
            if (!$d || $d->format('Y-m-d') !== $birth_date) {
                $erros[] = "A Data de nascimento deve estar no formato AAAA-MM-DD e ser válida.";
            }
        }
        if ($email === '') {
            $erros[] = "O campo E-mail é obrigatório.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = "O E-mail não é válido.";
        }

        $phone_digits = '';
        if ($phone === '') {
            $erros[] = "O campo Telefone é obrigatório.";
        } else {
            $phone_clean = str_replace(' ', '', $phone);
            $phone_digits = (strpos($phone_clean, '+351') === 0) ? substr($phone_clean, 4) : $phone_clean;
            if (mb_strlen($phone_digits, 'UTF-8') !== 9 || !ctype_digit($phone_digits)) {
                $erros[] = "O campo Telefone deve conter exatamente 9 dígitos (com ou sem +351).";
            }
        }

        if (!empty($erros)) {
            foreach ($erros as $erro) echo "<p style='color:red;'>" . htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
            return;
        }

        $name_s = mysqli_real_escape_string($conn, $name);
        $birth_s = mysqli_real_escape_string($conn, $birth_date);
        $email_s = mysqli_real_escape_string($conn, $email);
        $phone_s = mysqli_real_escape_string($conn, $phone_digits);
        $tutor_val = ($tutor_id !== '') ? (int)$tutor_id : "NULL";

        $q_upd = "UPDATE person 
                  SET name = '$name_s', birth_date = '$birth_s', email = '$email_s', phone = '+351$phone_s', tutor_id = $tutor_val 
                  WHERE id = $id";

        if (mysqli_query($conn, $q_upd)) {
            echo "<p>Registo atualizado com sucesso.</p>";
            echo "<p><a href='../gestao-de-registos/'>Continuar</a></p>";
        } else {
            echo "<p style='color:red;'>Erro ao atualizar: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        }

    } elseif ($tipo === 'valores' && !empty($value_ids)) {
        $item_id = (int)($_POST['item_id'] ?? 0);
        $ids_str = implode(',', $value_ids);

        // person_id, date e time originais para manter a mesma instância
        $res_info = mysqli_query($conn, "SELECT person_id, `date`, `time` FROM `value` WHERE id IN ($ids_str) LIMIT 1");
        if (!$res_info) {
            echo "<p style='color:red;'>Erro ao consultar valores: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
            return;
        }
        $info = mysqli_fetch_assoc($res_info);
        if (!$info) {
            echo "<p style='color:red;'>Registo de valores não encontrado.</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
            return;
        }

        $person_id = (int)$info['person_id'];
        $orig_date = $info['date'];
        $orig_time = $info['time'];

        // validar campos
        $r_sub = mysqli_query($conn, "SELECT id, name, form_field_name, mandatory FROM subitem WHERE item_id = $item_id AND state = 'active'");
        if (!$r_sub) {
            echo "<p style='color:red;'>Erro ao consultar subitens: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
            return;
        }

        $erros = [];
        $subitems = [];
        while ($s = mysqli_fetch_assoc($r_sub)) {
            $subitems[] = $s;
            $val = $_POST[$s['form_field_name']] ?? '';
            if ($s['mandatory'] && (empty($val) && $val !== '0')) {
                $erros[] = "O campo " . htmlspecialchars($s['name'], ENT_QUOTES, 'UTF-8') . " é obrigatório.";
            }
        }

        if (!empty($erros)) {
            foreach ($erros as $erro) echo "<p style='color:red;'>$erro</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
            return;
        }

        // substituir valores antigos pelos novos
        mysqli_begin_transaction($conn);
        $erro_sql = '';
        $ok = mysqli_query($conn, "DELETE FROM `value` WHERE id IN ($ids_str)");
        if (!$ok) {
            $erro_sql = mysqli_error($conn);
        }

        if ($ok) {
            foreach ($subitems as $s) {
                $fname = $s['form_field_name'];
                $val = $_POST[$fname] ?? '';
                if ($val === '' || (is_array($val) && empty($val))) continue;

                $valores = is_array($val) ? $val : [$val];
                foreach ($valores as $v) {
                    $v_s = mysqli_real_escape_string($conn, $v);
                    $q_ins = "INSERT INTO `value` (person_id, subitem_id, `value`, `date`, `time`) 
                              VALUES ($person_id, {$s['id']}, '$v_s', '$orig_date', '$orig_time')";
                    if (!mysqli_query($conn, $q_ins)) {
                        $erro_sql = mysqli_error($conn);
                        $ok = false;
                        break 2;
                    }
                }
            }
        }

        if ($ok) {
            mysqli_commit($conn);
            echo "<p>Valores atualizados com sucesso.</p>";
            echo "<p><a href='../gestao-de-registos/'>Continuar</a></p>";
        } else {
            mysqli_rollback($conn);
            echo "<p style='color:red;'>Erro ao atualizar valores: " . htmlspecialchars($erro_sql, ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        }

    } elseif ($tipo === 'item') {
        $id = (int)($_POST['id'] ?? 0);
        $nome = trim($_POST['nome'] ?? '');
        $item_type_id = $_POST['item_type_id'] ?? '';

        $erros = [];
        if ($nome === '') {
            $erros[] = "O campo Nome é obrigatório.";
        } elseif (mb_strlen($nome, 'UTF-8') > 30) {
            $erros[] = "O campo Nome não pode exceder 30 caracteres.";
        }
        if ($item_type_id === '' || !ctype_digit($item_type_id)) {
            $erros[] = "O campo Tipo é obrigatório.";
        } else {
            $t_id = (int)$item_type_id;
            $res_tipo = mysqli_query($conn, "SELECT id FROM item_type WHERE id = $t_id");
            if (!$res_tipo) {
                $erros[] = "Erro ao validar tipo: " . mysqli_error($conn);
            } elseif (mysqli_num_rows($res_tipo) == 0) {
                $erros[] = "O Tipo escolhido é inválido.";
            }
        }

        if (!empty($erros)) {
            foreach ($erros as $erro) echo "<p style='color:red;'>" . htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
            return;
        }

        $nome_s = mysqli_real_escape_string($conn, $nome);
        $t_id = (int)$item_type_id;

        $q_upd = "UPDATE item 
                  SET name = '$nome_s', item_type_id = $t_id 
                  WHERE id = $id";

        if (mysqli_query($conn, $q_upd)) {
            echo "<p>Item atualizado com sucesso.</p>";
            echo "<p><a href='../gestao-de-itens/'>Continuar</a></p>";
        } else {
            echo "<p style='color:red;'>Erro ao atualizar item: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        }

    } elseif ($tipo === 'unidade') {
        $id = (int)($_POST['id'] ?? 0);
        $nome = trim($_POST['unit_name'] ?? '');

        $erros = [];
        if ($nome === '') {
            $erros[] = "O campo Nome é obrigatório.";
        } elseif (mb_strlen($nome, 'UTF-8') > 45) {
            $erros[] = "O Nome não pode ter mais de 45 caracteres.";
        } else {
            $nome_chk = mysqli_real_escape_string($conn, $nome);
            $res_rep = mysqli_query($conn, "SELECT id FROM unit_type WHERE name = '$nome_chk' AND id != $id");
            if (!$res_rep) {
                $erros[] = "Erro ao verificar duplicados: " . mysqli_error($conn);
            } elseif (mysqli_num_rows($res_rep) > 0) {
                $erros[] = "Já existe uma unidade com o nome $nome.";
            }
        }

        if (!empty($erros)) {
            foreach ($erros as $erro) echo "<p style='color:red;'>" . htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
            return;
        }

        $nome_s = mysqli_real_escape_string($conn, $nome);
        $q_upd = "UPDATE unit_type SET name = '$nome_s' WHERE id = $id";

        if (mysqli_query($conn, $q_upd)) {
            echo "<p>Unidade atualizada com sucesso.</p>";
            echo "<p><a href='../gestao-de-unidades/'>Continuar</a></p>";
        } else {
            echo "<p style='color:red;'>Erro ao atualizar unidade: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        }

    } elseif ($tipo === 'subitem') {
        $id          = (int)($_POST['id'] ?? 0);
        $nome        = trim($_POST['nome'] ?? '');
        $valor       = $_POST['value_type'] ?? '';
        $item        = $_POST['item'] ?? '';
        $campo       = $_POST['form_field_type'] ?? '';
        $ordem       = trim($_POST['ordem'] ?? '');
        $tamanho     = trim($_POST['tamanho'] ?? '');
        $unidade     = $_POST['unidade'] ?? '';
        $obrigatorio = $_POST['obrigatorio'] ?? '';

        $tiposValor = get_enum_values($conn, 'subitem', 'value_type');
        $tiposCampo = get_enum_values($conn, 'subitem', 'form_field_type');
        $erros = [];

        if ($nome === '') {
            $erros[] = "O Nome do subitem é obrigatório.";
        }
        if (!in_array($valor, $tiposValor, true)) {
            $erros[] = "O Tipo de valor é obrigatório e deve ser válido.";
        }

        $itemNome = '';
        if ($item === '' || !ctype_digit($item)) {
            $erros[] = "O Item é obrigatório e tem de ser válido.";
        } else {
            $res_i = mysqli_query($conn, "SELECT name FROM item WHERE id = " . (int)$item);
            if (!$res_i) {
                $erros[] = "Erro ao validar item: " . mysqli_error($conn);
            } elseif ($row_i = mysqli_fetch_assoc($res_i)) {
                $itemNome = $row_i['name'];
            } else {
                $erros[] = "O Item selecionado não existe.";
            }
        }

        if (!in_array($campo, $tiposCampo, true)) {
            $erros[] = "O Tipo do campo do formulário é obrigatório e deve ser válido.";
        }

        if ($ordem === '' || !ctype_digit($ordem) || (int)$ordem < 1) {
            $erros[] = "A Ordem do campo no formulário é obrigatória e tem de ser superior a 0.";
        }

        $is_textbox = in_array($campo, ['textbox', 'text box'], true);
        if ($tamanho === '' && ($campo === 'text' || $is_textbox)) {
            $erros[] = "O Tamanho do campo no formulário é obrigatório para text ou textbox.";
        } elseif ($tamanho !== '' && $is_textbox) {
            $dim = explode('x', $tamanho);
            if (count($dim) !== 2 || !ctype_digit($dim[0]) || !ctype_digit($dim[1]) || (int)$dim[0] < 1 || (int)$dim[1] < 1) {
                $erros[] = "Para textbox, o tamanho deve ter o formato aaxbb (colunas x linhas).";
            }
        } elseif ($tamanho !== '' && !$is_textbox && (!ctype_digit($tamanho) || (int)$tamanho < 1)) {
            $erros[] = "O Tamanho do campo no formulário tem de ser um número inteiro positivo.";
        }

        if ($unidade !== '') {
            if (!ctype_digit($unidade)) {
                $erros[] = "O Tipo de unidade selecionado é inválido.";
            } else {
                $res_u = mysqli_query($conn, "SELECT id FROM unit_type WHERE id = " . (int)$unidade);
                if (!$res_u) {
                    $erros[] = "Erro ao validar unidade: " . mysqli_error($conn);
                } elseif (mysqli_num_rows($res_u) == 0) {
                    $erros[] = "O Tipo de unidade selecionado não existe.";
                }
            }
        }

        if ($obrigatorio !== '0' && $obrigatorio !== '1') {
            $erros[] = "O campo Obrigatório é obrigatório.";
        }

        if (!empty($erros)) {
            foreach ($erros as $erro) echo "<p style='color:red;'>" . htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
            return;
        }

        $prefixo     = substr(normalizar_ascii($itemNome), 0, 3);
        $nomeCampo   = $prefixo . "-" . $id . "-" . normalizar_ascii($nome);
        $nome_s      = mysqli_real_escape_string($conn, $nome);
        $nomeCampo_s = mysqli_real_escape_string($conn, $nomeCampo);
        $valor_s     = mysqli_real_escape_string($conn, $valor);
        $campo_s     = mysqli_real_escape_string($conn, $campo);
        $item_id     = (int)$item;
        $ordem_int   = (int)$ordem;
        $obrig_int   = (int)$obrigatorio;
        $unidade_sql = ($unidade === '') ? "NULL" : (int)$unidade;
        $tamanho_sql = ($tamanho === '') ? "NULL" : "'" . mysqli_real_escape_string($conn, $tamanho) . "'";

        $q_upd = "UPDATE subitem
                  SET name = '$nome_s', item_id = $item_id, value_type = '$valor_s',
                      form_field_name = '$nomeCampo_s', form_field_type = '$campo_s',
                      unit_type_id = $unidade_sql, form_field_order = $ordem_int,
                      form_field_size = $tamanho_sql, mandatory = $obrig_int
                  WHERE id = $id";

        if (mysqli_query($conn, $q_upd)) {
            echo "<p>Subitem atualizado com sucesso.</p>";
            echo "<p><a href='../gestao-de-subitens/'>Continuar</a></p>";
        } else {
            echo "<p style='color:red;'>Erro ao atualizar subitem: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        }

    } elseif ($tipo === 'valor_permitido') {
        $id = (int)($_POST['id'] ?? 0);
        $valor = trim($_POST['allowed_value'] ?? '');

        $erros = [];
        if ($valor === '') {
            $erros[] = "O campo Valor é obrigatório.";
        } elseif (mb_strlen($valor, 'UTF-8') > 128) {
            $erros[] = "O Valor não pode ter mais de 128 caracteres.";
        } else {
            $res_cur = mysqli_query($conn, "SELECT subitem_id FROM allowed_value WHERE id = $id");
            if (!$res_cur) {
                $erros[] = "Erro ao consultar valor permitido: " . mysqli_error($conn);
            } elseif ($cur = mysqli_fetch_assoc($res_cur)) {
                $sub_id = (int)$cur['subitem_id'];
                $valor_chk = mysqli_real_escape_string($conn, $valor);
                $res_rep = mysqli_query($conn, "SELECT id FROM allowed_value WHERE subitem_id = $sub_id AND value = '$valor_chk' AND id != $id");
                if (!$res_rep) {
                    $erros[] = "Erro ao verificar duplicados: " . mysqli_error($conn);
                } elseif (mysqli_num_rows($res_rep) > 0) {
                    $erros[] = "Este subitem já tem o valor $valor.";
                }
            } else {
                $erros[] = "Valor permitido não encontrado.";
            }
        }

        if (!empty($erros)) {
            foreach ($erros as $erro) echo "<p style='color:red;'>" . htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
            return;
        }

        $valor_s = mysqli_real_escape_string($conn, $valor);
        $q_upd = "UPDATE allowed_value SET value = '$valor_s' WHERE id = $id";

        if (mysqli_query($conn, $q_upd)) {
            echo "<p>Valor permitido atualizado com sucesso.</p>";
            echo "<p><a href='../gestao-de-valores-permitidos/'>Continuar</a></p>";
        } else {
            echo "<p style='color:red;'>Erro ao atualizar valor permitido: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        }
    }
    return;
}

if ($estado === 'apagar') {
    if ($tipo === 'person') {
        $id = (int)($_GET['id'] ?? 0);
        $res = mysqli_query($conn, "SELECT name, tutor_id FROM person WHERE id = $id");
        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar pessoa: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } elseif ($row = mysqli_fetch_assoc($res)) {
            $extra = ($row['tutor_id'] === null) ? " e todas as crianças e registos associados" : " e todos os seus registos";
            echo "<h3>Apagar pessoa</h3>";
            echo "<p>Deseja realmente apagar <strong>" . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . "</strong>$extra?</p>";
            echo "<form method='POST' action='?'>";
            echo "<input type='hidden' name='id' value='$id'>";
            echo "<input type='hidden' name='tipo' value='person'>";
            echo "<input type='hidden' name='estado' value='executar_apagar'>";
            echo "<input type='submit' value='Apagar'>";
            echo "</form>";
            echo "<br><a href='../gestao-de-registos/'>Cancelar</a>";
        } else {
            echo "<p>Registo não encontrado.</p>";
            echo "<p><a href='../gestao-de-registos/'>Voltar</a></p>";
        }

    } elseif ($tipo === 'item') {
        $id = (int)($_GET['id'] ?? 0);
        $res = mysqli_query($conn, "SELECT name FROM item WHERE id = $id");
        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar item: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } elseif ($row = mysqli_fetch_assoc($res)) {
            echo "<h3>Apagar item</h3>";
            echo "<p>Deseja realmente apagar o item <strong>" . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . "</strong> e todos os subitens, valores permitidos e valores associados?</p>";
            echo "<form method='POST' action='?'>";
            echo "<input type='hidden' name='id' value='$id'>";
            echo "<input type='hidden' name='tipo' value='item'>";
            echo "<input type='hidden' name='estado' value='executar_apagar'>";
            echo "<input type='submit' value='Apagar'>";
            echo "</form>";
            echo "<br><a href='../gestao-de-itens/'>Cancelar</a>";
        } else {
            echo "<p>Item não encontrado.</p>";
            echo "<p><a href='../gestao-de-itens/'>Voltar</a></p>";
        }

    } elseif ($tipo === 'unidade') {
        $id = (int)($_GET['id'] ?? 0);
        $res = mysqli_query($conn, "SELECT name FROM unit_type WHERE id = $id");
        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar unidade: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } elseif ($row = mysqli_fetch_assoc($res)) {
            echo "<h3>Apagar unidade</h3>";
            echo "<p>Deseja realmente apagar a unidade <strong>" . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . "</strong>? Os subitens associados ficarão sem tipo de unidade.</p>";
            echo "<form method='POST' action='?'>";
            echo "<input type='hidden' name='id' value='$id'>";
            echo "<input type='hidden' name='tipo' value='unidade'>";
            echo "<input type='hidden' name='estado' value='executar_apagar'>";
            echo "<input type='submit' value='Apagar'>";
            echo "</form>";
            echo "<br><a href='../gestao-de-unidades/'>Cancelar</a>";
        } else {
            echo "<p>Unidade não encontrada.</p>";
            echo "<p><a href='../gestao-de-unidades/'>Voltar</a></p>";
        }

    } elseif ($tipo === 'subitem') {
        $id = (int)($_GET['id'] ?? 0);
        $res = mysqli_query($conn, "SELECT name FROM subitem WHERE id = $id");
        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar subitem: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } elseif ($row = mysqli_fetch_assoc($res)) {
            echo "<h3>Apagar subitem</h3>";
            echo "<p>Deseja realmente apagar o subitem <strong>" . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . "</strong> e todos os valores permitidos e valores associados?</p>";
            echo "<form method='POST' action='?'>";
            echo "<input type='hidden' name='id' value='$id'>";
            echo "<input type='hidden' name='tipo' value='subitem'>";
            echo "<input type='hidden' name='estado' value='executar_apagar'>";
            echo "<input type='submit' value='Apagar'>";
            echo "</form>";
            echo "<br><a href='../gestao-de-subitens/'>Cancelar</a>";
        } else {
            echo "<p>Subitem não encontrado.</p>";
            echo "<p><a href='../gestao-de-subitens/'>Voltar</a></p>";
        }

    } elseif ($tipo === 'valor_permitido') {
        $id = (int)($_GET['id'] ?? 0);
        $res = mysqli_query($conn, "SELECT value FROM allowed_value WHERE id = $id");
        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar valor permitido: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } elseif ($row = mysqli_fetch_assoc($res)) {
            echo "<h3>Apagar valor permitido</h3>";
            echo "<p>Deseja realmente apagar o valor permitido <strong>" . htmlspecialchars($row['value'], ENT_QUOTES, 'UTF-8') . "</strong>?</p>";
            echo "<form method='POST' action='?'>";
            echo "<input type='hidden' name='id' value='$id'>";
            echo "<input type='hidden' name='tipo' value='valor_permitido'>";
            echo "<input type='hidden' name='estado' value='executar_apagar'>";
            echo "<input type='submit' value='Apagar'>";
            echo "</form>";
            echo "<br><a href='../gestao-de-valores-permitidos/'>Cancelar</a>";
        } else {
            echo "<p>Valor permitido não encontrado.</p>";
            echo "<p><a href='../gestao-de-valores-permitidos/'>Voltar</a></p>";
        }

    } elseif (!empty($value_ids)) {
        $ids_str = implode(',', $value_ids);
        $query = "SELECT v.id, s.name AS subitem_name, v.value, v.date, v.time
                  FROM `value` v, subitem s
                  WHERE v.subitem_id = s.id AND v.id IN ($ids_str)";
        $res = mysqli_query($conn, $query);

        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar valores: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } else {
            echo "<h3>Apagar valores</h3>";
            echo "<p>Estamos prestes a apagar os dados abaixo da base de dados. Confirma que pretende apagar os mesmos?</p>";
            echo "<ul>";
            while ($row = mysqli_fetch_assoc($res)) {
                echo "<li><strong>" . htmlspecialchars($row['subitem_name'], ENT_QUOTES, 'UTF-8') . ":</strong> " . htmlspecialchars($row['value'], ENT_QUOTES, 'UTF-8') . " ({$row['date']} {$row['time']})</li>";
            }
            echo "</ul>";

            echo "<form method='POST' action='?'>";
            foreach ($value_ids as $idx => $vid) {
                $num = $idx + 1;
                echo "<input type='hidden' name='value$num' value='$vid'>";
            }
            echo "<input type='hidden' name='tipo' value='valores'>";
            echo "<input type='hidden' name='estado' value='executar_apagar'>";
            echo "<input type='submit' value='Submeter'>";
            echo "</form>";
            echo "<br><a href='../gestao-de-registos/'>Cancelar</a>";
        }
    }
    return;
}

if ($estado === 'executar_apagar') {
    if ($tipo === 'person') {
        $id = (int)($_POST['id'] ?? 0);
        mysqli_begin_transaction($conn);
        try {
            // Eliminar valores de eventuais crianças dependentes, depois as crianças, depois os valores da pessoa e a pessoa
            $ok1 = mysqli_query($conn, "DELETE FROM `value` WHERE person_id IN (SELECT id FROM person WHERE tutor_id = $id)");
            $ok2 = $ok1 ? mysqli_query($conn, "DELETE FROM person WHERE tutor_id = $id") : false;
            $ok3 = $ok2 ? mysqli_query($conn, "DELETE FROM `value` WHERE person_id = $id") : false;
            $ok4 = $ok3 ? mysqli_query($conn, "DELETE FROM person WHERE id = $id") : false;

            if ($ok1 && $ok2 && $ok3 && $ok4) {
                mysqli_commit($conn);
                echo "<p>Registo apagado com sucesso.</p>";
                echo "<p><a href='../gestao-de-registos/'>Continuar</a></p>";
            } else {
                $erro_sql = mysqli_error($conn);
                mysqli_rollback($conn);
                echo "<p style='color:red;'>Erro ao apagar pessoa: " . htmlspecialchars($erro_sql, ENT_QUOTES, 'UTF-8') . "</p>";
                echo "<p><a href='../gestao-de-registos/'>Voltar</a></p>";
            }
        } catch (mysqli_sql_exception $e) {
            mysqli_rollback($conn);
            echo "<p style='color:red;'>Erro ao apagar pessoa: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<p><a href='../gestao-de-registos/'>Voltar</a></p>";
        }

    } elseif ($tipo === 'item') {
        $id = (int)($_POST['id'] ?? 0);
        mysqli_begin_transaction($conn);
        try {
            $ok1 = mysqli_query($conn, "DELETE FROM `value` WHERE subitem_id IN (SELECT id FROM subitem WHERE item_id = $id)");
            $ok2 = $ok1 ? mysqli_query($conn, "DELETE FROM allowed_value WHERE subitem_id IN (SELECT id FROM subitem WHERE item_id = $id)") : false;
            $ok3 = $ok2 ? mysqli_query($conn, "DELETE FROM subitem WHERE item_id = $id") : false;
            $ok4 = $ok3 ? mysqli_query($conn, "DELETE FROM item WHERE id = $id") : false;

            if ($ok1 && $ok2 && $ok3 && $ok4) {
                mysqli_commit($conn);
                echo "<p>Item apagado com sucesso.</p>";
                echo "<p><a href='../gestao-de-itens/'>Continuar</a></p>";
            } else {
                $erro_sql = mysqli_error($conn);
                mysqli_rollback($conn);
                echo "<p style='color:red;'>Erro ao apagar item: " . htmlspecialchars($erro_sql, ENT_QUOTES, 'UTF-8') . "</p>";
                echo "<p><a href='../gestao-de-itens/'>Voltar</a></p>";
            }
        } catch (mysqli_sql_exception $e) {
            mysqli_rollback($conn);
            echo "<p style='color:red;'>Erro ao apagar item: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<p><a href='../gestao-de-itens/'>Voltar</a></p>";
        }

    } elseif ($tipo === 'unidade') {
        $id = (int)($_POST['id'] ?? 0);
        mysqli_begin_transaction($conn);
        try {
            $ok1 = mysqli_query($conn, "UPDATE subitem SET unit_type_id = NULL WHERE unit_type_id = $id");
            $ok2 = $ok1 ? mysqli_query($conn, "DELETE FROM unit_type WHERE id = $id") : false;

            if ($ok1 && $ok2) {
                mysqli_commit($conn);
                echo "<p>Unidade apagada com sucesso.</p>";
                echo "<p><a href='../gestao-de-unidades/'>Continuar</a></p>";
            } else {
                $erro_sql = mysqli_error($conn);
                mysqli_rollback($conn);
                echo "<p style='color:red;'>Erro ao apagar unidade: " . htmlspecialchars($erro_sql, ENT_QUOTES, 'UTF-8') . "</p>";
                echo "<p><a href='../gestao-de-unidades/'>Voltar</a></p>";
            }
        } catch (mysqli_sql_exception $e) {
            mysqli_rollback($conn);
            echo "<p style='color:red;'>Erro ao apagar unidade: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<p><a href='../gestao-de-unidades/'>Voltar</a></p>";
        }

    } elseif ($tipo === 'valores' && !empty($value_ids)) {
        $ids_str = implode(',', $value_ids);
        mysqli_begin_transaction($conn);
        if (mysqli_query($conn, "DELETE FROM `value` WHERE id IN ($ids_str)")) {
            mysqli_commit($conn);
            echo "<p>Valores apagados com sucesso.</p>";
            echo "<p><a href='../gestao-de-registos/'>Continuar</a></p>";
        } else {
            $erro_sql = mysqli_error($conn);
            mysqli_rollback($conn);
            echo "<p style='color:red;'>Erro ao apagar valores: " . htmlspecialchars($erro_sql, ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<p><a href='../gestao-de-registos/'>Voltar</a></p>";
        }

    } elseif ($tipo === 'subitem') {
        $id = (int)($_POST['id'] ?? 0);
        mysqli_begin_transaction($conn);
        try {
            $ok1 = mysqli_query($conn, "DELETE FROM `value` WHERE subitem_id = $id");
            $ok2 = $ok1 ? mysqli_query($conn, "DELETE FROM allowed_value WHERE subitem_id = $id") : false;
            $ok3 = $ok2 ? mysqli_query($conn, "DELETE FROM subitem WHERE id = $id") : false;

            if ($ok1 && $ok2 && $ok3) {
                mysqli_commit($conn);
                echo "<p>Subitem apagado com sucesso.</p>";
                echo "<p><a href='../gestao-de-subitens/'>Continuar</a></p>";
            } else {
                $erro_sql = mysqli_error($conn);
                mysqli_rollback($conn);
                echo "<p style='color:red;'>Erro ao apagar subitem: " . htmlspecialchars($erro_sql, ENT_QUOTES, 'UTF-8') . "</p>";
                echo "<p><a href='../gestao-de-subitens/'>Voltar</a></p>";
            }
        } catch (mysqli_sql_exception $e) {
            mysqli_rollback($conn);
            echo "<p style='color:red;'>Erro ao apagar subitem: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<p><a href='../gestao-de-subitens/'>Voltar</a></p>";
        }

    } elseif ($tipo === 'valor_permitido') {
        $id = (int)($_POST['id'] ?? 0);
        if (mysqli_query($conn, "DELETE FROM allowed_value WHERE id = $id")) {
            echo "<p>Valor permitido apagado com sucesso.</p>";
            echo "<p><a href='../gestao-de-valores-permitidos/'>Continuar</a></p>";
        } else {
            echo "<p style='color:red;'>Erro ao apagar valor permitido: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<p><a href='../gestao-de-valores-permitidos/'>Voltar</a></p>";
        }
    }
    return;
}

if ($estado === 'ativar' || $estado === 'desativar') {
    if ($tipo === 'item') {
        $id = (int)($_GET['id'] ?? 0);
        $res = mysqli_query($conn, "SELECT name FROM item WHERE id = $id");
        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar item: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } elseif ($row = mysqli_fetch_assoc($res)) {
            $verbo = ($estado === 'ativar') ? 'ativar' : 'desativar';
            $titulo = ($estado === 'ativar') ? 'Ativar item' : 'Desativar item';
            $btn_label = ($estado === 'ativar') ? 'Ativar' : 'Desativar';
            $prox_estado = ($estado === 'ativar') ? 'executar_ativar' : 'executar_desativar';

            echo "<h3>$titulo</h3>";
            echo "<p>Deseja realmente $verbo o item <strong>" . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . "</strong>?</p>";
            echo "<form method='POST' action='?'>";
            echo "<input type='hidden' name='id' value='$id'>";
            echo "<input type='hidden' name='tipo' value='item'>";
            echo "<input type='hidden' name='estado' value='$prox_estado'>";
            echo "<input type='submit' value='$btn_label'>";
            echo "</form>";
            echo "<br><a href='../gestao-de-itens/'>Cancelar</a>";
        } else {
            echo "<p>Item não encontrado.</p>";
            echo "<p><a href='../gestao-de-itens/'>Voltar</a></p>";
        }
    }
    elseif ($tipo === 'subitem') {
        $id = (int)($_GET['id'] ?? 0);
        $res = mysqli_query($conn, "SELECT name FROM subitem WHERE id = $id");
        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar subitem: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } elseif ($row = mysqli_fetch_assoc($res)) {
            $verbo = ($estado === 'ativar') ? 'ativar' : 'desativar';
            $titulo = ($estado === 'ativar') ? 'Ativar subitem' : 'Desativar subitem';
            $btn_label = ($estado === 'ativar') ? 'Ativar' : 'Desativar';
            $prox_estado = ($estado === 'ativar') ? 'executar_ativar' : 'executar_desativar';

            echo "<h3>$titulo</h3>";
            echo "<p>Deseja realmente $verbo o subitem <strong>" . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . "</strong>?</p>";
            echo "<form method='POST' action='?'>";
            echo "<input type='hidden' name='id' value='$id'>";
            echo "<input type='hidden' name='tipo' value='subitem'>";
            echo "<input type='hidden' name='estado' value='$prox_estado'>";
            echo "<input type='submit' value='$btn_label'>";
            echo "</form>";
            echo "<br><a href='../gestao-de-subitens/'>Cancelar</a>";
        } else {
            echo "<p>Subitem não encontrado.</p>";
            echo "<p><a href='../gestao-de-subitens/'>Voltar</a></p>";
        }
    }

    elseif ($tipo === 'valor_permitido') {
        $id = (int)($_GET['id'] ?? 0);
        $res = mysqli_query($conn, "SELECT value FROM allowed_value WHERE id = $id");
        if (!$res) {
            echo "<p style='color:red;'>Erro ao consultar valor permitido: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a href='javascript:history.back()'>Voltar atrás</a>";
        } elseif ($row = mysqli_fetch_assoc($res)) {
            $verbo = ($estado === 'ativar') ? 'ativar' : 'desativar';
            $titulo = ($estado === 'ativar') ? 'Ativar valor permitido' : 'Desativar valor permitido';
            $btn_label = ($estado === 'ativar') ? 'Ativar' : 'Desativar';
            $prox_estado = ($estado === 'ativar') ? 'executar_ativar' : 'executar_desativar';

            echo "<h3>$titulo</h3>";
            echo "<p>Deseja realmente $verbo o valor permitido <strong>" . htmlspecialchars($row['value'], ENT_QUOTES, 'UTF-8') . "</strong>?</p>";
            echo "<form method='POST' action='?'>";
            echo "<input type='hidden' name='id' value='$id'>";
            echo "<input type='hidden' name='tipo' value='valor_permitido'>";
            echo "<input type='hidden' name='estado' value='$prox_estado'>";
            echo "<input type='submit' value='$btn_label'>";
            echo "</form>";
            echo "<br><a href='../gestao-de-valores-permitidos/'>Cancelar</a>";
        } else {
            echo "<p>Valor permitido não encontrado.</p>";
            echo "<p><a href='../gestao-de-valores-permitidos/'>Voltar</a></p>";
        }
    }
    return;
}

if ($estado === 'executar_ativar' || $estado === 'executar_desativar') {
    if ($tipo === 'item') {
        $id = (int)($_POST['id'] ?? 0);
        $novo_state = ($estado === 'executar_ativar') ? 'active' : 'inactive';
        $msg = ($estado === 'executar_ativar') ? 'Item ativado com sucesso.' : 'Item desativado com sucesso.';

        if (mysqli_query($conn, "UPDATE item SET state = '$novo_state' WHERE id = $id")) {
            echo "<p>$msg</p>";
            echo "<p><a href='../gestao-de-itens/'>Continuar</a></p>";
        } else {
            echo "<p style='color:red;'>Erro ao alterar estado do item: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<p><a href='../gestao-de-itens/'>Voltar</a></p>";
        }
    }
    elseif ($tipo === 'subitem') {
        $id = (int)($_POST['id'] ?? 0);
        $novo_state = ($estado === 'executar_ativar') ? 'active' : 'inactive';
        $msg = ($estado === 'executar_ativar') ? 'Subitem ativado com sucesso.' : 'Subitem desativado com sucesso.';

        if (mysqli_query($conn, "UPDATE subitem SET state = '$novo_state' WHERE id = $id")) {
            echo "<p>$msg</p>";
            echo "<p><a href='../gestao-de-subitens/'>Continuar</a></p>";
        } else {
            echo "<p style='color:red;'>Erro ao alterar estado do subitem: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<p><a href='../gestao-de-subitens/'>Voltar</a></p>";
        }
    }

    elseif ($tipo === 'valor_permitido') {
        $id = (int)($_POST['id'] ?? 0);
        $novo_state = ($estado === 'executar_ativar') ? 'active' : 'inactive';
        $msg = ($estado === 'executar_ativar') ? 'Valor permitido ativado com sucesso.' : 'Valor permitido desativado com sucesso.';

        if (mysqli_query($conn, "UPDATE allowed_value SET state = '$novo_state' WHERE id = $id")) {
            echo "<p>$msg</p>";
            echo "<p><a href='../gestao-de-valores-permitidos/'>Continuar</a></p>";
        } else {
            echo "<p style='color:red;'>Erro ao alterar estado do valor permitido: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<p><a href='../gestao-de-valores-permitidos/'>Voltar</a></p>";
        }
    }
    return;
}
//------------------
// Código João Cabral FIM
//------------------
?>