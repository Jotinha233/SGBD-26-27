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

require_once __DIR__ . '/../../config/common.php';

function mostrar_form_registo($conn, $valores = []) {
    $person_name = htmlspecialchars($valores['person_name'] ?? '', ENT_QUOTES);
    $birth_date  = htmlspecialchars($valores['birth_date'] ?? '', ENT_QUOTES);
    $email       = htmlspecialchars($valores['email'] ?? '', ENT_QUOTES);
    $phone       = htmlspecialchars($valores['phone'] ?? '', ENT_QUOTES);
    $tutor_sel   = (string)($valores['tutor_id'] ?? '');

    echo "<h3>Dados de registo - introdução</h3>";
    echo "<p>Introduza os dados pessoais básicos da criança:</p>";

    echo "<form method='POST' action='?'>";
    echo "Nome completo: <input type='text' name='person_name' value='$person_name'><br><br>";
    echo "Data de nascimento: <input type='text' name='birth_date' value='$birth_date' placeholder='AAAA-MM-DD'><br><br>";
    echo "Endereço de correio eletrónico: <input type='text' name='email' value='$email'><br><br>";
    echo "Telefone: <input type='text' name='phone' value='$phone'><br><br>";

    echo "Encarregado de educação: <select name='tutor_id'>";
    echo "<option value=''>Sem encarregado de educação</option>";

    $query_tutores = "SELECT id, name FROM person WHERE tutor_id IS NULL ORDER BY name ASC";
    $res_tutores = mysqli_query($conn, $query_tutores);
    if (!$res_tutores) {
        echo "</select><p style='color:red;'>Erro ao carregar tutores: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES) . "</p>";
    } else {
        while ($t = mysqli_fetch_assoc($res_tutores)) {
            $selected = ((string)$t['id'] === $tutor_sel) ? " selected" : "";
            echo "<option value='{$t['id']}'$selected>" . htmlspecialchars($t['name'], ENT_QUOTES) . "</option>";
        }
        echo "</select><br><br>";
    }

    echo "<input type='hidden' name='estado' value='validar'>";
    echo "<input type='submit' value='Submeter'>";
    echo "</form>";
}

$estado = $_POST['estado'] ?? $_GET['estado'] ?? '';

