<?php
session_start();
include "conexao.php";

$usuario = $_SESSION['id'];
$mensagem = $_POST['mensagem'] ?? '';

// Salva mensagem do usuário
$sql = "INSERT INTO chat (usuario_id, mensagem, remetente) VALUES (?, ?, 'usuario')";
$stmt = $con->prepare($sql);
$stmt->bind_param("is", $usuario, $mensagem);
$stmt->execute();

// Resposta automática do bot
$resposta = "Entendi. Pode me contar mais?";

// Palavras-chave
if(stripos($mensagem,"triste")!==false) $resposta="Sinto muito que esteja passando por isso ";
if(stripos($mensagem,"ansioso")!==false) $resposta="Respire fundo. Estou aqui com você ";
if(stripos($mensagem,"medo")!==false) $resposta="Tudo bem sentir medo. Estamos juntos!";
// AJUDA COM TRANSPORTE / CARONA
if (stripos($mensagem, "carona") !== false) $resposta = "Entendi! Vou procurar alguém disponível para te ajudar.";
if (stripos($mensagem, "pegar carona") !== false) $resposta = "Certo, vou buscar quem possa te levar.";
if (stripos($mensagem, "preciso de carona") !== false) $resposta = "Ok! Vamos encontrar alguém que possa te transportar.";
if (stripos($mensagem, "me levar") !== false) $resposta = "Vou procurar alguém para te acompanhar.";
if (stripos($mensagem, "me buscar") !== false) $resposta = "Tudo bem, vou tentar achar quem possa te buscar.";
if (stripos($mensagem, "sem transporte") !== false) $resposta = "Vamos achar uma forma de te ajudar com isso.";
if (stripos($mensagem, "ônibus atrasou") !== false) $resposta = "Sinto muito! Vou ver opções alternativas para você.";
if (stripos($mensagem, "caminhando longe") !== false) $resposta = "Vou tentar achar ajuda de transporte.";
if (stripos($mensagem, "ir em") !== false) $resposta = "Certo! Vamos procurar um voluntário na sua região.";
if (stripos($mensagem, "voltar pra casa") !== false) $resposta = "Calma, vamos ver quem pode te ajudar a voltar.";

// AJUDA COM COMPRAS
if (stripos($mensagem, "compras") !== false) $resposta = "Claro! Vou ver quem pode te ajudar com isso.";
if (stripos($mensagem, "preciso comprar") !== false) $resposta = "Certo, vou procurar ajuda próxima para isso.";
if (stripos($mensagem, "supermercado") !== false) $resposta = "Já vou verificar alguém disponível.";
if (stripos($mensagem, "feira") !== false) $resposta = "Vou procurar quem possa ir à feira por você.";
if (stripos($mensagem, "farmácia") !== false) $resposta = "Ok, vou ver quem pode pegar seus itens.";
if (stripos($mensagem, "remédios") !== false) $resposta = "Vamos achar alguém para ajudar com seus medicamentos.";
if (stripos($mensagem, "compras pesadas") !== false) $resposta = "Tudo bem, vou buscar um voluntário para ajudar.";
if (stripos($mensagem, "carregar compras") !== false) $resposta = "Certo, já vou verificar alguém para isso.";
if (stripos($mensagem, "comprar comida") !== false) $resposta = "Vou ver quem pode ajudar você com isso.";
if (stripos($mensagem, "fazer compras") !== false) $resposta = "Ok, procurando alguém disponível agora.";

// AJUDA DOMÉSTICA
if (stripos($mensagem, "limpar casa") !== false) $resposta = "Certo! Vamos tentar achar alguém para te ajudar.";
if (stripos($mensagem, "arrumação") !== false) $resposta = "Tudo bem, buscando ajuda para você.";
if (stripos($mensagem, "organizar") !== false) $resposta = "Vou procurar quem possa te apoiar com isso.";
if (stripos($mensagem, "lavar roupa") !== false) $resposta = "Vou tentar encontrar ajuda doméstica próxima.";
if (stripos($mensagem, "trocar lâmpada") !== false) $resposta = "OK! Vamos procurar alguém para ir até você.";
if (stripos($mensagem, "montar móvel") !== false) $resposta = "Certo, vou buscar quem possa te ajudar.";
if (stripos($mensagem, "manutenção") !== false) $resposta = "Tudo bem, vamos ver quem está disponível.";
if (stripos($mensagem, "consertar") !== false) $resposta = "Vou tentar achar alguém para verificar isso.";
if (stripos($mensagem, "ajuda em casa") !== false) $resposta = "Estou buscando alguém para te ajudar.";
if (stripos($mensagem, "faxina") !== false) $resposta = "Ok! Vou procurar uma pessoa para te auxiliar.";

