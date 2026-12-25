document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.jQuery === 'undefined' || typeof jQuery.fn.validate === 'undefined') {
        return;
    }

    const $ = window.jQuery;
    const trimVal = function (value) {
        return typeof value === 'string' ? value.trim() : value;
    };

    $.extend($.validator.messages, {
        required: 'Este campo é obrigatório.',
        email: 'O e-mail não é válido.',
        maxlength: $.validator.format('Não pode exceder {0} caracteres.')
    });

    $.validator.addMethod('dataValida', function (value, element) {
        if (this.optional(element)) return true;
        const v = value.trim();
        if (!/^\d{4}-\d{2}-\d{2}$/.test(v)) return false;
        const partes = v.split('-').map(Number);
        const dt = new Date(partes[0], partes[1] - 1, partes[2]);
        return dt.getFullYear() === partes[0] &&
               dt.getMonth() === partes[1] - 1 &&
               dt.getDate() === partes[2];
    }, 'A data deve estar no formato AAAA-MM-DD e ser válida.');

    $.validator.addMethod('telefonePT', function (value, element) {
        if (this.optional(element)) return true;
        let limpo = value.replace(/\s+/g, '');
        if (limpo.startsWith('+351')) {
            limpo = limpo.slice(4);
        }
        return /^\d{9}$/.test(limpo);
    }, 'O telefone deve conter exatamente 9 dígitos (com ou sem +351).');

    $.validator.addMethod('inteiro', function (value, element) {
        return this.optional(element) || /^-?\d+$/.test(value.trim());
    }, 'Deve introduzir um número inteiro válido.');

    $.validator.addMethod('inteiroPositivo', function (value, element) {
        return this.optional(element) || /^[1-9]\d*$/.test(value.trim());
    }, 'Deve introduzir um número inteiro superior a 0.');

    $.validator.addMethod('decimalValido', function (value, element) {
        return this.optional(element) || /^-?\d+(\.\d+)?$/.test(value.trim());
    }, 'Deve introduzir um número decimal válido (use ponto como separador).');

    $.validator.addMethod('tamanhoSubitem', function (value, element) {
        if (this.optional(element)) return true;
        const tipoCampo = $(element.form).find('[name="form_field_type"]').val();
        const v = value.trim();
        if (tipoCampo === 'textbox' || tipoCampo === 'text box') {
            return /^[1-9]\d*x[1-9]\d*$/.test(v);
        }
        return /^[1-9]\d*$/.test(v);
    }, 'Tamanho inválido (inteiro positivo ou formato aaxbb para textbox).');

    function posicionarErro(error, element) {
        const tipoInput = element.attr('type');
        if (tipoInput === 'radio' || tipoInput === 'checkbox') {
            const nome = element.attr('name');
            const grupo = $(element[0].form).find('[name="' + CSS.escape(nome) + '"]');
            const ultimo = grupo.last();
            const labelPai = ultimo.closest('label');
            if (labelPai.length) {
                error.insertAfter(labelPai);
            } else if (ultimo[0].nextSibling && ultimo[0].nextSibling.nodeType === Node.TEXT_NODE) {
                error.insertAfter(ultimo[0].nextSibling);
            } else {
                error.insertAfter(ultimo);
            }
        } else {
            error.insertAfter(element);
        }
    }

    function aplicarValidacao($form, rules, messages) {
        $form.validate({
            rules: rules,
            messages: messages || {},
            errorPlacement: posicionarErro,
            ignore: []
        });
    }

    $('form').each(function () {
        const $form = $(this);
        const estado = $form.find('input[name="estado"]').val() || '';
        const tipo = $form.find('input[name="tipo"]').val() || '';

        // 1. Gestão de registos (inserir) e Edição de dados (person)
        if ((estado === 'inserir' && $form.find('[name="person_name"]').length) ||
            (estado === 'atualizar' && tipo === 'person')) {
            aplicarValidacao($form, {
                person_name: { required: true, normalizer: trimVal },
                birth_date:  { required: true, dataValida: true, normalizer: trimVal },
                email:       { required: true, email: true, normalizer: trimVal },
                phone:       { required: true, telefonePT: true, normalizer: trimVal }
            }, {
                person_name: { required: 'O campo Nome completo é obrigatório.' },
                birth_date:  { required: 'O campo Data de nascimento é obrigatório.' },
                email:       { required: 'O campo E-mail é obrigatório.' },
                phone:       { required: 'O campo Telefone é obrigatório.' }
            });
            return;
        }

        // 2. Edição de item
        if (estado === 'atualizar' && tipo === 'item') {
            aplicarValidacao($form, {
                nome:         { required: true, maxlength: 30, normalizer: trimVal },
                item_type_id: { required: true }
            }, {
                nome: {
                    required: 'O campo Nome é obrigatório.',
                    maxlength: 'O campo Nome não pode exceder 30 caracteres.'
                },
                item_type_id: { required: 'O campo Tipo é obrigatório.' }
            });
            return;
        }

        // 3. Edição de unidade
        if (estado === 'atualizar' && tipo === 'unidade') {
            aplicarValidacao($form, {
                unit_name: { required: true, maxlength: 45, normalizer: trimVal }
            }, {
                unit_name: {
                    required: 'O campo Nome é obrigatório.',
                    maxlength: 'O Nome não pode ter mais de 45 caracteres.'
                }
            });
            return;
        }

        // 4. Edição de subitem
        if (estado === 'atualizar' && tipo === 'subitem') {
            const precisaTamanho = function () {
                const tc = $form.find('[name="form_field_type"]').val();
                return tc === 'text' || tc === 'textbox' || tc === 'text box';
            };

            aplicarValidacao($form, {
                nome:            { required: true, normalizer: trimVal },
                value_type:      { required: true },
                item:            { required: true },
                form_field_type: { required: true },
                ordem:           { required: true, inteiroPositivo: true, normalizer: trimVal },
                tamanho:         { required: precisaTamanho, tamanhoSubitem: true, normalizer: trimVal },
                obrigatorio:     { required: true }
            }, {
                nome:            { required: 'O Nome do subitem é obrigatório.' },
                value_type:      { required: 'O Tipo de valor é obrigatório.' },
                item:            { required: 'O Item é obrigatório.' },
                form_field_type: { required: 'O Tipo do campo do formulário é obrigatório.' },
                ordem:           { required: 'A Ordem do campo é obrigatória.' },
                tamanho:         { required: 'O Tamanho é obrigatório para text ou textbox.' },
                obrigatorio:     { required: 'O campo Obrigatório é obrigatório.' }
            });

            $form.find('[name="form_field_type"]').on('change', function () {
                $form.find('[name="tamanho"]').valid();
            });
            return;
        }

        // 5. Edição de valor permitido
        if (estado === 'atualizar' && tipo === 'valor_permitido') {
            aplicarValidacao($form, {
                allowed_value: { required: true, maxlength: 128, normalizer: trimVal }
            }, {
                allowed_value: {
                    required: 'O campo Valor é obrigatório.',
                    maxlength: 'O Valor não pode ter mais de 128 caracteres.'
                }
            });
            return;
        }

        // 6. Inserção de valores - pesquisa de criança
        if (estado === 'escolher_crianca') {
            aplicarValidacao($form, {
                birth_date: { dataValida: true, normalizer: trimVal }
            });
            return;
        }

        // 7. Inserção de valores (introducao) e Edição de valores (dinâmicos)
        if (estado === 'validar' || (estado === 'atualizar' && tipo === 'valores')) {
            const rules = {};
            $form.find('[data-vtype]').each(function () {
                const $el = $(this);
                const nome = $el.attr('name');
                if (!nome || rules[nome]) return;

                const r = {};
                const vtype = $el.attr('data-vtype');
                const obrigatorio = $el.attr('data-mandatory') === '1';
                const maxsize = parseInt($el.attr('data-maxsize'), 10);
                const tipoInput = ($el.attr('type') || '').toLowerCase();

                if (obrigatorio) r.required = true;
                if (vtype === 'int') r.inteiro = true;
                if (vtype === 'double') r.decimalValido = true;
                if (!isNaN(maxsize) && maxsize > 0) r.maxlength = maxsize;
                if ($el.is('textarea') || tipoInput === 'text') r.normalizer = trimVal;

                if (Object.keys(r).length > 0) {
                    rules[nome] = r;
                }
            });

            if (Object.keys(rules).length > 0) {
                aplicarValidacao($form, rules);
            }
        }
    });
});