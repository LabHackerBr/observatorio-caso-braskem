<?php
namespace hacklabr;

/**
 * Ferramenta admin one-time: "Traduções da biblioteca (i18n)" (Ferramentas → Traduções da biblioteca).
 *
 * Replica a lógica validada do script WP-CLI `.terms-apply.php` (não versionado,
 * rodado com sucesso no local) para o deploy do tema: produção não tem shell/WP-CLI.
 *
 * O que faz:
 * - Cria os termos EN/ES das taxonomias `classe` e `author` do CPT `biblioteca`
 *   com vínculo WPML (mesmo trid, element_type tax_X, element_id = term_taxonomy_id).
 * - `classe`: mapa PT→EN/ES; `author`: mesmo nome, slug com sufixo de idioma.
 * - Inserções diretas em wp_terms + wp_term_taxonomy (contorna a unicidade de
 *   nome do wp_insert_term, como a própria UI do WPML faz).
 * - Idempotente: pula idiomas já presentes no trid — nada é sobrescrito.
 * - Marcador informativo `hacklabr_i18n_biblio_terms_applied` (timestamp): não
 *   trava a reexecução, útil se o banco de produção divergir.
 * - NÃO escreve em icl_sitepress_settings: o modo de exibição do post type é
 *   apenas reportado (leitura).
 * - Nenhum input do usuário entra em query: o único POST é o botão (action fixa).
 * - UI em PT-BR sem gettext: ferramenta temporária, removida após o uso em
 *   produção (remover este arquivo e o require em functions.php).
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', 'hacklabr\i18n_biblio_register_menu' );
add_action( 'admin_post_hacklabr_i18n_biblio_apply', 'hacklabr\i18n_biblio_apply_handler' );

/**
 * Mapa validado PT-BR → EN/ES para a taxonomia `classe` (extraído do .terms-apply.php).
 */
