 // Basic demo for accelerometer readings from Adafruit MPU6050

#include <Adafruit_MPU6050.h>
#include <Adafruit_Sensor.h>
#include "I2Cdev.h"
#include "MPU6050.h"
#include "math.h"
#include <ESP8266WiFi.h>

//#include <Wire.h>
Adafruit_MPU6050 mpu;

unsigned long inicioGolpe = 0;
unsigned long fimGolpe = 0;
int tempoGolpe = 0;
int contador = 0;
MPU6050 accelgyro(0x68);
// leitura dos offsets vertical = [-827,-827] --> [0,19]	[-721,-720] --> [-196,9]	[1558,1559] --> [16364,16481]
//***********Objeto para leitura acelerometro***********
/* recebe os eventos da leitura do sensor */
sensors_event_t a, g, temp;

/* Variáveis para mostrar  o maior resultado*/
float acelMax = 2.0;
float aceleracao = 0.0;
float velocidade = 0.0;
float forca = 0.0;
float acelX = 0.0;
float acelY = 0.0;
float acelZ = 0.0;
int pinoLed = 13;
const int massaSaco = 30; // em kilogramas
//*********configuração de conexão*************
const char* ssid = "Coisa_das_galaxias";
const char* password = "mudar123";
//ambas máquinas e dispositivos necessitam estar na mesma rede ipv4!
const char* host = "192.168.84.121";
/*const char* ssid = "IoT";
const char* password = "Ahdknn*#_17388483+2";
//ambas máquinas e dispositivos necessitam estar na mesma rede!
const char* host = "192.168.0.6";  // endereço da máquina que contém o banco*/
/*
rede laboratorio
capvaraNET2G
jersey_5592
*/
/*const char* ssid = "capivaraNET2G";
const char* password = "jersey_5594";
//ambas máquinas e dispositivos necessitam estar na mesma rede!
const char* host = "192.168.50.217";  // endereço da máquina que contém o banco*/

void setup() {
  pinMode(pinoLed, OUTPUT);
  delay(1000);
  Serial.begin(115200);
  while (!Serial)
    delay(100); // will pause Zero, Leonardo, etc until serial console opens

  Serial.println("Teste MPU6050 Adafruit!");
  
  // Try to initialize!
  if (!mpu.begin()) {
    Serial.println("Falha ao encontrar o MPU6050!");
    while (1) {
      delay(100);
    }
  }
  Serial.println("MPU6050 encontrado!");
  delay(600);

  mpu.setAccelerometerRange(MPU6050_RANGE_16_G);
  Serial.print("Accelerometer range set to: ");
  switch (mpu.getAccelerometerRange()) {
  case MPU6050_RANGE_2_G:
    Serial.println("+-2G");
    break;
  case MPU6050_RANGE_4_G:
    Serial.println("+-4G");
    break;
  case MPU6050_RANGE_8_G:
    Serial.println("+-8G");
    break;
  case MPU6050_RANGE_16_G:
    Serial.println("+-16G");
    break;
  }
  delay(1000);

  mpu.setGyroRange(MPU6050_RANGE_500_DEG);
  Serial.print("Gyro range set to: ");
  switch (mpu.getGyroRange()) {
  case MPU6050_RANGE_250_DEG:
    Serial.println("+- 250 deg/s");
    break;
  case MPU6050_RANGE_500_DEG:
    Serial.println("+- 500 deg/s");
    break;
  case MPU6050_RANGE_1000_DEG:
    Serial.println("+- 1000 deg/s");
    break;
  case MPU6050_RANGE_2000_DEG:
    Serial.println("+- 2000 deg/s");
    break;
  }
  digitalWrite(pinoLed, HIGH);
  delay(1000);
  digitalWrite(pinoLed, LOW);

  mpu.setFilterBandwidth(MPU6050_BAND_5_HZ);
  Serial.print("Filter bandwidth set to: ");
  switch (mpu.getFilterBandwidth()) {
  case MPU6050_BAND_260_HZ:
    Serial.println("260 Hz");
    break;
  case MPU6050_BAND_184_HZ:
    Serial.println("184 Hz");
    break;
  case MPU6050_BAND_94_HZ:
    Serial.println("94 Hz");
    break;
  case MPU6050_BAND_44_HZ:
    Serial.println("44 Hz");
    break;
  case MPU6050_BAND_21_HZ:
    Serial.println("21 Hz");
    break;
  case MPU6050_BAND_10_HZ:
    Serial.println("10 Hz");
    break;
  case MPU6050_BAND_5_HZ:
    Serial.println("5 Hz");
    break;
  }
  digitalWrite(pinoLed, HIGH);
  delay(2000);
  digitalWrite(pinoLed, LOW);
  Serial.println("");
  delay(100);
  //*************conexão**************
  conexao();
  delay(1000);
  /*  obtenção da id do usuário da sessão */
  //*************definição dos offsets**********
  defineOffSet(2); // informar qual acelerômetro está em uso( 1 ou 2)
  delay(1000);
}
/*Serial.print("m/s²");
          Serial.println(" Aceleração: ");
          Serial.print(aceleracao);
          Serial.print("m/s²");
          Serial.println("");*/
