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

* PHP 7.3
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

### Cache (opcional)

Algumas partes podem usar cache ([https://github.com/uspdev/cache](https://github.com/uspdev/cache)). Para utilizá-lo você precisa instalar e configurar o memcached no mesmo servidor da aplicação.

    apt install memcached
    vim /etc/memcached.conf
        I = 5M
        -m 128

    /etc/init.d/memcached restart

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

* DEV
    ```    
    php artisan migrate:fresh --seed
    ```

* Produção
    ```    
    php artisan migrate
    ```   

### Supervisor (opcional)

Para as filas de envio de email o sistema precisa de um gerenciador que mantenha rodando o processo que monitora as filas. O recomendado é o **Supervisor**. No Ubuntu ou Debian instale com:

    sudo apt install supervisor

Modelo de arquivo de configuração. Como **`root`**, crie o arquivo `/etc/supervisor/conf.d/chamados_queue_worker_default.conf` com o conteúdo abaixo:

    [program:chamados_queue_worker_default]
    command=/usr/bin/php /home/sistemas/chamados/artisan queue:listen --queue=default --tries=3 --timeout=60
    process_num=1
    username=www-data
    numprocs=1
    process_name=%(process_num)s
    priority=999
    autostart=true
    autorestart=unexpected
    startretries=3
    stopsignal=QUIT
    stderr_logfile=/var/log/supervisor/chamados_queue_worker_default.log

Ajustes necessários:

    command=<ajuste o caminho da aplicação>
    username=<nome do usuário do processo do chamados>
    stderr_logfile = <aplicacao>/storage/logs/<seu arquivo de log>

Reinicie o **Supervisor**

    sudo supervisorctl reread
    sudo supervisorctl update
    sudo supervisorctl restart all

## Problemas e soluções

* Nada até o momento

## Histórico

* 02/09/2022 - Listando aniversariantes
* 25/10/2022 - Personalizando e-mail 
* 07/11/2022 - Enviando e-mail de teste
* 17/11/2022 - Permitindo selecionar templates ativos

## Todo

* uspdev/replicado - Passar os métodos da classe app/Util/ReplicadoTemp
* uspdev/starter - Variável REPLICADO_USAR_CACHE=0
* uspdev/starter - Require uspdev/wsfoto
* uspdev/starter - Adicionar no readme Contribuindo com o projeto

## Contribuindo com o projeto

### Passos iniciais

Siga o guia no site do [uspdev](https://uspdev.github.io/contribua)

### Padrões de Projeto

Utilizamos a [PSR-2](https://www.php-fig.org/psr/psr-2/) para padrões de projeto. Ajuste seu editor favorito para a especificação.

