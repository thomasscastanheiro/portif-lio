<section class="hero" aria-labelledby="titulo-pagina">
    <span class="etiqueta">PORTIFÓLIO</span>
    <h1 id="titulo-pagina"><?= htmlspecialchars($pagina['titulo'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="introducao"><?= htmlspecialchars($pagina['descricao'], ENT_QUOTES, 'UTF-8') ?></p>
    <a class="botao" href="?pagina=sobre">Clique para saber mais!<span aria-hidden="true">→</span></a>
</section>

<section class="secao" aria-labelledby="titulo-recursos">
    <h2 id="titulo-recursos">Habilidades</h2>
    <div class="grade">
        <article class="cartao">
            <span class="numero">01</span>
            <h3>JavaScript</h3>
            <p>Para tornar as páginas dinâmicas e interativas.</p>
        </article>
        <article class="cartao">
            <span class="numero">02</span>
            <h3>PHP</h3>
            <p>Linguagem back-end para desenvolver sites e aplicações.</p>
        </article>
        <article class="cartao">
            <span class="numero">03</span>
            <h3>Java</h3>
            <p>Linguagem de POO para criar softwares, aplicativos e sistemas.</p>
        </article>
        <article class="cartao">
            <span class="numero">04</span>
            <h3>Python</h3>
            <p>Linguagem usada principalmente para inteligência artificial, análise de dados, automação de tarefas e desenvolvimento web.</p>
        </article>
        <article class="cartao">
            <span class="numero">05</span>
            <h3>Front-End</h3>
            <p>Usado para criar a parte visual e interativa dos sites.</p>
        </article>
        <article class="cartao">
            <span class="numero">06</span>
            <h3>Back-End</h3>
            <p>Parte invisível dos sites, responsável por processar os dados, aplicar regras, garantir a segurança e se comunicar com o banco de dados.</p>
        </article>
    </div>
</section>
