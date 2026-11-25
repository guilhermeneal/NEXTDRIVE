# Venda de Veículos

Projeto individual da unidade curricular Aplicações Centradas em Redes (ACR).
Aplicação web em Laravel para consulta e gestão de anúncios de veículos.

## Plano de implementação

1. Base Laravel e modelos relacionados (`Categoria` e `Veiculo`).
2. Área pública: catálogo, pesquisa, ordenação, detalhes e destaque aleatório.
3. Autenticação, permissões e CRUD reservado.
4. Contactos, acabamento responsivo e configuração de deploy.

## Tecnologias

- Laravel 12 e PHP 8.2+
- MySQL
- Blade

## Modelo inicial

Uma categoria (carros, motas ou comerciais) pode conter vários veículos. Cada veículo pertence a uma categoria. O modelo `Veiculo` guardará os dados do anúncio e o URL de uma imagem.

## Execução

É necessário PHP 8.2+, Composer e uma base de dados MySQL. A configuração detalhada será completada nas próximas etapas.

## Contas e permissões

- Os visitantes podem consultar o catálogo e criar uma conta em `/registo`.
- Os utilizadores autenticados têm uma área de conta em `/conta`.
- A gestão de veículos e categorias está reservada a administradores.
- Para promover uma conta já registada, execute `php artisan usuarios:promover-admin email@exemplo.pt`.
- Para entrar no Laragon, use `http://localhost/NEXTDRIVE/login` e `http://localhost/NEXTDRIVE/registo`.

O Laravel Breeze está instalado como dependência de desenvolvimento. Os controllers de registo e sessão e o pedido PHP de login seguem o scaffolding Breeze, mantendo os formulários Blade e o layout NextDrive. O login limita tentativas repetidas; o logout invalida a sessão. O registo cria sempre uma conta normal e não aceita permissões administrativas enviadas pelo formulário.

| Perfil | Permissões |
| --- | --- |
| Visitante | Consultar veículos, categorias e contactos; registar-se ou iniciar sessão. Precisa de iniciar sessão para pedir uma compra ou reserva. |
| Utilizador | Todas as páginas públicas, pedidos de compra/reserva e respetivo acompanhamento na área `/conta`. |
| Administrador | Gestão CRUD de veículos e categorias, consulta de mensagens e gestão dos pedidos. Não pode criar pedidos de compra ou reserva. |

Os pedidos de compra e reserva ficam pendentes até a equipa os atualizar. Não processam pagamentos nem confirmam automaticamente uma reserva. Quando um administrador conclui um pedido de compra, o veículo passa a vendido.

As rotas de gestão exigem a sessão `auth` e o middleware `admin`. A coluna `users.is_admin` define o perfil; uma conta só é promovida através do comando Artisan indicado acima.

## Upload de imagens (Cloudinary)

Configure `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY` e `CLOUDINARY_API_SECRET` no `.env` usando os valores da consola Cloudinary. Nunca publique o API secret.

Os formulários de gestão aceitam imagens JPG, PNG e WebP até 5 MB. A migration `2026_11_23_000001_add_cloudinary_images_to_catalog` acrescenta os campos de imagem para veículos e categorias; execute `php artisan migrate` depois de atualizar o projeto.

## Deploy no Render

O deploy Docker, a configuração do Aiven e do Cloudinary e a criação do primeiro administrador estão descritos em [docs/render-setup.md](docs/render-setup.md).

## Base de dados Aiven

Para criar o serviço MySQL no Aiven, configurar o `.env` com TLS e executar as migrations, segue [docs/aiven-setup.md](docs/aiven-setup.md). Mantém os dados de ligação e a palavra-passe fora do GitHub.
