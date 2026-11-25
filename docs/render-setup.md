# Deploy do NextDrive no Render

O serviço usa Docker, PHP-FPM e Nginx. A base de dados continua no Aiven e as imagens continuam no Cloudinary. O `render.yaml` descreve o serviço; o container aplica as migrations ao iniciar.

## 1. Antes de publicar

1. Faz commit e push da branch `main` para o GitHub.
2. No Cloudinary, gera uma nova API Secret antes do deploy. A secret anterior apareceu numa saída de terminal; atualiza também o `.env` local com a nova.
3. Gera uma chave de produção na pasta do projeto:

   ```powershell
   php artisan key:generate --show
   ```

   Copia o resultado para o campo `APP_KEY` do Render. Usa uma chave própria para produção; não reutilizes a chave local.

## 2. Criar o serviço

1. No Render, escolhe **New > Blueprint** e liga o repositório GitHub `NEXTDRIVE`.
2. O Render lê o `render.yaml` e configura um serviço web Docker na região de Frankfurt.
3. No serviço, abre **Environment** e preenche os valores marcados como não sincronizados:
   - `APP_KEY`: chave de produção gerada acima.
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`: dados do serviço MySQL no Aiven.
   - `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY`, `CLOUDINARY_API_SECRET`: dados do ambiente Cloudinary, incluindo a secret nova.

Não importes o `.env` local para o Render; contém configurações específicas do Laragon. Em produção, a aplicação usa o domínio fornecido pelo Render em `RENDER_EXTERNAL_URL` e remove qualquer caminho acidental da URL base.

## 3. Certificado TLS do Aiven

No serviço Render, em **Environment > Secret Files**, cria um ficheiro chamado `aiven-ca.pem` e cola o conteúdo completo do CA certificate descarregado do Aiven, incluindo as linhas `BEGIN CERTIFICATE` e `END CERTIFICATE`.

O `render.yaml` aponta `MYSQL_ATTR_SSL_CA` para `/etc/secrets/aiven-ca.pem`. O container verifica a existência do certificado antes de iniciar e exige TLS para a ligação MySQL.

## 4. Primeiro administrador

Depois do primeiro deploy, cria uma conta em `https://<serviço>.onrender.com/registo`. No Render, abre o **Shell** do serviço e executa:

```sh
php artisan usuarios:promover-admin email@exemplo.pt
```

Substitui pelo email usado no registo. As contas novas são utilizadores normais até serem promovidas.

## O que acontece no deploy

- O Docker instala as dependências PHP sem dependências de desenvolvimento.
- O container corre `php artisan migrate --force` e prepara as caches de produção antes de iniciar Nginx e PHP-FPM.
- A rota `/up` é usada como health check.
- A tabela `sessions` guarda sessões no Aiven; não são guardadas apenas no disco temporário do Render.
- Os uploads de imagens são enviados para Cloudinary.

Se o deploy falhar, consulta **Events** e **Logs** no Render. Um erro de ligação à base de dados normalmente indica um host/porta/password incorretos ou um CA certificate em falta.