void loop() {
  
delay(2000); // Espera um tempo até começar a monitorar o golpe
Serial.println("5");
delay(1000);
Serial.println("4");
delay(1000);
Serial.println("3");
delay(1000);
Serial.println("2");
delay(1000);
Serial.println("1");
delay(1000);


inicioGolpe = millis(); // após o inicio do sinal, começa a marcar o tempo de golpe.
while(contador < 2000){
    digitalWrite(pinoLed, HIGH);
    mpu.getEvent(&a, &g, &temp); // pega os eventos do acelerometro
    
    //  apresenta os valores na porta serial
    Serial.print("X:");
    aceleracao = sqrt(pow(a.acceleration.x, 2.0)+pow(a.acceleration.y, 2.0)+(pow(a.acceleration.z, 2.0)));   
    Serial.print(a.acceleration.x);
    Serial.print(" Y:");
    Serial.print(a.acceleration.y);
    Serial.print(" Z:");
    Serial.print(a.acceleration.z);
    Serial.print(" - Aceleração: ");
    Serial.print(aceleracao);
    Serial.println(" m/s^2");
    if(aceleracao > 2.7){
      Serial.println(" Passou de 2.7m/s²");
      while( acelMax < aceleracao){ // enquanto o golpe estiver aumentando seu valor em x substitui o valor máximo.
        Serial.println("");
        Serial.print(" acelMax: ");
        Serial.print(acelMax);
        Serial.print(" - aceleracao: ");
        Serial.print(aceleracao);
        //Serial.println("");
        acelMax = aceleracao;
        mpu.getEvent(&a, &g, &temp); // pega os eventos novamente e repete o processo.
        aceleracao = sqrt(pow(a.acceleration.x, 2.0)+pow(a.acceleration.y, 2.0)+(pow(a.acceleration.z, 2.0))); 
        } 
        Serial.print("Fim do golpe = ");
        fimGolpe = millis();      
        Serial.println(fimGolpe);        
        Serial.print("");
        fimGolpe -= inicioGolpe;         
        tempoGolpe = int(fimGolpe);// cálculo em milissegundos do tempo de golpe
        velocidade = calcVelocidade(acelMax, tempoGolpe );
        forca = calcForca(acelMax, massaSaco);
        Serial.println("");
        Serial.print("tempo do golpe:");
        Serial.print(tempoGolpe);
        Serial.println("");
        Serial.print("Aceleração máxima: ");
        Serial.print(acelMax);
        Serial.println("");
        Serial.print("Velocide máxima: ");
        Serial.print(velocidade);
        Serial.println("");
        Serial.print("Força: ");
        Serial.print(forca);
        Serial.println("");
        //envia3(acel_x_max, acel_y_max, acel_z_max, tempo);
        if(acelMax > 2.7){
          enviaDados(acelMax, velocidade, forca, tempoGolpe);
        }
        
        //contador = contMax;
        acelMax = 0.0;
        delay(3000);
        contador = 3000;
      }
      
      
      contador ++;
  }
  digitalWrite(pinoLed, LOW);
  contador = 0;
}


// cálculo da velocidade
float calcVelocidade(float acel, int temp){
    // velocidade = aceleração * tempo 
    float velocidade = acel; // aceleração em m/s²
    float tempo = ((float)temp)/1000; // tranforma milissegundos em segundos
    velocidade = velocidade * tempo;
    return velocidade;
}
float calcForca(float acel, int Massa){
  // força = massa * aceleração
    float forca = acel * Massa;
    return forca;
}

// cálulo da força
// Função para a conexão na rede wi-fi.
void conexao(){
  Serial.printf("Conectando a %s ", ssid);
  WiFi.begin(ssid, password);
  while (WiFi.status() != WL_CONNECTED) {
    delay(1000);
    Serial.print(".");
  }
  Serial.println("Conectado ao wi-fi.");
}