function i18n_biblio_classe_map() {
    return [
    'Abaixo-assinados de matérias legislativas' => ['en' => 'Petitions on legislative matters', 'es' => 'Peticiones sobre asuntos legislativos'],
    'Ação civil coletiva' => ['en' => 'Collective civil action', 'es' => 'Acción civil colectiva'],
    'Ação civil individual' => ['en' => 'Individual civil action', 'es' => 'Acción civil individual'],
    'Ação civil pública' => ['en' => 'Public civil action', 'es' => 'Acción civil pública'],
    'Ação popular' => ['en' => 'Popular action', 'es' => 'Acción popular'],
    'Acareação entre testemunhas e investigados' => ['en' => 'Confrontation between witnesses and suspects', 'es' => 'Careo entre testigos e investigados'],
    'Acompanhamento dos trabalhos' => ['en' => 'Monitoring of proceedings', 'es' => 'Seguimiento de los trabajos'],
    'Acórdão' => ['en' => 'Appellate decision', 'es' => 'Sentencia de apelación'],
    'Administração geral' => ['en' => 'General administration', 'es' => 'Administración general'],
    'Admissões' => ['en' => 'Admissions', 'es' => 'Admisiones'],
    'Advertências' => ['en' => 'Warnings', 'es' => 'Advertencias'],
    'Análise de matérias legislativas' => ['en' => 'Analysis of legislative matters', 'es' => 'Análisis de asuntos legislativos'],
    'Anteprojeto de lei' => ['en' => 'Draft bill', 'es' => 'Anteproyecto de ley'],
    'Apelação cível' => ['en' => 'Civil appeal', 'es' => 'Apelación civil'],
    'Apoio às sessões' => ['en' => 'Support for sessions', 'es' => 'Apoyo a las sesiones'],
    'Apreciação' => ['en' => 'Appraisal', 'es' => 'Apreciación'],
    'Apresentação, instrução e análise de matérias e projetos' => ['en' => 'Presentation, review and analysis of matters and bills', 'es' => 'Presentación, instrucción y análisis de asuntos y proyectos'],
    'Aprovação de relatório final' => ['en' => 'Approval of final report', 'es' => 'Aprobación de informe final'],
    'Aprovações' => ['en' => 'Approvals', 'es' => 'Aprobaciones'],
    'Artigos de opinião' => ['en' => 'Opinion articles', 'es' => 'Artículos de opinión'],
    'Artigos e ensaios' => ['en' => 'Articles and essays', 'es' => 'Artículos y ensayos'],
    'Ata de reunião de comissão' => ['en' => 'Minutes of committee meeting', 'es' => 'Acta de reunión de comisión'],
    'Ata de sessão plenária' => ['en' => 'Minutes of plenary session', 'es' => 'Acta de sesión plenaria'],
    'Atas de reunião' => ['en' => 'Meeting minutes', 'es' => 'Actas de reunión'],
    'Atestados' => ['en' => 'Certificates', 'es' => 'Certificados'],
    'Atividades da Braskem' => ['en' => 'Braskem activities', 'es' => 'Actividades de Braskem'],
    'Atividades de plenário' => ['en' => 'Floor activities', 'es' => 'Actividades del pleno'],
    'Ato de criação de comissão' => ['en' => 'Committee creation act', 'es' => 'Acto de creación de comisión'],
    'Atos administrativos' => ['en' => 'Administrative acts', 'es' => 'Actos administrativos'],
    'Atos de controle e participação social' => ['en' => 'Acts of social control and participation', 'es' => 'Actos de control y participación social'],
    'Atos de planejamento estratégico governamental' => ['en' => 'Government strategic planning acts', 'es' => 'Actos de planificación estratégica gubernamental'],
    'Atos e expedientes' => ['en' => 'Acts and records', 'es' => 'Actos y expedientes'],
    'Atos normativos judiciais' => ['en' => 'Judicial normative acts', 'es' => 'Actos normativos judiciales'],
    'Autorizações' => ['en' => 'Authorizations', 'es' => 'Autorizaciones'],
    'Autos de infração' => ['en' => 'Infraction notices', 'es' => 'Autos de infracción'],
    'Autos de interdição' => ['en' => 'Interdiction orders', 'es' => 'Autos de interdicción'],
    'Avisos' => ['en' => 'Notices', 'es' => 'Avisos'],
    'Carta aberta' => ['en' => 'Open letter', 'es' => 'Carta abierta'],
    'Cartilhas informativas' => ['en' => 'Information booklets', 'es' => 'Cartillas informativas'],
    'Cassações' => ['en' => 'Revocations', 'es' => 'Cancelaciones'],
    'Circulares' => ['en' => 'Circulars', 'es' => 'Circulares'],
    'Colunas de reportagem' => ['en' => 'News columns', 'es' => 'Columnas periodísticas'],
    'Comissão Parlamentar de Inquérito da Braskem' => ['en' => 'Braskem Parliamentary Inquiry Commission', 'es' => 'Comisión Parlamentaria de Investigación de Braskem'],
    'Comitê de Acompanhamento Técnico (CAT)' => ['en' => 'Technical Monitoring Committee (CAT)', 'es' => 'Comité de Seguimiento Técnico (CAT)'],
    'Comitê Gestor de Danos Extrapatrimoniais (CGDE)' => ['en' => 'Extrapatrimonial Damages Management Committee (CGDE)', 'es' => 'Comité Gestor de Daños Extrapatrimoniales (CGDE)'],
    'Composição da CPI' => ['en' => 'CPI composition', 'es' => 'Composición de la CPI'],
    'Composição de comissões e outros órgãos parlamentares' => ['en' => 'Composition of committees and other parliamentary bodies', 'es' => 'Composición de comisiones y otros órganos parlamentarios'],
    'Comunicação parlamentar' => ['en' => 'Parliamentary communication', 'es' => 'Comunicación parlamentaria'],
    'Comunicações em eventos' => ['en' => 'Communications at events', 'es' => 'Comunicaciones en eventos'],
    'Concessões' => ['en' => 'Concessions', 'es' => 'Concesiones'],
    'Consulta' => ['en' => 'Consultation', 'es' => 'Consulta'],
    'Consulta pública executiva' => ['en' => 'Executive public consultation', 'es' => 'Consulta pública ejecutiva'],
    'Consulta pública sobre proposições' => ['en' => 'Public consultation on bills', 'es' => 'Consulta pública sobre proposiciones'],
    'Controle externo da Administração Pública' => ['en' => 'External control of Public Administration', 'es' => 'Control externo de la Administración Pública'],
    'Convocação de audiências públicas legislativas' => ['en' => 'Convocation of legislative public hearings', 'es' => 'Convocatoria de audiencias públicas legislativas'],
    'Convocação de testemunhas e investigados' => ['en' => 'Summons of witnesses and suspects', 'es' => 'Convocatoria de testigos e investigados'],
    'Correios eletrônicos' => ['en' => 'E-mails', 'es' => 'Correos electrónicos'],
    'Curta-metragens' => ['en' => 'Short films', 'es' => 'Cortometrajes'],
    'Decisão contábil' => ['en' => 'Accounting decision', 'es' => 'Decisión contable'],
    'Decisão judicial' => ['en' => 'Judicial decision', 'es' => 'Decisión judicial'],
    'Decisão monocrática contábil' => ['en' => 'Monocratic accounting decision', 'es' => 'Decisión monocrática contable'],
    'Decisões' => ['en' => 'Decisions', 'es' => 'Decisiones'],
    'Decisões do presidente' => ['en' => 'Decisions of the president', 'es' => 'Decisiones del presidente'],
    'Declarações' => ['en' => 'Declarations', 'es' => 'Declaraciones'],
    'Decretos' => ['en' => 'Decrees', 'es' => 'Decretos'],
    'Decretos legislativos' => ['en' => 'Legislative decrees', 'es' => 'Decretos legislativos'],
    'Defesa' => ['en' => 'Defense', 'es' => 'Defensa'],
    'Demais matérias sujeitas a análise' => ['en' => 'Other matters subject to analysis', 'es' => 'Demás asuntos sujetos a análisis'],
    'Denúncias populares' => ['en' => 'Citizens complaints', 'es' => 'Denuncias populares'],
    'Despachos' => ['en' => 'Procedural orders', 'es' => 'Diligencias'],
    'Diagnósticos de impacto socioambiental' => ['en' => 'Socio-environmental impact diagnostics', 'es' => 'Diagnósticos de impacto socioambiental'],
    'Discursos' => ['en' => 'Speeches', 'es' => 'Discursos'],
    'Discursos em comissão' => ['en' => 'Speeches in committee', 'es' => 'Discursos en comisión'],
    'Dispensas' => ['en' => 'Exemptions', 'es' => 'Exenciones'],
    'Dissertações' => ['en' => 'Dissertations', 'es' => 'Disertaciones'],
    'Documentários' => ['en' => 'Documentaries', 'es' => 'Documentales'],
    'Editoriais' => ['en' => 'Editorials', 'es' => 'Editoriales'],
    'Emendas à Constituição' => ['en' => 'Amendments to the Constitution', 'es' => 'Enmiendas a la Constitución'],
    'Encaminhamentos' => ['en' => 'Referrals', 'es' => 'Encaminamientos'],
    'Entrevistas' => ['en' => 'Interviews', 'es' => 'Entrevistas'],
    'Escuta pública' => ['en' => 'Public listening sessions', 'es' => 'Escucha pública'],
    'Estratégias nacionais, estaduais e municipais' => ['en' => 'National, state and municipal strategies', 'es' => 'Estrategias nacionales, estatales y municipales'],
    'Estudos de impacto socioambiental' => ['en' => 'Socio-environmental impact studies', 'es' => 'Estudios de impacto socioambiental'],
    'Execução de reunião de comissões e outros órgãos parlamentares' => ['en' => 'Execution of committee meetings and other parliamentary bodies', 'es' => 'Ejecución de reuniones de comisiones y otros órganos parlamentarios'],
    'Execução de sessão plenária' => ['en' => 'Execution of plenary session', 'es' => 'Ejecución de sesión plenaria'],
    'Fiscalização' => ['en' => 'Oversight', 'es' => 'Fiscalización'],
    'Fiscalização de atividades de mineração e de impacto ambiental' => ['en' => 'Oversight of mining activities and environmental impact', 'es' => 'Fiscalización de actividades mineras y de impacto ambiental'],
    'Fotografias' => ['en' => 'Photographs', 'es' => 'Fotografías'],
    'Gerenciamento e apoio' => ['en' => 'Management and support', 'es' => 'Gestión y apoyo'],
    'Gestão de reuniões' => ['en' => 'Meeting management', 'es' => 'Gestión de reuniones'],
    'Homologação de efeito suspensivo de apelação' => ['en' => 'Approval of suspensive effect of appeal', 'es' => 'Homologación de efecto suspensivo de apelación'],
    'Homologações' => ['en' => 'Ratifications', 'es' => 'Homologaciones'],
    'Ideias legislativas' => ['en' => 'Legislative ideas', 'es' => 'Ideas legislativas'],
    'Indicação' => ['en' => 'Indication', 'es' => 'Indicación'],
    'Indicação de relator' => ['en' => 'Appointment of rapporteur', 'es' => 'Indicación de relator'],
    'Indicação e solicitação de servidores' => ['en' => 'Indication and request of civil servants', 'es' => 'Indicación y solicitud de servidores'],
    'Iniciativas de movimentos sociais' => ['en' => 'Social movement initiatives', 'es' => 'Iniciativas de movimientos sociales'],
    'Inquérito civil' => ['en' => 'Civil investigation', 'es' => 'Investigación civil'],
    'Inquérito civil público' => ['en' => 'Public civil investigation', 'es' => 'Investigación civil pública'],
    'Instrução normativa' => ['en' => 'Normative instruction', 'es' => 'Instrucción normativa'],
    'Instrução normativa conjunta' => ['en' => 'Joint normative instruction', 'es' => 'Instrucción normativa conjunta'],
    'Instruções' => ['en' => 'Instructions', 'es' => 'Instrucciones'],
    'Julgamento' => ['en' => 'Judgment', 'es' => 'Juicio'],
    'Leis' => ['en' => 'Laws', 'es' => 'Leyes'],
    'Leis delegadas' => ['en' => 'Delegated laws', 'es' => 'Leyes delegadas'],
    'Levantamentos e estudos de instrução legislativa' => ['en' => 'Surveys and studies of legislative instruction', 'es' => 'Levantamientos y estudios de instrucción legislativa'],
    'Licenças' => ['en' => 'Licenses', 'es' => 'Licencias'],
    'Listas de presença de reunião de comissão' => ['en' => 'Attendance lists of committee meeting', 'es' => 'Listas de asistencia de reunión de comisión'],
    'Listas de presença em reuniões da CPI' => ['en' => 'Attendance lists at CPI meetings', 'es' => 'Listas de asistencia en reuniones de la CPI'],
    'Livros e capítulos de livros' => ['en' => 'Books and book chapters', 'es' => 'Libros y capítulos de libros'],
    'Longa-metragens' => ['en' => 'Feature films', 'es' => 'Largometrajes'],
    'Manifestos' => ['en' => 'Manifestos', 'es' => 'Manifiestos'],
    'Matérias legislativas' => ['en' => 'Legislative matters', 'es' => 'Asuntos legislativos'],
    'Medida liminar' => ['en' => 'Preliminary injunction', 'es' => 'Medida cautelar'],
    'Medidas provisórias' => ['en' => 'Provisional measures', 'es' => 'Medidas provisionales'],
    'Medidas provisórias legislativas' => ['en' => 'Legislative provisional measures', 'es' => 'Medidas provisionales legislativas'],
    'Mensagem' => ['en' => 'Message', 'es' => 'Mensaje'],
    'Movimento popular' => ['en' => 'Popular movement', 'es' => 'Movimiento popular'],
    'Normas da CPI' => ['en' => 'CPI rules', 'es' => 'Normas de la CPI'],
    'Nota técnica judicial' => ['en' => 'Judicial technical note', 'es' => 'Nota técnica judicial'],
    'Notas de imprensa' => ['en' => 'Press notes', 'es' => 'Notas de prensa'],
    'Notas públicas' => ['en' => 'Public notes', 'es' => 'Notas públicas'],
    'Notas técnicas de reunião de comissão' => ['en' => 'Technical notes of committee meeting', 'es' => 'Notas técnicas de reunión de comisión'],
    'Notícia de fato' => ['en' => 'Fact report', 'es' => 'Noticia de hecho'],
    'Notícias' => ['en' => 'News', 'es' => 'Noticias'],
    'Ofício de alerta aos poderes' => ['en' => 'Alert letter to the branches of government', 'es' => 'Oficio de alerta a los poderes'],
    'Ofício de comunicação de deliberação de medida cautelar' => ['en' => 'Letter communicating precautionary measure decision', 'es' => 'Oficio de comunicación de deliberación de medida cautelar'],
    'Ofício de designação de relator da CPI' => ['en' => 'Letter appointing CPI rapporteur', 'es' => 'Oficio de designación de relator de la CPI'],
    'Ofício de instalação da CPI' => ['en' => 'CPI installation letter', 'es' => 'Oficio de instalación de la CPI'],
    'Ofício de notificação' => ['en' => 'Notification letter', 'es' => 'Oficio de notificación'],
    'Ofício para ciência de julgado' => ['en' => 'Letter for knowledge of judgment', 'es' => 'Oficio para conocimiento de sentencia'],
    'Ofícios' => ['en' => 'Official letters', 'es' => 'Oficios'],
    'Ofícios de acareação entre testemunhas e investigados' => ['en' => 'Letters for confrontation between witnesses and suspects', 'es' => 'Oficios de careo entre testigos e investigados'],
    'Ofícios de comunicação e encaminhamento de relatório final' => ['en' => 'Letters communicating and forwarding the final report', 'es' => 'Oficios de comunicación y envío del informe final'],
    'Ofícios de convocação de testemunhas e investigados' => ['en' => 'Letters summoning witnesses and suspects', 'es' => 'Oficios de convocatoria de testigos e investigados'],
    'Ofícios de eleição de membros da CPI' => ['en' => 'Letters on election of CPI members', 'es' => 'Oficios de elección de miembros de la CPI'],
    'Ofícios em resposta à convocação de testemunhas e investigados' => ['en' => 'Letters in response to summons of witnesses and suspects', 'es' => 'Oficios en respuesta a la convocatoria de testigos e investigados'],
    'Ofícios em resposta à indicação e solicitação de servidores' => ['en' => 'Letters in response to indication and request of civil servants', 'es' => 'Oficios en respuesta a la indicación y solicitud de servidores'],
    'Ofícios em resposta à realização de diligências' => ['en' => 'Letters in response to conducting inquiries', 'es' => 'Oficios en respuesta a la realización de diligencias'],
    'Ofícios em resposta à requisição de informações' => ['en' => 'Letters in response to request for information', 'es' => 'Oficios en respuesta a la solicitud de información'],
    'Ofícios em resposta à solicitação de acareação entre testemunhas e investigados' => ['en' => 'Letters in response to request for confrontation between witnesses and suspects', 'es' => 'Oficios en respuesta a la solicitud de careo entre testigos e investigados'],
    'Ofícios em resposta à solicitação de pesquisas' => ['en' => 'Letters in response to research requests', 'es' => 'Oficios en respuesta a solicitudes de investigación'],
    'Ofícios em resposta à solicitação de quebra e transferência de sigilo' => ['en' => 'Letters in response to request for breaking and transferring confidentiality', 'es' => 'Oficios en respuesta a la solicitud de rompimiento y transferencia de sigilo'],
    'Ofícios judiciais' => ['en' => 'Judicial letters', 'es' => 'Oficios judiciales'],
    'Ofícios para indicação e solicitação de servidores' => ['en' => 'Letters for indication and request of civil servants', 'es' => 'Oficios para indicación y solicitud de servidores'],
    'Ofícios para quebra e transferência de sigilo' => ['en' => 'Letters for breaking and transferring confidentiality', 'es' => 'Oficios para rompimiento y transferencia de sigilo'],
    'Ofícios para realização de diligências' => ['en' => 'Letters for conducting inquiries', 'es' => 'Oficios para realización de diligencias'],
    'Ofícios para realização de pesquisas' => ['en' => 'Letters for conducting research', 'es' => 'Oficios para realización de investigaciones'],
    'Ofícios para requisição de informações' => ['en' => 'Letters requesting information', 'es' => 'Oficios para solicitud de información'],
    'Ofícios parlamentares' => ['en' => 'Parliamentary letters', 'es' => 'Oficios parlamentarios'],
    'Ordens de serviço' => ['en' => 'Service orders', 'es' => 'Órdenes de servicio'],
    'Organização e funcionamento das comissões e de outros órgãos parlamentares' => ['en' => 'Organization and functioning of committees and other parliamentary bodies', 'es' => 'Organización y funcionamiento de las comisiones y otros órganos parlamentarios'],
    'Organização e funcionamento do plenário' => ['en' => 'Organization and functioning of the plenary', 'es' => 'Organización y funcionamiento del pleno'],
    'Outros produtos científicos e acadêmicos' => ['en' => 'Other scientific and academic products', 'es' => 'Otros productos científicos y académicos'],
    'Pactos nacionais, estaduais e municipais' => ['en' => 'National, state and municipal pacts', 'es' => 'Pactos nacionales, estatales y municipales'],
    'Parecer contábil' => ['en' => 'Accounting opinion', 'es' => 'Parecer contable'],
    'Parecer de mérito de anteprojeto de lei' => ['en' => 'Merit opinion on draft bill', 'es' => 'Parecer de mérito de anteproyecto de ley'],
    'Parecer de mérito de medidas provisórias legislativas' => ['en' => 'Merit opinion on legislative provisional measures', 'es' => 'Parecer de mérito de medidas provisionales legislativas'],
    'Parecer de mérito de projeto de decreto legislativo' => ['en' => 'Merit opinion on legislative decree bill', 'es' => 'Parecer de mérito de proyecto de decreto legislativo'],
    'Parecer de mérito de projeto de lei complementar' => ['en' => 'Merit opinion on supplementary bill', 'es' => 'Parecer de mérito de proyecto de ley complementaria'],
    'Parecer de mérito de projeto de lei ordinária' => ['en' => 'Merit opinion on ordinary bill', 'es' => 'Parecer de mérito de proyecto de ley ordinaria'],
    'Parecer de mérito de projeto de resolução' => ['en' => 'Merit opinion on resolution bill', 'es' => 'Parecer de mérito de proyecto de resolución'],
    'Parecer de mérito de proposta de emenda à constituição' => ['en' => 'Merit opinion on constitutional amendment proposal', 'es' => 'Parecer de mérito de propuesta de enmienda a la Constitución'],
    'Pareceres' => ['en' => 'Opinions', 'es' => 'Pareceres'],
    'Pareceres sobre temas de interesse nacional' => ['en' => 'Opinions on matters of national interest', 'es' => 'Pareceres sobre asuntos de interés nacional'],
    'Pareceres técnicos de impacto socioambiental' => ['en' => 'Technical opinions on socio-environmental impact', 'es' => 'Pareceres técnicos de impacto socioambiental'],
    'Pauta de audiência pública legislativa' => ['en' => 'Agenda of legislative public hearing', 'es' => 'Pauta de audiencia pública legislativa'],
    'Pauta de reunião de comissão' => ['en' => 'Committee meeting agenda', 'es' => 'Pauta de reunión de comisión'],
    'Pauta de sessão plenária' => ['en' => 'Plenary session agenda', 'es' => 'Pauta de sesión plenaria'],
    'Pautas de reunião da CPI' => ['en' => 'CPI meeting agendas', 'es' => 'Pautas de reunión de la CPI'],
    'Pedido de efeito suspensivo à apelação cível' => ['en' => 'Request for suspensive effect on civil appeal', 'es' => 'Solicitud de efecto suspensivo de apelación civil'],
    'Pedido de esclarecimento' => ['en' => 'Request for clarification', 'es' => 'Solicitud de aclaración'],
    'Pedido de providências' => ['en' => 'Request for action', 'es' => 'Solicitud de providencias'],
    'Permissões' => ['en' => 'Permissions', 'es' => 'Permisos'],
    'Petição cível' => ['en' => 'Civil petition', 'es' => 'Petición civil'],
    'Petições de matérias legislativas' => ['en' => 'Petitions on legislative matters', 'es' => 'Peticiones de asuntos legislativos'],
    'Planejamento dos estudos técnicos' => ['en' => 'Planning of technical studies', 'es' => 'Planificación de los estudios técnicos'],
    'Plano de trabalho da CPI' => ['en' => 'CPI work plan', 'es' => 'Plan de trabajo de la CPI'],
    'Plano de trabalho de comissão' => ['en' => 'Committee work plan', 'es' => 'Plan de trabajo de comisión'],
    'Planos nacionais, estaduais e municipais' => ['en' => 'National, state and municipal plans', 'es' => 'Planos nacionales, estatales y municipales'],
    'Podcasts' => ['en' => 'Podcasts', 'es' => 'Podcasts'],
    'Políticas nacionais, estaduais e municipais' => ['en' => 'National, state and municipal policies', 'es' => 'Políticas nacionales, estatales y municipales'],
    'Portarias' => ['en' => 'Ordinances', 'es' => 'Portarias'],
    'Portarias conjuntas' => ['en' => 'Joint ordinances', 'es' => 'Portarias conjuntas'],
    'Portarias de pessoal' => ['en' => 'Personnel ordinances', 'es' => 'Portarias de personal'],
    'Portarias judiciais' => ['en' => 'Judicial ordinances', 'es' => 'Portarias judiciales'],
    'Postagens em blogs' => ['en' => 'Blog posts', 'es' => 'Publicaciones en blogs'],
    'Postagens nas mídias sociais' => ['en' => 'Social media posts', 'es' => 'Publicaciones en redes sociales'],
    'Procedimento administrativo' => ['en' => 'Administrative proceeding', 'es' => 'Procedimiento administrativo'],
    'Procedimento de conhecimento' => ['en' => 'Proceeding on the merits', 'es' => 'Proceso de conocimiento'],
    'Procedimento de cumprimento de sentença/decisão' => ['en' => 'Judgment enforcement proceeding', 'es' => 'Procedimiento de ejecución de sentencia'],
    'Procedimento de extinção de ação' => ['en' => 'Proceeding for dismissal of action', 'es' => 'Procedimiento de extinción de acción'],
    'Procedimentos administrativos' => ['en' => 'Administrative proceedings', 'es' => 'Procedimientos administrativos'],
    'Procedimentos extrajudiciais' => ['en' => 'Extrajudicial proceedings', 'es' => 'Procedimientos extrajudiciales'],
    'Procedimentos preparatórios' => ['en' => 'Preparatory proceedings', 'es' => 'Procedimientos preparatorios'],
    'Processo cível' => ['en' => 'Civil case', 'es' => 'Proceso civil'],
    'Processo de auditoria especial' => ['en' => 'Special audit process', 'es' => 'Proceso de auditoría especial'],
    'Processo de auto de infração' => ['en' => 'Infraction notice process', 'es' => 'Proceso de auto de infracción'],
    'Processo de conhecimento' => ['en' => 'Case on the merits', 'es' => 'Proceso de conocimiento'],
    'Processo de denúncia' => ['en' => 'Complaint process', 'es' => 'Proceso de denuncia'],
    'Processo de medida cautelar' => ['en' => 'Precautionary measure process', 'es' => 'Proceso de medida cautelar'],
    'Processo de notícia de fato' => ['en' => 'Fact report process', 'es' => 'Proceso de noticia de hecho'],
    'Processo de prestação de contas' => ['en' => 'Accountability process', 'es' => 'Proceso de rendición de cuentas'],
    'Processo de procedimento preparatório de representação' => ['en' => 'Preparatory representation proceeding process', 'es' => 'Proceso de procedimiento preparatorio de representación'],
    'Processo de recurso de agravo' => ['en' => 'Interlocutory appeal process', 'es' => 'Proceso de recurso de agravio'],
    'Processos administrativos' => ['en' => 'Administrative processes', 'es' => 'Procesos administrativos'],
    'Processos administrativos judiciais' => ['en' => 'Judicial administrative processes', 'es' => 'Procesos administrativos judiciales'],
    'Processos de tomada de contas e de tomada de contas especial' => ['en' => 'Accountability processes and special accountability processes', 'es' => 'Procesos de toma de cuentas y de toma de cuentas especial'],
    'Programas nacionais, estaduais e municipais' => ['en' => 'National, state and municipal programs', 'es' => 'Programas nacionales, estatales y municipales'],
    'Projeto de decreto legislativo' => ['en' => 'Legislative decree bill', 'es' => 'Proyecto de decreto legislativo'],
    'Projeto de lei complementar' => ['en' => 'Supplementary bill', 'es' => 'Proyecto de ley complementaria'],
    'Projeto de lei ordinária' => ['en' => 'Ordinary bill', 'es' => 'Proyecto de ley ordinaria'],
    'Projetos de resolução' => ['en' => 'Resolution bills', 'es' => 'Proyectos de resolución'],
    'Proposta de anteprojeto de lei' => ['en' => 'Draft bill proposal', 'es' => 'Propuesta de anteproyecto de ley'],
    'Proposta de emenda à constituição' => ['en' => 'Constitutional amendment proposal', 'es' => 'Propuesta de enmienda a la Constitución'],
    'Propostas populares' => ['en' => 'Popular proposals', 'es' => 'Propuestas populares'],
    'Provimentos de correição' => ['en' => 'Provisions of judicial inspection', 'es' => 'Providencias de inspección judicial'],
    'Quebra e transferência de sigilo' => ['en' => 'Breaking and transferring confidentiality', 'es' => 'Rompimiento y transferencia de sigilo'],
    'Questões de ordem em comissão' => ['en' => 'Points of order in committee', 'es' => 'Cuestiones de orden en comisión'],
    'Questões de ordem em plenário' => ['en' => 'Points of order in plenary', 'es' => 'Cuestiones de orden en el pleno'],
    'Realização de diligências' => ['en' => 'Conducting inquiries', 'es' => 'Realización de diligencias'],
    'Realização de pesquisas' => ['en' => 'Conducting research', 'es' => 'Realización de investigaciones'],
    'Reclamação' => ['en' => 'Complaint', 'es' => 'Reclamación'],
    'Recomendações judiciais' => ['en' => 'Judicial recommendations', 'es' => 'Recomendaciones judiciales'],
    'Recurso' => ['en' => 'Appeal', 'es' => 'Recurso'],
    'Recursos judiciais' => ['en' => 'Judicial appeals', 'es' => 'Recursos judiciales'],
    'Registro de deliberações' => ['en' => 'Record of deliberations', 'es' => 'Registro de deliberaciones'],
    'Registros audiovisuais de audiências públicas executivas' => ['en' => 'Audiovisual records of executive public hearings', 'es' => 'Registros audiovisuales de audiencias públicas ejecutivas'],
    'Registros audiovisuais de audiências públicas judiciais' => ['en' => 'Audiovisual records of judicial public hearings', 'es' => 'Registros audiovisuales de audiencias públicas judiciales'],
    'Registros audiovisuais de audiências públicas legislativas' => ['en' => 'Audiovisual records of legislative public hearings', 'es' => 'Registros audiovisuales de audiencias públicas legislativas'],
    'Registros audiovisuais de conferências' => ['en' => 'Audiovisual records of conferences', 'es' => 'Registros audiovisuales de conferencias'],
    'Registros audiovisuais de reunião' => ['en' => 'Audiovisual records of meetings', 'es' => 'Registros audiovisuales de reunión'],
    'Registros audiovisuais de reunião de comissão' => ['en' => 'Audiovisual records of committee meetings', 'es' => 'Registros audiovisuales de reunión de comisión'],
    'Registros audiovisuais de reuniões da CPI' => ['en' => 'Audiovisual records of CPI meetings', 'es' => 'Registros audiovisuales de reuniones de la CPI'],
    'Registros audiovisuais de sessão plenária' => ['en' => 'Audiovisual records of plenary sessions', 'es' => 'Registros audiovisuales de sesión plenaria'],
    'Registros de acompanhamento de temas de interesse nacional' => ['en' => 'Monitoring records on matters of national interest', 'es' => 'Registros de seguimiento de asuntos de interés nacional'],
    'Relação de membros da CPI' => ['en' => 'List of CPI members', 'es' => 'Relación de miembros de la CPI'],
    'Relação de membros de comissão' => ['en' => 'List of committee members', 'es' => 'Relación de miembros de comisión'],
    'Relatório da CPI' => ['en' => 'CPI report', 'es' => 'Informe de la CPI'],
    'Relatórios anuais de lavra' => ['en' => 'Annual mining reports', 'es' => 'Informes anuales de explotación minera'],
    'Relatórios de fiscalização, monitoramento e controle da lavra mineral' => ['en' => 'Reports on oversight, monitoring and control of mining', 'es' => 'Informes de fiscalización, monitoreo y control de la explotación mineral'],
    'Relatórios de fiscalização, monitoramento e controle da pesquisa mineral' => ['en' => 'Reports on oversight, monitoring and control of mineral research', 'es' => 'Informes de fiscalización, monitoreo y control de la investigación mineral'],
    'Relatórios de fiscalização, monitoramento e controle dos licenciamentos mineral e ambiental' => ['en' => 'Reports on oversight, monitoring and control of mineral and environmental licensing', 'es' => 'Informes de fiscalización, monitoreo y control de las licencias minera y ambiental'],
    'Relatórios de reunião' => ['en' => 'Meeting reports', 'es' => 'Informes de reunión'],
    'Relatórios de reunião da CPI' => ['en' => 'CPI meeting reports', 'es' => 'Informes de reunión de la CPI'],
    'Relatórios de reunião de comissão' => ['en' => 'Committee meeting reports', 'es' => 'Informes de reunión de comisión'],
    'Relatórios de temas de interesse nacional' => ['en' => 'Reports on matters of national interest', 'es' => 'Informes de asuntos de interés nacional'],
    'Relatórios técnicos de impacto socioambiental' => ['en' => 'Technical reports on socio-environmental impact', 'es' => 'Informes técnicos de impacto socioambiental'],
    'Reportagens' => ['en' => 'News reports', 'es' => 'Reportajes'],
    'Requerimento' => ['en' => 'Request', 'es' => 'Requerimiento'],
    'Requerimento de abertura da CPI' => ['en' => 'Request for opening the CPI', 'es' => 'Requerimiento de apertura de la CPI'],
    'Requerimento de criação de comissão' => ['en' => 'Request for creating a committee', 'es' => 'Requerimiento de creación de comisión'],
    'Requerimentos de convocação de testemunhas e investigados' => ['en' => 'Requests for summoning witnesses and suspects', 'es' => 'Requerimientos de convocatoria de testigos e investigados'],
    'Requerimentos de indicação e solicitação de servidores' => ['en' => 'Requests for indication and request of civil servants', 'es' => 'Requerimientos de indicación y solicitud de servidores'],
    'Requerimentos de quebra de sigilo' => ['en' => 'Requests for breaking confidentiality', 'es' => 'Requerimientos de rompimiento de sigilo'],
    'Requerimentos para acareação entre testemunhas e investigados' => ['en' => 'Requests for confrontation between witnesses and suspects', 'es' => 'Requerimientos para careo entre testigos e investigados'],
    'Requerimentos para prestação de informações' => ['en' => 'Requests for providing information', 'es' => 'Requerimientos para prestación de información'],
    'Requerimentos para realização de diligências' => ['en' => 'Requests for conducting inquiries', 'es' => 'Requerimientos para realización de diligencias'],
    'Requerimentos para realização de pesquisas' => ['en' => 'Requests for conducting research', 'es' => 'Requerimientos para realización de investigaciones'],
    'Requerimentos parlamentares' => ['en' => 'Parliamentary requests', 'es' => 'Requerimientos parlamentarios'],
    'Requisição de informações' => ['en' => 'Request for information', 'es' => 'Solicitud de información'],
    'Resolução normativa' => ['en' => 'Normative resolution', 'es' => 'Resolución normativa'],
    'Resolução normativa conjunta' => ['en' => 'Joint normative resolution', 'es' => 'Resolución normativa conjunta'],
    'Resoluções' => ['en' => 'Resolutions', 'es' => 'Resoluciones'],
    'Resoluções conjuntas' => ['en' => 'Joint resolutions', 'es' => 'Resoluciones conjuntas'],
    'Resoluções judiciais' => ['en' => 'Judicial resolutions', 'es' => 'Resoluciones judiciales'],
    'Responsabilidades do Superior Tribunal de Justiça' => ['en' => 'Responsibilities of the Superior Court of Justice', 'es' => 'Responsabilidades del Tribunal Superior de Justicia'],
    'Responsabilidades do Supremo Tribunal Federal' => ['en' => 'Responsibilities of the Supreme Federal Court', 'es' => 'Responsabilidades del Tribunal Supremo Federal'],
    'Respostas aos questionamentos da CPI' => ['en' => 'Responses to CPI questions', 'es' => 'Respuestas a los cuestionamientos de la CPI'],
    'Respostas aos questionamentos de audiência pública' => ['en' => 'Responses to public hearing questions', 'es' => 'Respuestas a los cuestionamientos de audiencia pública'],
    'Reuniões da CPI' => ['en' => 'CPI meetings', 'es' => 'Reuniones de la CPI'],
    'Sanções' => ['en' => 'Sanctions', 'es' => 'Sanciones'],
    'Sentença judicial' => ['en' => 'Judicial sentence', 'es' => 'Sentencia judicial'],
    'Solicitações' => ['en' => 'Requests', 'es' => 'Solicitudes'],
    'Sugestão' => ['en' => 'Suggestion', 'es' => 'Sugerencia'],
    'Sugestões legislativas' => ['en' => 'Legislative suggestions', 'es' => 'Sugerencias legislativas'],
    'Suspensão de liminar e de sentença' => ['en' => 'Suspension of injunction and sentence', 'es' => 'Suspensión de medida cautelar y de sentencia'],
    'Suspensões' => ['en' => 'Suspensions', 'es' => 'Suspensiones'],
    'Termo aditivo de acordo para extinção de ação' => ['en' => 'Amendment agreement for dismissal of action', 'es' => 'Adenda de acuerdo para extinción de acción'],
    'Termo aditivo de acordo para extinção parcial de ação' => ['en' => 'Amendment agreement for partial dismissal of action', 'es' => 'Adenda de acuerdo para extinción parcial de acción'],
    'Termo de acordo para extinção de ação' => ['en' => 'Agreement for dismissal of action', 'es' => 'Acuerdo para extinción de acción'],
    'Termo de acordo para extinção parcial de ação' => ['en' => 'Agreement for partial dismissal of action', 'es' => 'Acuerdo para extinción parcial de acción'],
    'Teses' => ['en' => 'Theses', 'es' => 'Tesis'],
    'Trabalhos de Conclusão de Curso' => ['en' => 'Final course papers', 'es' => 'Trabajos de fin de curso'],
    'Tutela provisória de urgência e tutela provisória de evidência' => ['en' => 'Provisional urgent relief and provisional evidentiary relief', 'es' => 'Tutela provisional de urgencia y tutela provisional de evidencia'],
    ];
}

