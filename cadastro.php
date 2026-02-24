<?php
$titulo = 'Cadastro';
include_once 'page-ini.php';
?>

<div class="panel hero-panel mb-3">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div>
      <h1 class="h5 mb-1 fw-bold">Cadastro de Cliente</h1>
      <p class="text-body-secondary small mb-0">Preencha os campos abaixo para registrar um novo cadastro.</p>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-12">
    <div class="panel">
      <form class="row g-3" id="form-cadastro-completo">
        <div class="col-12 col-md-6">
          <label for="nomeCompleto" class="form-label form-label-sm">Nome completo</label>
          <input type="text" class="form-control form-control-sm" id="nomeCompleto" placeholder="Digite o nome completo" required>
        </div>

        <div class="col-12 col-md-6">
          <label for="email" class="form-label form-label-sm">E-mail</label>
          <input type="email" class="form-control form-control-sm" id="email" placeholder="nome@dominio.com" required>
        </div>

        <div class="col-12 col-md-4">
          <label for="cpfCnpj" class="form-label form-label-sm">CPF/CNPJ</label>
          <input type="text" class="form-control form-control-sm" id="cpfCnpj" placeholder="000.000.000-00">
        </div>

        <div class="col-12 col-md-4">
          <label for="telefone" class="form-label form-label-sm">Telefone</label>
          <input type="text" class="form-control form-control-sm" id="telefone" placeholder="(00) 00000-0000">
        </div>

        <div class="col-12 col-md-4">
          <label for="dataNascimento" class="form-label form-label-sm">Data de nascimento</label>
          <input type="date" class="form-control form-control-sm" id="dataNascimento">
        </div>

        <div class="col-12 col-md-4">
          <label for="tipoCadastro" class="form-label form-label-sm">Tipo de cadastro</label>
          <select class="form-select form-select-sm" id="tipoCadastro" required>
            <option value="">Selecione</option>
            <option>Cliente</option>
            <option>Fornecedor</option>
            <option>Parceiro</option>
          </select>
        </div>

        <div class="col-12 col-md-4">
          <label for="statusCadastro" class="form-label form-label-sm">Status</label>
          <select class="form-select form-select-sm" id="statusCadastro">
            <option>Ativo</option>
            <option>Pendente</option>
            <option>Inativo</option>
          </select>
        </div>

        <div class="col-12 col-md-4">
          <label for="limiteCredito" class="form-label form-label-sm">Limite de crédito</label>
          <input type="number" class="form-control form-control-sm" id="limiteCredito" placeholder="0,00" step="0.01" min="0">
        </div>

        <div class="col-12 col-md-8">
          <label for="endereco" class="form-label form-label-sm">Endereço</label>
          <input type="text" class="form-control form-control-sm" id="endereco" placeholder="Rua, número e complemento">
        </div>

        <div class="col-12 col-md-4">
          <label for="cep" class="form-label form-label-sm">CEP</label>
          <input type="text" class="form-control form-control-sm" id="cep" placeholder="00000-000">
        </div>

        <div class="col-12 col-md-4">
          <label for="cidade" class="form-label form-label-sm">Cidade</label>
          <input type="text" class="form-control form-control-sm" id="cidade">
        </div>

        <div class="col-12 col-md-4">
          <label for="estado" class="form-label form-label-sm">Estado</label>
          <select class="form-select form-select-sm" id="estado">
            <option value="">Selecione</option>
            <option>SP</option>
            <option>RJ</option>
            <option>MG</option>
            <option>PR</option>
            <option>SC</option>
            <option>RS</option>
          </select>
        </div>

        <div class="col-12 col-md-4">
          <label for="responsavel" class="form-label form-label-sm">Responsável</label>
          <input type="text" class="form-control form-control-sm" id="responsavel" placeholder="Nome do responsável">
        </div>

        <div class="col-12">
          <label for="observacoes" class="form-label form-label-sm">Observações</label>
          <textarea class="form-control form-control-sm" id="observacoes" rows="3" placeholder="Informações adicionais"></textarea>
        </div>

        <div class="col-12 d-flex gap-2 justify-content-end">
          <button type="reset" class="btn btn-outline-secondary btn-sm">Limpar</button>
          <button type="submit" class="btn btn-primary btn-sm">Salvar Cadastro</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include_once 'page-end.php'; ?>