// função de envio de dados para o banco
/*envio de dados ao banco*/
  void enviaDados(float aceleracao, float velocidade, float forca, int tempo){
    
    String dataToSend = "";
    dataToSend += "aceleracao=" + String(aceleracao) + "&velocidade=" + String(velocidade) + "&forca=" + String(forca) +"&tempo=" + String(tempo);
    WiFiClient client;
    Serial.println(dataToSend);
    if (client.connect(host, 80)) {
        Serial.println("Conexão ao servidor estabelecida...");

        // Construa a solicitação HTTP POST
        String request = "POST /tkd/enviaDados.php HTTP/1.1\r\n";
        request += "Host: " + String(host) + "\r\n";
        request += "Content-Type: application/x-www-form-urlencoded\r\n";
        request += "Content-Length: " + String(dataToSend.length()) + "\r\n";
        request += "\r\n";
        request += dataToSend;

        // Envie a solicitação HTTP
        client.print(request);

        Serial.println("Requisição concluída.");

        // Aguarde a resposta do servidor
        while (client.connected()) {
            if (client.available()) {
                String line = client.readStringUntil('\r');
                Serial.print(line);
            }
        }
        client.stop();
    } 
    else {
        Serial.println("Falha na conexão ao servidor.");
    }
  }
  void envia3(float x, float y, float z, int tempo){
    
    String dataToSend = "";
    dataToSend += "acel_x=" + String(x) + "&acel_y=" + String(y) + "&acel_z=" + String(z) +"&tempo=" + String(tempo);
    WiFiClient client;
    Serial.println(dataToSend);
    if (client.connect(host, 80)) {
        Serial.println("Conexão ao servidor estabelecida...");

        // Construa a solicitação HTTP POST
        String request = "POST /tkd/enviaAcel.php HTTP/1.1\r\n";
        request += "Host: " + String(host) + "\r\n";
        request += "Content-Type: application/x-www-form-urlencoded\r\n";
        request += "Content-Length: " + String(dataToSend.length()) + "\r\n";
        request += "\r\n";
        request += dataToSend;

        // Envie a solicitação HTTP
        client.print(request);

        Serial.println("Requisição concluída.");

        // Aguarde a resposta do servidor
        while (client.connected()) {
            if (client.available()) {
                String line = client.readStringUntil('\r');
                Serial.print(line);
            }
        }
        client.stop();
    } 
    else {
        Serial.println("Falha na conexão ao servidor.");
    }
  }


void defineOffSet(int tipo){
  int xOfCorreto;
  int yOfCorreto;
  int zOfCorreto;
  int xOffset, yOffset, zOffset;
  xOffset = accelgyro.getXAccelOffset();
  yOffset = accelgyro.getYAccelOffset();
  zOffset = accelgyro.getZAccelOffset();
  Serial.println("Acelerometro MPU6050:\nOffSets originais.\n");
  Serial.print("AcX = ");
  Serial.print(xOffset);
  Serial.print("\nAcY = ");
  Serial.print(yOffset);
  Serial.print("\nAcZ = ");
  Serial.print(zOffset);
  delay(1500);
  Serial.println("");
  if(tipo == 1){
      // Acelerômetro:1
      Serial.print("Acelerometro 1..");
      Serial.println("");
    /*
    xOfCorreto = -1042;
    yOfCorreto = -212;
    zOfCorreto = 2203;
    */
    // tipo 1 na vertical [-827,-827] --> [0,19]	[-721,-720] --> [-196,9]	[1558,1559] --> [16364,16481]
    //                    [-1042,-1041] --> [0,74]	[642,642] --> [-24,183]	[1616,1617] --> [16351,16397]    
    xOfCorreto = -1042;
    yOfCorreto = 642;
    zOfCorreto = -222;//-222
    /*xOfCorreto = -948;
    yOfCorreto = -129;
    zOfCorreto = 1156;*/
    
  }
  else if(tipo == 2){
    // Acelerômetro:2
    Serial.print("Acelerometro 2..");
    Serial.println("");
    /*montado no saco
    -2220,-2220] --> [-49,114]	[-191,-191] --> [-22,32]	[1555,1556] --> [16339,16469]*/
    xOfCorreto = -2235;//-2451
    yOfCorreto = -272;//-370
    zOfCorreto = -200;//1681
    /*montado em base plana*/
    /*xOfCorreto = -2245;//-2245
    yOfCorreto = -893;//-893
    zOfCorreto = 1156;//1156*/
  }
  else if(tipo == 3){
    // Acelerômetro:2
    Serial.print("Acelerometro 2..");
    Serial.println("");
    /*montado em base plana*/
    xOfCorreto = -2325;//-2245
    yOfCorreto = -913;//-893
    zOfCorreto = 1156;//1156
  }
  // Carregando os offstes corretos.
  
  Serial.println("\nCarregando offsets corretos:");
  accelgyro.setXAccelOffset(xOfCorreto);
  accelgyro.setYAccelOffset(yOfCorreto);
  accelgyro.setZAccelOffset(zOfCorreto);

  delay(2000);
  Serial.println("Conferindo se os offsets foram mudados:");
  Serial.println(accelgyro.getXAccelOffset());
  Serial.println(accelgyro.getYAccelOffset());
  Serial.println(accelgyro.getZAccelOffset());
  Serial.println("");
  delay(2000);
}

