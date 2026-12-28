-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 03, 2025 at 01:28 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `projetolocadora`
--

-- --------------------------------------------------------

--
-- Table structure for table `endereco`
--

CREATE TABLE `endereco` (
  `id_endereco` int NOT NULL,
  `id_usuario` int NOT NULL,
  `rua` varchar(150) NOT NULL,
  `bairro` varchar(50) NOT NULL,
  `cidade` varchar(50) NOT NULL,
  `estado` varchar(50) NOT NULL,
  `numero` varchar(10) DEFAULT NULL,
  `cep` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `endereco`
--

INSERT INTO `endereco` (`id_endereco`, `id_usuario`, `rua`, `bairro`, `cidade`, `estado`, `numero`, `cep`) VALUES
(3, 1, 'Rua Abril', 'Jardim Primavera', 'Seabra', 'BA', '265', '46900000');

-- --------------------------------------------------------

--
-- Table structure for table `filme`
--

CREATE TABLE `filme` (
  `id_filme` int NOT NULL,
  `nome_filme` varchar(100) NOT NULL,
  `titulo_original` varchar(100) DEFAULT NULL,
  `data_lancamento` year NOT NULL,
  `sinopse` text,
  `duracao` varchar(15) NOT NULL,
  `genero` varchar(100) NOT NULL,
  `era` varchar(225) DEFAULT NULL,
  `diretor` varchar(100) NOT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `valor` decimal(10,2) NOT NULL,
  `estoque` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `filme`
--

INSERT INTO `filme` (`id_filme`, `nome_filme`, `titulo_original`, `data_lancamento`, `sinopse`, `duracao`, `genero`, `era`, `diretor`, `poster`, `valor`, `estoque`) VALUES
(1, 'Uma Linda Mulher', 'Pretty Woman', 1990, 'Executivo milionário e solitário contrata uma jovem prostituta para lhe fazer companhia por uma semana. Aos poucos, ele se encanta e fica apaixonado pela mulher.', '1h59min', 'Romance', NULL, 'Garry Marshall', 'https://upload.wikimedia.org/wikipedia/pt/8/8c/Pretty_Woman.jpg ', '7.90', 10),
(2, 'Meia-Noite em Paris', 'Midnight in Paris', 2011, 'Gil Pender é um jovem escritor em busca da fama. De férias em Paris com sua noiva, ele sai sozinho para explorar a cidade e conhece um grupo de estranhos que são, na verdade, grandes nomes da literatura. Eles levam Gil a uma viagem ao passado e, quanto mais tempo passam juntos, mais o jovem escritor fica insatisfeito com o presente.', '1h34min', 'Romance', NULL, 'Woody Allen', 'https://m.media-amazon.com/images/S/pv-target-images/013f8c5c9030091be59ed97e0b301cb68ffb10f164a1607aced05714f51a144d.jpg ', '7.90', 10),
(3, 'Como Perder Um Homem em 10 Dias', 'How to Lose a Guy in 10 days', 2003, 'Ben é um publicitário que aposta com o chefe que faz qualquer mulher se apaixonar por ele em dez dias. Se conseguir, será o responsável por uma cobiçada campanha de diamantes. Andie é uma jornalista que, por causa de uma matéria, está decidida a infernizar a vida de qualquer homem que se aproximar. Os dois se conhecem em um bar e escolhem um ao outro como alvo de seus planos totalmente opostos.\r\n', '1h56min', 'Romance', NULL, 'Donald Petrie', 'https://http2.mlstatic.com/D_NQ_NP_711983-MLA78799416379_082024-OO.jpg', '7.90', 10),
(4, 'Minha Mãe É Uma Peça', NULL, 2013, 'Dona Hermínia é uma senhora de meia-idade, divorciada do marido, que a trocou por uma mulher mais jovem. Hiperativa, ela não larga do pé de seus filhos, Marcelina e Juliano. Um dia, após descobrir que eles a consideram chata, ela resolve sair de casa sem avisar ninguém, deixando todos preocupados. Dona Hermínia decide visitar a querida tia Zélia para desabafar suas tristezas atuais e recordar os bons tempos do passado.', '1h24min', 'Comédia', NULL, 'André Pellenz', 'https://upload.wikimedia.org/wikipedia/pt/thumb/d/da/Minha_M%C3%A3e_%C3%A9_uma_Pe%C3%A7a.jpg/250px-Minha_M%C3%A3e_%C3%A9_uma_Pe%C3%A7a.jpg ', '7.90', 10),
(5, 'Esposa de Mentirinha', 'Just go with It', 2011, 'Infeliz em sua tentativa de casamento, Danny passa a vivenciar relacionamentos sem compromisso para driblar a carência. Assim, ele toca sua vida como cirurgião plástico bem-sucedido, tendo sua melhor amiga Katherine, mãe solteira de um casal, como fiel escudeira. Quando conhece a jovem Palmer e a paixão toma conta de ambos, ele inventa, para tentar conquistá-la, que é marido de Katherine, pai das crianças e que vai se separar.', '1h57min', 'Comédia', NULL, 'Dennis Dugan', 'https://upload.wikimedia.org/wikipedia/pt/9/9e/Just_Go_with_it_P%C3%B4ster.jpg', '7.90', 3),
(6, 'Gente Grande', 'Grown Ups', 2010, 'A morte do treinador de basquete de infância de velhos amigos reúne a turma no mesmo lugar que celebraram um campeonato anos atrás. Os amigos, acompanhados de suas esposas e filhos, descobrem que idade não significa o mesmo que maturidade.', '1h42min', 'Comédia', NULL, 'Dennis Dugan', 'https://upload.wikimedia.org/wikipedia/pt/thumb/f/fe/Grownupsmovie.jpg/250px-Grownupsmovie.jpg', '7.90', 2),
(7, 'E.T. O Extraterrestre', 'E.T. The Extra-Terrestrial', 1983, ' Um alienígena inofensivo é esquecido na Terra e acaba sendo descoberto por um garoto chamado Elliott, que decide levá-lo para dentro de sua casa. Apesar das diferenças, os dois constroem uma grande amizade. Elliott apresenta a criatura para seu irmão mais velho, Michael, e sua irmã caçula, Gertie. As crianças decidem manter em segredo a existência do alienígena. No entanto, E.T. adoece e o governo precisa intervir para tentar salvar a vida do pequeno extraterrestre.', '2h', 'Ficção Científica', NULL, 'Steven Spielberg', 'https://m.media-amazon.com/images/S/pv-target-images/8832a5b2366813ed9bdb0a2039b75ce73d534cad0e119c757bada5d9ee0814f7.jpg', '7.90', 3),
(8, 'Interestelar', 'Interstellar', 2014, 'As reservas naturais da Terra estão chegando ao fim e um grupo de astronautas recebe a missão de verificar possíveis planetas para receberem a população mundial, possibilitando a continuação da espécie. Cooper é chamado para liderar o grupo e aceita a missão sabendo que pode nunca mais ver os filhos. Ao lado de Brand, Jenkins e Doyle, ele seguirá em busca de um novo lar.', '2h49min', 'Ficção Científica', NULL, 'Christopher Nolan', 'https://uauposters.com.br/media/catalog/product/cache/1/thumbnail/800x930/9df78eab33525d08d6e5fb8d27136e95/4/1/411320150509-uau-posters-filmes-interestelar-interestellar-moldura-preta.jpg ', '7.90', 3),
(9, 'Tudo em Todo Lugar ao Mesmo Tempo', 'Everything Everywhere All at Once', 2022, 'Uma ruptura interdimensional bagunça a realidade e uma inesperada heroína precisa usar seus novos poderes para lutar contra os perigos bizarros do multiverso.', '2h19min', 'Ficção Científica', NULL, 'Daniel Scheinert, Daniel Kwan', 'https://upload.wikimedia.org/wikipedia/pt/0/06/Everything_Everywhere_All_at_Once_2022.jpg', '7.90', 3),
(10, 'Missão Impossível', 'Mission: Impossible', 1996, ' O agente do governo Ethan Hunt e seu mentor, Jim Phelps, embarcam em uma missão secreta que toma um rumo desastroso: Jim é morto e Ethan torna-se o principal suspeito do assassinato. Em fuga, Hunt recruta o brilhante Luther Stickell e o piloto Franz Krieger para ajudá-lo a entrar no prédio da CIA, fortemente vigiado, a fim de pegar um arquivo de computador confidencial que pode provar a sua inocência.', '1h50min', 'Ação', NULL, 'Brian De Palma', 'https://upload.wikimedia.org/wikipedia/pt/3/3f/Mission_Impossible_P%C3%B4ster.jpg', '7.90', 3),
(11, 'As Ladras', 'Voleuses', 2023, ' Cansada de viver se escondendo, uma ladra profissional decide se aposentar. Mas só depois de um último roubo com a parceira no crime e uma nova motorista para a fuga.', '1h55min', 'Ação', NULL, 'Mélanie Laurent', 'https://upload.wikimedia.org/wikipedia/pt/a/a1/Voleuses_2023.jpg', '7.90', 3),
(12, 'Gladiador', 'Gladiator', 2000, 'Maximus é um poderoso general romano, amado pelo povo e pelo imperador Marcus Aurelius. Antes de sua morte, o imperador desperta a ira de seu filho Commodus ao tornar pública a sua predileção em deixar o trono para Maximus. Sedento pelo poder, Commodus mata seu pai, assume a coroa e ordena a morte de Maximus, que consegue fugir antes de ser pego, e passa a se esconder como um escravo e gladiador enquanto vai atrás de vingança.', '2h35min', 'Ação', NULL, 'Ridley Scott', 'https://upload.wikimedia.org/wikipedia/pt/4/44/GladiadorPoster.jpg', '7.90', 3),
(13, 'Carol', 'Carol', 2015, 'Therese Belivet tem um emprego entediante em uma loja de departamentos. Um dia, ela conhece Carol, uma elegante e misteriosa cliente. Rapidamente, as duas mulheres desenvolvem um vínculo amoroso que terá consequências sérias.', '1h58min', 'LGBTQIAPN+', NULL, 'Todd Haynes', 'https://upload.wikimedia.org/wikipedia/pt/d/d2/Carol_%28filme%29.jpg', '7.90', 3),
(14, 'Retrato de Uma Jovem em Chamas', 'Portrait de La Jeune Fille en Feu', 2015, 'Marianne é uma jovem pintora na França do século 18, com a tarefa de pintar um retrato de Héloïse para seu casamento, sem que ela saiba. Passando seus dias observando Héloïse e as noites pintando, Marianne se vê cada vez mais próxima de sua modelo.', '2h1min', 'LGBTQIAPN+', NULL, 'Céline Sciamma', 'https://br.web.img3.acsta.net/pictures/20/01/07/00/31/4254336.jpg', '7.90', 3),
(15, 'Fale com as Abelhas', 'Tell It to the Bees', 2018, 'Depois da morte do pai, a médica Jean Markham volta à sua cidade natal para assumir as funções dele. Quando ela conhece Charlie e sua mãe, Lydia, a sua vida toma um rumo inesperado que coloca a sua carreira e reputação em risco.', '1h46min', 'LGBTQIAPN+', NULL, 'Annabel Jankel', 'https://m.media-amazon.com/images/M/MV5BMDEwMjY3OGMtZThhOS00OGYxLTgxNWEtNmE4ZmE0MGYzMDMzXkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg', '7.90', 1),
(16, 'Moonlight', 'Moonlight', 2016, 'Black trilha uma jornada de autoconhecimento enquanto tenta escapar do caminho fácil da criminalidade e do mundo das drogas de Miami. Encontrando amor em locais surpreendentes, ele sonha com um futuro maravilhoso.', '1h51min', 'LGBTQIAPN+', NULL, 'Barry Jenkins', 'https://upload.wikimedia.org/wikipedia/pt/f/f3/Moonlight_%28filme%29.png', '7.90', 3),
(17, 'O Segredo de Brokeback Mountain', 'Brokeback Mountain', 2005, 'Jack e Ennis se conheceram em Wyoming, no verão de 1963, quando foram trabalhar para um rancheiro que criava ovelhas. Naquele ambiente solitário nas montanhas, eles acabam tendo um rápido contato sexual. Quando o trabalho no rancho acaba, cada um segue seu caminho. Ambos casaram e vivem com suas respectivas esposas. Por muitos anos, não se veem até que, um dia, começam a marcar encontros esporádicos e mantêm um caso amoroso durante vinte anos.', '2h14min', 'LGBTQIAPN+', NULL, 'Ang Lee', 'https://br.web.img3.acsta.net/medias/nmedia/18/91/61/33/20154909.jpg', '7.90', 3),
(18, 'Verão de 85', 'Été 85', 2020, 'No seu aniversário de 16 anos, Alexis é heroicamente salvo da morte por David, de 18 anos, depois do seu barco afundar na costa da Normandia. As férias de verão estão apenas começando e Alexis acaba de conhecer o amigo dos seus sonhos.', '1h40min', 'LGBTQIAPN+', NULL, 'François Ozon', 'https://upload.wikimedia.org/wikipedia/pt/0/00/%C3%89t%C3%A9_85.jpg', '7.90', 3),
(19, 'O Telefone Preto', 'The Black Phone', 2021, 'Finney Shaw, de 13 anos, é sequestrado por um sádico assassino mascarado e mantido em um porão à prova de som. Até que um telefone desconectado na parede começa a tocar, e ele logo descobre que pode ouvir as vozes das vítimas anteriores do maníaco.', '1h42min', 'Terror', NULL, 'Scott Derrickson', 'https://upload.wikimedia.org/wikipedia/pt/e/ed/The_Black_Phone_2022.jpg', '7.90', 3),
(20, 'A Substância', 'The Substance', 2024, 'Elisabeth Sparkle, renomada por um programa de aeróbica, enfrenta um golpe devastador quando seu chefe a demite. Em meio ao seu desespero, um laboratório lhe oferece uma substância que promete transformá-la em uma versão aprimorada.', '2h20min', 'Terror', NULL, 'Coralie Fargeat', 'https://upload.wikimedia.org/wikipedia/pt/thumb/f/ff/The_Substance_poster.jpg/250px-The_Substance_poster.jpg', '7.90', 2),
(21, 'O Exorcista', 'The Exorcist', 1973, 'Atriz vai gradativamente tomando consciência de que a sua filha de 12 anos está tendo um comportamento completamente assustador. Ela decide pedir ajuda a um padre, que também é um psiquiatra, e ele chega à conclusão de que a garota está possuída pelo demônio. Ele solicita a ajuda de um segundo sacerdote, especialista em exorcismo, para tentar livrar a menina desta terrível possessão.', '2h2min', 'Terror', NULL, 'William Friedkin', 'https://upload.wikimedia.org/wikipedia/pt/a/a6/The_Exorcist_1973.jpg', '7.90', 3),
(22, 'Durval Discos', '', 2002, 'Durval mora com sua mãe no local onde também funciona uma loja de discos, a Durval Discos. Devido ao cansaço da mãe, eles contratam uma empregada que aceita trabalhar por apenas 100 reais. Alguns dias depois ela desaparece, deixando para trás uma menina e um bilhete, pedindo para que eles cuidem da garota por dois dias. Os dois acolhem a jovem, mas acabam tendo uma grande surpresa.', '1h43min', 'Nacional', NULL, 'Anna Muylaert', 'https://m.media-amazon.com/images/M/MV5BMjRmZTNkNWMtNTkzMi00MDA4LWE5NTEtZDlhNTAzNDNhZTMxXkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg', '7.90', 3),
(23, 'Saneamento Básico, o Filme', '', 2007, 'Uma pequena comunidade de descendentes de imigrantes italianos do interior do estado do Rio Grande do Sul recorre a um vídeo caseiro para tentar resolver os problemas básicos de saneamento que afetam seu povo.', '1h52min', 'Nacional', NULL, 'Jorge Furtado', 'https://m.media-amazon.com/images/M/MV5BNGE1YzIzYmMtMTg4OC00ZTNlLThmZGItMjRkMjQ3OWNjNGE1XkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg', '7.90', 3),
(24, 'Reflexões de um Liquidificador', '', 2010, 'Elvira é uma dona de casa que passa por um momento difícil em sua vida. Seu marido Onofre desapareceu e ela decide ir à polícia prestar queixa. A trajetória do casal é narrada pelo liquidificador do casal, que ganhou vida depois de um conserto.', '1h20min', 'Nacional', NULL, 'André Klotzel', 'https://upload.wikimedia.org/wikipedia/pt/thumb/4/47/Reflex%C3%B5es_de_um_Liquidificador.jpg/250px-Reflex%C3%B5es_de_um_Liquidificador.jpg', '7.90', 3),
(25, 'O Lar das Crianças Peculiares', 'Miss Peregrine\'s Home for Peculiar Children', 2016, 'Seguindo uma pista deixada por seu avô, um jovem de 16 anos descobre uma ilha misteriosa onde vivem crianças com poderes especiais, mas também inimigos ocultos perigosos.', '2h7min', 'Fantasia', NULL, 'Tim Burton', 'https://m.media-amazon.com/images/M/MV5BMTU0Nzc5NzI5NV5BMl5BanBnXkFtZTgwNTk1MDE4MDI@._V1_FMjpg_UX1000_.jpg', '7.90', 3),
(26, 'O Senhor dos Anéis: A Sociedade do Anel', 'The Lord of the Rings: The Fellowship of the Ring', 2001, 'Em uma terra fantástica e única, um hobbit recebe de presente de seu tio um anel mágico e maligno que precisa ser destruído antes que caia nas mãos do mal. Para isso, o hobbit Frodo tem um caminho árduo pela frente, onde encontra perigo, medo e seres bizarros. Ao seu lado para o cumprimento desta jornada, ele aos poucos pode contar com outros hobbits, um elfo, um anão, dois humanos e um mago, totalizando nove seres que formam a Sociedade do Anel.', '2h58min', 'Fantasia', NULL, 'Peter Jackson', 'https://upload.wikimedia.org/wikipedia/pt/thumb/3/38/Lord_of_the_Rings_Fellowship_of_the_Ring.jpg/250px-Lord_of_the_Rings_Fellowship_of_the_Ring.jpg', '7.90', 3),
(27, 'A Morte Lhe Cai Bem', 'Death Becomes Her', 1992, 'Uma escritora acaba em um hospital psiquiátrico quando perde seu marido para uma estrela de cinema e ex-amiga. Anos depois, ela retorna, linda e maravilhosa, para confrontar a rival. A nova esposa do ex-marido descobre que o segredo da beleza é uma droga misteriosa que garante a imortalidade, mas que tem alguns efeitos colaterais.', '1h44min', 'Fantasia', NULL, 'Robert Zemeckis', 'https://br.web.img3.acsta.net/pictures/14/10/22/18/55/158644.jpg', '7.90', 3),
(28, '...E o Vento Levou', 'Gone with the Wind', 1939, 'Scarlett O\'Hara é uma jovem mimada que consegue tudo o que quer. No entanto, algo falta em sua vida: o amor de Ashley Wilkes, um nobre sulista que deve se casar com a sua prima Melanie. Tudo muda quando a Guerra Civil americana explode e Scarlett precisa lutar para sobreviver e manter a fazenda da família.', '3h58min', 'Romance', NULL, 'Victor Fleming', 'https://m.media-amazon.com/images/S/pv-target-images/6547add4b896c9d08c00a6c0d18c02fa384fd7d7157811ca9ce63b38676924fe.jpg', '7.90', 0),
(29, 'Casablanca', 'Casablanca', 1942, 'Durante a Segunda Guerra, um exilado norte-americano encontra refúgio na cidade de Casablanca, no Marrocos, e passa a administrar uma casa noturna. Ele reencontra uma antiga paixão, que agora está casada e precisa de ajuda para fugir dos nazistas.', '1h42min', 'Romance', NULL, 'Michael Curtiz', 'https://imagens.publicocdn.com/imagens.aspx/473584?tp=KM', '7.90', 3),
(30, 'Cidadão Kane', 'Citizen Kane', 1941, 'Um jornalista investiga o significado de \"rosebud\", última palavra do magnata da imprensa Charles Foster Kane. Através de flashbacks e entrevistas com pessoas próximas, ele reconstrói a vida do poderoso homem que construiu um império midiático.', '1h59min', 'Mistério', NULL, 'Orson Welles', 'https://upload.wikimedia.org/wikipedia/commons/c/c0/Citizen_Kane_poster%2C_1941_%28Style_B%2C_unrestored%29.jpg', '7.90', 3),
(31, 'O Mágico de Oz', 'The Wizard of Oz', 1939, 'Dorothy e seu cachorro Totó são levados para a terra mágica de Oz quando um ciclone passa pela fazenda de seus avós no Kansas. Eles viajam em direção à Cidade Esmeralda para encontrar o Mago Oz e no caminho encontram um Espantalho, que precisa de um cérebro, um Homem de Lata sem um coração e um Leão Covarde que quer coragem. O mago pede ao grupo que tragam a vassoura da Bruxa Malvada do Oeste a fim de ganharem sua ajuda.', '1h42min', 'Musical', NULL, 'Victor Fleming', 'https://br.web.img3.acsta.net/medias/nmedia/18/93/94/10/20287529.jpg', '7.90', 3),
(32, 'Quanto Mais Quente Melhor', 'Some Like It Hot', 1959, 'Após testemunhar um assassinato da máfia, o saxofonista Joe e seu velho amigo Jerry improvisam um plano rápido para escaparem vivos de Chicago. Disfarçando-se como mulheres, eles se juntam a uma banda de jazz onde todos os membros são do sexo feminino e pegam um trem com destino à ensolarada Flórida. Enquanto Joe finge ser um milionário para ganhar Sugar, a cantora sexy da banda, Jerry vê-se perseguido por um verdadeiro milionário.', '2h', 'Comédia', NULL, 'Victor Fleming', 'https://upload.wikimedia.org/wikipedia/commons/b/b8/Some_Like_It_Hot_%281959_poster%29.png', '7.90', 3),
(33, 'A Idade do Ouro', 'L?Âge d?Or', 1930, 'O filme mostra um casal que tenta concretizar seu amor ao longo da história, mas é sempre interrompido por situações que simbolizam questões da sociedade ocidental.', '1h', 'Comédia', 'Surrealismo', 'Luis Buñuel e Salvador Dalí', 'https://filmartgallery.com/cdn/shop/products/LAge-DOr-Vintage-Movie-Poster-Original.jpg?v=1738900252', '7.90', 3),
(34, 'Um Cão Andaluz', 'Un chien andalou', 1928, 'Um jovem declara seu amor a uma bela garota, ferindo-a depois.', '21min', 'Terror', 'Surrealismo', 'Luis Buñuel e Salvador Dalí', 'https://i.pinimg.com/originals/e4/c9/b8/e4c9b8bbecfdbfa8161602994bb03380.jpg', '7.90', 3),
(35, 'A Concha e o Clérigo', 'La Coquille et le Clergyman', 1928, 'O filme acompanha as alucinações eróticas de um padre que sente desejo pela esposa de um general.', '40min', 'Drama', 'Surrealismo', 'Germaine Dulac', 'https://images.mubicdn.net/images/artworks/819618/cache-819618-1752010107/images-original.png', '7.90', 0),
(36, 'O Gabinete do Dr. Caligari', 'Das Cabinet des Dr. Caligari', 1920, 'Em um vilarejo da fronteira holandesa, o hipnotizador Dr. Caligari chega com o sonâmbulo Cesare, adormecido há 23 anos. À noite, Cesare vagueia cumprindo previsões fatais de seu mestre.', '1h11min', 'Terror', 'Expressionismo Alemão', 'Robert Wiene', 'https://i.redd.it/lxs91kd8g5lf1.jpeg', '7.90', 3),
(37, 'Nosferatu, O Vampiro', 'Nosferatu, Eine Symphonie des Grauens', 1922, 'Hutter deve vender um castelo ao excêntrico conde Orlock, que na verdade é um vampiro milenar que aterroriza Bremen e se interessa por Ellen, esposa de Hutter.', '1h34min', 'Terror', 'Expressionismo Alemão', 'Friedrich Wilhelm Murnau', 'https://www.papodecinema.com.br/wp-content/uploads/2022/04/20220413-nosferatu-papo-de-cinema-crtaz.webp', '7.90', 3),
(38, 'O Estudante de Praga', 'Der Student von Prag', 1913, 'Balduin, um estudante e esgrimista, enfrenta dificuldades financeiras até que um homem misterioso oferece ajuda em troca de sua sombra.', '1h25min', 'Terror', 'Expressionismo Alemão', 'Stellan Rye', 'https://m.media-amazon.com/images/M/MV5BZjUxNTc5MWMtYTY3Ny00ZDQyLWFiOGItYTFmOGE0MDE1NjM4XkEyXkFqcGc@._V1_.jpg', '7.90', 3),
(39, 'Crepúsculo dos Deuses', 'Sunset Boulevard', 1950, 'Uma estrela do cinema mudo, incapaz de aceitar o fim de sua carreira, contrata um roteirista jovem. Ele tenta manipulá-la, mas se vê preso em sua obsessão.', '1h50min', 'Drama policial', 'Filme Noir', 'Billy Wilder', 'https://images.squarespace-cdn.com/content/v1/539dffebe4b080549e5a5df5/1684778038055-K0ARYK20MUI37ANNFJ0B/Sunset-Boulevard-classic-vintage-movie-poster-museum-outlets.jpg?format=300w', '7.90', 3),
(40, 'Um Retrato de Mulher', 'The Woman in the Window', 1944, 'O professor Richard Wanley conhece a modelo de uma foto que admira. No apartamento dela, os dois são surpreendidos pelo namorado, desencadeando uma tragédia.', '1h39min', 'Drama policial', 'Filme Noir', 'Fritz Lang', 'https://m.media-amazon.com/images/M/MV5BNzhhM2Y5YmItMGE3YS00N2Q1LTk2ZGMtNGNjOWIyNTUyMGI0XkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg', '7.90', 3),
(41, 'Gilda', 'Gilda', 1946, 'Após ser pego trapaceando, Farrell vira braço direito do dono de um cassino. Quando conhece Gilda, esposa do chefe e seu antigo amor, conflitos explosivos surgem.', '1h50min', 'Drama policial', 'Filme Noir', 'Charles Vidor', 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/15/Gilda_%281946_one-sheet_poster_-_Style_B%29.jpg/960px-Gilda_%281946_one-sheet_poster_-_Style_B%29.jpg', '7.90', 3),
(42, 'Hiroshima, Meu Amor', 'Hiroshima mon amour', 1959, 'Uma atriz francesa passa a noite com um japonês em Hiroshima, revivendo lembranças de seu primeiro amor: um soldado alemão da Segunda Guerra.', '1h32min', 'Romance', 'Nouvelle Vague', 'Alain Resnais', 'https://br.web.img2.acsta.net/c_310_420/pictures/17/02/23/17/26/026558.jpg', '7.90', 3),
(43, 'Cléo das 5 às 7', 'Cleo from 5 to 7', 1962, 'A cantora Cléo espera o resultado de um exame que pode confirmar câncer. Vagando pela cidade, encontra Antoine, que muda sua perspectiva.', '1h30min', 'Drama', 'Nouvelle Vague', 'Agnès Varda', 'https://br.web.img3.acsta.net/c_310_420/pictures/16/02/02/19/29/214563.jpg', '7.90', 3),
(44, 'O Demônio das Onze Horas', 'Pierrot le fou', 1965, 'Ferdinand foge da vida entediante com Marianne, perseguida por argelinos. Juntos iniciam uma jornada criminosa que termina tragicamente.', '1h50min', 'Romance', 'Nouvelle Vague', 'Jean-Luc Godard', 'https://upload.wikimedia.org/wikipedia/en/a/a9/Pierrotlefouposter.jpg', '7.90', 3),
(45, 'Ladrões de Bicicleta', 'Ladri di Biciclette', 1948, 'Desempregado, Antonio Ricci está eufórico quando finalmente encontra trabalho colocando cartazes em Roma. Sua esposa Maria vende os lençóis da família para recuperar a bicicleta penhorada, essencial para o emprego. Porém, tudo desaba quando a bicicleta é roubada.', '1h33', 'Drama', 'Neorrealismo Italiano', 'Vittorio De Sica', 'https://m.media-amazon.com/images/I/61CNyc9ZEsL._AC_SY879_.jpg', '7.90', 3),
(46, 'Roma, Cidade Aberta', 'Roma, città aperta', 1945, 'Roma, 1944. Durante a ocupação nazista, o líder da resistência Giorgio Manfredi é perseguido pela Gestapo. Seu amigo Francesco, que planeja se casar com a viúva Pina, e o padre Don Pietro tentam ajudá-lo a escapar.', '1h45', 'Guerra', 'Neorrealismo Italiano', 'Roberto Rossellini', 'https://acdn-us.mitiendanube.com/stores/004/687/740/products/pos-00058-6002e947ef5a95d0b117182070142286-1024-1024.webp', '7.90', 3),
(47, 'Paisà', 'Paisà', 1946, 'Seis capítulos retratam a condição humana na guerra, entre 1943 e 1944. Em um dos episódios, uma mulher guia uma patrulha por um campo minado e morre protegendo um soldado ? que é injustamente acusado pelos Yankees de tê-la matado.', '2h', 'Guerra', 'Neorrealismo Italiano', 'Roberto Rossellini', 'https://m.media-amazon.com/images/M/MV5BZjQ2YmE2YmYtMGM0YS00NGM5LWJmNDctNDJiZjI5Y2IyM2FmXkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg', '7.90', 3),
(48, 'O Homem do Sputnik', 'O Homem do Sputnik', 1959, 'O casal caipira Anastácio e Cleci encontra um misterioso globo metálico no galinheiro. Ao reconhecerem que se trata do Sputnik, são assediados por grupos estrangeiros interessados no objeto, mergulhando em uma confusão hilariante.', '1h38', 'Comédia', 'Chanchadas', 'Carlos Manga', 'https://upload.wikimedia.org/wikipedia/pt/thumb/2/23/O_Homem_do_Sputnik.png/250px-O_Homem_do_Sputnik.png', '7.90', 3),
(49, 'Alô, Alô, Carnaval', 'Alô, Alô, Carnaval', 1936, 'Dois autores tentam montar a revista \"Banana da Terra\". Após serem rejeitados pelo dono de um cassino, conseguem uma chance quando a atração original não aparece. O filme apresenta números musicais com artistas como Carmen Miranda.', '1h15', 'Comédia', 'Chanchadas', 'Ademar Gonzaga', 'https://upload.wikimedia.org/wikipedia/commons/3/35/Aloalocarnaval_1936.jpg', '7.90', 4),
(50, 'Aviso aos Navegantes', 'Aviso aos Navegantes', 1950, 'Frederico embarca clandestinamente em um transatlântico vindo de Buenos Aires. Descoberto por Azulão, cozinheiro do navio, só não é denunciado porque aceita trabalhar para ele na cozinha.', '1h51', 'Comédia', 'Chanchadas', 'Watson Macedo', 'https://m.media-amazon.com/images/M/MV5BNTQ1ZDgzODEtNzVhZi00YTA4LTk1YTQtMjY5MGM2MTE2OTliXkEyXkFqcGc@._V1_QL75_UY281_CR1,0,190,281_.jpg', '7.90', 2),
(51, 'Deus e o Diabo na Terra do Sol', 'Deus e o Diabo na Terra do Sol', 1964, 'O vaqueiro Manuel mata o coronel Moraes após ser explorado. Fugindo com a esposa Rosa, junta-se ao beato Sebastião e depois ao cangaceiro Corisco, enquanto o matador Antônio das Mortes os persegue.', '2h', 'Drama', 'Cinema Novo', 'Glauber Rocha', 'https://upload.wikimedia.org/wikipedia/pt/6/61/Deus_Diabo_Terra_Sol.jpg', '7.90', 3),
(52, 'A Falecida', 'A Falecida', 1965, 'Zulmira, humilde e doente, acredita que uma loira ameaça sua paz. Obcecada pela própria morte, organiza um enterro luxuoso. Seu marido Toninho pede dinheiro ao rico Pimentel, sem saber dos segredos que envolvem Zulmira.', '1h30', 'Drama', 'Cinema Novo', 'Leon Hirszman', 'https://upload.wikimedia.org/wikipedia/pt/a/a2/A_falecida.jpg', '7.90', 0),
(53, 'O Dragão da Maldade contra o Santo Guerreiro', 'O Dragão da Maldade contra o Santo Guerreiro', 1969, 'Coirana e seus cangaceiros invadem o Jardim das Piranhas. O coronel Horácio quer conter o caos e o delegado Mattos contrata Antônio das Mortes. Após um confronto e uma revelação mística, Antônio muda de lado e passa a defender os oprimidos.', '1h35', 'Faroeste', 'Cinema Novo', 'Glauber Rocha', 'https://m.media-amazon.com/images/M/MV5BODFkYTQ4N2MtZjBiMy00MjNjLWJiNDctZWJhZmRhMGQyNmVlXkEyXkFqcGc@._V1_.jpg', '7.90', 3),
(54, 'Jardim de Guerra', 'Jardim de Guerra', 1970, 'Um homem é capturado por uma instituição misteriosa, sendo interrogado e torturado sem motivo aparente. O filme é uma crítica direta ao regime militar.', '1h40', 'Drama', 'Cinema Marginal', 'Neville d?Almeida', 'https://m.media-amazon.com/images/M/MV5BYTJlNzdkODktNTY0NC00OWNkLTg2ZjAtYzFlODNiNjUyODRjXkEyXkFqcGc@._V1_.jpg', '7.90', 3),
(55, 'À Meia-Noite Levarei Sua Alma', 'À Meia-Noite Levarei Sua Alma', 1964, 'Zé do Caixão, um coveiro cruel, busca gerar o filho perfeito. Quando viola a namorada de seu amigo, ela promete voltar do mundo dos mortos para levar sua alma.', '1h24', 'Terror', 'Cinema Marginal', 'José Mojica Marins', 'https://m.media-amazon.com/images/M/MV5BMjNlMWU4MjktOTFiNy00MDg2LWFlMjItZTVkMDgzNWFiYTVhXkEyXkFqcGc@._V1_.jpg', '7.90', 2),
(56, 'Mangue Bangue', 'Mangue Bangue', 1971, 'Aborda a corporeidade humana em sua dimensão final, explorando a condição humana levada ao extremo.', '1h20', 'Comédia', 'Cinema Marginal', 'Neville d\'Almeida', 'https://www.planoaberto.com.br/wp-content/uploads/2020/12/mangue-bangue-poster.jpg', '7.90', 3),
(57, 'Carlota Joaquina, Princesa do Brazil', 'Carlota Joaquina, Princesa do Brazil', 1995, 'Relata a vida da infanta espanhola Carlota Joaquina, seus conflitos com o marido e sua relação com o poder, além de sua vinda forçada ao Brasil.', '1h40', 'Comédia', 'Cinema de Retomada', 'Carla Camurati', 'https://upload.wikimedia.org/wikipedia/pt/thumb/b/be/Carlota_Joaquina%2C_Princesa_do_Brazil_%281995%29_Poster.jpg/250px-Carlota_Joaquina%2C_Princesa_do_Brazil_%281995%29_Poster.jpg', '7.90', 3),
(58, 'Central do Brasil', 'Central do Brasil', 1998, 'Dora escreve cartas para analfabetos, mas não as envia. Após a morte de uma cliente, fica responsável pelo filho dela e o acompanha em busca do pai desconhecido.', '1h55', 'Drama', 'Cinema de Retomada', 'Walter Salles', 'https://upload.wikimedia.org/wikipedia/pt/2/29/Central_do_Brasil_poster.jpg', '7.90', 3),
(59, 'O Quatrilho', 'O Quatrilho', 1995, 'Na comunidade italiana gaúcha de 1910, dois casais convivem até que um marido e a esposa do outro se apaixonam e fogem juntos, rompendo com suas famílias.', '1h32', 'Romance', 'Cinema de Retomada', 'Fábio Barreto', 'https://upload.wikimedia.org/wikipedia/pt/e/e7/O-quatrilho.jpg', '7.90', 3);

-- --------------------------------------------------------

--
-- Table structure for table `pedido`
--

CREATE TABLE `pedido` (
  `id_pedido` int NOT NULL,
  `id_usuario` int DEFAULT NULL,
  `id_filme` int NOT NULL,
  `id_endereco` int NOT NULL,
  `pagamento` varchar(150) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `data_pedido` datetime DEFAULT CURRENT_TIMESTAMP,
  `total` decimal(10,2) NOT NULL,
  `status_pedido` enum('pendente','finalizado','cancelado','renovado','alugado') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT 'pendente',
  `data_validade` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `retirada`
--

CREATE TABLE `retirada` (
  `id_retirada` int NOT NULL,
  `id_pedido` int NOT NULL,
  `status_retirada` enum('pego','pendente','devolvido') DEFAULT 'pendente',
  `data_retirada` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `telefone` varchar(15) DEFAULT NULL,
  `senha` varchar(255) NOT NULL,
  `perfil` enum('admin','cliente') DEFAULT 'cliente',
  `status` enum('ativo','inativo') DEFAULT 'ativo',
  `remember_token` varchar(255) DEFAULT NULL,
  `remember_expire` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nome`, `email`, `telefone`, `senha`, `perfil`, `status`, `remember_token`, `remember_expire`) VALUES
(1, 'Lis', 'lis.athayde@gmail.com', '75987654321', '$2y$12$FFiTlayRksr3Zj/gfVsJaO6X0vKAI6j8SAjABZsEogPmHVHbl0F12', 'cliente', 'ativo', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `endereco`
--
ALTER TABLE `endereco`
  ADD PRIMARY KEY (`id_endereco`),
  ADD KEY `fk_endereco_usuario` (`id_usuario`);

--
-- Indexes for table `filme`
--
ALTER TABLE `filme`
  ADD PRIMARY KEY (`id_filme`);

--
-- Indexes for table `pedido`
--
ALTER TABLE `pedido`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `fk_pedido_usuario` (`id_usuario`),
  ADD KEY `fk_pedido_filme` (`id_filme`),
  ADD KEY `fk_pedido_endereco` (`id_endereco`);

--
-- Indexes for table `retirada`
--
ALTER TABLE `retirada`
  ADD PRIMARY KEY (`id_retirada`);

--
-- Indexes for table `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `endereco`
--
ALTER TABLE `endereco`
  MODIFY `id_endereco` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `filme`
--
ALTER TABLE `filme`
  MODIFY `id_filme` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `pedido`
--
ALTER TABLE `pedido`
  MODIFY `id_pedido` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `retirada`
--
ALTER TABLE `retirada`
  MODIFY `id_retirada` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `endereco`
--
ALTER TABLE `endereco`
  ADD CONSTRAINT `fk_endereco_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;

--
-- Constraints for table `pedido`
--
ALTER TABLE `pedido`
  ADD CONSTRAINT `fk_pedido_endereco` FOREIGN KEY (`id_endereco`) REFERENCES `endereco` (`id_endereco`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pedido_filme` FOREIGN KEY (`id_filme`) REFERENCES `filme` (`id_filme`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pedido_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
