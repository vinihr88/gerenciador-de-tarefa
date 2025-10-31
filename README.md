# Gerenciador de Tarefas (PHP + MySQL)

## Requisitos
- XAMPP (Apache + MySQL + PHP) ou PHP CLI + MySQL;

## Instalação
1. Importe o schema do banco:
   - Abra o `phpMyAdmin` (ex.: `http://localhost/phpmyadmin`).
   - Execute o conteúdo de `db/schema.sql` para criar o banco `tasks_app`.
2. Configure credenciais (opcional):
   - Edite `config/config.php` caso use usuário/senha diferentes de `root`/vazio.
3. Coloque o projeto em `htdocs/xampp` (já está) e acesse:
   - Via Apache: `http://localhost/xampp/public/` (ou conforme VirtualHost).
   - Via PHP embutido: `php -S 127.0.0.1:8000 -t public` e acesse `http://127.0.0.1:8000/`.

## Funcionalidades (MVP)
- Cadastro e login de usuários.
- CRUD de tarefas com prioridade e prazo.
- Atribuição de responsável.
- Filtros de status, prioridade, responsável e busca por texto.
- Quadro Kanban com mudança de status.

## Dicas
- Ajuste `base_url` em `config/config.php` se publicar em subpasta.
- Para notificação por e-mail, adicionar integração posteriormente.

## Importar para Trello (Automatizado)
- Requer chave e token da API do Trello.
- Obtenha em: `https://trello.com/app-key` (chave) e gere um token nessa mesma página.

### Via script PowerShell
- Arquivo: `scripts/trello_import.ps1` (usa `docs/trello-import.csv`).
- Executar no PowerShell:
  - `powershell -ExecutionPolicy Bypass -File scripts/trello_import.ps1 -ApiKey "SUA_CHAVE" -Token "SEU_TOKEN" -BoardName "Gerenciador de Tarefas - MVP" -PermissionLevel private`
  - Parâmetros opcionais:
    - `-CsvPath "docs/trello-import.csv"` para usar outro CSV.
    - `-OrgId "ID_DA_ORGANIZACAO"` para criar o board dentro de um time.
    - `-PermissionLevel private|org|public` para controlar a visibilidade do board.
    - `-MemberEmails "email1@exemplo.com,email2@exemplo.com"` para enviar convites.
    - `-MemberType normal|admin|observer` para definir o papel do convidado no board.
    - `-BoardId "ID_DO_BOARD"` ou `-BoardUrl "https://trello.com/b/<shortLink>/..."` para convidar em um board já existente (não cria novo).
    - Suporte a campos adicionais no CSV: `Checklist` (itens separados por `|` ou `;`), `AttachmentUrls` (URLs separadas por `,` ou `|`), `Members` (usernames do Trello separados por `,` ou `|`).

Observações sobre acesso ao board
- Se `PermissionLevel=private`, você precisa estar logado na mesma conta que gerou o token para acessar o link.
- Se `PermissionLevel=org`, membros da organização podem acessar.
- Se `PermissionLevel=public`, qualquer pessoa com o link acessa (use com cuidado).

Exemplo completo (board na organização com convites)
- `powershell -ExecutionPolicy Bypass -File scripts/trello_import.ps1 -ApiKey "SUA_CHAVE" -Token "SEU_TOKEN" -BoardName "Gerenciador - MVP" -PermissionLevel org -OrgId "ID_ORG" -MemberEmails "pessoa1@empresa.com,pessoa2@empresa.com" -MemberType normal`

### Alternativa: Power-Up CSV Importer (Trello Premium)
- Ative o Power-Up “CSV Importer” no board e importe `docs/trello-import.csv` mapeando colunas:
  - `List Name`, `Title`, `Description`, `Labels`, `Due Date`.
Exemplo para convidar no board existente
- `powershell -ExecutionPolicy Bypass -File scripts/trello_import.ps1 -ApiKey "SUA_CHAVE" -Token "SEU_TOKEN" -BoardUrl "https://trello.com/b/SHORTLINK/nome-do-board" -MemberEmails "vinicius.h.mendes@aluno.senai.br" -MemberType normal`
Campos do CSV suportados
- `List Name`: nome da lista onde o card será criado (ex.: Backlog, A Fazer, Em Progresso, Revisão/Testes, Concluído).
- `Title`: título do card.
- `Description`: descrição clara da tarefa.
- `Labels`: lista de labels separadas por `,` (ex.: Feature, Bug, Chore).
- `Due Date`: data de entrega (ISO ou reconhecida pelo Trello).
- `Checklist`: subtarefas separadas por `|` ou `;`.
- `AttachmentUrls`: links para anexar ao card (URLs separadas por `,` ou `|`).
- `Members`: usernames do Trello (os usuários precisam ser membros do board; se não encontrados, o script emite um aviso e segue).