/**
 * Idiomas-alvo: EN/ES (chaves do mapa) restritos aos idiomas WPML ativos.
 */
function i18n_biblio_target_langs() {
    $settings = get_option( 'icl_sitepress_settings' );
    $active   = [];
    if ( is_array( $settings ) && ! empty( $settings['active_languages'] ) ) {
        $active = (array) $settings['active_languages'];
    }
    $targets = array_values( array_intersect( [ 'en', 'es' ], $active ) );
    return $targets;
}

/**
 * unique_slug() do script validado: garante slug único em wp_terms.
 */
function i18n_biblio_unique_slug( $base ) {
    global $wpdb;
    $slug = $base;
    $i    = 2;
    while ( $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->terms} WHERE slug = %s", $slug ) ) ) {
        $slug = $base . '-' . $i;
        $i++;
    }
    return $slug;
}

/**
 * insert_term_direct() do script validado: insere em wp_terms + wp_term_taxonomy
 * (bypass do wp_insert_term) e devolve o term_taxonomy_id.
 */
function i18n_biblio_insert_term_direct( $name, $slug, $taxonomy ) {
    global $wpdb;
    $wpdb->insert( $wpdb->terms, [ 'name' => $name, 'slug' => $slug, 'term_group' => 0 ] );
    $term_id = $wpdb->insert_id;
    $wpdb->insert( $wpdb->term_taxonomy, [ 'term_id' => $term_id, 'taxonomy' => $taxonomy, 'description' => '', 'parent' => 0, 'count' => 0 ] );
    return $wpdb->insert_id; // term_taxonomy_id
}

