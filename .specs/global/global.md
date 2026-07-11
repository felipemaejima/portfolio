# Portfolio Project

Este é um projeto que visa o gerenciamento facilitado de informações profissionais. Será um monorepo, com API em Laravel e front em VueJS.

Haverá um usuário admin, que podera editar as informções da aplicação. Usuário comuns (não autenticados) apenas poderão visualizar as informações

Funcionalidades principais:

1. Página Inicial, com todas as informações profissionais organizadas (Banner - Sobre mim - Habilidades - Projetos - Experiência Profissiona - Formação - Serviços - Contato). Também terá um botão chamado "Baixar CV" que trara o documento com todas as informações contidas na aplicação.

2. Página Sobre, com os campos: 
    - Descrição (o texto do Sobre Mim)
    - Localização (Cidade, estado e país)
    - Disponibilidade (CLT, PJ, Freelance, Contrato)
    - Modalidades (Remoto, híbrido, presencial)
    - Idiomas (Idioma, nível) 
    - Imagem de perfil

3. Página Projetos, com listagem de projetos e tela de visualização de projeto único e possíbilidade de edição quando o admin estiver logado. Campos de projeto: 
    - Nome do projeto
    - Descrição curta (para listagem)   
    - Descrição completa
    - Tecnologias
    - Link do Código
    - link de demonstração
    - imagens

4. Página de Habilidades, com as tecnologias agrupadas por categoria (Linguagem, banco de dados e etc.). O admin deve poder adicionar tanto hábilidade quanto categorias.

5. Página Experiência, com os campos: 
    - Cargo
    - Nome da empresa
    - Atividades
    - Período (mes/ano - mes/ano)

6. Página Formação, com os campos: 
    - Nome do curso
    - Instituição
    - período (ano)

7. Página Serviços, com os campos:
    - Título
    - Descrição

8. Página Contato, formulário de comunicação, listando contatos (Nome - Contato, Ex: Email - email@email.com)    



