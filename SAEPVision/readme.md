Logins (senha 123456): fotografo1@email.com, fotografo2@gmail.com, fotografo3@gmail.com,                     
 usuario1@gmail.com, usuario2@gmail.com, usuario3@gmail.com


Estrutura
  index.php          página principal (View)
  Api/               páginas PHP que respondem JSON para o JavaScript
  Controller/        UserController, PublicationController, LikeController
  Model/             Connection, User, Publication, Like (acesso ao banco)
  Config/            configuration.php
  templates/         css, js e assets (ícones, fontes Inter, imagens)
  storage/uploads/   fotos dos usuários e fotografias
  dados/             tb_usuario.csv e modeloER.png
  tests/             testes PHPUnit
  app.feature        cenários de uso
