<div style="height: 50px"></div> 

<div class="container mt-4">
    <div class="row align-items-center">
    <div class="col-md-10 mx-auto col-lg-5">
        <form action="?pagina-aluno_salvar" method="POST" class="p-4 p-md-5 border rounded-3 bg-light">

        <h1 class="h3 mb-3 fw-normal"><i class="bi bi-person-square"></i>Novo Aluno</h1>
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="nome" name="nome" placeholder="Nome" required> 
            <label for="nome">Nome do Aluno</label>
        </div> 

        <div class="form-check form-check-inline">
            <input type="radio" class="form-check-input" name="sexo" id="sx_femi" value= 0 required> 
            <label for="sx-femi" class="form-check-label">Feminino</label>
        </div>

        <div class="form check fomr-check-inline">
            <input type="radio" class="form-check-input" name="sexo" id="sx_masc" value=1>
            <label for="sx_masc" class="form-check-label">Masculino</label>
        </div>

        <div class="form check fomr-check-inline">
            <input type="radio" class="form-check-input" name="sexo" id="outro" value=2>
            <label for="sx_outro" class="form-check-label">Outros</label>
        </div>

        <div class="form-floating mb-3 mt-3">
            <input type="text" class="form-control" name="sexo" id="not1" placeholder="Nota 1" required>
            <label for="taxa">Nota 1</label>
        </div>

        <div class="form-floating mb-3 mt-3">
            <input type="text" class="form-control" name="sexo" id="not2" placeholder="Nota 2" required>
            <label for="taxa">Nota 2</label>
        </div>
        <div class="form-floating mb-3 botoes">
            <button class="btn btn-lg btn-outline-secundary w-100 mx-2" type="reset">Limpar</button>
            <button class="btn btn-lg btn-outline-primary w-100 mx-2" type="submit">Cadastrar</button>
        </div>
        </form>
    </div>
    </div>
</div>