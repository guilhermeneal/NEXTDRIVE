# Ligar o projeto ao Aiven MySQL

O `.env` não é enviado para o GitHub. Mantém nele a palavra-passe e o endereço privados do teu serviço.

## Criar o serviço

1. Entra na [consola Aiven](https://console.aiven.io/) e abre ou cria um projeto.
2. Escolhe **Create service** e depois **MySQL**. Seleciona a cloud, região e plano; cria o serviço.
3. Espera que o estado passe a **Running**.
4. Na página **Overview**, abre **Connection information**. Guarda o host, porta, base de dados, utilizador e palavra-passe apresentados.
5. Ainda nessa secção, descarrega o **CA certificate** e guarda-o num local que não seja apagado. Por exemplo, `C:\laragon\www\NEXTDRIVE\storage\certs\ca.pem`.

## Configurar o Laravel

No `.env` local, substitui os valores da base de dados local pelos dados do serviço:

```dotenv
DB_CONNECTION=mysql
DB_HOST=HOST_MOSTRADO_NO_AIVEN
DB_PORT=PORTA_MOSTRADA_NO_AIVEN
DB_DATABASE=defaultdb
DB_USERNAME=avnadmin
DB_PASSWORD="PALAVRA_PASSE_DO_AIVEN"
MYSQL_ATTR_SSL_CA="C:/laragon/www/NEXTDRIVE/storage/certs/ca.pem"
```

Usa os valores reais apresentados na consola; o nome da base de dados e o utilizador podem ser diferentes. No `.env`, mantém a palavra-passe entre aspas se tiver espaços ou caracteres como `#`. Não coloques credenciais no README, no `.env.example` nem no GitHub.

Depois, abre o terminal na pasta do projeto e executa:

```powershell
php artisan config:clear
php artisan migrate:status
php artisan migrate
```

O `migrate:status` confirma se o Laravel consegue falar com o servidor antes de criar as tabelas. A opção CA em `config/database.php` usa o certificado fornecido pelo Aiven e pede ao PDO MySQL para verificar o certificado do servidor.

Se a ligação falhar, confirma que o serviço está **Running**, que host e porta foram copiados corretamente e que o ficheiro CA existe no caminho indicado. Para usar o Aiven no Render, configura as mesmas variáveis no painel do serviço Render e disponibiliza o CA certificate no ambiente do container; não uses o caminho local do Laragon no Render.