// AJUDA COM IDOSOS / CRIANÇAS
if (stripos($mensagem, "cuidar de idoso") !== false) $resposta = "Tudo bem, vou buscar alguém responsável para ajudar.";
if (stripos($mensagem, "cuidar de criança") !== false) $resposta = "Certo, buscando alguém de confiança.";
if (stripos($mensagem, "ajudar minha mãe") !== false) $resposta = "Vamos ver quem pode ajudar sua mãe.";
if (stripos($mensagem, "ajuda familiar") !== false) $resposta = "Vou tentar encontrar alguém para apoiar sua família.";
if (stripos($mensagem, "acompanhar idoso") !== false) $resposta = "Já estou buscando alguém disponível.";
if (stripos($mensagem, "levar criança") !== false) $resposta = "Tudo bem, vou verificar ajuda.";
if (stripos($mensagem, "olhar bebê") !== false) $resposta = "Certo! Vou procurar alguém confiável.";
if (stripos($mensagem, "apoio ao cuidador") !== false) $resposta = "Você não está sozinho. Vamos ajudar.";
if (stripos($mensagem, "visita a idoso") !== false) $resposta = "Vou tentar achar alguém para fazer isso.";
if (stripos($mensagem, "apoio emocional") !== false) $resposta = "Estou aqui. Vamos procurar ajuda humana também.";

// AJUDA COM TRABALHO / ESTUDOS
if (stripos($mensagem, "estudar") !== false) $resposta = "Claro, vou te ajudar a encontrar orientação.";
if (stripos($mensagem, "dificuldade na prova") !== false) $resposta = "Tudo bem, vamos achar apoio acadêmico.";
if (stripos($mensagem, "trabalho atrasado") !== false) $resposta = "Vou tentar achar recursos para te ajudar.";
if (stripos($mensagem, "computador com problema") !== false) $resposta = "Entendi, vou procurar suporte.";
if (stripos($mensagem, "wifi ruim") !== false) $resposta = "Vamos tentar contornar isso com apoio local.";
if (stripos($mensagem, "impressão") !== false) $resposta = "Vou ver quem pode imprimir isso para você.";
if (stripos($mensagem, "ajuda no tcc") !== false) $resposta = "Estou aqui! Vamos resolver isso juntos.";
if (stripos($mensagem, "revisão de texto") !== false) $resposta = "Sem problema! Vamos ajudar.";
if (stripos($mensagem, "dificuldade em aprender") !== false) $resposta = "Vamos achar a melhor forma para você.";
if (stripos($mensagem, "orientação") !== false) $resposta = "Vou buscar alguém que possa te guiar.";

// AJUDA COM ALIMENTAÇÃO
if (stripos($mensagem, "sem comida") !== false) $resposta = "Sinto muito. Vamos encontrar alguém para te ajudar.";
if (stripos($mensagem, "fome") !== false) $resposta = "Calma, vou procurar ajuda de alimentação para você.";
if (stripos($mensagem, "cesta básica") !== false) $resposta = "Tudo bem, vou buscar alguém que possa doar.";
if (stripos($mensagem, "jantar") !== false) $resposta = "Já estou verificando quem pode te ajudar.";
if (stripos($mensagem, "comida urgente") !== false) $resposta = "Vou tentar achar ajuda imediatamente.";
if (stripos($mensagem, "cozinhar") !== false) $resposta = "Ok! Procurando alguém para ajudar.";
if (stripos($mensagem, "sem gás") !== false) $resposta = "Entendi. Vou ver como te apoiar.";
if (stripos($mensagem, "compra de alimentos") !== false) $resposta = "Certo, buscando ajuda.";
if (stripos($mensagem, "almoço") !== false) $resposta = "Vamos ver quem pode ajudar com isso.";
if (stripos($mensagem, "refeição") !== false) $resposta = "Tudo bem, já estou procurando ajuda.";