/**
 * Dry-run (somente leitura): pendências por taxonomia/idioma.
 */
function i18n_biblio_pending_report() {
    global $wpdb;

    $map    = i18n_biblio_classe_map();
    $langs  = i18n_biblio_target_langs();
    $report = [];

    foreach ( [ 'classe', 'author' ] as $tax ) {
        $rows = $wpdb->get_results( "
            SELECT tt.term_taxonomy_id AS ttid, t.name, i.trid
            FROM {$wpdb->terms} t
            JOIN {$wpdb->term_taxonomy} tt ON tt.term_id = t.term_id
            JOIN {$wpdb->prefix}icl_translations i ON i.element_id = tt.term_taxonomy_id AND i.element_type = 'tax_{$tax}'
            WHERE tt.taxonomy = '{$tax}' AND i.language_code = 'pt-br'" );

        $pending = array_fill_keys( $langs, 0 );
        $unmapped = [];
        foreach ( (array) $rows as $r ) {
            $langs_in_trid = $wpdb->get_col( $wpdb->prepare( "SELECT language_code FROM {$wpdb->prefix}icl_translations WHERE trid = %d", $r->trid ) );
            foreach ( $langs as $lang ) {
                if ( in_array( $lang, (array) $langs_in_trid, true ) ) {
                    continue;
                }
                $pending[ $lang ]++;
                if ( 'classe' === $tax && ! isset( $map[ $r->name ] ) ) {
                    $unmapped[] = $r->name;
                }
            }
        }

        $report[ $tax ] = [
            'total_ptbr' => count( (array) $rows ),
            'pending'    => $pending,
            'unmapped'   => array_values( array_unique( $unmapped ) ),
        ];
    }

    return $report;
}

/**
 * Núcleo da ação (idêntico ao .terms-apply.php; WP_CLI::line → acumulador).
 */
function i18n_biblio_apply_terms() {
    global $wpdb;

    $map          = i18n_biblio_classe_map();
    $langs_target = i18n_biblio_target_langs();
    $report       = [
        'taxonomies' => [],
        'skipped'    => [],
        'flushes'    => [],
        'started'    => time(),
    ];

    foreach ( [ 'classe', 'author' ] as $tax ) {
        $counts = array_fill_keys( $langs_target, 0 );
        $rows   = $wpdb->get_results( "
            SELECT tt.term_taxonomy_id AS ttid, t.term_id, t.name, t.slug, i.trid
            FROM {$wpdb->terms} t
            JOIN {$wpdb->term_taxonomy} tt ON tt.term_id = t.term_id
            JOIN {$wpdb->prefix}icl_translations i ON i.element_id = tt.term_taxonomy_id AND i.element_type = 'tax_{$tax}'
            WHERE tt.taxonomy = '{$tax}' AND i.language_code = 'pt-br'" );
        foreach ( (array) $rows as $r ) {
            $langs_in_trid = $wpdb->get_col( $wpdb->prepare( "SELECT language_code FROM {$wpdb->prefix}icl_translations WHERE trid = %d", $r->trid ) );
            foreach ( $langs_target as $lang ) {
                if ( in_array( $lang, (array) $langs_in_trid, true ) ) {
                    continue; // idempotência: idioma já presente no trid
                }
                if ( 'classe' === $tax ) {
                    if ( ! isset( $map[ $r->name ] ) ) {
                        $report['skipped'][] = $r->name;
                        continue;
                    }
                    $name = $map[ $r->name ][ $lang ];
                    $slug = i18n_biblio_unique_slug( sanitize_title( $name ) );
                } else {
                    $name = $r->name;
                    $slug = i18n_biblio_unique_slug( $r->slug . '-' . $lang );
                }
                $ttid = i18n_biblio_insert_term_direct( $name, $slug, $tax );
                $wpdb->insert( $wpdb->prefix . 'icl_translations', [
                    'trid'          => $r->trid,
                    'element_type'  => 'tax_' . $tax,
                    'element_id'    => $ttid,
                    'language_code' => $lang,
                ] );
                $counts[ $lang ]++;
            }
        }
        clean_term_cache( [], $tax, false );
        $report['taxonomies'][ $tax ] = $counts;
    }

    // Flushes disponíveis (produção não tem shell/WP-CLI).
    if ( function_exists( 'w3tc_flush_all' ) ) {
        w3tc_flush_all();
        $report['flushes'][] = 'w3-total-cache (w3tc_flush_all)';
    }
    if ( function_exists( 'wp_cache_flush' ) ) {
        wp_cache_flush();
        $report['flushes'][] = 'object cache (wp_cache_flush)';
    }
    if ( function_exists( 'wpml_cache_clear' ) ) {
        wpml_cache_clear();
        $report['flushes'][] = 'WPML (wpml_cache_clear)';
    }

    $report['finished'] = time();
    $report['skipped']  = array_values( array_unique( $report['skipped'] ) );

    return $report;
}

/**
 * Página em Ferramentas.
 */
function i18n_biblio_register_menu() {
    add_management_page(
        'Traduções da biblioteca (i18n)',
        'Traduções da biblioteca',
        'manage_options',
        'hacklabr-i18n-biblio',
        'hacklabr\i18n_biblio_render_page'
    );
}

/**
 * Handler do POST (admin-post.php): nonce + capability, core, marcador, redirect.
 */
function i18n_biblio_apply_handler() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Permissão insuficiente para executar esta ação.', 'Sem permissão', [ 'response' => 403 ] );
    }

    check_admin_referer( 'hacklabr_i18n_biblio_apply' );

    $report = i18n_biblio_apply_terms();

    update_option( 'hacklabr_i18n_biblio_last_report', $report, false );
    update_option( 'hacklabr_i18n_biblio_terms_applied', time(), false );

    wp_safe_redirect(
        add_query_arg(
            [ 'page' => 'hacklabr-i18n-biblio', 'hacklabr-applied' => '1' ],
            admin_url( 'tools.php' )
        )
    );
    exit;
}

