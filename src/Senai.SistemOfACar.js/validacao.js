/**
 * validacao.js — Validação front-end para System Of A Car
 * Inclui: CPF (formato), placa (antiga + Mercosul), campos obrigatórios,
 *         datas coerentes, valores numéricos, máscaras de CPF/telefone/placa
 */

(function () {
    'use strict';

    // ── Helpers ──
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

    // ── CPF validation (formato — 11 dígitos, não todos iguais) ──
    function validarCPF(cpf) {
        cpf = cpf.replace(/\D/g, '');
        if (cpf.length !== 11) return false;
        if (/^(\d)\1{10}$/.test(cpf)) return false;
        return true;
    }

    // ── Placa validation (ABC-1234 antiga OU ABC1D23 Mercosul) ──
    function validarPlaca(placa) {
        placa = placa.replace(/[\s\-]/g, '').toUpperCase();
        // Antiga: 3 letras + 4 números
        if (/^[A-Z]{3}\d{4}$/.test(placa)) return true;
        // Mercosul: 3 letras + 1 número + 1 letra + 2 números
        if (/^[A-Z]{3}\d[A-Z]\d{2}$/.test(placa)) return true;
        return false;
    }

    // ── CPF mask ──
    function mascaraCPF(input) {
        input.addEventListener('input', function () {
            var v = this.value.replace(/\D/g, '').substring(0, 11);
            if (v.length > 9) v = v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
            else if (v.length > 6) v = v.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
            else if (v.length > 3) v = v.replace(/(\d{3})(\d{1,3})/, '$1.$2');
            this.value = v;
        });
    }

    // ── Phone mask ──
    function mascaraTelefone(input) {
        input.addEventListener('input', function () {
            var v = this.value.replace(/\D/g, '').substring(0, 11);
            if (v.length > 6) v = v.replace(/(\d{2})(\d{4,5})(\d{4})/, '($1) $2-$3');
            else if (v.length > 2) v = v.replace(/(\d{2})(\d+)/, '($1) $2');
            this.value = v;
        });
    }

    // ── Placa mask (uppercase + auto-dash) ──
    function mascaraPlaca(input) {
        input.addEventListener('input', function () {
            var v = this.value.replace(/[^a-zA-Z0-9]/g, '').toUpperCase().substring(0, 7);
            if (v.length > 3) v = v.substring(0, 3) + '-' + v.substring(3);
            this.value = v;
        });
    }

    // ── Validate a single form ──
    function validarForm(form, rules) {
        var valid = true;
        clearAllErrors(form);

        rules.forEach(function (rule) {
            var input = form.querySelector('[name="' + rule.name + '"]');
            if (!input) return;
            var val = input.value.trim();

            if (rule.required && val === '') {
                showError(input, 'Campo obrigatório');
                valid = false;
                return;
            }
            if (val === '') return;

            if (rule.cpf && !validarCPF(val)) {
                showError(input, 'CPF inválido (11 dígitos, formato: 000.000.000-00)');
                valid = false;
            }
            if (rule.placa && !validarPlaca(val)) {
                showError(input, 'Placa inválida (ex: ABC-1234 ou ABC1D23)');
                valid = false;
            }
            if (rule.min !== undefined && parseFloat(val) < rule.min) {
                showError(input, 'Valor mínimo: ' + rule.min);
                valid = false;
            }
            // minLength: conta caracteres TOTAIS do valor
            if (rule.minLength && val.length < rule.minLength) {
                showError(input, 'Mínimo ' + rule.minLength + ' caracteres');
                valid = false;
            }
            // minDigits: conta APENAS dígitos numéricos (para telefone etc)
            if (rule.minDigits && val.replace(/\D/g, '').length < rule.minDigits) {
                showError(input, 'Mínimo ' + rule.minDigits + ' dígitos');
                valid = false;
            }
        });

        return valid;
    }

    // ── Date coherence check ──
    function validarDatas(form, inicioName, fimName) {
        var dtI = form.querySelector('[name="' + inicioName + '"]');
        var dtF = form.querySelector('[name="' + fimName + '"]');
        if (!dtI || !dtF || !dtI.value || !dtF.value) return true;
        if (new Date(dtF.value) <= new Date(dtI.value)) {
            showError(dtF, 'Data fim deve ser posterior à data início');
            return false;
        }
        return true;
    }

    // ── Apply masks on load ──
    document.querySelectorAll('input[name="cpf"]').forEach(mascaraCPF);
    document.querySelectorAll('input[name="telefone"]').forEach(mascaraTelefone);
    document.querySelectorAll('input[name="placa"]').forEach(mascaraPlaca);

    // ── Real-time clear on input ──
    document.addEventListener('input', function (e) {
        if (e.target.classList.contains('input-erro')) clearError(e.target);
    });

    // ── Cadastro/Edição Cliente ──
    var formCliente = document.querySelector('form[action*="inclusaoCliente"], form[action*="alterarClienteProcessa"]');
    if (formCliente) {
        formCliente.addEventListener('submit', function (e) {
            var ok = validarForm(this, [
                { name: 'nome', required: true, minLength: 3 },
                { name: 'cpf', required: true, cpf: true },
                { name: 'cnh', required: true, minLength: 5 },
                { name: 'dataNasc', required: true },
                { name: 'telefone', required: true, minDigits: 10 }
            ]);
            if (!ok) e.preventDefault();
        });
    }

    // ── Cadastro/Edição Veículo ──
    var formVeiculo = document.querySelector('form[action*="processaVeiculos"], form[action*="veiculoAlterarProcessa"]');
    if (formVeiculo) {
        formVeiculo.addEventListener('submit', function (e) {
            var ok = validarForm(this, [
                { name: 'placa', required: true, placa: true },
                { name: 'marca', required: true },
                { name: 'modelo', required: true },
                { name: 'ano', required: true, min: 1990 },
                { name: 'cor', required: true },
                { name: 'valorDiaria', required: true, min: 0.01 }
            ]);
            if (!ok) e.preventDefault();
        });
    }

    // ── Locação / Agendamento ──
    var formLocacao = document.querySelector('form[action*="inclusaoLocacao"], form[action*="processaAgendamento"]');
    if (formLocacao) {
        formLocacao.addEventListener('submit', function (e) {
            var ok = validarForm(this, [
                { name: 'IdCliente', required: true },
                { name: 'IdVeiculo', required: true },
                { name: 'DataInicio', required: true },
                { name: 'DataFimPrevista', required: true }
            ]);
            if (!validarDatas(this, 'DataInicio', 'DataFimPrevista')) ok = false;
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
            if (!ok) e.preventDefault();
        });
    }
})();
