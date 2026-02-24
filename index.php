<?php
$titulo = 'Dashboard';
include_once 'page-ini.php';
?>
<div class="panel hero-panel mb-3">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h1 class="h5 mb-1 fw-bold">Painel Principal</h1>
            <p class="text-body-secondary small mb-0">Area para cadastros, relatorios e gestao da aplicacao.</p>
        </div>
        <div class="d-flex gap-2"></div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-4">
        <div class="panel metric-card h-100">
            <div class="small text-body-secondary">Cadastros Hoje</div>
            <div class="metric-value">128</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="panel metric-card h-100">
            <div class="small text-body-secondary">Relatorios Gerados</div>
            <div class="metric-value">54</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="panel metric-card h-100">
            <div class="small text-body-secondary">Usuarios Online</div>
            <div class="metric-value">19</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="panel h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="h6 mb-0 fw-bold">Ultimos Cadastros</h2>
                <button class="btn btn-light btn-sm border">Filtrar</button>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nome</th>
                            <th>Tipo</th>
                            <th>Status</th>
                            <th>Criado em</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Empresa Alfa</td>
                            <td>Cliente</td>
                            <td><span class="badge text-bg-success">Ativo</span></td>
                            <td>24/02/2026</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Fornecedor Delta</td>
                            <td>Fornecedor</td>
                            <td><span class="badge text-bg-warning">Pendente</span></td>
                            <td>23/02/2026</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Projeto Orion</td>
                            <td>Projeto</td>
                            <td><span class="badge text-bg-success">Ativo</span></td>
                            <td>22/02/2026</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="panel h-100">
            <h2 class="h6 mb-3 fw-bold">Cadastro Rapido</h2>
            <form id="form-cadastro" class="row g-2">
                <div class="col-12">
                    <label class="form-label form-label-sm mb-1" for="nome">Nome</label>
                    <input id="nome" type="text" class="form-control form-control-sm" placeholder="Digite o nome" />
                </div>
                <div class="col-12">
                    <label class="form-label form-label-sm mb-1" for="tipo">Tipo</label>
                    <select id="tipo" class="form-select form-select-sm">
                        <option value="">Selecione</option>
                        <option>Cliente</option>
                        <option>Fornecedor</option>
                        <option>Projeto</option>
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label form-label-sm mb-1" for="status">Status</label>
                    <select id="status" class="form-select form-select-sm">
                        <option>Ativo</option>
                        <option>Pendente</option>
                        <option>Inativo</option>
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label form-label-sm mb-1" for="data">Data</label>
                    <input id="data" type="date" class="form-control form-control-sm" />
                </div>
                <div class="col-12 d-grid mt-2">
                    <button type="submit" class="btn btn-primary btn-sm">Salvar Cadastro</button>
                </div>
            </form>
            <div id="mensagem" class="small text-success mt-2" style="display: none"></div>
        </div>
    </div>
</div>
<?php include_once 'page-end.php'; ?>


