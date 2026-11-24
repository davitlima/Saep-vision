Feature: Login e interação do usuário

Cenário: Login com credenciais válidas
Dado que estou na página inicial
E clico no botão "Login"
E preencho um e-mail e uma senha válidos
E clico no botão "Login" do formulário
Então o modal deve ser fechado automaticamente
E devo ver o meu nome e a minha foto no cabeçalho

Cenário: Login com credenciais inválidas
Dado que estou na página inicial
E preencho um e-mail e uma senha que não existem
Então devo receber a mensagem: "Usuário não encontrado ou senha incorreta"
E o modal deve continuar aberto

Cenário: Validação dos campos de login
Dado que o campo de e-mail está vazio ou com formato inválido
Então devo receber a mensagem: "E-mail inválido ou vazio"
E a senha não pode estar vazia

Cenário: Cancelar o login
Dado que o modal de login está aberto
E clico no botão "Cancelar"
Então o modal deve ser fechado

Feature: Perfil do fotógrafo

Cenário: Usuário comum não possui perfil
Dado que estou logado como usuário comum
Então o botão "Ver perfil" deve estar desabilitado

Cenário: Menu lateral do fotógrafo
Dado que estou logado como fotógrafo
E clico no botão "Ver perfil"
Então devo ver o menu lateral com as minhas informações
E o total de curtidas das minhas fotos seguido da palavra "Likes"
E o total de publicações seguido da palavra "Publicações"

Cenário: Suas publicações
Dado que o menu lateral está aberto
E clico no botão "Suas publicações"
Então devo ver apenas as minhas fotografias

Cenário: Logout
Dado que estou logado
E clico no botão "Logout"
Então devo ser redirecionado para a página inicial

Feature: Busca de fotógrafos

Cenário: Fotógrafo existente
Dado que digito o nome de um fotógrafo cadastrado
Então devo ver somente as publicações desse fotógrafo

Cenário: Fotógrafo inexistente
Dado que digito o nome de um fotógrafo que não existe
Então devo receber a mensagem: "Fotógrafo não encontrado"

Feature: Publicações e curtidas

Cenário: Curtir uma publicação
Dado que estou logado
E clico no coração de uma fotografia
Então a curtida deve ser salva no banco de dados
E o total de curtidas deve ser atualizado sem recarregar a página

Cenário: Uma curtida por usuário
Dado que já curti uma fotografia
E clico novamente no coração
Então a minha curtida deve ser removida

Cenário: Cadastro de fotografia por fotógrafo
Dado que estou logado como fotógrafo
E preencho o título, o local e escolho a imagem
Então a fotografia deve aparecer na galeria
