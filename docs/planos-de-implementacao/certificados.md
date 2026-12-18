# Plano de implementação — Certificados

## Objetivo

Implementar os downloads administrativos conforme [Certificados da SNCTZO 2026](../certificados.md), preservando os dados existentes e a compatibilidade com a hospedagem compartilhada.

## Fase 1 — Preparação e viabilidade

- [ ] Inspecionar dimensões, texto e fontes dos modelos, disponibilidade e licenças; validar imagem de fundo e proporções da página.
- [ ] Escolher biblioteca PHP de PDF compatível com o Laravel, PHP e extensões disponíveis na Hostinger; verificar suporte a acentos, fontes e múltiplas páginas. Evitar dependência de serviços externos ou processos permanentes.
- [ ] Preparar o fundo como recurso da aplicação e comprovar que o PDF preserva a imagem integralmente. Definir tratamento explícito para conteúdo que exceda o espaço legível, sem cortar nomes silenciosamente.

## Fase 2 — Regras de elegibilidade e dados

- [ ] Consultar atividades visíveis e participantes regulares, respeitando a flag tardia no vínculo de cada atividade.
- [ ] Calcular horas por pessoa e atividade usando somente presenças confirmadas com status presente, cinco horas por turno. Separar identidades de aluno e professor.
- [ ] Montar dados de apresentação sem duplicar o coordenador; impedir emissão se não houver participante regular.
- [ ] Excluir atividades removidas virtualmente de todas as consultas e downloads, inclusive por URL direta.

## Fase 3 — Interface e autorização

- [ ] Adicionar menu para administradores e proteger todas as rotas de listagem e download no backend.
- [ ] Criar listagens completas, paginadas e alfabeticamente ordenadas de projetos e pessoas, com busca parcial no conjunto completo e tipo da pessoa visível.
- [ ] Exibir estados sem certificado e erros compreensíveis; oferecer download apenas quando elegível. Validar navegação responsiva e acessível.

## Fase 4 — PDFs sob demanda

- [ ] Gerar PDF de expositor com uma página por atividade elegível e horas individuais.
- [ ] Gerar PDF de apresentação em uma página, com coordenador e participantes elegíveis, sem carga horária. Ajustar texto e fonte sem alterar o fundo; rejeitar de forma clara conteúdo que não puder ser apresentado legivelmente.
- [ ] Retornar downloads privados sem guardar arquivos permanentemente; não incluir dados pessoais em logs.

## Fase 5 — Validação e publicação

- [ ] Verificar acesso de administrador, bloqueio de operador e visitante, busca e paginação.
- [ ] Verificar alunos e professores, presenças em vários turnos e atividades, ausência, registro não confirmado, vínculo tardio, coordenador participante, ausência de participantes elegíveis e atividade excluída.
- [ ] Conferir PDFs com nomes acentuados, compridos e numerosos, fundo integral, assinaturas, páginas, horas e texto; comparar visualmente com os modelos.
- [ ] Medir tempo e memória na Hostinger com exemplos representativos, incluindo várias páginas e acessos simultâneos controlados. Documentar limites observados e implantação antes da liberação.

Envio por e-mail, geração em massa e publicação dos PDFs para acesso público não fazem parte desta entrega.
