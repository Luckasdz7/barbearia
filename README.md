# barbearia# 💈 Navalha & Tradição

Sistema web de agendamento para barbearia, voltado para o cliente. O usuário cria uma conta, escolhe o barbeiro, o serviço, o dia e a hora, e o agendamento fica salvo no banco de dados.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)



## Funcionalidades

- Cadastro e login de clientes
- Página inicial com barbeiros, serviços e preços carregados do banco
- Agendamento com escolha de barbeiro, serviço, dia e hora
- Consulta dos horários livres sem recarregar a página
- Bloqueio de horários ocupados ou que já passaram
- Lista dos próximos horários, com opção de cancelar
- Layout adaptado para celular

## Tecnologias

| Tecnologia | Uso no projeto |
| --- | --- |
| PHP | Regras do sistema, sessão e acesso ao banco com PDO |
| MySQL / MariaDB | Armazenamento dos dados |
| JavaScript | Abas do login, resumo do agendamento e busca de horários com `fetch` |
| HTML e CSS | Estrutura e aparência das telas |
| XAMPP | Servidor local |

## Arquitetura

O projeto segue o padrão **MVC** (Model, View, Controller). Todo acesso passa pelo `index.php`, que identifica a página pedida e chama o controller correspondente.



- **Model:** faz as consultas no banco de dados
- **View:** monta as telas em HTML
- **Controller:** recebe o pedido, busca os dados no Model e entrega para a View

## Estrutura de pastas

```text
trabalho_barbearia/
├── config/
│   ├── conexao.php
│   └── funcoes.php
├── controllers/
│   ├── AgendamentoController.php
│   └── ClienteController.php
├── models/
│   ├── Agendamento.php
│   ├── Barbeiro.php
│   ├── Cliente.php
│   └── Servico.php
├── views/
│   ├── agendar.php
│   ├── erro-banco.php
│   ├── inicio.php
│   ├── login.php
│   ├── meus-horarios.php
│   ├── rodape.php
│   └── topo.php
├── fontes/
├── img/
├── banco.sql
├── index.php
├── principal.html
├── script.js
└── style.css
```

## Banco de dados

| Tabela | Conteúdo |
| --- | --- |
| `clientes` | Nome, e-mail, celular e senha |
| `barbeiros` | Nome, especialidade e foto |
| `servicos` | Nome, descrição e preço |
| `agendamentos` | Liga cliente, barbeiro e serviço a uma data e hora |

A tabela `agendamentos` tem duas regras `UNIQUE`. Elas impedem que um barbeiro atenda dois clientes no mesmo horário e que um cliente marque dois barbeiros ao mesmo tempo.

## Como executar

**Pré-requisito:** [XAMPP](https://www.apachefriends.org/pt_br/index.html) instalado.

1. Clone o repositório dentro da pasta `htdocs` do XAMPP:

   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/SEU-USUARIO/trabalho_barbearia.git
   ```

2. Inicie o **Apache** e o **MySQL** no painel do XAMPP.

3. Acesse no navegador:

   ```text
   http://localhost/trabalho_barbearia/
   ```

4. Crie uma conta. O banco `barbearia` é criado automaticamente no primeiro uso.

Se preferir criar o banco manualmente, importe o arquivo `banco.sql` pelo phpMyAdmin antes de abrir o site. Se o seu MySQL usa senha ou outra porta, ajuste os dados em `config/conexao.php`.

## Como funciona um agendamento

1. O cliente escolhe o barbeiro e o dia.
2. O JavaScript pergunta ao PHP quais horários estão livres.
3. O PHP consulta o banco e responde em JSON.
4. O cliente escolhe o serviço e a hora, e o botão de confirmar é liberado.
5. O PHP confere tudo de novo e salva o agendamento.

## Segurança e limitações

- As consultas com dados do usuário são preparadas com PDO, para evitar SQL Injection.
- Os textos digitados pelos usuários são tratados antes de aparecer na tela.
- Cada cliente só consegue ver e cancelar os próprios horários.

> ⚠️ Projeto acadêmico, feito para rodar localmente. Nesta versão as senhas são salvas sem hash, portanto não use senhas reais nem publique o sistema na internet sem essa melhoria.

## Melhorias futuras

- [ ] Salvar as senhas com hash
- [ ] Recuperação de senha
- [ ] Área do barbeiro para acompanhar a agenda

## Autor

Desenvolvido por **Lucas Daniel** como projeto acadêmico.
Video sobre o projeto: https://youtu.be/zjBcrUO6vTM
