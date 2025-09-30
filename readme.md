# CRUD de Livros em PHP

Este projeto é um CRUD simples de livros, feito em PHP puro, sem banco de dados, utilizando um arquivo `.txt` para armazenamento.

## Funcionalidades

- **Adicionar livro:** Informe título e autor e clique em "Adicionar Livro".
- **Listar livros:** Todos os livros cadastrados aparecem em uma tabela.
- **Editar livro:** Clique em "Editar" ao lado do livro, altere os dados e salve.
- **Apagar livro:** Clique em "Apagar" para remover um livro da lista.

## Como funciona

- Cada livro é salvo como uma linha JSON no arquivo `livros.txt`.
- Ao editar, o sistema substitui a linha correspondente.
- Ao apagar, a linha é removida do arquivo.
- O sistema evita duplicação ao atualizar a página após adicionar ou editar.

## Como usar

1. **Requisitos:**  
   - PHP instalado (ex: XAMPP).

2. **Instalação:**  
   - Coloque os arquivos `index.php` e `livros.txt` (pode estar vazio) na mesma pasta do seu servidor local.

3. **Acesso:**  
   - Abra o navegador e acesse `http://localhost/sua-pasta/index.php`.

4. **Observações:**  
   - O arquivo `livros.txt` precisa ter permissão de escrita.
   - O sistema não utiliza banco de dados, apenas o arquivo texto.

## Estrutura dos arquivos

- `index.php` — Código principal do CRUD.
- `livros.txt` — Arquivo onde os livros são armazenados.

## Contato

Se tiver dúvidas ou sugestões, fique à vontade para abrir uma issue ou entrar em contato via:

E-mail: christianmatheus1.102005@gmail.com

---

*Feito com ❤️ e PHP simples para aprendizado.*

*Christian Matheus Oliveira Chaves*