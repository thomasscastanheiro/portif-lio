<?php
// MODEL: disponibiliza os dados das páginas.
class Pagina
{
    public function buscar(string $slug): ?array
    {
        $paginas = [
            'inicio' => [
                'slug' => 'Inicio',
                'titulo' => 'Thomas Castanheiro',
                'descricao' => 'Seja bem-vindo ao meu portifólio profissional!'
            ],
            'sobre' => [
                'slug' => 'Sobre',
                'titulo' => 'Um pouco sobre mim',
                'descricao' => ''
            ],
            'contato' => [
                'slug' => 'Contato',
                'titulo' => 'Bora construir algo incrível juntos?',
                'descricao' => 'Disponível para projetos full stack, consultoria técnica ou um café virtual. Resposta em até 24h.'
            ]
        ];

        return $paginas[$slug] ?? null;
    }
}
