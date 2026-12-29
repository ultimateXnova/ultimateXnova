<?php

/**
*  ultimateXnova
*  based on work by Jan-Otto Kröpke 2009-2016
 *
 * For the full copyright and license information, please view the LICENSE
 *
 * @package ultimateXnova
 * @author Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2009 Lucky
 * @copyright 2016 Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2022 Koray Karakuş <koraykarakus@yahoo.com>
 * @copyright 2024 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @version 1.8.x Koray Karakuş <koraykarakus@yahoo.com>
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

// Traduzido por QwataKayean. Todos os Direitos Reservados © 2010-2012
// Texto escrito conforme o Acordo Ortográfico a ser inserido em 2011 pelo Ministério da Educação de Portugal - convertido pelo Lince.

// Copyright (C) 2012  Jan Kröpke

$LNG['faq_overview'] = 'FAQ';

$LNG['questions'] = [];
$LNG['questions'][1]['category'] = 'Primeiros passos';
$LNG['questions'][1][1]['title'] = 'Por onde começo?';
$LNG['questions'][1][1]['body'] = '<p>Construa primeiro a planta de energia solar, a mina de metal e a de cristal, e depois o sintetizador de deutério. Mantenha a energia no verde na barra de recursos: se estiver vermelha, as minas produzem menos.</p>';
$LNG['questions'][1][2]['title'] = 'Por que minhas minas não produzem?';
$LNG['questions'][1][2]['body'] = '<p>Quase sempre falta energia ou o armazém está cheio. Verifique ambos na barra de recursos. Na aba de recursos da página de edifícios você ajusta a porcentagem de cada mina.</p>';
$LNG['questions'][1][3]['title'] = 'Como funciona a fila de construção?';
$LNG['questions'][1][3]['body'] = '<p>Você pode colocar várias ordens em fila. A construção atual mostra o progresso, o tempo restante e a hora de término. Se cancelar, recebe os recursos de volta.</p>';
$LNG['questions'][2]['category'] = 'Economia e crescimento';
$LNG['questions'][2][1]['title'] = 'Para que servem os armazéns?';
$LNG['questions'][2][1]['body'] = '<p>Os armazéns definem quanto metal, cristal e deutério cabem num planeta. Quando um está cheio, a produção desse recurso para.</p>';
$LNG['questions'][2][2]['title'] = 'Como reduzir os tempos de construção?';
$LNG['questions'][2][2]['body'] = '<p>A fábrica de robôs e depois a fábrica de nanites reduzem os tempos de edifícios e do hangar. Nas pesquisas conta o laboratório.</p>';
$LNG['questions'][2][3]['title'] = 'O que é matéria negra?';
$LNG['questions'][2][3]['body'] = '<p>A matéria negra é uma moeda especial.</p>{dm}';
$LNG['questions'][2][4]['title'] = 'Como trago recursos de outros planetas?';
$LNG['questions'][2][4]['body'] = '<p>Nas páginas de defesa e de recursos: “Proteger recursos” traz na hora os recursos dos seus outros planetas para o planeta atual. Você escolhe os planetas e os recursos.</p>';

$LNG['questions'][1]['icon'] = 'bi-rocket-takeoff';
$LNG['questions'][1][4]['title'] = 'Como uso a visão 3D?';
$LNG['questions'][1][4]['body'] = '<p>Clique em um edifício, nave ou defesa para abrir o painel. Arraste para girar, role para dar zoom, clique duas vezes para redefinir. O fundo 3D é definido nas configurações.</p>';
$LNG['questions'][2]['icon'] = 'bi-graph-up-arrow';
$LNG['questions'][2][5]['title'] = 'Onde vejo todos os planetas de uma vez?';
$LNG['questions'][2][5]['body'] = '<p>O Império mostra produção, edifícios, pesquisas, naves e defesas de todos os planetas em uma única visão geral.</p>';
$LNG['questions'][3]['category'] = 'Frota e combate';
$LNG['questions'][3]['icon'] = 'bi-bullseye';
$LNG['questions'][3][1]['title'] = 'Como envio uma frota?';
$LNG['questions'][3][1]['body'] = '<p>Use o menu Frota ou envie diretamente da galáxia. Escolha naves, alvo, missão e velocidade; o tempo de voo e o combustível são mostrados antes.</p>';
$LNG['questions'][3][2]['title'] = 'O que significa “fazer save”?';
$LNG['questions'][3][2]['body'] = '<p>Fazer save significa tirar frota e recursos do alcance enquanto você está offline, por exemplo com um voo de estação que você chama de volta depois. Uma frota em voo não pode ser atacada no planeta.</p>';
$LNG['questions'][3][3]['title'] = 'O que acontece com minha defesa em combate?';
$LNG['questions'][3][3]['body'] = '<p>Parte da defesa destruída se reconstrói sozinha após a batalha. Mísseis interplanetários destroem a defesa definitivamente; mísseis de interceção protegem contra eles.</p>';
$LNG['questions'][3][4]['title'] = 'Como uma lua é criada?';
$LNG['questions'][3][4]['body'] = '<p>Um campo de destroços de batalha pode criar uma lua. Cada {debris} unidades de destroços adicionam 1 % de chance, até {moon} %.</p>';
$LNG['questions'][3][5]['title'] = 'O que é um ataque de aliança?';
$LNG['questions'][3][5]['body'] = '<p>Vários jogadores atacam juntos. O primeiro lança um ataque e convida mais frotas via “União”, que então chegam ao mesmo tempo.</p>';
$LNG['questions'][3][6]['title'] = 'Como coleto campos de destroços?';
$LNG['questions'][3][6]['body'] = '<p>Recicladores coletam campos de destroços. Campos próximos de você são mostrados na galáxia.</p>';
$LNG['questions'][4]['category'] = 'Aliança e comunicação';
$LNG['questions'][4]['icon'] = 'bi-people';
$LNG['questions'][4][1]['title'] = 'Como fundo uma aliança ou entro em uma?';
$LNG['questions'][4][1]['body'] = '<p>Em Aliança você pode fundar sua própria aliança com uma tag e um nome, ou procurar alianças existentes e se candidatar.</p>';
$LNG['questions'][4][2]['title'] = 'Onde fica o chat?';
$LNG['questions'][4][2]['body'] = '<p>Abra o chat pelo botão no canto inferior direito. Ele é compartilhado por todos os jogadores do seu universo.</p><p>O botão “Traduzir” em uma mensagem a traduz para o seu idioma. Funciona no Chrome e no Edge e demora um momento na primeira vez.</p>';
$LNG['questions'][4][3]['title'] = 'Como acompanho as mensagens?';
$LNG['questions'][4][3]['body'] = '<p>Relatórios e avisos chegam ao centro de comando, ordenados por tipo. O sino no topo conta as novidades.</p><p>A estrela na galáxia torna um planeta favorito. Os favoritos aparecem no lançamento rápido do centro de comando e na página das frotas.</p>';
$LNG['questions'][4][4]['title'] = 'O que são bots?';
$LNG['questions'][4][4]['body'] = '<p>Bots são jogadores controlados pelo computador. Eles constroem, pesquisam e voam como jogadores normais e mantêm o universo vivo.</p>';
$LNG['questions'][5]['category'] = 'Conta e segurança';
$LNG['questions'][5]['icon'] = 'bi-shield-lock';
$LNG['questions'][5][1]['title'] = 'Como faço login?';
$LNG['questions'][5][1]['body'] = '<p>Com seu nome de usuário ou e-mail e sua senha. Uma conta funciona em todos os universos; troque no canto superior esquerdo.</p>';
$LNG['questions'][5][2]['title'] = 'Esqueci minha senha.';
$LNG['questions'][5][2]['body'] = '<p>“Esqueci a senha” na página inicial envia um link por e-mail para definir uma nova senha.</p>';
$LNG['questions'][5][3]['title'] = 'Como posso proteger mais minha conta?';
$LNG['questions'][5][3]['body'] = '<p>Ative o login em dois fatores nas configurações. Você então recebe um código extra por e-mail ao fazer login.</p>';
$LNG['questions'][5][4]['title'] = 'O que é o modo férias?';
$LNG['questions'][5][4]['body'] = '<p>No modo férias ninguém pode atacar você, mas a produção e a construção ficam pausadas. Ative-o nas configurações.</p>';
$LNG['questions'][5][5]['title'] = 'Posso ter várias contas?';
$LNG['questions'][5][5]['body'] = '<p>Não, uma conta por pessoa. Os detalhes estão nas regras.</p>';
$LNG['questions'][5][6]['title'] = 'Encontrei um bug.';
$LNG['questions'][5][6]['body'] = '<p>As páginas de erro mostram um código de erro e o informam automaticamente à equipe. Você também pode abrir um ticket em Suporte.</p>';
$LNG['questions'][5][7]['title'] = 'Estou jogando como convidado. Como protejo meu jogo?';
$LNG['questions'][5][7]['body'] = '<p>Em “Proteger agora”, nas configurações, você define e-mail e senha ou vincula um serviço. Sem isso, seu jogo se perde se você sair ou ficar 31 dias sem jogar.</p>';
$LNG['questions'][5][8]['title'] = 'Para que servem os primeiros passos?';
$LNG['questions'][5][8]['body'] = '<p>A barra no topo mostra seu próximo objetivo. Quando você o alcançar, receba ali a recompensa. Ela é suficiente para o objetivo seguinte. Os primeiros níveis de cada edifício e de cada pesquisa também ficam prontos mais rápido.</p>';
