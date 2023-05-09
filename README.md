# Bday

Esta aplicação "Birthday" se destina a disparar mensagem de aniversário.

Criada a partir do uspdev/starter.

## Funcionalidades

* Dipara e-mail
* Personaliza e-mail por vínculo
* Permite não receber mais e-mail
* Lista aniversariantes
* Exibe foto do aniversariante
* Cria templates de e-mail padrão para cada vínculo
* Envia e-mail teste

## Requisitos

* PHP >= 7.3 (verificar)
* Apache ou Nginx
* Banco de dados (qualquer um suportado pelo Laravel)
* Git
* Composer
* Credenciais para senha única, replicado, wsfoto

## Atualização

Caso você já tenha instalado o sistema e aplique uma nova atualização, sempre deve executar:

    composer install --no-dev
    php artisan migrate


Também deve observar no release se tem alguma outra coisa a ser ajustada, por exemplo o arquivo .env

### Em produção

Para receber as últimas atualizações do sistema rode:

    git pull
    composer install --no-dev
    php artisan migrate

## Instalação

    git clone git@github.com:ecausp/bday.git
    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan migrate

Configure o .env conforme a necessidade

### Email

O gmail utiliza senhas de app (https://support.google.com/accounts/answer/185833?hl=pt-BR) desde maio/2022. Siga os passos para gerar uma senha de app para sua aplicação.

### Apache ou nginx

Deve apontar para a <pasta do projeto>/public, assim como qualquer projeto laravel.

No Apache é possivel utilizar a extensão MPM-ITK (http://mpm-itk.sesse.net/) que permite rodar seu Servidor Virtual com usuário próprio. Isso facilita rodar o sistema como um usuário comum e não precisa ajustar as permissões da pasta storage/.

sudo apt install libapache2-mpm-itk
sudo a2enmod mpm_itk
sudo service apache2 restart
Dentro do seu virtualhost coloque

<IfModule mpm_itk_module>
AssignUserId nome_do_usuario nome_do_grupo
</IfModule>

### Senha única

Cadastre uma nova URL no configurador de senha única utilizando o caminho https://seu_app/callback. Guarde o callback_id para colocar no arquivo .env.

### Banco de dados

    ```    
    php artisan migrate
    ```   
## Enviando emails
O comando `php artisan send:emails` envia e-mails de felicitação para todos os aniversariantes do dia, vinculando cada template de e-mail ao respectivo vínculo do aniversariante. Este comando pode ser adicionado como uma tarefa *cron job* para os e-mails de felicitação serem enviados diariamente.
    
### Usando a plataforma Mailtrap para testes
Utilizando a plataforma [Mailtrap](https://mailtrap.io/) é possível capturar os e-mails enviados sem estes chegarem à caixa de entrada dos destinatários, possibilitando assim testar e analisar o envio de e-mails antes de se colocar em produção.

__Como Utilizar__
    
Após criar e entrar com uma conta é possível gerar as credenciais para envio de e-mail para o sistema utilizado, no caso do Laravel as credenciais seriam semelhantes à figura a seguir:

![image](https://user-images.githubusercontent.com/47902146/206538191-1b75750d-819b-4bc6-a8cf-efd7b8bf993b.png)

Assim, basta substituir tais credenciais no `.env` do projeto e enviar os e-mails normalmente que estes serão capturados na caixa de entrada do Mailtrap sem serem enviados aos seus destinatários.
    
## Problemas e soluções

* Nada até o momento

## Histórico

* 02/09/2022 - Listando aniversariantes
* 25/10/2022 - Personalizando e-mail 
* 07/11/2022 - Enviando e-mail de teste
* 17/11/2022 - Permitindo selecionar templates ativos

## A fazer

* uspdev/replicado - Passar os métodos da classe app/Util/ReplicadoTemp
* uspdev/starter - Variável REPLICADO_USAR_CACHE=0
* uspdev/starter - Require uspdev/wsfoto
* uspdev/starter - Adicionar no readme Contribuindo com o projeto

## Contribuindo com o projeto

### Passos iniciais

Siga o guia no site do [uspdev](https://uspdev.github.io/contribua)

### Padrões de Projeto

Utilizamos a [PSR-2](https://www.php-fig.org/psr/psr-2/) para padrões de projeto. Ajuste seu editor favorito para a especificação.

