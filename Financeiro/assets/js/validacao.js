function validarMeusDados() {
    var nome = document.getElementById("nome").value;
    var email = $("#email").val();

    if (nome.trim() == '') {
        alert("Preencher o campo NOME");
        $("#nome").focus();
        return false;
    }

    if (email.trim() == '') {
        alert('Preencher o campo E-MAIL!');
        $("#email").focus();
        return false;
    }
}

function validarCategoria() {
    if ($("#nome").val().trim() == '') {
        alert('Preencher o campo NOME DA CATEGORIA!');
        $("#nome").focus();
        return false;
    }
}

function validarEmpresa() {
    if ($("#nome").val().trim() == '') {
        alert('Preencher o campo NOME DA EMPRESA!');
        $("#nome").focus();
        return false;
    }
}

function validarConta() {
    if ($("#banco").val().trim() == '') {
        alert('Preencher o campo NOME DO BANCO!');
        $("#banco").focus();
        return false;
    }

    if ($("#agencia").val().trim() == '') {
        alert('Preencher o campo NOME DA AGÊNCIA!');
        $("#agencia").focus();
        return false;
    }

    if ($("#numero").val().trim() == '') {
        alert('Preencher o campo NUMERO DA CONTA!');
        $("#numero").focus();
        return false;
    }

    if ($("#saldo").val().trim() == '') {
        alert('Preencher o campo SALDO!');
        $("#saldo").focus();
        return false;
    }
}

function validarMovimento() {
    if ($("#tipo").val().trim() == '') {
        alert('Preencher o campo TIPO DE MOVIMENTO!');
        $("#tipo").focus();
        return false;
    }
    if ($("#data").val().trim() == '') {
        alert('Preencher o campo DATA!');
        $("#data").focus();
        return false;
    }

    if ($("#valor").val().trim() == '') {
        alert('Preencher o campo Valor!');
        $("#valor").focus();
        return false;
    }

    if ($("#categoria").val().trim() == '') {
        alert('Preencher o campo CATEGORIA!');
        $("#categoria").focus();
        return false;
    }

    if ($("#empresa").val().trim() == '') {
        alert('Preencher o campo EMPRESA!');
        $("#empresa").focus();
        return false;
    }
    if ($("#conta").val().trim() == '') {
        alert('Preencher o campo CONTA!');
        $("#conta").focus();
        return false;
    }
}

function validarConsultaPeriodo() {
    if ($("#dtInicial").val().trim() == '') {
        alert('Preencher o campo DATA INICIAL!');
        $("#dtInicial").focus();
        return false;
    }
    if ($("#dtFinal").val().trim() == '') {
        alert('Preencher o campo DATA FINAL!');
        $("#dtFinal").focus();
        return false;
    }
}

function validarLogin() {
    if ($("#email").val().trim() == '') {
        alert('Preencher o campo EMAIL!');
        $("#email").focus();
        return false;
    }
    if ($("#senha").val().trim() == '') {
        alert('Preencher o campo SENHA!');
        $("#senha").focus();
        return false;
    }
}

function validarCadastro() {
    if ($("#nome").val().trim() == '') {
        alert('Preencher o campo NOME!');
        $("#nome").focus();
        return false;
    }
    if ($("#email").val().trim() == '') {
        alert('Preencher o campo EMAIL!');
        $("#email").focus();
        return false;
    }

    if ($("#senha").val().trim() == '') {
        alert('Preencher o campo SENHA!');
        $("#senha").focus();
        return false;
    }

    if ($("#repsenha").val().trim() == '') {
        alert('Preencher o campo REPETIR SENHA!');
        $("#repsenha").focus();
        return false;
    }
    if ($("#senha").val().length < 6) {
        alert('A senha deverá conter no mínimo 6 caracteres!');
        $("#senha").focus();
        return false;
    }
    if ($("#senha").val() != $("#repsenha").val()) {
        alert('O campo SENHA e REPETIR SENHA deverão ser iguais!');
        $("#repsenha").focus();
        return false;
    }
}