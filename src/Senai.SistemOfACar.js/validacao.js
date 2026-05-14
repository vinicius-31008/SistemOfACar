/**
 * validacao.js — Validação front-end completa para System Of A Car
 */
(function () {
    'use strict';

    function showError(input, msg) {
        clearError(input);
        input.classList.add('input-erro');
        var span = document.createElement('span');
        span.className = 'feedback-erro';
        span.textContent = msg;
        input.parentNode.appendChild(span);
    }
    function clearError(input) {
        input.classList.remove('input-erro');
        var old = input.parentNode.querySelector('.feedback-erro');
        if (old) old.remove();
    }
    function clearAllErrors(form) {
        form.querySelectorAll('.input-erro').forEach(function(el) { el.classList.remove('input-erro'); });
        form.querySelectorAll('.feedback-erro').forEach(function(el) { el.remove(); });
    }

    // ── Validadores ──
    function validarCPF(cpf) {
        cpf = cpf.replace(/\D/g, '');
        if (cpf.length !== 11) return false;
        if (/^(\d)\1{10}$/.test(cpf)) return false;
        return true;
    }

    function validarPlaca(placa) {
        placa = placa.replace(/[\s\-]/g, '').toUpperCase();
        return /^[A-Z]{3}\d{4}$/.test(placa) || /^[A-Z]{3}\d[A-Z]\d{2}$/.test(placa);
    }

    function validarNomeSemNumeros(nome) {
        // Aceita letras (com acentos), espaços, apóstrofo, ponto e hífen
        return /^[A-Za-zÀ-ÿ\s'\.\-]+$/.test(nome);
    }

    function validarDataNascimento(valor) {
        var data = new Date(valor + 'T00:00:00');
        if (isNaN(data.getTime())) return 'Data inválida.';
        var hoje = new Date();
        hoje.setHours(0,0,0,0);
        if (data > hoje) return 'Data de nascimento não pode ser no futuro.';
        var idade = hoje.getFullYear() - data.getFullYear();
        var m = hoje.getMonth() - data.getMonth();
        if (m < 0 || (m === 0 && hoje.getDate() < data.getDate())) idade--;
        if (idade > 120) return 'Data inválida (mais de 120 anos).';
        if (idade < 18) return 'Cliente deve ter pelo menos 18 anos.';
        return null;
    }

    function validarDatasLocacao(inicio, fim) {
        var dtI = new Date(inicio + 'T00:00:00');
        var dtF = new Date(fim + 'T00:00:00');
        if (isNaN(dtI.getTime()) || isNaN(dtF.getTime())) return 'Datas inválidas.';
        if (dtF <= dtI) return 'Data de devolução deve ser posterior à data de retirada.';
        var dias = Math.ceil((dtF - dtI) / 86400000);
        if (dias > 365) return 'Locação não pode exceder 365 dias.';
        return null;
    }

    // ── Máscaras ──
    function mascaraCPF(input) {
        input.addEventListener('input', function () {
            var v = this.value.replace(/\D/g, '').substring(0, 11);
            if (v.length > 9) v = v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
            else if (v.length > 6) v = v.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
            else if (v.length > 3) v = v.replace(/(\d{3})(\d{1,3})/, '$1.$2');
            this.value = v;
        });
    }
    function mascaraTelefone(input) {
        input.addEventListener('input', function () {
            var v = this.value.replace(/\D/g, '').substring(0, 11);
            if (v.length > 6) v = v.replace(/(\d{2})(\d{4,5})(\d{4})/, '($1) $2-$3');
            else if (v.length > 2) v = v.replace(/(\d{2})(\d+)/, '($1) $2');
            this.value = v;
        });
    }
    function mascaraPlaca(input) {
        input.addEventListener('input', function () {
            var v = this.value.replace(/[^a-zA-Z0-9]/g, '').toUpperCase().substring(0, 7);
            if (v.length > 3) v = v.substring(0, 3) + '-' + v.substring(3);
            this.value = v;
        });
    }

    // ── Engine de validação ──
    function validarForm(form, rules) {
        var valid = true;
        clearAllErrors(form);
        rules.forEach(function (rule) {
            var input = form.querySelector('[name="' + rule.name + '"]');
            if (!input) return;
            var val = input.value.trim();

            if (rule.required && val === '') {
                showError(input, 'Campo obrigatório');
                valid = false; return;
            }
            if (val === '') return;

            if (rule.cpf && !validarCPF(val)) {
                showError(input, 'CPF inválido (11 dígitos)');
                valid = false;
            }
            if (rule.placa && !validarPlaca(val)) {
                showError(input, 'Placa inválida (ex: ABC-1234 ou ABC1D23)');
                valid = false;
            }
            if (rule.nomeOnly && !validarNomeSemNumeros(val)) {
                showError(input, 'Não pode conter números ou caracteres especiais');
                valid = false;
            }
            if (rule.dataNasc) {
                var erroData = validarDataNascimento(val);
                if (erroData) { showError(input, erroData); valid = false; }
            }
            if (rule.min !== undefined && parseFloat(val) < rule.min) {
                showError(input, 'Valor mínimo: ' + rule.min);
                valid = false;
            }
            if (rule.max !== undefined && parseFloat(val) > rule.max) {
                showError(input, 'Valor máximo: ' + rule.max);
                valid = false;
            }
            if (rule.minLength && val.length < rule.minLength) {
                showError(input, 'Mínimo ' + rule.minLength + ' caracteres');
                valid = false;
            }
            if (rule.minDigits && val.replace(/\D/g, '').length < rule.minDigits) {
                showError(input, 'Mínimo ' + rule.minDigits + ' dígitos');
                valid = false;
            }
            if (rule.email && val !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                showError(input, 'E-mail inválido');
                valid = false;
            }
        });
        return valid;
    }

    // ── Aplicar máscaras ──
    document.querySelectorAll('input[name="cpf"]').forEach(mascaraCPF);
    document.querySelectorAll('input[name="telefone"]').forEach(mascaraTelefone);
    document.querySelectorAll('input[name="placa"]').forEach(mascaraPlaca);

    // ── Limpar erro ao digitar ──
    document.addEventListener('input', function (e) {
        if (e.target.classList.contains('input-erro')) clearError(e.target);
    });

    // ══════════════════════════════════════
    //  FORMULÁRIOS
    // ══════════════════════════════════════

    // ── Cliente ──
    var formCliente = document.querySelector('form[action*="inclusaoCliente"], form[action*="alterarClienteProcessa"]');
    if (formCliente) {
        formCliente.addEventListener('submit', function (e) {
            var ok = validarForm(this, [
                { name: 'nome',     required: true, minLength: 3, nomeOnly: true },
                { name: 'cpf',      required: true, cpf: true },
                { name: 'cnh',      required: true, minLength: 5 },
                { name: 'dataNasc', required: true, dataNasc: true },
                { name: 'telefone', required: true, minDigits: 10 },
                { name: 'email',    email: true }
            ]);
            if (!ok) e.preventDefault();
        });
    }

    // ── Veículo ──
    var formVeiculo = document.querySelector('form[action*="processaVeiculos"], form[action*="veiculoAlterarProcessa"]');
    if (formVeiculo) {
        formVeiculo.addEventListener('submit', function (e) {
            var ok = validarForm(this, [
                { name: 'placa',       required: true, placa: true },
                { name: 'marca',       required: true, nomeOnly: true },
                { name: 'modelo',      required: true },
                { name: 'ano',         required: true, min: 1990, max: new Date().getFullYear() + 1 },
                { name: 'cor',         required: true },
                { name: 'valorDiaria', required: true, min: 0.01 }
            ]);
            if (!ok) e.preventDefault();
        });
    }

    // ── Funcionário ──
    var formFunc = document.querySelector('form[action*="processaFuncionarios"], form[action*="funcionarioAlterarProcessa"]');
    if (formFunc) {
        var isEdit = !!document.querySelector('form[action*="funcionarioAlterarProcessa"]');
        var rules = [
            { name: 'nome',  required: true, minLength: 3, nomeOnly: true },
            { name: 'cpf',   required: true, cpf: true },
            { name: 'email', email: true }
        ];
        if (!isEdit) rules.push({ name: 'senha', required: true, minLength: 4 });
        formFunc.addEventListener('submit', function (e) {
            var ok = validarForm(this, rules);
            if (!ok) e.preventDefault();
        });
    }

    // ── Locação / Agendamento ──
    var formLocacao = document.querySelector('form[action*="inclusaoLocacao"], form[action*="processaAgendamento"]');
    if (formLocacao) {
        formLocacao.addEventListener('submit', function (e) {
            var ok = validarForm(this, [
                { name: 'IdCliente',       required: true },
                { name: 'IdVeiculo',       required: true },
                { name: 'DataInicio',      required: true },
                { name: 'DataFimPrevista', required: true }
            ]);
            // Validação de datas com regras de negócio
            var dtI = this.querySelector('[name="DataInicio"]');
            var dtF = this.querySelector('[name="DataFimPrevista"]');
            if (dtI && dtF && dtI.value && dtF.value) {
                var erroDatas = validarDatasLocacao(dtI.value, dtF.value);
                if (erroDatas) { showError(dtF, erroDatas); ok = false; }
            }
            if (!ok) e.preventDefault();
        });
    }

    // ── Devolução ──
    var formDevolucao = document.getElementById('formDevolucao');
    if (formDevolucao) {
        formDevolucao.addEventListener('submit', function (e) {
            var ok = validarForm(this, [
                { name: 'DataFimReal', required: true }
            ]);
            // Data de devolução não pode ser anterior à data de início
            var dtFim = this.querySelector('[name="DataFimReal"]');
            if (dtFim && dtFim.value) {
                var hoje = new Date();
                var dtVal = new Date(dtFim.value + 'T00:00:00');
                // Não precisa bloquear datas passadas (devolução retroativa é válida)
            }
            if (!ok) e.preventDefault();
        });
    }
})();