if ($estado === 'validar') {
    echo "<h3>Dados de registo - validação</h3>";

    $person_name = trim($_POST['person_name'] ?? '');
    $birth_date  = trim($_POST['birth_date'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $tutor_id    = trim($_POST['tutor_id'] ?? '');

    $erros = [];

    if ($person_name === '') {
        $erros[] = "O campo Nome completo é obrigatório.";
    }

    if ($birth_date === '') {
        $erros[] = "O campo Data de nascimento é obrigatório.";
    } else {
        $d = DateTime::createFromFormat('Y-m-d', $birth_date);
        if (!$d || $d->format('Y-m-d') !== $birth_date) {
            $erros[] = "A Data de nascimento deve estar no formato AAAA-MM-DD e ser válida.";
        }
    }

    if ($email === '') {
        $erros[] = "O campo Endereço de correio eletrónico é obrigatório.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "O Endereço de correio eletrónico não é válido.";
    }

    if ($phone === '') {
        $erros[] = "O campo Telefone é obrigatório.";
    } elseif (strlen($phone) !== 9 || !ctype_digit($phone)) {
        $erros[] = "O campo Telefone deve conter exatamente 9 dígitos.";
    }

    $tutor_nome = "Sem encarregado de educação";
    if ($tutor_id !== '') {
        if (!ctype_digit($tutor_id)) {
            $erros[] = "O Encarregado de educação selecionado é inválido.";
        } else {
            $t_id = (int)$tutor_id;
            $res_t = mysqli_query($conn, "SELECT name FROM person WHERE id = $t_id AND tutor_id IS NULL");
            if (!$res_t) {
                $erros[] = "Erro ao validar encarregado de educação: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES);
            } elseif ($row_t = mysqli_fetch_assoc($res_t)) {
                $tutor_nome = $row_t['name'];
            } else {
                $erros[] = "O Encarregado de educação selecionado não existe.";
            }
        }
    }

    if (!empty($erros)) {
        foreach ($erros as $erro) {
            echo "<p style='color:red;'>" . htmlspecialchars($erro, ENT_QUOTES) . "</p>";
        }
        mostrar_form_registo($conn, [
            'person_name' => $person_name,
            'birth_date'  => $birth_date,
            'email'       => $email,
            'phone'       => $phone,
            'tutor_id'    => $tutor_id
        ]);
        echo "<br>" . voltar_atras();
    } else {
        $phone_display = "+351 " . htmlspecialchars($phone, ENT_QUOTES);

        echo "<p>Estamos prestes a inserir os dados abaixo na base de dados. Confirma que os dados estão correctos e pretende submeter os mesmos?</p>";
        echo "<ul>";
        echo "<li><strong>Nome completo:</strong> " . htmlspecialchars($person_name, ENT_QUOTES) . "</li>";
        echo "<li><strong>Data de nascimento:</strong> " . htmlspecialchars($birth_date, ENT_QUOTES) . "</li>";
        echo "<li><strong>Endereço de correio eletrónico:</strong> " . htmlspecialchars($email, ENT_QUOTES) . "</li>";
        echo "<li><strong>Telefone:</strong> " . $phone_display . "</li>";
        echo "<li><strong>Encarregado de educação:</strong> " . htmlspecialchars($tutor_nome, ENT_QUOTES) . "</li>";
        echo "</ul>";

        echo "<form method='POST' action='?'>";
        echo "<input type='hidden' name='person_name' value='" . htmlspecialchars($person_name, ENT_QUOTES) . "'>";
        echo "<input type='hidden' name='birth_date' value='" . htmlspecialchars($birth_date, ENT_QUOTES) . "'>";
        echo "<input type='hidden' name='email' value='" . htmlspecialchars($email, ENT_QUOTES) . "'>";
        echo "<input type='hidden' name='phone' value='" . htmlspecialchars($phone, ENT_QUOTES) . "'>";
        echo "<input type='hidden' name='tutor_id' value='" . htmlspecialchars($tutor_id, ENT_QUOTES) . "'>";
        echo "<input type='hidden' name='estado' value='inserir'>";
        echo "<input type='submit' value='Submeter'>";
        echo "</form>";
        echo "<br>" . voltar_atras();
    }
    return;
}

if ($estado === 'inserir') {
    echo "<h3>Dados de registo - inserção</h3>";

    $person_name = mysqli_real_escape_string($conn, trim($_POST['person_name'] ?? ''));
    $birth_date  = mysqli_real_escape_string($conn, trim($_POST['birth_date'] ?? ''));
    $email       = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $phone       = mysqli_real_escape_string($conn, trim($_POST['phone'] ?? ''));
    $tutor_raw   = trim($_POST['tutor_id'] ?? '');
    $tutor_id    = ($tutor_raw !== '' && ctype_digit($tutor_raw)) ? (int)$tutor_raw : "NULL";

    $query_ins = "INSERT INTO person (name, birth_date, email, phone, tutor_id)
                  VALUES ('$person_name', '$birth_date', '$email', '+351$phone', $tutor_id)";

    if (mysqli_query($conn, $query_ins)) {
        echo "<p>Inseriu os dados de registo com sucesso.</p>";
        echo "<p>Clique em <a href='?'>Continuar</a> para avançar</p>";
    } else {
        echo "<p style='color:red;'>Erro ao inserir registo: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES) . "</p>";
        echo "<p>" . voltar_atras() . "</p>";
    }
    return;
}

$res_check = mysqli_query($conn, "SELECT id FROM person LIMIT 1");
if (!$res_check) {
    echo "<p style='color:red;'>Erro ao consultar pessoas: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES) . "</p>";
} elseif (mysqli_num_rows($res_check) == 0) {
    echo "<p>Não existem pessoas registadas</p>";
} else {
    $query = "SELECT p.id, p.name, p.birth_date, p.tutor_id,
                     t.phone AS phone,
                     t.email AS email,
                     t.name AS tutor_name
              FROM person p
              LEFT JOIN person t ON p.tutor_id = t.id
              WHERE p.tutor_id IS NOT NULL
              ORDER BY p.name ASC";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        echo "<p style='color:red;'>Erro ao listar crianças: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES) . "</p>";
    } elseif (mysqli_num_rows($result) == 0) {
        echo "<p>Não existem crianças registadas</p>";
    } else {
        echo "<table border='1' cellspacing='2' cellpadding='2'>";
        echo "<tr>";
        echo "<th>Nome</th><th>Data de nascimento</th><th>Enc. de educação</th><th>Telefone do Enc. de Educação</th><th>e-mail Enc. de Educação</th><th>registos</th><th>ação</th>";
        echo "</tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            $person_id = (int)$row['id'];
            $tutor_id_row = (int)$row['tutor_id'];

            echo "<tr>";
            echo "<td valign='top'>" . htmlspecialchars($row['name'], ENT_QUOTES) . "</td>";
            echo "<td valign='top'>" . htmlspecialchars($row['birth_date'], ENT_QUOTES) . "</td>";
            echo "<td valign='top'>" . htmlspecialchars($row['tutor_name'] ?? '', ENT_QUOTES) . "</td>";
            echo "<td valign='top'>" . htmlspecialchars($row['phone'] ?? '', ENT_QUOTES) . "</td>";
            echo "<td valign='top'>" . htmlspecialchars($row['email'] ?? '', ENT_QUOTES) . "</td>";

            echo "<td valign='top'>";

            $query_registos = "SELECT v.id AS value_id, i.name AS item_name, s.name AS subitem_name,
                                      v.value, v.date, v.time, u.name AS unit_name
                               FROM `value` v
                               JOIN subitem s ON v.subitem_id = s.id
                               JOIN item i ON s.item_id = i.id
                               LEFT JOIN unit_type u ON s.unit_type_id = u.id
                               WHERE v.person_id = $person_id
                               ORDER BY i.name ASC, v.date ASC, v.time ASC";

            $result_registos = mysqli_query($conn, $query_registos);

            if (!$result_registos) {
                echo "<span style='color:red;'>Erro ao carregar registos: " . htmlspecialchars(mysqli_error($conn), ENT_QUOTES) . "</span>";
            } else {
                $grupos = [];
                while ($reg = mysqli_fetch_assoc($result_registos)) {
                    $item_name = mb_strtoupper($reg['item_name'], 'UTF-8');
                    $datetime = $reg['date'] . ' ' . date('H:i', strtotime($reg['time']));
                    $valor_txt = htmlspecialchars($reg['value'], ENT_QUOTES);
                    if (!empty($reg['unit_name'])) {
                        $valor_txt .= ' ' . htmlspecialchars($reg['unit_name'], ENT_QUOTES);
                    }
                    $grupos[$item_name][$datetime]['ids'][] = (int)$reg['value_id'];
                    $grupos[$item_name][$datetime]['subitems'][] = "<strong>" . htmlspecialchars($reg['subitem_name'], ENT_QUOTES) . "</strong> ($valor_txt)";
                }

                $primeiro_item = true;
                foreach ($grupos as $item_name => $instancias) {
                    if (!$primeiro_item) {
                        echo "<br>";
                    }
                    echo htmlspecialchars($item_name, ENT_QUOTES) . ":<br>";
                    $primeiro_item = false;

                    foreach ($instancias as $datetime => $dados_inst) {
                        $params = [];
                        foreach ($dados_inst['ids'] as $idx => $vid) {
                            $params[] = "value" . ($idx + 1) . "=$vid";
                        }
                        $query_str = implode('&', $params);

                        $btn_editar = "<a href='../edicao-de-dados/?estado=editar&$query_str'>[editar]</a>";
                        $btn_apagar = "<a href='../edicao-de-dados/?estado=apagar&$query_str'>[apagar]</a>";

                        echo "$btn_editar $btn_apagar - <strong>" . htmlspecialchars($datetime, ENT_QUOTES) . "</strong>: " . implode('; ', $dados_inst['subitems']) . "<br>";
                    }
                }
            }

            echo "</td>";
            echo "<td valign='top'>";
            echo "<a href='../edicao-de-dados/?estado=editar&tipo=person&id=$person_id'>[editar]</a> ";
            echo "<a href='../edicao-de-dados/?estado=apagar&tipo=person&id=$person_id'>[apagar]</a><br>";
            echo "<a href='../edicao-de-dados/?estado=editar&tipo=person&id=$tutor_id_row'>[editar tutor]</a> ";
            echo "<a href='../edicao-de-dados/?estado=apagar&tipo=person&id=$tutor_id_row'>[apagar tutor]</a>";
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
}

mostrar_form_registo($conn);

//------------------
// Código Joao Cabral FIM
//------------------
?>