// AJUDA COM PETS
if (stripos($mensagem, "cuidar do cachorro") !== false) $resposta = "Certo! Procurando alguém para ajudar seu pet.";
if (stripos($mensagem, "veterinário") !== false) $resposta = "Vou tentar achar alguém disponível.";
if (stripos($mensagem, "ração") !== false) $resposta = "Tudo bem, buscando alguém para te ajudar.";
if (stripos($mensagem, "gato perdido") !== false) $resposta = "Sinto muito. Vou tentar ajudar a encontrar.";
if (stripos($mensagem, "banho no pet") !== false) $resposta = "Ok, vou ver quem pode ajudar.";
if (stripos($mensagem, "passeio com cachorro") !== false) $resposta = "Certo! Buscando voluntário próximo.";
if (stripos($mensagem, "pet doente") !== false) $resposta = "Vamos procurar ajuda urgente para seu pet.";
if (stripos($mensagem, "adoção") !== false) $resposta = "Vou ver quem pode orientar você.";
if (stripos($mensagem, "cuidar de pet") !== false) $resposta = "Tudo bem, buscando ajuda.";
if (stripos($mensagem, "ajuda animal") !== false) $resposta = "Certo, vamos procurar apoio.";

// AJUDA COM SAÚDE LEVE
if (stripos($mensagem, "passando mal") !== false) $resposta = "Calma, vamos buscar ajuda agora.";
if (stripos($mensagem, "dor") !== false) $resposta = "Sinto muito! Vamos ver como te amparar.";
if (stripos($mensagem, "tontura") !== false) $resposta = "Respire. Já vou procurar ajuda para você.";
if (stripos($mensagem, "pressão baixa") !== false) $resposta = "Sente-se um pouco. Procurando ajuda.";
if (stripos($mensagem, "febre") !== false) $resposta = "Entendi, vamos tentar apoio próximo.";
if (stripos($mensagem, "consulta médica") !== false) $resposta = "Certo, vou ver quem pode te orientar.";
if (stripos($mensagem, "remédio acabou") !== false) $resposta = "Tudo bem, vou procurar ajuda.";
if (stripos($mensagem, "curativo") !== false) $resposta = "Vou ver quem pode ajudar com isso.";
if (stripos($mensagem, "saúde mental") !== false) $resposta = "Você não está sozinho. Vamos procurar apoio.";
if (stripos($mensagem, "mal-estar") !== false) $resposta = "Ok, já estou buscando ajuda para você.";

// AJUDA SOCIAL / APOIO HUMANO
if (stripos($mensagem, "conversar") !== false) $resposta = "Claro, estou aqui para ouvir você.";
if (stripos($mensagem, "conselhos") !== false) $resposta = "Tudo bem, posso te orientar.";
if (stripos($mensagem, "desabafar") !== false) $resposta = "Pode falar, estou aqui com você.";
if (stripos($mensagem, "solidão") !== false) $resposta = "Você não está sozinho. Vamos conversar.";
if (stripos($mensagem, "conflito") !== false) $resposta = "Vamos tentar resolver isso juntos.";
if (stripos($mensagem, "relação difícil") !== false) $resposta = "Entendo. Vamos conversar sobre isso.";
if (stripos($mensagem, "família") !== false) $resposta = "Estou aqui para apoiar você.";
if (stripos($mensagem, "separação") !== false) $resposta = "Sinto muito. Vamos passar por isso juntos.";
if (stripos($mensagem, "amizade") !== false) $resposta = "Vamos encontrar um caminho.";
if (stripos($mensagem, "sentindo perdido") !== false) $resposta = "Você não está sozinho, vamos por partes.";

