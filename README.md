# Sistema Web de Cadastro e Gestão de Produtos para Feira Livre

Trabalho prático avaliativo da disciplina **Desenvolvimento Web I** — **FATEC Ilha Solteira** (Curso de Tecnologia em Desenvolvimento de Software Multiplataforma — 1º Semestre).

- **Docente:** Prof. Me. Marcos Antonio Estremote (`estremot@gmail.com`)
- **Alunos (Dupla):** Claudio Marcelo de Souza Inhã e Victor Pena Maiolino
- **Tecnologias:** HTML5 Semântico, CSS3, JavaScript, Bootstrap 5 (CDN), SweetAlert2 (CDN), PHP 8 (`mysqli`) e MySQL/MariaDB (XAMPP)

---

## Arquitetura do Projeto (Padrão Modular em Camadas)

Estruturado seguindo o modelo modular visto em sala (`fatec2026-2`):

```text
trabalho_dw1/
├── conecta.php             # Conexão mysqli centralizada + auto-criação do banco/tabelas
├── banco-tipoproduto.php   # Camada DAO (CRUD) da tabela tipoproduto (ORDER BY codtipo ASC)
├── banco-produto.php       # Camada DAO (CRUD) da tabela produto + filtros + exclusão segura
├── banco-fotos.php         # Camada DAO (1:N) da tabela fotos + upload seguro na pasta fotos/
├── cabecalho.php           # Template global (Bootstrap 5, Bootstrap Icons, SweetAlert2, CSS)
├── barra.php               # Barra de navegação superior com dropdowns Cadastros e Listar
├── rodape.php              # Rodapé institucional e inclusão dos scripts JS
├── index.php               # Página inicial de boas-vindas com resumo e atalhos rápidos
├── produto.php             # Formulário de cadastro de produto + múltiplas fotos + modal novo tipo
├── addproduto.php          # Controlador de inserção de produto e fotos
├── listaproduto.php        # Listagem geral com busca/filtro GET, carrossel em modal e SweetAlert2
├── editaproduto.php        # Formulário de edição de produto e gestão de fotos existentes/novas
├── atualizaproduto.php     # Controlador de atualização de produto e fotos
├── removeproduto.php       # Controlador de exclusão segura (remove fotos no banco e em fotos/)
├── tipoproduto.php         # Formulário de cadastro de categoria (tipoproduto)
├── addtipoproduto.php      # Controlador de inserção de categoria
├── listatipoproduto.php    # Listagem de categorias com link clicável de produtos vinculados
├── editatipoproduto.php    # Formulário de edição de categoria
├── atualizatipoproduto.php # Controlador de atualização de categoria
├── removetipoproduto.php   # Controlador de exclusão protegida de categoria (ON DELETE RESTRICT)
├── produtos_tipo.php       # Nova guia listando produtos vinculados a uma categoria (?codtipo=...)
├── salvatipo_ajax.php      # Endpoint JSON para cadastro rápido de tipo via SweetAlert2 + AJAX
├── addfoto_ajax.php        # Endpoint JSON para envio de foto direto no carrossel em modal
├── removefoto_ajax.php     # Endpoint JSON para exclusão individual de foto
├── css/
│   └── style.css           # Identidade visual Feira Livre, animações e responsividade
├── js/
│   ├── mascaras.js         # Máscaras de moeda (R$), data (DD/MM/AAAA) e quantidade
│   ├── validacao.js        # Validações client-side e cálculo de status de validade
│   ├── fotos.js            # DOM dinâmico de múltiplas fotos + modal AJAX de novo tipo
│   └── galeria.js          # Controle do Bootstrap Carousel no modal de fotos
├── database/
│   └── banco.sql           # Script DDL/DML oficial pronto para importar no phpMyAdmin (XAMPP)
└── fotos/                  # Pasta de armazenamento das fotografias enviadas
```

---

## Como Executar no XAMPP

1. Inicie os módulos **Apache** e **MySQL** no XAMPP.
2. **(Opcional)** Importe `database/banco.sql` no **phpMyAdmin** (`http://localhost/phpmyadmin`) para carregar também os dados iniciais de exemplo. *(Mesmo sem importar manualmente, `conecta.php` cria automaticamente o banco `feiralivre` e as três tabelas na primeira abertura.)*
3. Copie a pasta do projeto para o `htdocs` do XAMPP:
   - **Windows:** `C:\xampp\htdocs\trabalho_dw1`
   - **Linux (`/opt/lampp/htdocs`):**
     ```bash
     sudo cp -r /home/claudiom/trabalho_dw1 /opt/lampp/htdocs/trabalho_dw1
     sudo chown -R daemon:daemon /opt/lampp/htdocs/trabalho_dw1/fotos
     ```
4. Acesse no navegador: **`http://localhost/trabalho_dw1/index.php`**
