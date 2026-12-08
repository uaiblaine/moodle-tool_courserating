<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Plugin strings are defined here.
 *
 * @package     tool_courserating
 * @category    string
 * @copyright   2022 Marina Glancy <marina.glancy@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addrating'] = 'Deixe uma avaliação';
$string['allowreviews'] = 'Acompanhar a avaliação com um comentário';
$string['allowreviewsconfig'] = "- Comentários em texto não permitidos - os usuários só podem enviar avaliações em estrelas.
- Estudantes podem deixar comentários, mas não ler os dos outros - só usuários com a capacidade tool/courserating:reports podem ver os comentários.
- Estudantes podem deixar e ler comentários - todos os usuários podem ver os comentários publicados.";
$string['allowreviewshidden'] = 'Estudantes podem deixar comentários, mas não ler os dos outros';
$string['allowreviewsno'] = 'Comentários em texto não permitidos';
$string['allowreviewsvisible'] = 'Estudantes podem deixar e ler comentários';
$string['barwithrating'] = 'Ver comentários com avaliação de {$a->rating} estrelas ({$a->percent} de todas as avaliações)';
$string['cannotrate'] = 'Você não tem permissão para avaliar este curso';
$string['cannotview'] = 'Você não tem permissão para ver as avaliações deste curso';
$string['cfielddescription'] = 'Não edite: o conteúdo é preenchido automaticamente sempre que alguém avalia este curso.';
$string['colorrating'] = 'Cor da nota';
$string['colorratingconfig'] = 'Normalmente um pouco mais escura que a cor das estrelas, para o melhor efeito visual';
$string['colorstar'] = 'Cor das estrelas';
$string['courserating:delete'] = 'Excluir avaliações e comentários do curso, ver comentários denunciados';
$string['courserating:rate'] = 'Avaliar o curso';
$string['courserating:reports'] = 'Ver relatórios de avaliações do curso';
$string['coursereviews'] = 'Comentários do curso';
$string['datasource_courseratings'] = "Avaliações de cursos";
$string['deleterating'] = 'Excluir definitivamente';
$string['deletereason'] = 'Motivo da exclusão';
$string['displayempty'] = 'Exibir estrelas cinza quando não houver avaliação';
$string['displayemptyconfig'] = 'Em cursos com avaliação habilitada mas ainda sem avaliações, exibe estrelas cinza. Se não estiver marcado, esses cursos não exibem avaliação alguma';
$string['editrating'] = 'Editar sua avaliação';
$string['entity_rating'] = "Avaliação do curso por usuário";
$string['entity_summary'] = "Resumo das avaliações do curso";
$string['event:flag_created'] = 'Avaliação do curso denunciada';
$string['event:flag_deleted'] = 'Denúncia de avaliação do curso retirada';
$string['event:rating_created'] = 'Avaliação do curso criada';
$string['event:rating_deleted'] = 'Avaliação do curso excluída';
$string['event:rating_updated'] = 'Avaliação do curso atualizada';
$string['flagrating'] = 'Denunciar';
$string['invalidrating'] = 'Valor de avaliação inválido';
$string['parentcss'] = 'Seletor CSS do elemento pai';
$string['parentcssconfig'] = 'A avaliação do curso é exibida na página do curso como o último filho do elemento DOM que corresponde a este seletor. Pode ser necessário alterá-lo se o site usa um tema personalizado e você quer indicar outro elemento pai. Se ficar vazio, será usado o valor padrão "#page-header".';
$string['percourseoverride'] = 'Configuração por curso';
$string['percourseoverrideconfig'] = 'Se habilitado, será criado um campo personalizado de curso que permite definir quando cada curso pode ser avaliado. O valor da configuração "Quando os cursos podem ser avaliados" será usado como padrão';
$string['pluginname'] = 'Avaliações de cursos';
$string['privacy:flags'] = 'Comentários denunciados';
$string['privacy:metadata:core_files'] = 'Arquivos incorporados nos comentários do curso';
$string['privacy:metadata:tool_courserating:reason'] = 'Motivo';
$string['privacy:metadata:tool_courserating:reasoncode'] = 'Código do motivo';
$string['privacy:metadata:tool_courserating:timecreated'] = 'Data de criação';
$string['privacy:metadata:tool_courserating:timemodified'] = 'Data de modificação';
$string['privacy:metadata:tool_courserating_flag'] = 'Avaliações denunciadas';
$string['privacy:metadata:tool_courserating_flag:id'] = 'ID';
$string['privacy:metadata:tool_courserating_flag:ratingid'] = 'ID da avaliação';
$string['privacy:metadata:tool_courserating_flag:userid'] = 'ID do usuário';
$string['privacy:metadata:tool_courserating_rating'] = 'Avaliações de cursos';
$string['privacy:metadata:tool_courserating_rating:cohortid'] = 'ID do curso';
$string['privacy:metadata:tool_courserating_rating:hasreview'] = 'Tem comentário';
$string['privacy:metadata:tool_courserating_rating:id'] = 'ID';
$string['privacy:metadata:tool_courserating_rating:rating'] = 'Avaliação';
$string['privacy:metadata:tool_courserating_rating:review'] = 'Comentário';
$string['privacy:metadata:tool_courserating_rating:timecreated'] = 'Data de criação';
$string['privacy:metadata:tool_courserating_rating:timemodified'] = 'Data de modificação';
$string['privacy:metadata:tool_courserating_rating:userid'] = 'Usuário';
$string['ratebyanybody'] = 'Estudantes podem avaliar o curso a qualquer momento';
$string['ratebycompleted'] = 'Estudantes só podem avaliar depois de concluir o curso';
$string['ratebydefault'] = 'O valor padrão é: "{$a}"';
$string['ratebynoone'] = 'Avaliações de cursos desabilitadas';
$string['ratedcategory'] = 'Categoria em que as avaliações de cursos são permitidas';
$string['rating'] = 'Avaliação';
$string['rating_actions'] = "Ações";
$string['rating_hasreview'] = "Tem comentário";
$string['rating_nofflags'] = "Número de denúncias";
$string['rating_rating'] = "Avaliação do curso";
$string['rating_review'] = "Comentário";
$string['rating_timecreated'] = "Data de criação";
$string['rating_timemodified'] = "Data de modificação";
$string['ratingasstars'] = 'Avaliação do curso em estrelas';
$string['ratingdeleted'] = 'Avaliação excluída';
$string['ratinglabel'] = 'Avaliação do curso';
$string['ratingmode'] = 'Quando os cursos podem ser avaliados';
$string['ratingmodeconfig'] = 'A capacidade de avaliar cursos também é verificada';
$string['reindextask'] = 'Reindexar avaliações de cursos';
$string['review'] = 'Comentário (opcional)';
$string['reviewsarehidden'] = 'Os estudantes veem apenas a média das avaliações, não os comentários em texto.';
$string['revokeratingflag'] = 'Retirar denúncia';
$string['settingsdescription'] = 'Alterar algumas destas configurações pode exigir a reindexação de todos os cursos e avaliações. Isso acontece automaticamente na próxima execução do cron.';
$string['showallratings'] = 'Mostrar todas';
$string['showallreviewsforrating'] = 'Mostrando comentários com avaliação de {$a} estrelas.';
$string['showmorereviews'] = 'Mostrar mais';
$string['summary_avgrating'] = "Avaliação do curso";
$string['summary_cnt01'] = "Proporção de avaliações de 1 estrela";
$string['summary_cnt02'] = "Proporção de avaliações de 2 estrelas";
$string['summary_cnt03'] = "Proporção de avaliações de 3 estrelas";
$string['summary_cnt04'] = "Proporção de avaliações de 4 estrelas";
$string['summary_cnt05'] = "Proporção de avaliações de 5 estrelas";
$string['summary_cntall'] = "Número de avaliações";
$string['summary_cntreviews'] = "Número de comentários";
$string['summary_ratingmode'] = "Modo de avaliação do curso";
$string['summary_sumrating'] = "Soma de todas as avaliações";
$string['usehtml'] = 'Usar editor de texto formatado nos comentários';
$string['usehtmlconfig'] = 'Permite que os estudantes usem o editor de texto formatado nos comentários, incluam links e anexem arquivos.';
$string['usersflagged'] = '{$a} usuário(s) denunciaram este comentário como inadequado/ofensivo.';
$string['viewallratings'] = 'Ver todas as avaliações';
$string['viewallreviews'] = 'Ver todos os comentários';
$string['youflagged'] = 'Você denunciou este comentário como inadequado/ofensivo.';