// AJUDA URGENTE LEVE
if (stripos($mensagem, "perdi minha carteira") !== false) $resposta = "Sinto muito! Vamos ver o que fazer.";
if (stripos($mensagem, "perdi meu celular") !== false) $resposta = "Calma. Vamos tentar localizar.";
if (stripos($mensagem, "esqueci a chave") !== false) $resposta = "Ok! Vamos ver quem pode ajudar.";
if (stripos($mensagem, "trancado pra fora") !== false) $resposta = "Tudo bem, buscando ajuda.";
if (stripos($mensagem, "pneu furado") !== false) $resposta = "Calma, vamos tentar achar alguém.";
if (stripos($mensagem, "carro não liga") !== false) $resposta = "Vou procurar ajuda mecânica próxima.";
if (stripos($mensagem, "alagado") !== false) $resposta = "Sinto muito! Vamos ver suporte urgente.";
if (stripos($mensagem, "precisei sair rápido") !== false) $resposta = "Entendi, vou procurar ajuda.";
if (stripos($mensagem, "me mudei agora") !== false) $resposta = "Vamos te orientar nisso.";
if (stripos($mensagem, "ajuda urgente") !== false) $resposta = "Estou aqui. Vamos agir agora.";
if(stripos($mensagem,"sem comida")!==false) $resposta="Entendo, vamos tentar encontrar apoio alimentar para você.";
if(stripos($mensagem,"sem dinheiro")!==false) $resposta="Sinto muito por isso. Vou procurar recursos que possam te ajudar.";
if(stripos($mensagem,"preciso pagar contas")!==false) $resposta="Calma, podemos ver opções de assistência financeira.";
if(stripos($mensagem,"aluguel atrasado")!==false) $resposta="Vamos tentar achar algum serviço de apoio para situações de aluguel.";
if(stripos($mensagem,"conta atrasada")!==false) $resposta="Tudo bem, vamos ver como posso te orientar.";
if(stripos($mensagem,"não consigo sair")!==false) $resposta="Entendi. Vamos ver quem pode te ajudar a se deslocar.";
if(stripos($mensagem,"quero conversar")!==false) $resposta="Claro, estou aqui para te ouvir.";
if(stripos($mensagem,"não tenho com quem falar")!==false) $resposta="Você não está sozinha. Pode falar comigo.";
if(stripos($mensagem,"me sinto só")!==false) $resposta="Sinto muito que esteja se sentindo assim. Posso ficar aqui com você.";
if(stripos($mensagem,"trancado em casa")!==false) $resposta="Entendi. Quer que eu procure ajuda próxima a você?";
if(stripos($mensagem,"preso em casa")!==false) $resposta="Ok, vamos ver como posso te ajudar a sair dessa situação.";
if(stripos($mensagem,"fome")!==false) $resposta="Lamento muito. Vou procurar recursos de alimentação perto de você.";
if(stripos($mensagem,"preciso de sopa")!==false) $resposta="Vou procurar um local que ofereça refeições solidárias.";
if(stripos($mensagem,"preciso de comida")!==false) $resposta="Claro, vamos localizar ajuda alimentar.";
if(stripos($mensagem,"preciso de água")!==false) $resposta="Vou procurar apoio que possa te fornecer o que precisa.";
if(stripos($mensagem,"compra básica")!==false) $resposta="Podemos buscar ajuda com cesta básica.";
if(stripos($mensagem,"cesta basica")!==false) $resposta="Vamos tentar localizar serviços que possam te ajudar.";
if(stripos($mensagem,"preciso de cesta")!==false) $resposta="Ok, vou verificar opções próximas.";
if(stripos($mensagem,"não tenho comida")!==false) $resposta="Sinto muito por isso. Vamos tentar encontrar apoio.";
if(stripos($mensagem,"ajuda alimentação")!==false) $resposta="Claro, vou procurar recursos disponíveis.";
if(stripos($mensagem,"sem roupas")!==false) $resposta="Entendi. Vamos ver se existe algum ponto de doação perto de você.";
if(stripos($mensagem,"frio")!==false) $resposta="Que chato isso. Vamos tentar achar agasalhos para você.";
if(stripos($mensagem,"preciso de roupa")!==false) $resposta="Certo, procurando pontos de doação.";
if(stripos($mensagem,"sapato")!==false) $resposta="Claro, vou ver locais que possam ajudar.";
if(stripos($mensagem,"agasalho")!==false) $resposta="Vamos tentar achar doações disponíveis.";
if(stripos($mensagem,"desesperado")!==false) $resposta="Sinto muito que esteja se sentindo assim. Vou tentar te ajudar.";
if(stripos($mensagem,"desesperada")!==false) $resposta="Lamento muito. Estou aqui com você.";
if(stripos($mensagem,"angustia")!==false) $resposta="Sinto que você está sofrendo. Vamos conversar com calma.";
if(stripos($mensagem,"preciso de carinho")!==false) $resposta="Entendo. Você merece cuidado e acolhimento.";
if(stripos($mensagem,"preciso de atenção")!==false) $resposta="Estou aqui com você agora.";
if(stripos($mensagem,"tenho medo")!==false) $resposta="Você não está sozinha. Vamos lidar com isso juntos.";
if(stripos($mensagem,"estou com medo")!==false) $resposta="Calma, estou aqui com você. Pode me contar o que aconteceu.";
if(stripos($mensagem,"ajuda urgente")!==false) $resposta="Ok, vamos resolver isso o mais rápido possível.";
if(stripos($mensagem,"socorro")!==false) $resposta="Estou aqui. Me diga o que está acontecendo.";
if(stripos($mensagem,"preciso sair de casa")!==false) $resposta="Certo, vou tentar achar ajuda segura.";
if(stripos($mensagem,"preciso de abrigo")!==false) $resposta="Ok, vou procurar abrigos próximos.";
if(stripos($mensagem,"não tenho onde ficar")!==false) $resposta="Sinto muito. Vamos buscar algum abrigo.";
if(stripos($mensagem,"fui expulso")!==false) $resposta="Isso é difícil. Deixe-me procurar apoio pra você.";
if(stripos($mensagem,"fui expulsa")!==false) $resposta="Sinto muito. Vamos encontrar ajuda.";
if(stripos($mensagem,"sofro agressão")!==false) $resposta="Sinto muito. Vou tentar encontrar proteção adequada.";
if(stripos($mensagem,"apanhei")!==false) $resposta="Que triste isso. Vamos buscar ajuda imediatamente.";
if(stripos($mensagem,"violência")!==false) $resposta="Entendo. Vou procurar um serviço de apoio.";
if(stripos($mensagem,"estou perdido")!==false) $resposta="Tudo bem. Vamos tentar te orientar.";
if(stripos($mensagem,"estou perdida")!==false) $resposta="Calma, vou te ajudar.";
if(stripos($mensagem,"preciso achar endereço")!==false) $resposta="Posso tentar te orientar sobre isso.";
if(stripos($mensagem,"não sei onde estou")!==false) $resposta="Tudo bem. Vamos tentar localizar um ponto de referência.";
if(stripos($mensagem,"estou doente")!==false) $resposta="Sinto muito. Vou tentar achar atendimento para você.";
if(stripos($mensagem,"passando mal")!==false) $resposta="Poxa, sinto muito. Vou procurar o serviço adequado.";
if(stripos($mensagem,"dor forte")!==false) $resposta="Lamento ouvir isso. Vamos tentar achar assistência.";
if(stripos($mensagem,"ambulância")!==false) $resposta="Ok, vou te orientar sobre como buscar ajuda emergencial.";
if(stripos($mensagem,"remédio")!==false) $resposta="Vamos ver onde você pode conseguir orientação médica.";
if(stripos($mensagem,"farmácia")!==false) $resposta="Certo, vou tentar localizar alguma próxima.";
if(stripos($mensagem,"não tenho remédio")!==false) $resposta="Entendi. Vou procurar ajuda para isso.";
if(stripos($mensagem,"ajuda médica")!==false) $resposta="Claro, vamos ver quem pode te atender.";
if(stripos($mensagem,"ajuda psicológica")!==false) $resposta="Tudo bem, posso tentar te orientar com cuidado.";
if(stripos($mensagem,"crise de ansiedade")!==false) $resposta="Respire fundo. Estou aqui com você.";
if(stripos($mensagem,"ansiedade")!==false) $resposta="Sinto muito que esteja passando por isso. Vamos com calma.";
if(stripos($mensagem,"pânico")!==false) $resposta="Calma, respire. Estou aqui com você.";
if(stripos($mensagem,"medo de sair")!==false) $resposta="Entendo. Vamos pensar em alternativas seguras.";
if(stripos($mensagem,"transtorno")!==false) $resposta="Sinto muito. Vamos conversar para entender melhor.";
if(stripos($mensagem,"depressão")!==false) $resposta="Lamento que esteja passando por isso. Você não está sozinha.";
if(stripos($mensagem,"chorei")!==false) $resposta="Poxa, sinto muito. Quer me contar mais?";
if(stripos($mensagem,"quero sumir")!==false) $resposta="Desculpe que esteja se sentindo assim. Estou aqui com você.";
if(stripos($mensagem,"triste demais")!==false) $resposta="Sinto muito. Vamos conversar com calma.";
if(stripos($mensagem,"cansado da vida")!==false) $resposta="Você está passando por um momento difícil. Estou aqui.";
if(stripos($mensagem,"cansada da vida")!==false) $resposta="Lamento muito. Não precisa enfrentar isso sozinha.";
if(stripos($mensagem,"fraco")!==false) $resposta="Entendo. Vamos tentar te fortalecer.";
if(stripos($mensagem,"fraca")!==false) $resposta="Tudo bem. Estou aqui com você.";
if(stripos($mensagem,"preciso dormir")!==false) $resposta="Tente descansar um pouco. Estou aqui caso precise.";
if(stripos($mensagem,"não consigo dormir")!==false) $resposta="Poxa, sinto muito. Vamos tentar acalmar a mente.";
if(stripos($mensagem,"insônia")!==false) $resposta="Entendo. Vamos tentar achar uma forma de aliviar isso.";
if(stripos($mensagem,"me ajude")!==false) $resposta="Claro. Me diga exatamente no que posso te ajudar.";
if(stripos($mensagem,"pode me ajudar")!==false) $resposta="Com certeza. Estou aqui para isso.";
if(stripos($mensagem,"preciso falar")!==false) $resposta="Pode falar. Estou ouvindo.";
if(stripos($mensagem,"quero desabafar")!==false) $resposta="Pode desabafar comigo, estou aqui.";
if(stripos($mensagem,"não sei o que fazer")!==false) $resposta="Vamos pensar juntos no próximo passo.";
if(stripos($mensagem,"estou confuso")!==false) $resposta="Vamos organizar as ideias com calma.";
if(stripos($mensagem,"estou confusa")!==false) $resposta="Tudo bem, respira. Vamos por partes.";
if(stripos($mensagem,"preciso de companhia")!==false) $resposta="Estou aqui com você agora.";
if(stripos($mensagem,"preciso conversar com alguém")!==false) $resposta="Pode falar comigo, estou aqui.";
if(stripos($mensagem,"me escuta")!==false) $resposta="Claro, estou escutando você.";
if(stripos($mensagem,"me entende")!==false) $resposta="Vou fazer o possível para entender e te ajudar.";
if(stripos($mensagem,"ninguém me entende")!==false) $resposta="Sinto muito. Mas eu estou aqui para te ouvir.";
if(stripos($mensagem,"ninguém me ajuda")!==false) $resposta="Sinto muito que se sinta assim. Vou tentar te ajudar agora.";
if(stripos($mensagem,"obrigado")!==false) $resposta="Disponha, estamos aqui para ajudar!.";
if(stripos($mensagem,"obrigada")!==false) $resposta="Disponha, estamos aqui para ajudar!.";
if(stripos($mensagem,"tchau")!==false) $resposta="Tchau até breve, se cuida!.";
if(stripos($mensagem,"até mais")!==false) $resposta="Tchau até breve, se cuida!.";
if(stripos($mensagem,"fui")!==false) $resposta="Tchau até breve, se cuida!.";
if(stripos($mensagem,"tô indo")!==false) $resposta="Tchau até breve, se cuida!.";

if(stripos($mensagem,"oi")!==false || stripos($mensagem,"olá")!==false) $resposta="Olá! Como posso te ajudar hoje?";

// Salva resposta do bot
$sql2 = "INSERT INTO chat (usuario_id, mensagem, remetente) VALUES (?, ?, 'bot')";
$stmt2 = $con->prepare($sql2);
$stmt2->bind_param("is",$usuario,$resposta);
$stmt2->execute();
?>
