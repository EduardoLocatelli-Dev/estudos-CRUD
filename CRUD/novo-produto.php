<h1>Novo Produto</h1>
<form action="?page=salvar">
    <input type="hidden" name="acao" value="cadastrar">
    <div class="mb-3">
        <label>Produto</label>
        <input type="text" class="form-control" name="produto">
    </div>
    <div class="mb-3">
        <label>Descrição</label>
        <input type="text" class="form-control" name="descricao">
    </div>
    <div class="mb-3">
        <label>Valor</label>
        <input type="text" class="form-control" name="valor">
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Cadastrar</button>
    </div>
</form>