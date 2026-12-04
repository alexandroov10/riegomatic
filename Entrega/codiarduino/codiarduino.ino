// Llibreries
#include <Wire.h>
#include <LiquidCrystal_I2C.h>


LiquidCrystal_I2C lcd(0x27, 20, 4); // Definim el tamanya de la pantalla

// Variables per calibrar el sensor
const int valor_aire = 588; // Valor de l'aire
const int valor_aigua = 308; // Valor de l'aigua
int valor_humitat = 0; // Variable del valor que torna el sensor d'humitat
int percentatge_humitat = 0;// Variable que calcula el % d'humitat

// Definicio de pins
int SensorPin = A3; // Pin al que esta connectat el sensor d'humitat
int rele = A1;// Pin al que esta connectat el rele

bool modeManual = false;     // Si true, el control és manual
bool bombaManual = false;    // Estat de la bomba en mode manual

void setup() {
  Serial.begin(9600);
  pinMode(rele, OUTPUT); // Defineix el pin del rele com a sortida
  lcd.init(); // Inicia la pantalla
  lcd.backlight(); // Ençen la llum de fons del LCD
}

void loop() {
  // Comprovació si arriba comanda a traves de l'script
  if (Serial.available()) {
    char c = Serial.read(); // Llegeix el valor que rep
    if (c == '1') {
      modeManual = true; // Activa el mode manual
      bombaManual = true; // Encen la bomba manualment
    } else if (c == '0') {
      modeManual = true; // Activa el mode manual
      bombaManual = false; // Apaga la bomba manualemtn
    } else if (c == 'a') {
      modeManual = false; // Tornar a mode automàtic
    }
  }

  // Llegir humitat
  valor_humitat = analogRead(SensorPin); // Agafa el valor del sensor
  percentatge_humitat = map(valor_humitat, valor_aire, valor_aigua, 0, 100); // Calcul per aconseguir el % d'humitat
  percentatge_humitat = constrain(percentatge_humitat, 0, 100); // Limitar el % entre 0 i 100

  // Mostrar humitat a la pantalla lcd
  lcd.setCursor(3, 0);
  lcd.print("Humetat:" + String(percentatge_humitat) + "%");
  Serial.print("HUM: ");
  Serial.println(percentatge_humitat);

  // CONTROL DE LA BOMBA
  if (modeManual) { 
    digitalWrite(rele, bombaManual ? HIGH : LOW); // Depenent del estat de la bomba s'activa o es desactiva la bomba
    lcd.setCursor(1, 1);
    lcd.print(bombaManual ? "Bomba MANUAL ON": "Bomba MANUAL OFF"); // Mostra si el modo manual esta ON o OFF
  } else {
    // Si el percentatge de la bomba es menys de 40 s'activa la bomba
    if (percentatge_humitat < 40) {
      digitalWrite(rele, HIGH);
      Serial.println("Bomba encesa");
      // Mostra per pantalla que la bomba esta encesa
      lcd.setCursor(2, 1); 
      lcd.print("Bomba AUTO ON ");
      // Si la bomba esta per sobre de 40% no s'activa la bomba
    } else {
      digitalWrite(rele, LOW);
      Serial.println("Bomba apagada");
      lcd.setCursor(2, 1);
      lcd.print("Bomba AUTO OFF  ");
    }
  }

  delay(500);
}
