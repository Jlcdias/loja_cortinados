# Casa Cortina — Loja Online de Cortinados e Afins

Aplicação web desenvolvida em **Laravel 11 (MVC)** com base de dados **MySQL**, sistema de autenticação **Laravel Breeze**, upload de imagens com **Cloudinary** e preparada para deploy em **Render (Docker)** com base de dados **Aiven.io**.

---

## 1. Estrutura de Dados e Modelos

| Modelo | Tabela | Descrição | Relações Eloquent |
| :--- | :--- | :--- | :--- |
| `User` | `users` | Utilizadores da loja (inclui campo `isAdmin` booleano) | `hasMany(Curtain)`, `hasMany(Order)` |
| `Collection` | `collections` | Coleções/Categorias de cortinados e afins (`name`, `description`, `img`) | `hasMany(Curtain)` |
| `Curtain` | `curtains` | Artigos da loja (`name`, `description`, `fabric`, `dimensions`, `color`, `img`, `price`, `owner_id`, `collection_id`) | `belongsTo(Collection)`, `belongsTo(User)`, `hasMany(Order)` |
| `Order` | `orders` | Encomendas realizadas por clientes (`client_id`, `curtain_id`, `date`) | `belongsTo(User)`, `belongsTo(Curtain)` |

---

## 2. Credenciais de Teste (após Seed)

| Perfil | Email | Palavra-passe | Permissões |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin@casacortina.pt` | `admin123` | Gestão CRUD de Artigos e Coleções (não pode efetuar compras) |
| **Cliente** | `cliente@casacortina.pt` | `cliente123` | Consultar catálogo, comprar artigos e ver "As Minhas Encomendas" |

---

## 3. Funcionalidades Implementadas

- **Área Pública (Guest)**:
  - Catálogo de cortinados e afins (`/`) com filtro por coleção, pesquisa por texto, botões de ordenação ascendente/descendente (Preço, Nome, Recentes) e paginação.
  - Página de detalhes pública de cada Artigo (`/cortinados/{id}`) com imagem grande, ficha técnica completa e link para a coleção.
  - Listagem pública de Coleções (`/colecoes`) com pesquisa, ordenação e paginação.
  - Página de detalhes pública de cada Coleção (`/colecoes/{id}`) com imagem grande e listagem dos artigos pertencentes à coleção (relação 1:N).
  - **Destaque Aleatório** presente nas páginas públicas (listas e detalhes), renovado a cada refresh.
  - Página de Contactos (`/contactos`) com informações da loja e formulário funcional de envio de email.
  - Interface totalmente **responsive** (desktop, tablet e telemóvel).
- **Área Reservada (Autenticada)**:
  - Registo, Login, Recuperação de palavra-passe, Perfil e Logout (Laravel Breeze).
  - Clientes: podem efetuar compras e consultar "As Minhas Encomendas" (`/encomendas`).
  - Administradores: podem criar, editar e eliminar Artigos e Coleções com validação de campos, mensagens personalizadas em português e upload via widget **Cloudinary** (com alternativa local).

---

## 4. Instalação Local (Laragon / XAMPP)

1. Abrir a pasta do projeto no terminal e instalar as dependências:
   ```bash
   composer install
   npm install && npm run build
   ```
2. Copiar o ficheiro `.env.example` para `.env` (se necessário) e configurar a base de dados MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=loja_cortinados_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Gerar chave da aplicação, criar tabelas, popular dados iniciais e ligar o disco público:
   ```bash
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```
4. Iniciar o servidor local:
   ```bash
   php artisan serve
   ```
   Aceder em `http://127.0.0.1:8000`.

---

## 5. Deploy (GitHub + Aiven.io + Cloudinary + Render)

1. **Base de Dados (Aiven.io)**:
   - Criar um serviço MySQL no Aiven.io e colocar as variáveis `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` no `.env`.
   - Executar localmente `php artisan migrate:fresh --seed` apontando para o Aiven.io para criar e popular as tabelas.
2. **Imagens (Cloudinary)**:
   - Criar um Upload Preset *unsigned* no painel do Cloudinary (ex: `lojacortinados_preset`).
   - Configurar `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_UPLOAD_PRESET`, `CLOUDINARY_API_KEY` e `CLOUDINARY_API_SECRET`.
3. **Alojamento (Render via Docker)**:
   - Enviar o projeto para um repositório no **GitHub**.
   - No **Render**, criar um novo **Web Service** ligado ao repositório, escolher a linguagem **Docker** (o projeto já inclui `Dockerfile` e `.dockerignore`), selecionar o plano gratuito e adicionar todas as variáveis do `.env` na secção **Environment Variables**.
   - Clicar em **Deploy Web Service**.
