# Certificados da SNCTZO 2026

## Objetivo e acesso

Disponibilizar no admin a geração e o download de certificados de expositor e de apresentação. O acesso será exclusivo a administradores autenticados; operadores restritos ao controle de presença não terão acesso. Atividades excluídas virtualmente não aparecem nem geram certificados.

## Listagens

O menu **Certificados** terá duas áreas responsivas, paginadas e ordenadas alfabeticamente, com busca parcial por nome:

- **Projetos:** lista todas as atividades visíveis e permite baixar seu certificado de apresentação.
- **Pessoas:** lista alunos e professores, identificando o tipo, e permite baixar seu certificado de expositor. Pessoas sem projeto elegível continuam na lista com a indicação “Sem certificado de expositor disponível”.

A busca complementa a listagem e deve alcançar todos os registros, não apenas a página carregada. Alunos e professores são identidades distintas, mesmo quando seus nomes coincidem.

## Certificado de expositor

Gerar sob demanda um PDF por pessoa, com uma página para cada atividade elegível. A atividade é elegível quando o vínculo da pessoa não é tardio e há pelo menos um registro confirmado de presença com status `presente` nessa atividade. Cada turno presente vale cinco horas; ausências e períodos não registrados não contam. Exemplo: quatro turnos correspondem a 20 horas no certificado daquela atividade.

A carga horária é calculada por pessoa e atividade, sem somar presenças de atividades diferentes. O responsável só recebe certificado de expositor se também constar como participante regular e atender à regra de presença. Não gerar página com zero horas.

## Certificado de apresentação

Gerar um PDF de uma página por atividade, independentemente de registros de presença e sem carga horária. Incluir os nomes dos participantes regulares e o professor responsável como coordenador. Se o coordenador também for participante, seu nome aparece uma única vez, identificado como coordenador. Participantes com vínculo tardio ficam de fora, mesmo que presentes. Se não houver nenhum participante regular, impedir a geração e apresentar uma mensagem explicativa; o coordenador, por si só, não supre essa condição.

Texto proposto, sujeito à conferência visual:

> Certificamos que o trabalho “[nome da atividade]”, de autoria de [nomes dos participantes] e coordenação de [nome do coordenador], foi apresentado durante a 22ª Semana Nacional de Ciência e Tecnologia na Zona Oeste — SNCTZO, realizada nos dias 20 e 21 de outubro de 2026, no Centro Esportivo Miécimo da Silva.

Quando o coordenador for participante, adaptar a redação para citar seu nome uma única vez. O vínculo tardio é avaliado por atividade: não impede certificado em outra atividade na qual a participação seja regular.

## Modelo e geração

- Usar [fundo-certificado.jpeg](fundo-certificado.jpeg) integralmente, sem alterar a imagem, suas assinaturas ou proporções; adicionar apenas o texto. Não há data de emissão.
- Preservar as fontes e a aparência do modelo de 2026. A extração do PDF de expositor identificou Helvetica; confirmar visualmente e verificar a disponibilidade e licença das fontes. A fonte do modelo antigo de apresentação não pôde ser identificada porque o texto está rasterizado.
- Priorizar texto fora das áreas ilustradas. Reduzir a fonte para acomodar nomes e, se necessário, permitir sobreposição da imagem. Validar legibilidade e evitar corte de conteúdo; não assumir que um número ilimitado de nomes caberá legivelmente em uma página.
- Gerar no momento do pedido com os dados atuais, sem armazenamento permanente obrigatório. Correções exigem novo download; PDFs já baixados não são atualizados.
- Avaliar desempenho e memória no ambiente Hostinger com casos representativos antes da publicação. Geração em massa, envio por e-mail e acesso público ficam fora do escopo.

## Referências

- [Modelo de expositor](modelo-certificado-expositor.pdf).
- [Exemplo antigo de apresentação](exemplo-certificado-apresentacao-old.pdf).
- [Plano de implementação](planos-de-implementacao/certificados.md).