/*
  captação de valores da aceleração
*/
/*
delay(2000); // Espera um tempo até começar a monitorar o golpe
  Serial.println("5");
  delay(1000);
  Serial.println("4");
  delay(1000);
  Serial.println("3");
  delay(1000);
  Serial.println("2");
  delay(1000);
  Serial.println("1");
  delay(1000);
  inicioGolpe = millis(); // após o inicio do sinal, começa a marcar o tempo de golpe.
  while(contador < 3000){
    digitalWrite(pinoLed, HIGH);
    mpu.getEvent(&a, &g, &temp); // pega os eventos do acelerometro
    
      //  apresenta os valores na porta serial
      Serial.print("X:");
      aceleracao = sqrt(pow(a.acceleration.x, 2.0)+pow(a.acceleration.y, 2.0)+(pow(a.acceleration.z, 2.0)));   
      Serial.print(a.acceleration.x);
      Serial.print(" Y:");
      Serial.print(a.acceleration.y);
      Serial.print(" Z:");
      Serial.print(a.acceleration.z);
      Serial.print(" - Aceleração: ");
      Serial.print(aceleracao);
      Serial.println(" m/s^2");
      if(aceleracao > 2.5){
        Serial.println(" Passou de 2.5m/s²");
        inicio = millis(); 
        Serial.print("tempo de inicio = ");
        Serial.print(inicio);
        while( acelMax < aceleracao){ // enquanto o golpe estiver aumentando seu valor em x substitui o valor máximo.
          
          Serial.println("");
          Serial.print(" acelMax: ");
          Serial.print(acelMax);
          Serial.print(" - aceleracao: ");
          Serial.print(aceleracao);
          Serial.println("");
          acelMax = aceleracao;
          mpu.getEvent(&a, &g, &temp); // pega os eventos novamente e repete o processo.
          aceleracao = sqrt(pow(a.acceleration.x, 2.0)+pow(a.acceleration.y, 2.0)+(pow(a.acceleration.z, 2.0)));               
        }    
        Serial.print("Fim do golpe = ");
        fimGolpe = millis();      
        Serial.print(fimGolpe);
        
        acelZ = a.acceleration.z;
        while(acelZ > 0.0){
          Serial.println("");
          mpu.getEvent(&a, &g, &temp); // pega os eventos novamente e repete o processo.
          acelZ = a.acceleration.z;          
          Serial.print(" aceleracao em Z: ");
          Serial.print(acelZ);        
        }
        fim = millis();
        Serial.println("");
        Serial.print("\ntempo final acel= ");
        Serial.print(fim);
        //fimGolpe -= inicioGolpe; 
        fim = fim - inicio;
        tempoGolpe = int(fimGolpe);
        tempo = int(fim); // cálculo em milissegundos do tempo de golpe
        velocidade = calcVelocidade(acelMax, tempoGolpe );
        Serial.println("");
        Serial.print("tempo do golpe inicio: ");
        Serial.print(inicioGolpe);
        Serial.print(" - ");
        Serial.print(fimGolpe);
        Serial.print(" = ");
        Serial.print(fimGolpe = fimGolpe - inicioGolpe);
        Serial.println("");
        Serial.println("tempo da desaceleracao: ");
        Serial.println(fim);
        Serial.print("tempo de desaceleracao calculado = ");
        Serial.println(tempo);
        Serial.println("Aceleração máxima:");
        Serial.print(acelMax);
        Serial.println("");
        Serial.println("Velocide máxima:");
        Serial.print(velocidade);
        //envia3(acel_x_max, acel_y_max, acel_z_max, tempo);
        //enviou = true;
        //enviaDados();
        //contador = contMax;
        acelMax = 0.0;
        delay(5000);
        contador = 3000;
      }
      
      contador ++;
  }
  inicio = 0;
  fim = 0;
  digitalWrite(pinoLed, LOW);
  contador = 0;
*/
