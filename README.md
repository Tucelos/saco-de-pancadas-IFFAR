# Desenvolvimento de sistema para assistência na prática do esporte de combate Taekwondo
Este trabalho visa o desenvolvimento de uma solução para a mensuração da aceleração do saco de pancadas, obtida durante o treino prático do Taekwondo, possibilitando o acompanhamento da evolução técnica do atleta. O sistema é formado por acelerômetro e microcontrolador que captam e enviam as informações via rede Wi-Fi à base de dados, tais informações são apresentadas ao praticante mediante acesso à pagina web. O uso do sistema foi validado por atletas de diversas idades e graduações apresentando aceitação de 95%. 

## Montagem do hardware
* Microcontrolador Wemos D1 mini;
* Acelerômetro mpu-6050;
* Módulo de carga tp-4056;
* Bateria Litium Nokia 760 mA;
* [Base](/Base/) desenvolvida em PLA.

## Criação da interface
* Banco de dados criado com a ferramenta Xampp;
* Interface html/css/js;
* Programa arduino em C++;

## Pré-instalação:
* Certifique-se de ter instalado previamente o arduino IDE 1.8 ou superior.
* Ferramenta de desenvolvimento Xampp.
* VS Code ou outra IDE para desenvolvimento web.
  
## Instalação:
1. Para o sensor arduino faça o download do driver ch340:
   [Driver CH340](/Arduino/CH34x_Install_Windows_v3.4.zip)
3. A interface e demais conteúdos localizados no diretório `Interface/htdocs`, deve ser copiado para `htdocs` do Xampp.
4. Crie o banco de dados seguindo o [arquivo de criação do banco](/treino.sql).
5. Instale no arduino o programa de leitura dos dados:
   [programa arduino](/Arduino/programaFinal.ino/programaFinal.ino.ino).

> [!NOTE]
> teste a comunicação com o banco, o programa deve conter o mesmo ip do banco de dados e estar com login e senha da mesma rede (caso db seja local).

## Citação:

```
@inproceedings{semish,
 author = {Ivan Lopez Junior and Rumenigue Hohemberger and Bernardo Henz and Daniele Silva},
 title = { Desenvolvimento de sistema para assistência na prática do esporte de combate Taekwondo},
 booktitle = {Anais do LI Seminário Integrado de Software e Hardware},
 location = {Brasília/DF},
 year = {2024},
 keywords = {},
 issn = {2595-6205},
 pages = {85--96},
 publisher = {SBC},
 address = {Porto Alegre, RS, Brasil},
 doi = {10.5753/semish.2024.2053},
 url = {https://sol.sbc.org.br/index.php/semish/article/view/29358}
}

```