/**
 * Render da página (relatório + botão).
 */
function i18n_biblio_render_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Permissão insuficiente para acessar esta página.' );
    }

    $pending = i18n_biblio_pending_report();
    $marker  = get_option( 'hacklabr_i18n_biblio_terms_applied' );

    // Estado do modo de exibição do CPT `biblioteca` no WPML (somente leitura).
    $icl_settings = get_option( 'icl_sitepress_settings' );
    $display_mode = ( is_array( $icl_settings ) && isset( $icl_settings['custom_posts_sync_option']['biblioteca'] ) )
        ? (int) $icl_settings['custom_posts_sync_option']['biblioteca']
        : null;
    $active_langs  = ( is_array( $icl_settings ) && ! empty( $icl_settings['active_languages'] ) )
        ? (array) $icl_settings['active_languages']
        : [];
    $default_lang  = ( is_array( $icl_settings ) && ! empty( $icl_settings['default_language'] ) )
        ? $icl_settings['default_language']
        : '';
    ?>
    <div class="wrap" id="hacklabr-i18n-biblio">
        <h1>Traduções da biblioteca (i18n)</h1>

        <?php if ( $marker ) : ?>
        <div class="notice notice-success">
            <p>
                <strong>Concluído em <?php echo esc_html( wp_date( 'd/m/Y H:i', (int) $marker ) ); ?></strong> — o botão abaixo
                permanece disponível: a operação é idempotente (nada é sobrescrito) e pode ser refeita se o banco divergir.
            </p>
        </div>
        <?php endif; ?>

        <?php
        $last = get_option( 'hacklabr_i18n_biblio_last_report' );
        if ( isset( $_GET['hacklabr-applied'] ) && '1' === $_GET['hacklabr-applied'] && $last ) :
            $total = 0;
            foreach ( (array) $last['taxonomies'] as $counts ) {
                $total += array_sum( (array) $counts );
            }
        ?>
        <div class="notice notice-success">
            <h2 style="margin:.5em 0;">Resultado da execução — <?php echo esc_html( wp_date( 'd/m/Y H:i:s', (int) $last['finished'] ) ); ?></h2>
            <p><strong><?php echo (int) $total; ?></strong> termos criados:</p>
            <table class="widefat striped" style="max-width:420px;">
                <thead><tr><th>Taxonomia</th><th>Idioma</th><th>Criados</th></tr></thead>
                <tbody>
                <?php foreach ( (array) $last['taxonomies'] as $tax => $counts ) : ?>
                    <?php foreach ( (array) $counts as $lang => $n ) : ?>
                    <tr><td><?php echo esc_html( $tax ); ?></td><td><?php echo esc_html( $lang ); ?></td><td><?php echo (int) $n; ?></td></tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if ( ! empty( $last['skipped'] ) ) : ?>
                <p style="margin-top:1em;"><strong><?php echo count( (array) $last['skipped'] ); ?></strong> termos pt-br ficaram sem tradução (sem casa no mapa). Primeiros 20:</p>
                <ul style="list-style:disc;margin-left:2em;">
                    <?php foreach ( array_slice( (array) $last['skipped'], 0, 20 ) as $name ) : ?>
                        <li><?php echo esc_html( $name ); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <p style="margin-top:1em;">Caches limpos: <?php echo $last['flushes'] ? esc_html( implode( ' · ', (array) $last['flushes'] ) ) : 'nenhum flush disponível'; ?>.</p>
        </div>
        <?php endif; ?>

        <h2>Situação atual (dry-run — somente leitura)</h2>
        <p>Termos pt-br sem tradução EN/ES vinculada no mesmo trid do WPML:</p>
        <table class="widefat striped" style="max-width:760px;">
            <thead>
                <tr>
                    <th>Taxonomia</th>
                    <th>Termos pt-br</th>
                    <th>Sem EN</th>
                    <th>Sem ES</th>
                    <th>Pendentes sem casa no mapa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $pending as $tax => $data ) : ?>
                <tr>
                    <td><code><?php echo esc_html( $tax ); ?></code></td>
                    <td><?php echo (int) $data['total_ptbr']; ?></td>
                    <td><?php echo isset( $data['pending']['en'] ) ? (int) $data['pending']['en'] : '—'; ?></td>
                    <td><?php echo isset( $data['pending']['es'] ) ? (int) $data['pending']['es'] : '—'; ?></td>
                    <td><?php echo ( 'classe' === $tax ) ? (int) count( $data['unmapped'] ) : '—'; ?></td>
                </tr>
                <?php if ( 'classe' === $tax && ! empty( $data['unmapped'] ) ) : ?>
                <tr>
                    <td colspan="5" style="padding-left:2em;">
                        Sem casa no mapa (não serão traduzidos): <?php echo esc_html( implode( ' · ', array_slice( $data['unmapped'], 0, 20 ) ) ); ?>
                    </td>
                </tr>
                <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3>Contexto WPML</h3>
        <ul style="list-style:disc;margin-left:2em;">
            <li>Idiomas ativos: <?php echo esc_html( implode( ', ', $active_langs ) ?: '(não detectados)' ); ?><?php echo $default_lang ? ' — padrão: ' . esc_html( $default_lang ) : ''; ?>.</li>
            <?php if ( 2 === $display_mode ) : ?>
            <li>Modo de exibição do post type <code>biblioteca</code>: <strong>2 (exibir original se a tradução não existir)</strong> — correto.</li>
            <?php else : ?>
            <li style="color:#b32d2e;">
                Modo de exibição do post type <code>biblioteca</code>: <strong><?php echo null === $display_mode ? 'não configurado' : (int) $display_mode; ?></strong> —
                esperado <strong>2</strong> ("exibir original"). Corrigir em WPML → Configurações (Settings) → Tradução de tipos de post
                (Post Types Translation) → <code>biblioteca</code> → marcar "Exibir tradução, se existir, ou o original"
                (Display translation, if one exists, or the Original). Esta ferramenta não altera essa configuração.
            </li>
            <?php endif; ?>
        </ul>

        <h2>Aplicar traduções</h2>
        <p>
            Cria os termos EN/ES de <code>classe</code> (mapa validado) e <code>author</code> (mesmo nome, slug-idioma) com
            vínculo WPML (mesmo trid). Idempotente: termos cujo idioma já existe no trid são pulados; nada é sobrescrito.
            Ao final, limpa os caches disponíveis (W3TC, object cache, WPML).
        </p>
        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
              onsubmit="return confirm('Aplicar as traduções EN/ES da biblioteca? A operação é idempotente: nada existente é sobrescrito.');">
            <input type="hidden" name="action" value="hacklabr_i18n_biblio_apply" />
            <?php wp_nonce_field( 'hacklabr_i18n_biblio_apply' ); ?>
            <?php submit_button( 'Aplicar traduções da biblioteca', 'primary', 'submit', true ); ?>
        </form>
    </div>
    <?php
}
