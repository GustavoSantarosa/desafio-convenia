[Voltar](./../README.md)

# Resumo do Desenvolvimento do Projeto

Com base no pdf e csv fonecidos, aqui esta um resumo do desenvolvimento do projeto.

## Fase 1: Análise de Requisitos
- Com base no pdf, foram identificados os requisitos do desafio

<p align="center">
    <img src="images/image.png" width="100%">
</p>

## Fase 2: Planejamento

- Definição das tecnologias a serem utilizadas no projeto
- Criação do repositório no GitHub para controle de versão
- Linguagem utilizada php 8.4.10 e laravel 12.
- Banco de dados especifico nao foi mencionado, porem optei por utilizar mysql, por ser amplamente utilizado e suportado pelo laravel.
- Para testes automatizados, utilizei o pestphp, que é uma ferramenta moderna e simples para escrever testes em PHP baseado no PHPUnit.
- Utilização do Docker para criar um ambiente de desenvolvimento consistente e isolado.

## Fase 3: Preparação do Ambiente de Desenvolvimento

- Configuração inicial do ambiente de desenvolvimento com Docker utilizando supervisor para gerenciar os processos de fila e servidor web com swoole
    - Neste caso, eu poderia ter utilizado o server comum do artisan, porem optei por utilizar o swoole para melhorar a performance do servidor web, por ser assíncrono e suportar múltiplas conexões simultâneas. Alem de ser simples de configurar com o laravel octane. Faz sentido, ja iniciar o desenvolvimento por ele, pois la na frente, a mudança posterior, pode acarretar em mais trabalho. pois a forma como o laravel faz o boot dos containers, muda um pouco.
    - Reaproveitei um dos meus dockerfile que costumo utilizar em meus projetos laravel.
- Iniciado o projeto do laravel com a configuração básica, com pestphp ja pre configurado.
- Configurado algumas regras no pint para manter o padrão de código consistente que costumo utilizar nos meus projetos como apoio.

